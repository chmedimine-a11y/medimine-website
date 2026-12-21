<?php
// Run: php tests/salary_invoice_test.php
// Uses synthetic records and stubs; does not authenticate or access the live database.
define('BASEPATH', dirname(__DIR__) . '/system/');
define('APPPATH', dirname(__DIR__) . '/application/');
class Admin_Controller { public $rbac, $db, $setting_model, $load, $salary_invoice_pdf, $output; }
function show_404() { throw new RuntimeException('not_found'); }
function access_denied() { throw new RuntimeException('denied'); }
function site_url($path) { return 'https://medimine.com.bd/' . $path; }
function base_url($path = '') { return site_url($path); }
function form_open($path) { return '<form action="' . site_url($path) . '">'; }
function form_close() { return '</form>'; }
require APPPATH . 'controllers/admin/Staff_salary_controller.php';
require APPPATH . 'libraries/Salary_invoice_pdf.php';
class InvoiceTestDb {
    public $row, $where;
    public function __construct($row) { $this->row = $row; }
    public function field_exists($field, $table) { return TRUE; }
    public function __call($name, $args) {
        if (!in_array($name, array('select', 'from', 'join', 'where', 'get'), TRUE)) throw new RuntimeException('Unexpected database operation: ' . $name);
        if ($name === 'where') $this->where = $args;
        return $this;
    }
    public function row_array() { return $this->row; }
}
class InvoiceTestOutput {
    public $type, $headers = array(), $body;
    public function set_content_type($type) { $this->type = $type; return $this; }
    public function set_header($header) { $this->headers[] = $header; return $this; }
    public function set_output($body) { $this->body = $body; return $this; }
}
class InvoiceTestLoader {
    public $controller, $html, $session;
    public function __construct($controller) {
        $this->controller = $controller;
        $this->session = new class { public function flashdata($key) { return FALSE; } };
    }
    public function view($path, $data, $return = TRUE) {
        extract($data); ob_start(); include APPPATH . 'views/' . $path . '.php';
        return $this->html = ob_get_clean();
    }
    public function library($name) {
        if ($name !== 'salary_invoice_pdf') throw new RuntimeException('Unexpected library');
        $this->controller->salary_invoice_pdf = new Salary_invoice_pdf(array('temp_dir' => sys_get_temp_dir() . '/medimine-salary-invoice-unit-' . getmyuid()));
    }
}
$fixture = array('id'=>42,'staff_id'=>900,'employee_id'=>'DEMO-900','staff_name'=>'Demo Employee / পরীক্ষামূলক কর্মী',
    'department_name'=>'Demonstration','branch_name'=>'Example Branch','from_date'=>'2026-09-01','to_date'=>'2026-09-30',
    'created_at'=>'2026-10-01 10:30:00','neat_salary'=>'20000.00','total_merit_point'=>'1000.00',
    'total_demerit_point'=>'500.00','total_salary'=>'12345.67','status'=>'Pending');
function controller_fixture($row, $allowed = TRUE) {
    $c = (new ReflectionClass('Staff_salary_controller'))->newInstanceWithoutConstructor();
    $c->rbac = new class($allowed) { private $allowed; public function __construct($allowed) { $this->allowed = $allowed; } public function hasPrivilege($key, $action) { return $this->allowed; } };
    $c->db = new InvoiceTestDb($row);
    $c->setting_model = new class { public function get() { return array(array('name'=>'Medimine Healthcare Ltd.','address'=>'Example address','phone'=>'','email'=>'')); } };
    $c->output = new InvoiceTestOutput(); $c->load = new InvoiceTestLoader($c); return $c;
}
function must($condition, $message) { if (!$condition) throw new RuntimeException($message); }
$c = controller_fixture($fixture); $c->print_invoice('42');
must($c->output->type === 'application/pdf', 'PDF MIME type missing');
must(substr($c->output->body, 0, 5) === '%PDF-', 'Invalid PDF response');
must(strpos($c->load->html, 'BDT 12,345.67') !== FALSE, 'Saved net salary was recalculated or changed');
must(strpos($c->load->html, 'Salary payment has not been recorded as paid') !== FALSE, 'Pending payment text missing');
must(in_array('Content-Disposition: inline; filename="salary-invoice-42.pdf"', $c->output->headers, TRUE), 'Inline filename missing');
must(in_array('Cache-Control: private, no-store, max-age=0', $c->output->headers, TRUE), 'Private salary PDF cache protection missing');
must($c->db->where === array('generate_salary.id', 42), 'Wrong salary record selected');
must(strpos($c->output->body, '/JavaScript') !== FALSE, 'PDF print action missing');
file_put_contents(sys_get_temp_dir() . '/medimine-salary-invoice-sample.pdf', $c->output->body);
file_put_contents(sys_get_temp_dir() . '/medimine-salary-invoice-sample.html', $c->load->html);
foreach (array(NULL, '0', '-1', '42abc', '1.5', array('42')) as $id) {
    try { controller_fixture($fixture)->print_invoice($id); throw new RuntimeException('Invalid ID accepted'); }
    catch (RuntimeException $e) { must($e->getMessage() === 'not_found', 'Unexpected invalid-ID behavior'); }
}
try { controller_fixture(array())->print_invoice(42); throw new RuntimeException('Missing record accepted'); }
catch (RuntimeException $e) { must($e->getMessage() === 'not_found', 'Unexpected missing-record behavior'); }
try { controller_fixture($fixture, FALSE)->print_invoice(42); throw new RuntimeException('Unauthorized access accepted'); }
catch (RuntimeException $e) { must($e->getMessage() === 'denied', 'Unauthorized role not denied'); }
$paid = $fixture; $paid['status'] = 'Paid'; $paid['staff_name'] = '<script>alert(1)</script> & কর্মী';
$c = controller_fixture($paid); $c->print_invoice(42);
must(strpos($c->load->html, 'Payment status: Paid.') !== FALSE, 'Paid text missing');
must(strpos($c->load->html, '<script>') === FALSE && strpos($c->load->html, '&lt;script&gt;') !== FALSE, 'Employee text not escaped');
$loader = new InvoiceTestLoader(NULL);
$html = $loader->view('admin/hr/generate_staff_salary', array('salary_months'=>array(),'staffs'=>array(),'generated_salaries'=>array($fixture),'pending_salaries'=>array($fixture),'paid_salaries'=>array($paid)));
must(substr_count($html, 'staff_salary_controller/print_invoice/42') === 3, 'Invoice link missing from a salary tab');
file_put_contents(sys_get_temp_dir() . '/medimine-salary-list-sample.html', $html);
$html = $loader->view('admin/hr/entry_salary_month', array('salary_months'=>array()));
file_put_contents(sys_get_temp_dir() . '/medimine-salary-month-sample.html', $html);
echo "Salary invoice checks passed: stored totals, PDF response, private headers, print action, Pending/Paid text, escaped employee text, invalid/missing IDs, denied role and all three list tabs.\n";
