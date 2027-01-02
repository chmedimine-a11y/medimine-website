<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Hao_portal extends CI_Controller {
 private $engine;private $haoLang;private $storage='/var/lib/medimine-hao';
 public function __construct(){
  parent::__construct();$this->config->set_item('cookie_httponly',true);$this->config->set_item('cookie_secure',true);$this->load->library('session');$this->load->helper('url');$this->load->database();
  require_once APPPATH.'libraries/HaoEngine.php';$pdo=new PDO('mysql:host='.$this->db->hostname.';dbname='.$this->db->database.';charset=utf8mb4',$this->db->username,$this->db->password,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);$this->engine=new HaoEngine($pdo,$this->storage);
  if(!$this->engine->ready())show_error('The HAO portal is being prepared. Please contact Medimine.',503);
  $v=$this->input->get('lang');$this->haoLang=in_array($v,['bn','en'],true)?$v:($this->session->userdata('hao_lang')?:'bn');$this->session->set_userdata('hao_lang',$this->haoLang);
  if(!$this->session->userdata('hao_csrf'))$this->session->set_userdata('hao_csrf',bin2hex(random_bytes(32)));
  $this->output->set_header('Cache-Control: no-store, private')->set_header('X-Content-Type-Options: nosniff')->set_header('Referrer-Policy: same-origin')->set_header('X-Frame-Options: DENY')->set_header("Content-Security-Policy: default-src 'self'; img-src 'self' data:; style-src 'self'; script-src 'self'; font-src 'self'; form-action 'self'; frame-ancestors 'none'; base-uri 'self'");
  if($this->input->method(true)==='POST'&&!hash_equals((string)$this->session->userdata('hao_csrf'),(string)$this->input->post('hao_csrf')))show_error('This form expired. Reload and try again.',403);
 }
 private function postOnly(){if($this->input->method(true)!=='POST')show_error('Method not allowed',405);}
 private function memberId(){return (int)$this->session->userdata('hao_member_id');}
 private function memberRequired($profile=true){if(!$this->memberId()||!$this->engine->member($this->memberId())){$this->go('login');exit;}if($profile&&$this->engine->member($this->memberId())['phone']===''){$this->go('profile');exit;}return $this->memberId();}
 private function staffId(){$s=$this->session->userdata('hospitaladmin');return is_array($s)?(int)($s['staff_id']??$s['id']??0):0;}
 private function adminRequired($signer=false){$id=$this->staffId();if(!$id){redirect('staff-login');exit;}if(!$this->engine->isAdmin($id)&&!($signer&&$this->engine->isSigner($id)))show_error('Not authorised',403);return $id;}
 private function go($path='dashboard'){if(!preg_match('/^[A-Za-z0-9_\/-]*$/D',$path))show_error('Invalid destination',400);redirect('hao-portal/'.$path.'?lang='.$this->haoLang);}
 private function fail($e){if($e instanceof PDOException){log_message('error','HAO storage operation failed; administrative investigation required.');return 'Unable to complete this request. Contact Medimine with your application reference.';}return $e->getMessage();}
 private function view($screen,$data=[]){$data+=['screen'=>$screen,'lang'=>$this->haoLang,'csrf'=>$this->session->userdata('hao_csrf'),'member'=>$this->memberId()?$this->engine->member($this->memberId()):null,'error'=>'','success'=>$this->session->flashdata('hao_success')?:'','category'=>'company-advisor'];$settings=$this->engine->settings();$data['google_enabled']=!empty($settings['google_enabled'])&&!empty($settings['google_client_id']);$data['google_client_id']=$settings['google_client_id'];$data['google_nonce']='';$data['google_linked']=$this->memberId()?$this->engine->googleLinked($this->memberId()):false;
  if($data['google_enabled']&&in_array($screen,['register','login','dashboard'],true)){$context=['nonce'=>bin2hex(random_bytes(32)),'issued'=>time(),'intent'=>$screen==='dashboard'?'link':($screen==='register'?'signup':'signin'),'category'=>$data['category'],'member_id'=>$this->memberId()];
  $contexts=(array)$this->session->userdata('hao_google_contexts');
  $contexts=array_filter($contexts,static function($entry){return time()-($entry['issued']??0)<=600;});
  $contexts[$context['nonce']]=$context;
  $this->session->set_userdata('hao_google_contexts',array_slice($contexts,-8,null,true));
  $data['google_nonce']=$context['nonce'];$this->output->set_header("Content-Security-Policy: default-src 'self'; img-src 'self' data: https://*.googleusercontent.com; style-src 'self' https://accounts.google.com/gsi/style; script-src 'self' https://accounts.google.com/gsi/client; connect-src 'self' https://accounts.google.com/gsi/; frame-src https://accounts.google.com/gsi/; font-src 'self'; form-action 'self'; frame-ancestors 'none'; base-uri 'self'")->set_header('Cross-Origin-Opener-Policy: same-origin-allow-popups');
  /* Google only draws its real button when it can see which site asks (domain only, never the page address). */
  if(in_array($screen,['login','register'],true))$this->output->set_header('Referrer-Policy: strict-origin-when-cross-origin');}
  $this->load->view('hao_portal',$data);}
 private function category($c){
  if(in_array($c,['company-shareholder','branch-shareholder'],true)){
   redirect('/solutions/health-asset-ownership-hao?lang='.$this->haoLang);exit;
  }
  if(!in_array($c,HaoEngine::ACTIVE_CATEGORIES,true))show_404();
  return $c;
 }
 public function index(){if($this->memberId()){$this->go();return;}$this->view('start');}
 public function start($category='company-advisor'){$this->view('start',['category'=>$this->category($category)]);}
 public function register(){
  $category=$this->category((string)($this->input->post('category')?:$this->input->get('category')?:'company-advisor'));
  if($this->input->method(true)==='POST')try{
   if(!$this->input->post('consent'))throw new RuntimeException('Confirm that this is an application for review and that Medimine may contact you.');
   $id=$this->engine->register((string)$this->input->post('name'),(string)$this->input->post('email'),(string)$this->input->post('phone'),(string)$this->input->post('password'),$this->input->ip_address());
   $this->session->sess_regenerate(true);$this->session->set_userdata('hao_member_id',$id);$this->session->set_userdata('hao_csrf',bin2hex(random_bytes(32)));$this->go('apply/'.$category);return;
  }catch(Throwable $e){$this->view('register',['category'=>$category,'error'=>$this->fail($e)]);return;}
  $this->view('register',['category'=>$category]);
 }
 public function login(){
  if($this->input->method(true)==='POST')try{$id=$this->engine->login((string)$this->input->post('email'),(string)$this->input->post('password'),$this->input->ip_address());$this->session->sess_regenerate(true);$this->session->set_userdata('hao_member_id',$id);$this->session->set_userdata('hao_csrf',bin2hex(random_bytes(32)));$this->go();return;}catch(Throwable $e){$this->view('login',['error'=>$this->fail($e)]);return;}
  $this->view('login');
 }
 /**
  * Opens the HAO account of someone who is signed in to MHS (mhs.medimine.com.bd).
  * The browser only carries a random state and a code that works once. This server asks MHS over HTTPS whose code it is.
  */
 private function mhsUrl(){return defined('MEDIMINE_MHS_URL')?MEDIMINE_MHS_URL:'https://mhs.medimine.com.bd';}
 private function askMhs($path,$body){
  $c=curl_init($this->mhsUrl().'/wp-json/mhs/v1/'.$path);
  curl_setopt_array($c,[CURLOPT_POST=>true,CURLOPT_POSTFIELDS=>json_encode($body),CURLOPT_HTTPHEADER=>['Content-Type: application/json'],CURLOPT_RETURNTRANSFER=>true,CURLOPT_FOLLOWLOCATION=>false,CURLOPT_CONNECTTIMEOUT=>5,CURLOPT_TIMEOUT=>10]);
  $raw=curl_exec($c);$status=(int)curl_getinfo($c,CURLINFO_HTTP_CODE);curl_close($c);$data=is_string($raw)?json_decode($raw,true):null;
  if($status!==200||!is_array($data)){log_message('error','HAO could not confirm an MHS sign-in: HTTP '.$status);return null;}
  return $data;
 }
 private function pendingMhs(){$p=$this->session->userdata('hao_mhs_pending');return is_array($p)&&time()-(int)($p['at']??0)<=900?$p:null;}
 private function mhsFailed(){$this->session->set_flashdata('hao_success',$this->haoLang==='bn'?'এমএইচএস থেকে সাইন ইন করা যায়নি। আবার চেষ্টা করুন অথবা এখানে সাইন ইন করুন।':'We could not sign you in from MHS. Try again from MHS, or sign in here.');$this->go('login');}
 private function signInMember($id){$this->session->sess_regenerate(true);$this->session->set_userdata('hao_member_id',(int)$id);$this->session->set_userdata('hao_csrf',bin2hex(random_bytes(32)));}
 public function mhs(){
  $state=$this->input->get('state');$code=$this->input->get('code');
  if($code===null&&$state===null){
   $state=bin2hex(random_bytes(32));$this->session->set_userdata('hao_mhs_state',['value'=>$state,'at'=>time()]);
   redirect($this->mhsUrl().'/partner-connect/?state='.$state,'location',303);return;
  }
  $saved=$this->session->userdata('hao_mhs_state');$this->session->unset_userdata('hao_mhs_state');
  if(!is_string($state)||!is_string($code)||!is_array($saved)||time()-(int)$saved['at']>900||!hash_equals((string)$saved['value'],$state)){$this->mhsFailed();return;}
  $who=$this->askMhs('partner-ticket',['code'=>$code,'state'=>$state]);
  if(!$who||(int)($who['account']??0)<1){$this->mhsFailed();return;}
  $member=$this->engine->mhsMember($who['account']);
  if($member){
   $this->session->unset_userdata('hao_mhs_pending');$this->signInMember($member);$this->askMhs('partner-linked',['link_token'=>(string)$who['link_token']]);$this->go();return;
  }
  $this->session->set_userdata('hao_mhs_pending',['account'=>(int)$who['account'],'username'=>(string)$who['username'],'link_token'=>(string)$who['link_token'],'at'=>time()]);
  if($this->memberId()){$this->go('mhs-link');return;}
  $this->session->set_flashdata('hao_success',$this->haoLang==='bn'?'আপনার এইচএও হিসাব এমএইচএসের সঙ্গে যুক্ত করতে এখানে একবার সাইন ইন করুন।':'Sign in to your HAO account once to connect it with your MHS login.');$this->go('login');
 }
 /** The HAO owner confirms the connection. MHS email addresses are not verified, so they are never used to match accounts. */
 public function mhsLink(){
  $id=$this->memberRequired();$pending=$this->pendingMhs();if(!$pending){$this->go();return;}
  if($this->input->method(true)!=='POST'){$this->view('mhs-link',['mhs_username'=>$pending['username']]);return;}
  $this->session->unset_userdata('hao_mhs_pending');
  if($this->input->post('choice')==='connect')try{
   $this->engine->linkMhs($pending['account'],$id);$this->askMhs('partner-linked',['link_token'=>$pending['link_token']]);
   $this->session->set_flashdata('hao_success',$this->haoLang==='bn'?'যুক্ত হয়েছে। এখন থেকে আপনার এমএইচএস লগইন দিয়েই এই হিসাব খুলবে।':'Connected. From now on your MHS login opens this account too.');
  }catch(Throwable $e){$this->session->set_flashdata('hao_success',$this->fail($e));}
  $this->go();
 }
 public function logout(){$this->postOnly();$this->session->unset_userdata('hao_mhs_pending');$this->session->unset_userdata('hao_member_id');$this->session->set_userdata('hao_csrf',bin2hex(random_bytes(32)));$this->go('login');}
 public function dashboard(){$id=$this->memberRequired();if($this->pendingMhs()){$this->go('mhs-link');return;}$this->view('dashboard',['applications'=>$this->engine->applications($id),'investment'=>$this->engine->investmentSummary($id)]);}
 private const INVESTOR_CENTERS=[
  'Dhaka'=>['Medimine Arshinagar','Medimine Basila','Medimine Atibazar','Medimine TellTale','Medimine TellTale 24x7'],
  'Rajshahi'=>['Medimine Court','Medimine TellTale','Medimine TellTale 24x7'],
  'Khulna'=>['Medimine Center','Medimine TellTale'],
 ];
 private function investorLocation($region,$center){
  if(!is_string($region)||!is_string($center)||!in_array($center,self::INVESTOR_CENTERS[$region]??[],true)){
   throw new RuntimeException($this->haoLang==='bn'?'অঞ্চল ও সেই অঞ্চলের একটি সেন্টার বেছে নিন।':'Choose a region and a center within that region.');
  }
  return $region.' — '.$center;
 }
 public function apply($category='company-advisor'){
  $id=$this->memberRequired();
  $category=$this->category($category);
  $data=['category'=>$category];
  if(in_array($category,['health-point-investor','branch-advisor','health-point-authority-ship','one-person-center'],true)){
   $region=$this->input->post('region');
   $center=$this->input->post('center');
   $data['investor_centers']=self::INVESTOR_CENTERS;
   $data['selected_region']=is_string($region)?$region:'';
   $data['selected_center']=is_string($center)?$center:'';
  }
  if($this->input->method(true)==='POST'){
   try{
    if(!$this->input->post('consent'))throw new RuntimeException('Confirm your application for review.');
    $branch=in_array($category,['health-point-investor','branch-advisor','health-point-authority-ship','one-person-center'],true)?$this->investorLocation($region,$center):(string)$this->input->post('branch');
    $ref=$this->engine->apply($id,$category,$branch);
    $this->go('detail/'.$ref);return;
   }catch(Throwable $error){$data['error']=$this->fail($error);}
  }
  $this->view('apply',$data);
 }
 public function detail($ref=''){$id=$this->memberRequired();try{$a=$this->engine->application($ref,$id);$this->view('detail',['app'=>$a,'terms_files'=>$this->engine->termsFiles($a['id']),'payments'=>$this->engine->payments($a['id']),'events'=>$this->engine->events($a['id']),'settings'=>$this->engine->settings()]);}catch(Throwable $e){show_404();}}
 public function accept($ref=''){
  $this->postOnly();$id=$this->memberRequired();try{if(!$this->input->post('accepted'))throw new RuntimeException('Read and explicitly accept the current written terms.');$this->engine->accept($ref,$id,(int)$this->input->post('version'));$this->session->set_flashdata('hao_success','Acceptance recorded. Use only the official instructions for this application.');}catch(Throwable $e){$this->session->set_flashdata('hao_success',$this->fail($e));}$this->go('detail/'.$ref);
 }
 private function storeProof(){
  $raw=$_FILES['proof']??null;if(!$raw)throw new RuntimeException('Upload at least one payment document.');
  $files=[];if(is_array($raw['name'])){foreach($raw['name'] as $i=>$unused)$files[]=['tmp_name'=>$raw['tmp_name'][$i],'error'=>$raw['error'][$i],'size'=>$raw['size'][$i]];}else{$files[]=$raw;}
  if(count($files)<1||count($files)>5)throw new RuntimeException('Upload 1 to 5 documents, up to 2 MB each and 6 MB total.');
  $saved=[];$total=0;try{foreach($files as $f){
   $total+=(int)$f['size'];if($f['error']!==UPLOAD_ERR_OK||$f['size']<1||$f['size']>2*1024*1024||$total>6*1024*1024||!is_uploaded_file($f['tmp_name']))throw new RuntimeException('Use JPG, PNG or PDF documents, up to 2 MB each and 6 MB total.');
   $mime=(new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);$ext=['image/jpeg'=>'jpg','image/png'=>'png','application/pdf'=>'pdf'][$mime]??null;
   if(!$ext)throw new RuntimeException('Only JPG, PNG and PDF payment documents are accepted.');
   if($ext!=='pdf'){$size=@getimagesize($f['tmp_name']);if(!$size||($size['mime']??'')!==$mime||$size[0]*$size[1]>40000000)throw new RuntimeException('Invalid payment image.');}
   elseif(file_get_contents($f['tmp_name'],false,null,0,5)!=='%PDF-')throw new RuntimeException('Invalid PDF document.');
   $name=bin2hex(random_bytes(24)).'.'.$ext;$dest=$this->storage.'/proofs/'.$name;if(!move_uploaded_file($f['tmp_name'],$dest))throw new RuntimeException('Unable to store payment document.');chmod($dest,0600);$saved[]=$name;
  }
  if(count($saved)===1)return $saved[0];$name=bin2hex(random_bytes(24)).'.json';if(file_put_contents($this->storage.'/proofs/'.$name,json_encode($saved),LOCK_EX)===false)throw new RuntimeException('Unable to store payment documents.');chmod($this->storage.'/proofs/'.$name,0600);return $name;
  }catch(Throwable $e){foreach($saved as $name)@unlink($this->storage.'/proofs/'.$name);throw $e;}
 }
 /** Largest size for each terms PDF, with all of them sent together: 10 MB, or less if PHP's own upload limits are lower. */
 private function termsPdfLimit(){
  $bytes=static function($v){$v=trim((string)$v);$n=(int)$v;$unit=strtolower(substr($v,-1));return $n*(['k'=>1024,'m'=>1048576,'g'=>1073741824][$unit]??1);};
  $limits=[10*1048576];$file=$bytes(ini_get('upload_max_filesize'));if($file>0)$limits[]=$file;$post=$bytes(ini_get('post_max_size'));if($post>0)$limits[]=max(1048576,intdiv($post-1048576,count(HaoEngine::TERMS_PDF_SLOTS)));
  return min($limits);
 }
 private function uploadedTermsPdfs(){$pdfs=[];foreach(HaoEngine::TERMS_PDF_SLOTS as $slot)if($pdf=$this->uploadedTermsPdf('terms_pdf_'.$slot))$pdfs[$slot]=$pdf;return $pdfs;}
 private function removedTermsPdfs(){return array_values(array_filter(HaoEngine::TERMS_PDF_SLOTS,function($slot){return (bool)$this->input->post('remove_terms_pdf_'.$slot);}));}
 private function uploadedTermsPdf($field){
  $f=$_FILES[$field]??null;if(!$f||is_array($f['error'])||$f['error']===UPLOAD_ERR_NO_FILE)return null;
  $limit=$this->termsPdfLimit();
  if(in_array($f['error'],[UPLOAD_ERR_INI_SIZE,UPLOAD_ERR_FORM_SIZE],true)||$f['size']>$limit)throw new RuntimeException('The terms PDF is too large. The limit is '.floor($limit/1048576).' MB. Nothing was saved or sent.');
  if($f['error']!==UPLOAD_ERR_OK||$f['size']<1||!is_uploaded_file($f['tmp_name']))throw new RuntimeException('The terms PDF did not upload. Please try again. Nothing was saved or sent.');
  $content=file_get_contents($f['tmp_name']);
  if((new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name'])!=='application/pdf'||substr($content,0,5)!=='%PDF-')throw new RuntimeException('Attach the terms as a PDF file. Nothing was saved or sent.');
  $name=trim(preg_replace('/[\x00-\x1F\x7F]/','',mb_scrub(basename((string)$f['name']),'UTF-8')));
  return ['name'=>$name!==''?$name:'terms.pdf','content'=>$content];
 }
 public function terms($ref='',$slot='1'){
  $staff=$this->staffId();$admin=$staff&&$this->engine->isAdmin($staff);$id=$admin?null:$this->memberRequired();
  try{$content=$this->engine->termsFileContent($ref,$id,(int)$slot);}catch(Throwable $e){show_404();return;}
  $this->output->set_content_type('application/pdf')->set_header('Content-Disposition: attachment; filename="medimine-hao-terms-'.preg_replace('/[^A-Za-z0-9-]/','',$ref).'-'.(int)$slot.'.pdf"')->set_output($content);
 }
 private function removeFailedProof($name){
  if(!preg_match('/^[a-f0-9]{48}\.(jpg|png|pdf|json)$/D',$name))return;$path=$this->storage.'/proofs/'.$name;
  if(substr($name,-5)==='.json'&&is_file($path)){foreach((array)json_decode(file_get_contents($path),true) as $f)if(is_string($f)&&preg_match('/^[a-f0-9]{48}\.(jpg|png|pdf)$/D',$f))@unlink($this->storage.'/proofs/'.$f);}
  if(is_file($path))@unlink($path);
 }
 public function payment($ref=''){
  $this->postOnly();$id=$this->memberRequired();$proof=null;
  try{$a=$this->engine->application($ref,$id);if($a['status']!=='accepted')throw new RuntimeException('This application is not ready for payment evidence.');$proof=$this->storeProof();$this->engine->submitPayment($ref,$id,(in_array($this->input->post('payment_method'),['Cheque','Bank transfer'],true)?$this->input->post('payment_method').': ':'').(string)$this->input->post('bank_reference'),(string)$this->input->post('transfer_date'),$proof);$this->session->set_flashdata('hao_success','Proof received. A receipt is available only after bank-statement verification.');}catch(Throwable $e){if($proof)$this->removeFailedProof($proof);$this->session->set_flashdata('hao_success',$this->fail($e));}$this->go('detail/'.$ref);
 }
 public function admin($ref=''){
  $id=$this->adminRequired(true);$admin=$this->engine->isAdmin($id);try{
   if(!$ref){$apps=$this->engine->applications();if(!$admin)$apps=array_values(array_filter($apps,function($a)use($id){$s=json_decode($a['document_snapshot']?:'{}',true);return $a['status']==='awaiting_signatures'&&in_array($id,[(int)($s['chairman_id']??0),(int)($s['md_id']??0)],true);}));$this->view('admin',['applications'=>$apps,'is_admin'=>$admin,'staff_id'=>$id]);return;}
   $a=$this->engine->application($ref);if(!$admin){$s=json_decode($a['document_snapshot']?:'{}',true);if(!in_array($id,[(int)($s['chairman_id']??0),(int)($s['md_id']??0)],true))show_404();}
   $this->view('admin-detail',['app'=>$a,'terms_files'=>$admin?$this->engine->termsFiles($a['id']):[],'terms_pdf_limit'=>$this->termsPdfLimit(),'applicant'=>$admin?$this->engine->member($a['member_id']):null,'payments'=>$admin?$this->engine->payments($a['id']):[],'events'=>$admin?$this->engine->events($a['id']):[],'is_admin'=>$admin,'staff_id'=>$id,'settings'=>$this->engine->settings()]);
  }catch(Throwable $e){show_404();}
 }
 public function settings(){
  $id=$this->adminRequired();$error='';if($this->input->method(true)==='POST')try{$this->engine->saveSettings((array)$this->input->post(null,false),$id);$this->session->set_flashdata('hao_success','Settings saved.');$this->go('settings');return;}catch(Throwable $e){$error=$this->fail($e);}$this->view('settings',['settings'=>$this->engine->settings(),'staff_list'=>$this->engine->staffList(),'is_admin'=>true,'error'=>$error]);
 }
 public function decision($ref=''){
  $this->postOnly();$id=$this->adminRequired();try{$action=(string)$this->input->post('action');
   if($action==='approve-issue')$this->engine->approveAndIssue($ref,$id,(string)$this->input->post('instrument_ref'),(string)$this->input->post('note'),(bool)$this->input->post('confirmed'));
  elseif($action==='approve-issue')$this->engine->approveAndIssue($ref,$id,(string)$this->input->post('instrument_ref'),(string)$this->input->post('note'),(bool)$this->input->post('confirmed'));
  elseif($action==='quote'){$amount=trim((string)$this->input->post('amount'));if($amount!==''&&!preg_match('/^[0-9]{1,9}(\.[0-9]{1,2})?$/D',$amount))throw new RuntimeException('Enter an exact BDT amount with at most two decimal places.');$parts=explode('.',$amount);$cents=(int)$parts[0]*100+(int)str_pad($parts[1]??'',2,'0');$offered=$this->engine->quote($ref,$id,$cents,(string)$this->input->post('terms'),(string)$this->input->post('terms_version'),(string)$this->input->post('note'),(bool)$this->input->post('confirmed'),$this->uploadedTermsPdfs(),$this->removedTermsPdfs());}
   elseif($action==='verify'||$action==='document')throw new RuntimeException('Use the combined application and payment approval.');
  elseif($action==='reject-payment')$this->engine->reviewPayment($ref,$id,$action==='verify',(string)$this->input->post('note'),(bool)$this->input->post('confirmed'));
   elseif($action==='document')$this->engine->prepareDocument($ref,$id,(string)$this->input->post('instrument_ref'),(bool)$this->input->post('confirmed'));
   elseif($action==='revoke')$this->engine->revoke($ref,$id,(string)$this->input->post('note'));
   elseif(in_array($action,['changes_requested','rejected'],true))$this->engine->reviewApplication($ref,$id,$action,(string)$this->input->post('note'));
   else throw new RuntimeException('Unknown action.');$this->session->set_flashdata('hao_success',isset($offered)&&!$offered?'Terms draft saved. No offer was sent.':'Review recorded.');
  }catch(Throwable $e){$this->session->set_flashdata('hao_success',$this->fail($e));}$this->go('admin/'.$ref);
 }
 public function sign($ref=''){
  $this->postOnly();$id=$this->adminRequired(true);try{if(!$this->input->post('confirmed'))throw new RuntimeException('Explicit signatory approval is required.');throw new RuntimeException('Separate signatory approvals have been replaced by combined administrator approval.');$this->session->set_flashdata('hao_success','Signatory approval recorded.');}catch(Throwable $e){$this->session->set_flashdata('hao_success',$this->fail($e));}$this->go('admin/'.$ref);
 }
 public function proof($payment=''){
  $id=$this->memberId();$staff=$this->staffId();$admin=$staff&&$this->engine->isAdmin($staff);if(!$admin)$id=$this->memberRequired();try{$path=$this->engine->proof($payment,$admin?null:$id,(int)$this->input->get('file'));if(!is_file($path))show_404();$mime=(new finfo(FILEINFO_MIME_TYPE))->file($path);if(!in_array($mime,['image/jpeg','image/png','application/pdf'],true))show_404();$this->output->set_content_type($mime)->set_header('Content-Disposition: attachment; filename="bank-transfer-proof.'.($mime==='application/pdf'?'pdf':($mime==='image/png'?'png':'jpg')).'"')->set_output(file_get_contents($path));}catch(Throwable $e){show_404();}
 }
 public function verify($token=''){$this->view('verify',['verification'=>$this->engine->verifyCertificate($token)]);}
 public function receipt($ref=''){$id=$this->memberRequired();try{$this->pdf('receipt',$this->engine->receipt($ref,$id));}catch(Throwable $e){log_message('error','HAO receipt rendering or authorisation failed.');show_error('A receipt is not available for this application.',404);}}
 public function certificate($ref=''){$id=$this->memberRequired();try{$this->pdf('certificate',['app'=>$this->engine->certificate($ref,$id)]);}catch(Throwable $e){log_message('error','HAO certificate rendering or authorisation failed.');show_error('This certificate is unavailable or revoked.',404);}}
 private function pdf($type,$data){
  require_once APPPATH.'third_party/omnipay/vendor/autoload.php';$fontDir=APPPATH.'third_party/omnipay/vendor/mpdf/mpdf/ttfonts';$fontVars=(new \Mpdf\Config\FontVariables())->getDefaults();$config=['mode'=>'utf-8','format'=>$type==='certificate'?'A4-L':'A4','tempDir'=>$this->storage.'/pdf-temp','default_font'=>'dejavusans','margin_left'=>12,'margin_right'=>12,'margin_top'=>10,'margin_bottom'=>10];
  if(is_file($fontDir.'/FreeSerif.ttf')){$config['fontDir']=array_merge((new \Mpdf\Config\ConfigVariables())->getDefaults()['fontDir'],[$fontDir]);$config['fontdata']=$fontVars['fontdata']+['notobengali'=>['R'=>'FreeSerif.ttf','useOTL'=>0xFF]];}
  $pdf=new \Mpdf\Mpdf($config);$data['type']=$type;if($type==='certificate')$data['verify_url']=site_url('hao-portal/verify/'.$data['app']['verification_token']);$html=$this->load->view('hao_document',$data,true);$pdf->SetTitle('Medimine HAO '.ucfirst($type));$pdf->SetAuthor('Medimine');$pdf->WriteHTML($html);$this->output->set_content_type('application/pdf')->set_header('Content-Disposition: attachment; filename="medimine-hao-'.$type.'.pdf"')->set_output($pdf->Output('','S'));
 }

 public function google(){
  $this->postOnly();$settings=$this->engine->settings();if(empty($settings['google_enabled'])||empty($settings['google_client_id']))show_error('Google sign-in is awaiting administrator configuration.',503);
  $nonce=(string)$this->input->post('google_nonce');
  $contexts=(array)$this->session->userdata('hao_google_contexts');
  $context=preg_match('/^[a-f0-9]{64}$/D',$nonce)?($contexts[$nonce]??null):null;
  if(is_array($context)){
   unset($contexts[$nonce]);
   $this->session->set_userdata('hao_google_contexts',$contexts);
  }
  $intent=is_array($context)?($context['intent']??'signin'):'signin';$category=is_array($context)&&in_array($context['category']??'',HaoEngine::ACTIVE_CATEGORIES,true)?$context['category']:'company-advisor';
  try{
   $this->engine->limitGoogleAttempt($this->input->ip_address());$origin=$this->input->server('HTTP_ORIGIN');$site=parse_url(site_url());if($origin!==($site['scheme'].'://'.$site['host']))throw new RuntimeException('Google sign-in must start on the Medimine website.');
   if(!is_array($context)||time()-($context['issued']??0)>600||($context['member_id']??-1)!==$this->memberId())throw new RuntimeException('Google sign-in expired. Reload and try again.');
   require_once APPPATH.'libraries/HaoGoogleIdentity.php';$claims=HaoGoogleIdentity::verify((string)$this->input->post('credential'),$settings['google_client_id'],$context['nonce']);
   $id=$this->engine->googleAuthenticate($claims,$intent,$this->memberId(),(string)$this->input->post('link_password'),$this->input->ip_address());
   $this->session->sess_regenerate(true);$this->session->set_userdata('hao_member_id',$id);$this->session->set_userdata('hao_csrf',bin2hex(random_bytes(32)));
   $this->session->unset_userdata('hao_google_contexts');
   if($this->engine->member($id)['phone']===''){$this->session->set_userdata('hao_after_google_category',$category);$this->go('profile');return;}
   if($intent==='link')$this->session->set_flashdata('hao_success',$this->haoLang==='bn'?'আপনার গুগল হিসাব যুক্ত হয়েছে।':'Your Google account is now linked.');$this->go();
  }catch(Throwable $e){$this->session->set_flashdata('hao_success',$this->fail($e));if($intent==='link'){$this->go();return;}redirect('hao-portal/'.($intent==='signup'?'register':'login').'?lang='.$this->haoLang.'&category='.$category);}
 }

 public function account(){
  $id=$this->memberRequired();
  $error='';
  if($this->input->method(true)==='POST'){
   try{
    $form=[];
    foreach(['name','phone','nid','tin','remove_nid','remove_tin','remove_photo','remove_tax_certificate'] as $field){
     $value=$this->input->post($field);
     $form[$field]=is_string($value)?$value:'';
    }
    $this->engine->saveAccountProfile($id,$form,$_FILES);
    $this->session->set_flashdata('hao_success',$this->haoLang==='bn'?'প্রোফাইল আপডেট হয়েছে।':'Your profile was updated.');
    $this->go('account');return;
   }catch(InvalidArgumentException $invalid){
    $messages=[
     'contact'=>['Enter your full name and a valid mobile number.','আপনার পুরো নাম ও সঠিক মোবাইল নম্বর দিন।'],
     'identifier'=>['Use 8 to 20 digits for NID or TIN.','জাতীয় পরিচয়পত্র বা টিআইএন নম্বরে ৮ থেকে ২০টি অঙ্ক দিন।'],
     'photo'=>['Choose a valid JPG or PNG photo up to 2 MB.','২ মেগাবাইট পর্যন্ত বৈধ JPG বা PNG ছবি বেছে নিন।'],
     'tax_certificate'=>['Choose a valid PDF, JPG or PNG tax certificate up to 2 MB.','২ মেগাবাইট পর্যন্ত বৈধ PDF, JPG বা PNG কর সনদ বেছে নিন।'],
    ];
    $error=$messages[$invalid->getMessage()][$this->haoLang==='bn'?1:0]??'';
   }catch(Throwable $failure){
    log_message('error','HAO account profile update failed.');
    $error=$this->haoLang==='bn'?'প্রোফাইল সংরক্ষণ করা যায়নি। আবার চেষ্টা করুন।':'Your profile could not be saved. Please try again.';
   }
  }
  try{
   $this->view('account',['profile'=>$this->engine->accountProfile($id),'error'=>$error]);
  }catch(Throwable $failure){
   log_message('error','HAO account profile could not be read.');
   show_error('Your profile is temporarily unavailable.',503);
  }
 }
 public function accountDocument($kind=''){
  $id=$this->memberRequired();
  if($this->input->method(true)!=='GET'){show_error('Method not allowed',405);return;}
  try{$document=$this->engine->accountProfileDocument($id,$kind);}
  catch(Throwable $failure){log_message('error','HAO account profile document could not be read.');show_error('Document temporarily unavailable.',503);return;}
  if(!$document||!in_array($document['mime'],['image/jpeg','application/pdf'],true)){show_404();return;}
  $filename=$kind==='photo'?'profile-photo.jpg':('tax-certificate.'.($document['mime']==='application/pdf'?'pdf':'jpg'));
  $this->output->set_content_type($document['mime'])
    ->set_header('Content-Disposition: '.($kind==='photo'?'inline':'attachment').'; filename="'.$filename.'"')
    ->set_header('Cross-Origin-Resource-Policy: same-origin')
    ->set_output($document['bytes']);
 }

 public function profile(){
  $id=$this->memberRequired(false);if($this->engine->member($id)['phone']!==''){$this->go();return;}$error='';
  if($this->input->method(true)==='POST')try{$this->engine->completeGoogleProfile($id,(string)$this->input->post('name'),(string)$this->input->post('phone'));$category=$this->session->userdata('hao_after_google_category');$this->session->unset_userdata('hao_after_google_category');$this->go(in_array($category,HaoEngine::ACTIVE_CATEGORIES,true)?'apply/'.$category:'dashboard');return;}catch(Throwable $e){$error=$this->fail($e);}
  $this->view('profile',['error'=>$error]);
 }
}
