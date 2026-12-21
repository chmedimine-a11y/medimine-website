<?php
// Render every section using synthetic data, never the live database.
define('BASEPATH', dirname(__DIR__) . '/system/');
function base_url($path = '') { return 'http://127.0.0.1:8767/' . $path; }
function html_escape($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); }
function set_value($s, $default = '') { return $default; }
function set_select($a, $b) { return ''; }
function validation_errors() { return ''; }
function form_open($path, $attrs = array()) { return '<form method="post" action="'.base_url($path).'" class="'.($attrs['class']??'').'">'; }
function form_open_multipart($path, $attrs = array()) { return str_replace('<form ', '<form enctype="multipart/form-data" ', form_open($path, $attrs)); }
class PortalTestDb {
    public $queries = 0;
    public function __call($method, $args) { if ($method === 'get') $this->queries++; return $this; }
    public function result_array() { return array(); }
    public function row() { return (object) array(); }
}
class PortalViewFixture {
    public $customlib, $db, $input, $session;
    public function __construct() {
        $this->customlib = new class { public function getLogoImage() { return array(); } };
        $this->db = new PortalTestDb();
        $this->input = new class { public function get($key) { return ''; } };
        $this->session = new class { public function flashdata($key) { return false; } };
    }
    public function render($active_section) {
        $investor = array('id'=>42,'name'=>'Sample','surname'=>'Investor','display_name'=>'Sample Investor','email'=>'sample@example.test','created_at'=>'2024-01-01');
        $current_staff_id = 42; $total_investments = 3; $pending_count = 1; $approved_count = 2; $denied_count = 0;
        $investment_summary = (object) array('total_invested'=>350000.75,'pending_amount'=>50000); $total_profits = 12000;
        $branches = array(array('id'=>1,'branch_name'=>'Khulna'));
        $certificate_summary = array('total_amount'=>'350000.75','investment_count'=>2);
        $certificate_versions = array(array('id'=>2,'version'=>2,'reference'=>'MM-IA-000042-V002','generated_at'=>'2026-10-16 14:00:00','total_amount'=>'350000.75'));
        $certificate_count = 1; $certificate_page = 1; $certificate_token = 'synthetic-token';
        ob_start(); include dirname(__DIR__).'/application/views/admin/investor_profile/dashboard.php'; return ob_get_clean();
    }
}
set_error_handler(function ($severity, $message, $file, $line) { throw new ErrorException($message, 0, $severity, $file, $line); });
foreach (array('dashboard','projects','investment','portfolio','transactions','certificates','documents','profile','settings') as $section) {
    $fixture = new PortalViewFixture();
    $html = $fixture->render($section);
    if (substr_count($html, 'class="page-section ') !== 1) throw new RuntimeException('More than one section rendered: '.$section);
    if ($section === 'certificates' && $fixture->db->queries !== 0) throw new RuntimeException('Hidden section queried database');
    file_put_contents('/tmp/medimine-portal-'.$section.'.html', $html);
    echo $section . ': rendered successfully, ' . $fixture->db->queries . " section queries\n";
}
