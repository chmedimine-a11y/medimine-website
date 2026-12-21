<?php
// Run: php tests/investor_accounts_test.php --database
// Full-schema temporary tables only. No real investor accounts or documents are created.
if (!in_array('--database',$argv,true)) { echo "Pass --database to run isolated investor account checks.\n"; exit; }
define('BASEPATH',dirname(__DIR__).'/system/');define('APPPATH',dirname(__DIR__).'/application/');define('FCPATH',dirname(__DIR__).'/');define('ENVIRONMENT','production');
function log_message($level,$message) {}
function is_php($v) { return version_compare(PHP_VERSION,$v,'>='); }
function show_error($message,$status=500) { throw new RuntimeException('error:'.$status); }
function show_404() { throw new RuntimeException('404'); }
function redirect($url) { throw new RuntimeException('redirect:'.$url); }
function base_url($path='') { return 'http://127.0.0.1:8767/'.$path; }
function site_url($path='') { return base_url($path); }
function current_url() { return base_url('admin/manage_investment'); }
function html_escape($value) { return htmlspecialchars((string)$value,ENT_QUOTES,'UTF-8'); }
function form_open($path,$attrs=array()) { $out='<form method="post" action="'.base_url($path).'"';foreach($attrs as$key=>$value)$out.=' '.html_escape($key).'="'.html_escape($value).'"';return $out.'>'; }
function form_open_multipart($path,$attrs=array()) { $attrs['enctype']='multipart/form-data';return form_open($path,$attrs); }
function must_account($condition,$message) { if(!$condition)throw new RuntimeException($message); }
function expect_account_error($callback,$message) { try{$callback();throw new LogicException('Expected rejection');}catch(RuntimeException $e){must_account($e->getMessage()===$message,'Unexpected rejection: '.$e->getMessage());} }
require APPPATH.'config/database.php';require BASEPATH.'database/DB.php';$c=$db['default'];$c['db_debug']=false;$connection=DB($c,true);
$schemas=array();foreach(array('staff','staff_roles','investor_profile_documents','investor_certificates','investor_branches','investor_account_details')as$table){$row=$connection->query('SHOW CREATE TABLE '.$table)->row_array();$ddl=str_replace('CREATE TABLE','CREATE TEMPORARY TABLE',$row['Create Table']);$ddl=preg_replace('/^\s*CONSTRAINT .*\n/m','',$ddl);$ddl=str_replace(",\n)","\n)",$ddl);$schemas[]=$ddl;}
foreach($schemas as$sql)if(!$connection->query($sql))throw new RuntimeException('Temporary account isolation failed: '.json_encode($connection->error()));
foreach(array('CREATE TEMPORARY TABLE hospital_branch (id INT PRIMARY KEY, branch_name VARCHAR(100))','CREATE TEMPORARY TABLE entry_investment (id INT AUTO_INCREMENT PRIMARY KEY, staff_id INT, investment_amount DECIMAL(15,2), status VARCHAR(30), hospital_branch_id INT)')as$sql)if(!$connection->query($sql))throw new RuntimeException('Temporary branch isolation failed');
$connection->insert_batch('hospital_branch',array(array('id'=>1,'branch_name'=>'Example Branch'),array('id'=>2,'branch_name'=>'Other Branch')));
require APPPATH.'libraries/Investor_accounts.php';require APPPATH.'libraries/Investor_certificates.php';
$test_upload_root=sys_get_temp_dir().'/medimine-investor-files-'.bin2hex(random_bytes(8));
register_shutdown_function(function()use($test_upload_root){if(!is_dir($test_upload_root))return;$iterator=new RecursiveIteratorIterator(new RecursiveDirectoryIterator($test_upload_root,FilesystemIterator::SKIP_DOTS),RecursiveIteratorIterator::CHILD_FIRST);foreach($iterator as$file){if($file->isDir()&&!$file->isLink())rmdir($file->getPathname());else unlink($file->getPathname());}rmdir($test_upload_root);});
$accounts=new Investor_accounts(array('db'=>$connection,'upload_root'=>$test_upload_root));$store=new Investor_certificates(array('db'=>$connection));
$input=array('hospital_branch_id'=>'1','name'=>'Example','surname'=>'Investor','email'=>'optional@example.test','contact_no'=>'01700000000','password'=>'1234','confirm_password'=>'1234','account_title'=>'Example Investor','bank_name'=>'Example Bank','bank_branch'=>'Example Branch','bank_account_no'=>'00012345','routing_number'=>'001234567');
$valid=$accounts->validate($input);must_account(isset($valid['data']),'Valid investor rejected');must_account($accounts->prepare_files(array())===array(),'Documents must be optional');
$id=$accounts->create($valid['data'],array(),5);$row=$connection->where('id',$id)->get('staff')->row_array();
must_account((int)$row['is_active']===1&&$row['status']==='Approved','Admin-created investor must be active/approved');
must_account(password_verify($input['password'],$row['password'])&&$row['password']!==$input['password'],'Password must be securely hashed');
must_account($row['account_title']==='Example Investor'&&$row['bank_account_no']==='00012345'&&$row['ifsc_code']==='001234567','Bank details/leading zeros changed');
must_account($connection->where('staff_id',$id)->where('role_id',27)->count_all_results('staff_roles')===1,'Investor role not assigned');
expect_account_error(function()use($accounts,$valid){$accounts->create($valid['data'],array(),5);},'This email is already registered.');
foreach(array(array('email'=>'invalid'),array('name'=>array('bad')),array('password'=>''),array('confirm_password'=>'wrong'),array('hospital_branch_id'=>'bad'),array('dob'=>'2025-02-31'))as$bad)must_account(isset($accounts->validate(array_merge($input,$bad))['error']),'Invalid input accepted');
$png=tempnam(sys_get_temp_dir(),'inv-photo-');$pdf=tempnam(sys_get_temp_dir(),'inv-doc-');$bad=tempnam(sys_get_temp_dir(),'inv-bad-');
try {
 file_put_contents($png,base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/l9sAAAAASUVORK5CYII='));
 file_put_contents($pdf,"%PDF-1.4\n1 0 obj\n<< /Type /Catalog >>\nendobj\n%%EOF");file_put_contents($bad,'<?php echo "invalid upload";');
 $files=array('profile_image'=>array('name'=>'photo.png','tmp_name'=>$png,'error'=>0,'size'=>filesize($png)), 'documents'=>array('name'=>array('nid_front'=>array('nid.pdf','nid-copy.pdf'),'bank_statement'=>array('statement.pdf')),'tmp_name'=>array('nid_front'=>array($pdf,$pdf),'bank_statement'=>array($pdf)),'error'=>array('nid_front'=>array(0,0),'bank_statement'=>array(0)),'size'=>array('nid_front'=>array(filesize($pdf),filesize($pdf)),'bank_statement'=>array(filesize($pdf)))));
 $prepared=$accounts->prepare_files($files,false);must_account(count($prepared)===4,'Multiple files per category failed');
 $input2=array_merge($input,array('email'=>'documents@example.test','name'=>'Document','branch_ids'=>array('1','2'),'religion'=>'Islam','marital_status'=>'Married','nominee_status'=>'1','nominee_name'=>'Nominee Example','nominee_relationship'=>'Spouse','nominee_contact_no'=>'01800000000','nominee_information'=>'Example address'));
 $prepared=array_merge($prepared,$accounts->prepare_files(array('documents'=>array('name'=>array('nominee_document'=>array('nominee.pdf')),'tmp_name'=>array('nominee_document'=>array($pdf)),'error'=>array('nominee_document'=>array(0)),'size'=>array('nominee_document'=>array(filesize($pdf))))),false));
 $id2=$accounts->create($accounts->validate($input2)['data'],$prepared,5);
 $documents=$accounts->documents($id2);
 foreach($documents as$stored){must_account(is_file($test_upload_root.'/'.$stored['file_path']),'File missing from investor upload folder');$metadata=$connection->where('id',$stored['id'])->get('investor_profile_documents')->row_array();must_account($metadata['file_content']===NULL,'New uploads must store paths rather than file blobs');}
must_account(count($documents)===5&&!isset($documents[0]['file_content']),'Document list must omit file bytes');
 $doc=$accounts->document($id2,$documents[0]['id']);must_account($doc['file_content']===file_get_contents($pdf),'Private file bytes changed');must_account(!$accounts->document($id,$documents[0]['id']),'Other investor read a document');
 try{$accounts->prepare_files(array('profile_image'=>array('name'=>'bad.jpg','tmp_name'=>$bad,'error'=>0)),false);throw new LogicException('Executable accepted');}catch(RuntimeException $e){must_account(strpos($e->getMessage(),'JPG or PNG')!==false,'Unexpected file rejection');}
} finally {unlink($png);unlink($pdf);unlink($bad);}
// Editing keeps login credentials, document history and account status unless explicitly changed.
$edit_input=array_merge($input2,array('password'=>'','confirm_password'=>'','name'=>'Updated investor','branch_ids'=>array('2','1'),'religion'=>'Hinduism','nominee_relationship'=>'Mother-in-law'));
$edit_valid=$accounts->validate($edit_input,TRUE);must_account(isset($edit_valid['data']),'Blank edit password must be accepted');
$before=$connection->where('id',$id2)->get('staff')->row_array();
$accounts->update($id2,$edit_valid['data'],array(),5);
$after=$connection->where('id',$id2)->get('staff')->row_array();
must_account($after['name']==='Updated investor'&&$after['password']===$before['password']&&$after['is_active']===$before['is_active'],'Edit did not preserve credentials/status');
must_account(count($accounts->documents($id2))===5&&count($accounts->branches($id2))===2,'Edit lost documents or memberships');
must_account($accounts->details($id2)['nominee_relationship']==='Mother-in-law','Relationship edit not saved');
try{$accounts->update($id2,$accounts->validate(array_merge($edit_input,array('email'=>$input['email'])),TRUE)['data'],array(),5);throw new LogicException('Duplicate edit email accepted');}catch(RuntimeException $e){must_account($e->getMessage()==='This email is already registered.','Unexpected duplicate edit error');}
$accounts->update($id2,$accounts->validate($input2)['data'],array(),5);
// Exercise the application's actual password verification and staff login model.
class MY_Model {public $db,$enc_lib,$staffroles_model;}
require APPPATH.'models/Staff_model.php';require APPPATH.'libraries/Enc_lib.php';
$login=(new ReflectionClass('Staff_model'))->newInstanceWithoutConstructor();$login->db=$connection;$login->enc_lib=new Enc_lib();$login->staffroles_model=new class($connection){private $db;public function __construct($db){$this->db=$db;}public function getStaffRoles($id){return $this->db->select('roles.name, roles.id AS role_id')->from('staff_roles')->join('roles','roles.id=staff_roles.role_id')->where('staff_roles.staff_id',$id)->get()->result();}};
$result=$login->checkLogin(array('email'=>$input['email'],'password'=>$input['password']));must_account($result&&(int)$result->is_active===1&&isset($result->roles['Investor']),'New investor cannot authenticate immediately');must_account(!$login->checkLogin(array('email'=>$input['email'],'password'=>'wrong-password')),'Wrong password authenticated');
class Admin_Controller {public $db,$customlib,$rbac,$input,$session,$load,$output,$investor_accounts,$investor_certificates;}
require APPPATH.'controllers/admin/Manage_investment.php';
class AccountTestOutput {public $body,$headers=array();public function set_content_type($t){return$this;}public function set_header($h){$this->headers[]=$h;return$this;}public function set_output($b){$this->body=$b;return$this;}}
class AccountTestLoader {public $data,$view;public function library($name){}public function view($path,$data=array()){if(strpos($path,'admin/investor/')===0){$this->data=$data;$this->view=$path;}}}
function account_controller($get=array(),$post=array(),$role='Manager',$edit=true,$method='GET'){
 global $connection,$accounts,$store;
 $r=new ReflectionClass('Manage_investment');$c=$r->newInstanceWithoutConstructor();foreach(array('current_branch_id'=>1,'current_user_id'=>5)as$key=>$value){$p=$r->getProperty($key);$p->setAccessible(true);$p->setValue($c,$value);}
 $c->db=$connection;$c->investor_accounts=$accounts;$c->investor_certificates=$store;$c->output=new AccountTestOutput();$c->load=new AccountTestLoader();
 $c->customlib=new class($role){private $role;public function __construct($r){$this->role=$r;}public function getStaffRole(){return json_encode(array('name'=>$this->role));}};
 $c->rbac=new class($edit){private $edit;public function __construct($e){$this->edit=$e;}public function hasPrivilege($cat,$p){return $p==='can_view'||$this->edit;}};
 $c->input=new class($get,$post,$method){private $get,$post,$method;public function __construct($g,$p,$m){$this->get=$g;$this->post=$p;$this->method=$m;}public function get($k,$clean=false){return$this->get[$k]??null;}public function post($k=null,$clean=false){return$k===null?$this->post:($this->post[$k]??null);}public function method($upper){return$this->method;}public function is_ajax_request(){return !empty($this->get['_ajax']);}};
 $c->session=new class{public function userdata($k){return'valid-token';}public function set_userdata($a,$b){}public function set_flashdata($a,$b){}public function flashdata($k){return false;}};return$c;
}
expect_account_error(function()use($id){account_controller(array(),array(),'Manager',false)->change_staff_status($id,'Approved');},'error:403');
$c=account_controller();$c->investor_list();must_account($c->load->data['total']==2,'Investor directory missing accounts');
$c=account_controller(array('search'=>'documents@example.test'));$c->investor_list();must_account(count($c->load->data['investors'])===1&&$c->load->data['investors'][0]['photo_id'],'Directory search/photo failed');
expect_account_error(function()use($id2){account_controller(array(),array(),'Manager',false)->edit_investor($id2);},'error:403');
expect_account_error(function()use($id2){account_controller(array(),array('account_token'=>'wrong'),'Manager',true,'POST')->edit_investor($id2);},'error:403');
$edit_post=array_merge($edit_input,array('account_token'=>'valid-token','branch_ids'=>array('1')));
expect_account_error(function()use($id2,$edit_post){account_controller(array(),$edit_post,'Manager',true,'POST')->edit_investor($id2);},'redirect:admin/manage_investment/investor_profile/'.$id2);
must_account(count($accounts->branches($id2))===2,'Limited editor removed an outside branch membership');
$accounts->update($id2,$accounts->validate($input2)['data'],array(),5);
$edit_page=account_controller();$edit_page->edit_investor($id2);$edit_page_data=$edit_page->load->data;
$c=account_controller();$c->investor_profile($id2);$profile_data=$c->load->data;must_account(count($profile_data['documents'])===5,'Profile documents missing');
$c->investor_document($documents[0]['id']);must_account($c->output->body===$doc['file_content'],'Authenticated document delivery failed');
expect_account_error(function()use($id){account_controller(array(),array('account_token'=>'valid-token','is_active'=>'0'),'Manager',false,'POST')->investor_activation($id);},'error:403');
expect_account_error(function()use($id){account_controller(array(),array('account_token'=>'wrong','is_active'=>'0'),'Manager',true,'POST')->investor_activation($id);},'error:403');
expect_account_error(function()use($id){account_controller(array(),array('account_token'=>'valid-token','is_active'=>'0'),'Manager',true,'POST')->investor_activation($id);},'redirect:admin/manage_investment/investor_profile/'.$id);
$result=$login->checkLogin(array('email'=>$input['email'],'password'=>$input['password']));must_account($result&&!(int)$result->is_active,'Deactivated account must be rejected by Site login active gate');
require APPPATH.'controllers/admin/Investor.php';$r=new ReflectionClass('Investor');$investor=$r->newInstanceWithoutConstructor();$field=$r->getProperty('current_staff_id');$field->setAccessible(true);$field->setValue($investor,$id);$investor->db=$connection;$investor->session=new class{public $cleared=false;public function unset_userdata($k){$this->cleared=true;}};$verify=$r->getMethod('verify_investor_role');$verify->setAccessible(true);
expect_account_error(function()use($verify,$investor){$verify->invoke($investor);},'redirect:site/login');must_account($investor->session->cleared,'Deactivation must invalidate an existing investor session');
expect_account_error(function()use($id){account_controller(array(),array('account_token'=>'valid-token','is_active'=>'1'),'Manager',true,'POST')->investor_activation($id);},'redirect:admin/manage_investment/investor_profile/'.$id);
$c=account_controller(array('branch_id'=>2),array(),'CEO',false);$c->investor_list();must_account($c->load->data['total']==1&&$c->load->data['investors'][0]['id']==$id2,'Branch filter must include secondary memberships');
$connection->where('id',$id2)->update('staff',array('hospital_branch_id'=>2));
$c=account_controller();$c->investor_profile($id2);must_account($c->load->data['investor']['id']==$id2,'Secondary branch membership must permit access');
$connection->where('staff_id',$id2)->where('hospital_branch_id',1)->delete('investor_branches');
expect_account_error(function()use($id2){account_controller()->investor_profile($id2);},'404');expect_account_error(function()use($documents){account_controller()->investor_document($documents[0]['id']);},'404');
$c=account_controller(array(),array(),'CEO',false);$c->investor_profile($id2);must_account($c->load->data['investor']['id']==$id2,'Leadership cross-branch access failed');
// Existing blobs can be migrated without changing the bytes or document IDs.
$legacy_bytes=$doc['file_content'];
$connection->insert('investor_profile_documents',array('staff_id'=>$id2,'document_type'=>'tin','original_name'=>'legacy-tax.pdf','mime_type'=>'application/pdf','file_size'=>strlen($legacy_bytes),'file_content'=>$legacy_bytes,'uploaded_by'=>5,'created_at'=>'2026-10-16 12:00:00'));
$legacy_id=$connection->insert_id();$migrated=$accounts->migrate_legacy_document($legacy_id);
must_account(is_file($test_upload_root.'/'.$migrated)&&$accounts->document($id2,$legacy_id)['file_content']===$legacy_bytes,'Legacy file migration lost data');
must_account($accounts->migrate_legacy_document($legacy_id)===false,'File migration must be idempotent');
$connection->where('id',$legacy_id)->update('investor_profile_documents',array('file_path'=>'../outside-file.pdf'));must_account(!$accounts->document($id2,$legacy_id),'Unsafe file path accepted');
$connection->where('id',$legacy_id)->update('investor_profile_documents',array('file_path'=>$migrated));
expect_account_error(function(){account_controller(array(),array('account_token'=>'wrong'),'Manager',true,'POST')->add_investor();},'error:403');
$invalid_branch=array_merge($input,array('account_token'=>'valid-token','hospital_branch_id'=>'2','email'=>'unavailable@example.test'));
$c=account_controller(array(),$invalid_branch,'Manager',true,'POST');$c->add_investor();must_account($c->load->data['error']==='Select an available branch.','Creation branch restriction failed');
// Directory pagination and status filters use only a page of account metadata.
for($n=0;$n<40;$n++){$copy=$row;unset($copy['id']);$copy['email']='directory'.$n.'@example.test';$copy['name']='Directory';$copy['surname']=str_pad((string)$n,3,'0',STR_PAD_LEFT);$copy['is_active']=$n%2;$connection->insert('staff',$copy);$newid=$connection->insert_id();$connection->insert('staff_roles',array('staff_id'=>$newid,'role_id'=>27));}
$c=account_controller(array('search'=>'Directory'));$c->investor_list();$directory_first=$c->load->data;must_account($directory_first['total']==40&&$directory_first['per_page']===25&&count($directory_first['investors'])===25,'Directory must show 25 records per page');
$c=account_controller(array('search'=>'Directory','page'=>2));$c->investor_list();must_account(count($c->load->data['investors'])===15,'Directory second page incorrect');
foreach(array('0','1')as$active){$c=account_controller(array('search'=>'Directory','active'=>$active));$c->investor_list();must_account($c->load->data['total']==20,'Active/inactive filtering failed');}
// Profile deletion is POST/token/permission/branch protected and preserves ledgers.
$connection->insert('entry_investment',array('staff_id'=>$id,'investment_amount'=>'500.00','status'=>'Approved','hospital_branch_id'=>1));
$connection->insert('investor_certificates',array('staff_id'=>$id,'version'=>1,'reference'=>'DELETE-HISTORY-TEST','investor_name'=>'Example Investor','total_amount'=>'500.00','fingerprint'=>str_repeat('a',64),'generated_at'=>'2026-10-16 12:00:00','pdf_content'=>'%PDF-preserved'));
expect_account_error(function()use($id){account_controller(array(),array('account_token'=>'valid-token'),'Manager',false,'POST')->investor_delete($id);},'error:403');
expect_account_error(function()use($id){account_controller(array(),array('account_token'=>'wrong'),'Manager',true,'POST')->investor_delete($id);},'error:403');
expect_account_error(function()use($id2){account_controller(array(),array('account_token'=>'valid-token'),'Manager',true,'POST')->investor_delete($id2);},'404');
expect_account_error(function()use($id){account_controller(array(),array('account_token'=>'valid-token'),'Manager',true,'POST')->investor_delete($id);},'redirect:admin/manage_investment/investor_list');
$deleted=$connection->where('id',$id)->get('staff')->row_array();must_account($deleted['investor_deleted_at']!==null&&!(int)$deleted['is_active'],'Deleted profile remains active');
$c=account_controller(array('search'=>'optional@example.test'));$c->investor_list();must_account($c->load->data['total']==0,'Deleted profile remains in directory');
expect_account_error(function()use($id){account_controller()->investor_profile($id);},'404');
expect_account_error(function()use($id){account_controller(array(),array('account_token'=>'valid-token','is_active'=>'1'),'Manager',true,'POST')->investor_activation($id);},'404');
must_account($connection->where('staff_id',$id)->count_all_results('entry_investment')===1&&$connection->where('staff_id',$id)->count_all_results('investor_certificates')===1,'Deleting profile destroyed financial records');
expect_account_error(function()use($id2){account_controller(array(),array('account_token'=>'valid-token'),'CEO',false,'POST')->investor_delete($id2);},'redirect:admin/manage_investment/investor_list');
expect_account_error(function()use($legacy_id){account_controller(array(),array(),'CEO',false)->investor_document($legacy_id);},'404');
must_account(is_file($test_upload_root.'/'.$migrated),'Archived profile document was destroyed');
// Short, numeric, textual and very long passwords all validate without style rules.
foreach(array('4','1234','abcde','123456','textonly','a1b2c3',str_repeat('x',1000),' <letters> 123 ')as$password){$case=$accounts->validate(array_merge($input,array('password'=>$password,'confirm_password'=>$password)));must_account(isset($case['data']),'Password length/style policy remains');$hash=password_hash($password,PASSWORD_ARGON2ID);must_account(password_verify($password,$hash),'Password bytes were truncated');}
$details=$accounts->details($id2);must_account($details['religion']==='Islam'&&$details['nominee_name']==='Nominee Example'&&$details['nominee_contact_no']==='01800000000','Nominee/religion fields not persisted');
$c=account_controller(array('search'=>'Directory','_ajax'=>1));$c->investor_list();must_account($c->load->view==='admin/investor/_directory_results'&&count($c->load->data['investors'])===25,'Live search must render only paginated results');
$c=account_controller(array('branch_id'=>2),array(),'CEO',false);$c->investor_list();must_account($c->load->data['total']==0,'Deleted branch members leaked through filter');
$render=new class{public $session;public function __construct(){$this->session=new class{public function flashdata($k){return false;}};}public function page($name,$data){extract($data);ob_start();include APPPATH.'views/admin/investor/'.$name.'.php';return ob_get_clean();}};
$add=account_controller(array(),array(),'CEO',false);$add->add_investor();$add_html=$render->page('add_investor',$add->load->data);must_account(strpos($add_html,'multiple')!==false,'Multiple document picker missing');
foreach(array('documents[nid_front][]','documents[nid_back][]','documents[tin][]','documents[bin][]','documents[birth_certificate][]','documents[passport][]','documents[bank_statement][]')as$name)must_account(strpos($add_html,$name)!==false,'Missing document category');
must_account(strpos($add_html,'<select class="form-control" id="ia-religion"')!==false&&strpos($add_html,'Mother-in-law')!==false,'Religion/relationship dropdown missing');
$edit_html=$render->page('add_investor',$edit_page_data);
must_account(strpos($edit_html,'Save changes')!==false&&strpos($edit_html,'edit_investor/'.$id2)!==false,'Edit form missing');
$list_html=$render->page('investor_directory',$directory_first);$profile_html=$render->page('account_profile',$profile_data);
foreach(array('add'=>$add_html,'list'=>$list_html,'profile'=>$profile_html)as$name=>$html)file_put_contents('/tmp/medimine-investor-account-'.$name.'.html','<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><link rel="stylesheet" href="'.base_url('backend/bootstrap/css/bootstrap.min.css').'"><link rel="stylesheet" href="'.base_url('backend/dist/css/AdminLTE.min.css').'"><style>.content-wrapper{margin-left:0!important}.content{padding:25px}</style></head><body>'.$html.'</body></html>');
$directory_ids=$connection->select('id')->where('name','Directory')->order_by('id','ASC')->get('staff')->result_array();
foreach(array(0,5)as$index)$connection->insert('investor_branches',array('staff_id'=>$directory_ids[$index]['id'],'hospital_branch_id'=>2));
$preview=account_controller(array('search'=>'Directory'),array(),'CEO',false);$preview->investor_list();$preview_data=$preview->load->data;
$preview_html=$render->page('investor_directory',$preview_data);
file_put_contents('/tmp/medimine-investor-account-list.html','<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><link rel="stylesheet" href="'.base_url('backend/bootstrap/css/bootstrap.min.css').'"><link rel="stylesheet" href="'.base_url('backend/dist/css/AdminLTE.min.css').'"><style>.content-wrapper{margin-left:0!important}.content{padding:25px}</style></head><body>'.$preview_html.'</body></html>');
foreach(array('all'=>array('search'=>'Directory'),'one'=>array('search'=>'Directory 005'),'inactive'=>array('search'=>'Directory','active'=>'0'),'branch'=>array('search'=>'Directory','branch_id'=>'2'),'page2'=>array('search'=>'Directory','page'=>2),'none'=>array('search'=>'no-matching-investor'))as$key=>$query){$query['_ajax']=1;$preview=account_controller($query,array(),'CEO',false);$preview->investor_list();file_put_contents('/tmp/investor-live-'.$key.'.html',$render->page('_directory_results',$preview->load->data));}
$dashboard_data=array('branches'=>array(array('id'=>1,'branch_name'=>'Example Branch')),'pending_account'=>3,'approved_account'=>40,'denied_account'=>1,'total_investors'=>44,'pending_investment'=>(object)array('total_amount'=>50000,'total_count'=>2),'successful_investment'=>(object)array('total_amount'=>350000,'total_count'=>4),'denied_investment'=>(object)array('total_amount'=>1000,'total_count'=>1));
$dashboard_html=$render->page('dashboard',$dashboard_data);
file_put_contents('/tmp/medimine-investor-account-dashboard.html','<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><link rel="stylesheet" href="'.base_url('backend/bootstrap/css/bootstrap.min.css').'"><link rel="stylesheet" href="'.base_url('backend/dist/css/AdminLTE.min.css').'"><style>.content-wrapper{margin-left:0!important}</style><script src="'.base_url('backend/bootstrap/js/jquery-3.6.0.min.js').'"></script></head><body>'.$dashboard_html.'</body></html>');
echo "Investor account checks passed: disk-backed optional uploads, legacy migration, profile photos, real login, activation, protected deletion, short/long passwords, nominee uploads, multi-branch access and live-search partials. Temporary tables only.\n";
