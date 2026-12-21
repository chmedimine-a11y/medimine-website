<?php
// Run: php tests/admin_investor_certificates_test.php --database
// The required storage fixture aborts unless temporary-table isolation succeeds.
require __DIR__ . '/investor_certificate_storage_test.php';
class Admin_Controller { public $db, $customlib, $rbac, $input, $session, $load, $output, $investor_certificates, $investment_acknowledgement_pdf; }
function show_404() { throw new RuntimeException('404'); }
function redirect($url) { throw new RuntimeException('redirect:' . $url); }
function base_url($path = '') { return 'http://127.0.0.1:8767/' . $path; }
function html_escape($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); }
function form_open($path, $attrs=array()) { return '<form method="post" action="'.base_url($path).'" id="'.($attrs['id']??'').'" class="'.($attrs['class']??'').'" target="'.($attrs['target']??'_self').'">'; }
require APPPATH . 'controllers/admin/Manage_investment.php';
function assert_admin($test,$message) { if (!$test) throw new RuntimeException($message); }
foreach (array(
 'CREATE TEMPORARY TABLE investor_branches (staff_id INT, hospital_branch_id INT, PRIMARY KEY(staff_id,hospital_branch_id))',
 'CREATE TEMPORARY TABLE staff (id INT PRIMARY KEY, name VARCHAR(100), surname VARCHAR(100), email VARCHAR(100), contact_no VARCHAR(50), hospital_branch_id INT, investor_deleted_at DATETIME DEFAULT NULL)',
 'CREATE TEMPORARY TABLE staff_roles (staff_id INT, role_id INT)'
) as $sql) if (!$connection->query($sql)) throw new RuntimeException('Admin test isolation failed');
$connection->insert_batch('staff',array(
 array('id'=>42,'name'=>'Sample','surname'=>'Investor','email'=>'sample@example.test','contact_no'=>'01700000111','hospital_branch_id'=>1),
 array('id'=>99,'name'=>'Other','surname'=>'Investor','email'=>'other@example.test','contact_no'=>'01800000222','hospital_branch_id'=>2),
 array('id'=>100,'name'=>'Regular','surname'=>'Staff','email'=>'staff@example.test','contact_no'=>'01900000333','hospital_branch_id'=>1)
));
$connection->insert_batch('staff_roles',array(array('staff_id'=>42,'role_id'=>27),array('staff_id'=>99,'role_id'=>27),array('staff_id'=>100,'role_id'=>1)));
$foreign_id = $store->generate(99,array('name'=>'Other','surname'=>'Investor'),$renderer);
class AdminCertificateTestLoader {
 public $data;
 public function library($name) {}
 public function view($path,$data=array()) { if ($path==='admin/investor/certificates') $this->data=$data; }
}
class AdminCertificateTestOutput {
 public $body, $headers=array();
 public function set_content_type($type) { return $this; }
 public function set_header($header) { $this->headers[]=$header; return $this; }
 public function set_output($body) { $this->body=$body; return $this; }
}
function admin_fixture($get=array(),$post=array(),$role='Manager',$view=true,$add=true,$method='GET') {
 global $connection,$store,$renderer;
 $r=new ReflectionClass('Manage_investment');$c=$r->newInstanceWithoutConstructor();
 foreach(array('current_branch_id'=>1,'current_user_id'=>5) as $key=>$value){$p=$r->getProperty($key);$p->setAccessible(true);$p->setValue($c,$value);}
 $c->db=$connection;$c->investor_certificates=$store;$c->investment_acknowledgement_pdf=$renderer;
 $c->customlib=new class($role){private $role;public function __construct($r){$this->role=$r;}public function getStaffRole(){return json_encode(array('name'=>$this->role));}};
 $c->rbac=new class($view,$add){private $view,$add;public function __construct($v,$a){$this->view=$v;$this->add=$a;}public function hasPrivilege($category,$permission){return $permission==='can_add'?$this->add:$this->view;}};
 $c->input=new class($get,$post,$method){private $get,$post,$method;public function __construct($g,$p,$m){$this->get=$g;$this->post=$p;$this->method=$m;}public function get($key,$clean=false){return $this->get[$key]??null;}public function post($key){return $this->post[$key]??null;}public function method($upper){return $this->method;}};
 $c->session=new class{public function userdata($key){return 'valid-token';}public function set_userdata($a,$b){}public function set_flashdata($a,$b){}public function flashdata($key){return false;}};
 $c->load=new AdminCertificateTestLoader();$c->output=new AdminCertificateTestOutput();return $c;
}
function must_reject_admin($callback,$message){try{$callback();throw new LogicException('Expected rejection '.$message);}catch(RuntimeException $e){assert_admin($e->getMessage()===$message,'Unexpected rejection: '.$e->getMessage());}}
foreach(array('01700000111','sample@example.test','Sample','Sample Investor') as $search){$c=admin_fixture(array('search'=>$search));$c->certificates();assert_admin(count($c->load->data['investors'])===1&&$c->load->data['investors'][0]['id']==42,'Investor phone/email/name lookup failed');}
$c=admin_fixture();$c->certificates();assert_admin(count($c->load->data['investors'])===1,'Branch or investor role filter missing');assert_admin($c->load->data['certificate_count']==0,'Generate page must not load history');$c->generated_certificates();assert_admin($c->load->data['certificate_count']==2 && !$c->load->data['investors'],'Cross-branch history leak or unnecessary investor list');
$c=admin_fixture(array('investor_id'=>42));$c->certificates();$view_data=$c->load->data;assert_admin($view_data['investors'][0]['total_amount']==='350000.75','Selected total wrong');
must_reject_admin(function(){admin_fixture(array('investor_id'=>99))->certificates();},'404');
must_reject_admin(function()use($foreign_id){admin_fixture()->certificate_pdf($foreign_id);},'404');
must_reject_admin(function(){admin_fixture(array(),array(),'Manager',false)->certificates();},'Database initialization failed');
must_reject_admin(function(){admin_fixture(array(),array(),'Manager',true,false,'POST')->generate_certificate();},'Database initialization failed');
must_reject_admin(function(){admin_fixture()->generate_certificate();},'Database initialization failed');
must_reject_admin(function(){admin_fixture(array(),array('certificate_token'=>'invalid'),'Manager',true,true,'POST')->generate_certificate();},'Database initialization failed');
must_reject_admin(function(){admin_fixture(array(),array('certificate_token'=>'valid-token','investor_id'=>99),'Manager',true,true,'POST')->generate_certificate();},'404');
must_reject_admin(function(){admin_fixture(array(),array('certificate_token'=>'valid-token','investor_id'=>42),'Manager',true,true,'POST')->generate_certificate();},'redirect:admin/manage_investment/certificate_pdf/' . $id2);
$c=admin_fixture();$c->certificate_pdf($id);assert_admin($c->output->body===$one['pdf_content'],'Admin must serve original snapshot');assert_admin(strpos(implode('\n',$c->output->headers),'Content-Disposition: inline;')!==false,'PDF must open inline');
$c=admin_fixture(array(),array(),'CEO',false,false);$c->generated_certificates();assert_admin($c->load->data['certificate_count']==3,'Leadership access failed');$c->certificate_pdf($foreign_id);assert_admin(substr($c->output->body,0,5)==='%PDF-','Leadership PDF access failed');
// Verify 35-row boundaries using isolated synthetic investors and saved PDFs.
for ($n=0;$n<40;$n++) {
    $sid=200+$n;
    $connection->insert('staff',array('id'=>$sid,'name'=>'PageInvestor','surname'=>str_pad((string)$n,3,'0',STR_PAD_LEFT),'email'=>'page'.$n.'@example.test','contact_no'=>'0171000'.str_pad((string)$n,4,'0',STR_PAD_LEFT),'hospital_branch_id'=>1));
    $connection->insert('staff_roles',array('staff_id'=>$sid,'role_id'=>27));
    $connection->insert('entry_investment',array('staff_id'=>$sid,'status'=>'Approved','investment_amount'=>'100.25','hospital_branch_id'=>1));
    if ($n % 2 === 0) for ($v=1;$v<=2;$v++) $connection->insert('investor_certificates',array('staff_id'=>$sid,'version'=>$v,'reference'=>'PAGE-'.$sid.'-V'.$v,'investor_name'=>'PageInvestor '.$n,'total_amount'=>'100.25','fingerprint'=>str_repeat('a',64),'generated_at'=>'2026-10-16 12:00:00','pdf_content'=>'%PDF-test-only'));
}
$before=count($connection->queries);
$c=admin_fixture(array('search'=>'PageInvestor'));$c->certificates();$first=$c->load->data;
assert_admin(count($first['investors'])===35 && !$first['certificate_versions'],'Generate page must contain 35 investors and no history');
assert_admin($first['investor_count']==40,'Investor pagination count wrong');
assert_admin(count($connection->queries)-$before<=4,'Investor totals must be batched, not queried per row');
foreach ($first['investors'] as $person) assert_admin($person['total_amount']==='100.25','Batched investor total mismatch');
$c=admin_fixture(array('search'=>'PageInvestor','investor_page'=>2));$c->certificates();$second=$c->load->data;
assert_admin(count($second['investors'])===5,'Second investor page must contain five rows');
assert_admin(!array_intersect(array_column($first['investors'],'id'),array_column($second['investors'],'id')),'Investor pages overlap');
$c=admin_fixture(array('search'=>'PageInvestor'));$c->generated_certificates();$history=$c->load->data;
assert_admin(count($history['certificate_versions'])===35 && !$history['investors'],'History page must load 35 certificates and no investor list');
$c=admin_fixture(array('search'=>'PageInvestor','page'=>2));$c->generated_certificates();$history_second=$c->load->data;
assert_admin(count($history_second['certificate_versions'])===5,'Second history page must contain five rows');
assert_admin(!array_intersect(array_column($history['certificate_versions'],'id'),array_column($history_second['certificate_versions'],'id')),'History pages overlap');
must_reject_admin(function(){admin_fixture(array('investor_id'=>99))->generated_certificates();},'404');
must_reject_admin(function(){admin_fixture(array(),array(),'Manager',false)->generated_certificates();},'Database initialization failed');
// Status filtering must count investors, not individual saved PDF versions.
$c=admin_fixture(array('search'=>'PageInvestor','certificate_status'=>'generated'));$c->certificates();$generated=$c->load->data;
assert_admin($generated['investor_count']==20 && count($generated['investors'])===20,'Generated filter counted versions rather than investors');
foreach ($generated['investors'] as $person) assert_admin((int)$person['certificate_generated']===1,'Generated filter included a missing certificate');
$c=admin_fixture(array('search'=>'PageInvestor','certificate_status'=>'not_generated'));$c->certificates();$not_generated=$c->load->data;
assert_admin($not_generated['investor_count']==20 && count($not_generated['investors'])===20,'Not generated filter count wrong');
foreach ($not_generated['investors'] as $person) assert_admin((int)$person['certificate_generated']===0,'Not generated filter included a generated certificate');
assert_admin(!array_intersect(array_column($generated['investors'],'id'),array_column($not_generated['investors'],'id')),'Status filters overlap');
$c=admin_fixture(array('search'=>'PageInvestor','certificate_status'=>'invalid'));$c->certificates();assert_admin($c->load->data['investor_count']==40,'Invalid status must default to All');
$c=admin_fixture(array('search'=>'other@example.test','certificate_status'=>'generated'));$c->certificates();assert_admin($c->load->data['investor_count']==0,'Status filter bypassed branch restrictions');
$view_data=$first;
$render=new class {public $session;public function __construct(){$this->session=new class{public function flashdata($k){return false;}};}public function render($data){extract($data);ob_start();include APPPATH.'views/admin/investor/certificates.php';return ob_get_clean();}};
$html=$render->render($view_data);assert_admin(strpos($html,'certificate-preview')===false,'Admin must not show a certificate mockup');assert_admin(substr_count($html,'class="cert-row-form"')===35,'Each eligible row must have a generate action');assert_admin(substr_count($html,'target="_blank"')===35,'Generation forms must open in a new tab');assert_admin(strpos($html,'INVESTMENT MANAGEMENT')===false && strpos($html,'<h1>')===false,'Removed introduction returned');
file_put_contents('/tmp/medimine-admin-certificates.html','<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><link rel="stylesheet" href="'.base_url('backend/bootstrap/css/bootstrap.min.css').'"><link rel="stylesheet" href="'.base_url('backend/dist/css/AdminLTE.min.css').'"><style>.content-wrapper{margin-left:0!important}.content{padding:25px}</style></head><body>'.$html.'</body></html>');
$ajax=admin_fixture(array('search'=>'PageInvestor','certificate_status'=>'generated','_ajax'=>'1'));$ajax->certificates();
assert_admin(!empty($ajax->load->data['results_only']),'Live search must return results only');
$ajax_html=$render->render($ajax->load->data);
assert_admin(strpos($ajax_html,'id="certificate-search-results"')!==false && strpos($ajax_html,'certificate-search-form')===false && strpos($ajax_html,'<script')===false && substr_count($ajax_html,'Generate Again')===20,'Live search must preserve regeneration actions and omit the page shell');
$generated_html=$render->render($generated);$not_generated_html=$render->render($not_generated);
assert_admin(substr_count($generated_html,'class="cert-row-form"')===20 && substr_count($generated_html,'Generate Again')===20 && substr_count($generated_html,'Certificate generated already')===20,'Generated investors must retain generation actions and status badges');
assert_admin(substr_count($not_generated_html,'class="cert-row-form"')===20,'Missing certificates must keep generation buttons');
assert_admin(strpos($html,'certificate_status=all')!==false,'Pagination must preserve certificate filter');
$history_html=$render->render($history);
assert_admin(strpos($html,'id="generated-certificate-table"')===false,'History must not appear on generation page');
assert_admin(strpos($history_html,'id="certificate-investor-table"')===false && strpos($history_html,'id="generated-certificate-table"')!==false,'History page must only contain saved certificates');
file_put_contents('/tmp/medimine-admin-generated-certificates.html', '<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><link rel="stylesheet" href="'.base_url('backend/bootstrap/css/bootstrap.min.css').'"><link rel="stylesheet" href="'.base_url('backend/dist/css/AdminLTE.min.css').'"><style>.content-wrapper{margin-left:0!important}.content{padding:25px}</style></head><body>'.$history_html.'</body></html>');
echo "Admin certificate checks passed: name/phone/email search, selected total, branch isolation, role permissions, POST/token enforcement, shared history, inline PDF, 35-row independent pagination, batched totals, generated-status badges and Generated/Not generated filters.\n";
