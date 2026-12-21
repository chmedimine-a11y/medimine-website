<?php
// Run: php tests/investment_acknowledgement_test.php. Synthetic data only.
define('BASEPATH', dirname(__DIR__) . '/system/');
define('APPPATH', dirname(__DIR__) . '/application/');
define('FCPATH', dirname(__DIR__) . '/');
require APPPATH . 'libraries/Investor_certificates.php';
require APPPATH . 'libraries/Investment_acknowledgement_pdf.php';
function must($condition, $message) { if (!$condition) throw new RuntimeException($message); }
class CertificateTestDb {
    public $entries = array(), $certificates = array(), $filters = array(), $table, $selected = '', $offset = 0;
    public function select($s, $escape = true) { $this->selected = $s; return $this; }
    public function where($k, $v) { $this->filters[$k] = $v; return $this; }
    public function order_by($k, $direction) { return $this; }
    public function limit($count, $offset = 0) { $this->offset = $offset; return $this; }
    public function get($table) { $this->table = $table; return $this; }
    private function rows() {
        $rows = $this->table === 'entry_investment' ? $this->entries : array_reverse($this->certificates);
        $filters = $this->filters; $this->filters = array();
        return array_values(array_filter($rows, function ($row) use ($filters) {
            foreach ($filters as $k => $v) if ($row[$k] != $v) return false;
            return true;
        }));
    }
    public function row_array() {
        if ($this->table === 'lock') return array('acquired'=>1);
        $rows = $this->rows();
        if ($this->table === 'entry_investment') return array('total_amount'=>number_format(array_sum(array_column($rows,'investment_amount')),2,'.',''),'investment_count'=>count($rows));
        return $rows ? $rows[0] : array();
    }
    public function result_array() { $rows = array_slice($this->rows(), $this->offset, 20); $this->offset = 0; return $rows; }
    public function query($sql, $args) { $this->table = 'lock'; return $this; }
    public function insert($table, $row) { $row['id'] = count($this->certificates)+1; $this->certificates[] = $row; return true; }
    public function insert_id() { return count($this->certificates); }
    public function count_all_results($table) { $this->table = $table; return count($this->rows()); }
}
$db = new CertificateTestDb();
$db->entries = array(
    array('staff_id'=>42,'status'=>'Approved','investment_amount'=>'100000.25','hospital_branch_id'=>1),
    array('staff_id'=>42,'status'=>'Approved','investment_amount'=>'200000.50','hospital_branch_id'=>2),
    array('staff_id'=>42,'status'=>'Pending','investment_amount'=>'900000.00','hospital_branch_id'=>1),
    array('staff_id'=>99,'status'=>'Approved','investment_amount'=>'800000.00','hospital_branch_id'=>1)
);
$store = new Investor_certificates(array('db'=>$db));
$renderer = new Investment_acknowledgement_pdf();
$person = array('name'=>'Sample','surname'=>'Investor');
$one = $store->generate(42, $person, $renderer);
$original = $store->download(42,$one);
must($original['total_amount'] === '300000.75', 'Must sum approved investments across all branches only');
must($store->generate(42,$person,$renderer) === $one, 'Repeated generation must reuse unchanged version');
must(count($db->certificates) === 1, 'Duplicate certificate created');
must(!$store->download(99,$one), 'Another investor accessed a saved PDF');
$db->entries[] = array('staff_id'=>42,'status'=>'Approved','investment_amount'=>'50000.00','hospital_branch_id'=>3);
$two = $store->generate(42,$person,$renderer);
$new = $store->download(42,$two);
must($new['version'] === 2 && $new['total_amount'] === '350000.75', 'Changed total must create next version');
must($store->download(42,$one)['pdf_content'] === $original['pdf_content'], 'Old PDF must remain byte-identical');
must($store->history(42)[0]['id'] === $two, 'History must show newest first');
try { $store->generate(123,$person,$renderer); throw new LogicException('Empty portfolio accepted'); }
catch (RuntimeException $e) { must(strpos($e->getMessage(),'approved investment') !== false, 'Unexpected empty portfolio error'); }
$reader = new \Mpdf\Mpdf(array('tempDir'=>APPPATH . 'cache/investment_acknowledgement_pdf'));
$count = $reader->setSourceFile(\setasign\Fpdi\PdfParser\StreamReader::createByString($original['pdf_content']));
$size = $reader->getTemplateSize($reader->importPage(1));
must($count === 1 && abs($size['width']-508)<0.1 && abs($size['height']-285.75)<0.1, 'Certificate must fit one 1920x1080 equivalent page');
file_put_contents('/tmp/medimine-consolidated-certificate.pdf',$new['pdf_content']);
echo "Consolidated totals, approval filtering, ownership, deduplication, version history, immutable PDF snapshots and landscape PDF geometry passed.\n";

// Controller downloads require ownership; generation requires POST and a valid session token.
class Admin_Controller { public $load, $investor_certificates, $output, $input, $session; }
function show_404() { throw new RuntimeException('404'); }
function show_error($message, $status) { throw new RuntimeException((string) $status); }
require APPPATH . 'controllers/admin/Investor.php';
class CertificateTestOutput {
    public $content, $headers = array();
    public function set_content_type($type) { return $this; }
    public function set_header($header) { $this->headers[] = $header; return $this; }
    public function set_output($content) { $this->content = $content; return $this; }
}
function controller_fixture($staff_id, $store, $method = 'POST', $token = 'valid-token') {
    $reflection = new ReflectionClass('Investor'); $c = $reflection->newInstanceWithoutConstructor();
    $field = $reflection->getProperty('current_staff_id'); $field->setAccessible(true); $field->setValue($c, $staff_id);
    $c->load = new class { public function library($name) {} };
    $c->investor_certificates = $store; $c->output = new CertificateTestOutput();
    $c->input = new class($method,$token) {
        private $method, $token;
        public function __construct($method,$token) { $this->method=$method; $this->token=$token; }
        public function method($uppercase) { return $this->method; }
        public function post($name) { return $this->token; }
    };
    $c->session = new class { public function userdata($key) { return 'valid-token'; } };
    return $c;
}
$c = controller_fixture(42,$store); $c->acknowledgement($one);
must($c->output->content === $original['pdf_content'], 'Controller must serve saved PDF bytes');
must(in_array('Cache-Control: private, no-store, max-age=0',$c->output->headers,true), 'Private PDF cache header missing');
foreach (array(array(99,$one),array(0,$one),array(42,'invalid'),array(42,array('1')),array(42,'999')) as $case) {
    try { controller_fixture($case[0],$store)->acknowledgement($case[1]); throw new LogicException('Invalid download accepted'); }
    catch (RuntimeException $e) { must($e->getMessage()==='404','Unexpected download rejection'); }
}
foreach (array(array('GET','valid-token','405'),array('POST','wrong-token','403'),array('POST',array('invalid'),'403')) as $case) {
    try { controller_fixture(42,$store,$case[0],$case[1])->generate_certificate(); throw new LogicException('Unsafe generation accepted'); }
    catch (RuntimeException $e) { must($e->getMessage()===$case[2],'Unexpected generation rejection'); }
}
echo "Controller checks passed: saved PDF download, ownership, malformed IDs, private cache headers, POST and session token enforcement.\n";
