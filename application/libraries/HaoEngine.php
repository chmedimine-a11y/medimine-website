<?php
/** HAO account/application service. All money and document transitions are server-authorised. */
require_once __DIR__ . '/HaoAccountProfile.php';

class HaoEngine {
    // Stable IDs preserve existing applications and issued documents.
    public const ACTIVE_CATEGORIES=['health-point-investor','branch-advisor','one-person-center','health-point-authority-ship','company-advisor'];
    public const TERMS_PDF_SLOTS=[1,2];
    public const REVIEW_ONLY_CATEGORY='__none__';
    private $db; private $dir; private $prefix;
    public function __construct(PDO $db,$dir,$prefix='hao_portal_') {
        if(!preg_match('/^[a-z0-9_]+$/D',$prefix))throw new RuntimeException('Invalid storage prefix');
        $this->db=$db;$this->dir=$dir;$this->prefix=$prefix;$db->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);$db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE,PDO::FETCH_ASSOC);
    }
    private function t($name){return '`'.$this->prefix.$name.'`';}
    private function q($sql,$args=[]){$s=$this->db->prepare($sql);$s->execute($args);return $s;}
    public function install(){
        $ddl=[
        'members'=>"id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,name VARCHAR(150) NOT NULL,email VARCHAR(190) NOT NULL UNIQUE,phone VARCHAR(35) NOT NULL,password_hash VARCHAR(255) NOT NULL,created_at DATETIME NOT NULL",
        'applications'=>"id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,ref VARCHAR(32) NOT NULL UNIQUE,member_id BIGINT UNSIGNED NOT NULL,category VARCHAR(40) NOT NULL,branch VARCHAR(150) NOT NULL DEFAULT '',status VARCHAR(35) NOT NULL DEFAULT 'submitted',version INT NOT NULL DEFAULT 1,amount_cents BIGINT NOT NULL DEFAULT 0,terms MEDIUMTEXT NULL,terms_version VARCHAR(80) NOT NULL DEFAULT '',accepted_at DATETIME NULL,bank_snapshot TEXT NULL,review_note TEXT NULL,instrument_ref VARCHAR(190) NOT NULL DEFAULT '',document_snapshot MEDIUMTEXT NULL,chairman_approved_by BIGINT NULL,chairman_approved_at DATETIME NULL,md_approved_by BIGINT NULL,md_approved_at DATETIME NULL,certificate_serial VARCHAR(60) NULL UNIQUE,certificate_issued_at DATETIME NULL,verification_token VARCHAR(64) NULL UNIQUE,revoke_reason TEXT NULL,created_at DATETIME NOT NULL,updated_at DATETIME NOT NULL,INDEX member_lookup(member_id),INDEX status_lookup(status)",
        'payments'=>"id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,application_id BIGINT UNSIGNED NOT NULL,bank_reference VARCHAR(100) NOT NULL,reference_hash CHAR(64) NOT NULL UNIQUE,transfer_date DATE NOT NULL,amount_cents BIGINT NOT NULL,proof_file VARCHAR(80) NOT NULL,status VARCHAR(24) NOT NULL DEFAULT 'submitted',review_note TEXT NULL,receipt_serial VARCHAR(60) NULL UNIQUE,verified_by BIGINT NULL,verified_at DATETIME NULL,created_at DATETIME NOT NULL,INDEX application_lookup(application_id)",
        'events'=>"id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,application_id BIGINT UNSIGNED NULL,actor_type VARCHAR(12) NOT NULL,actor_id BIGINT UNSIGNED NOT NULL,action VARCHAR(60) NOT NULL,detail TEXT NULL,created_at DATETIME NOT NULL,INDEX app_events(application_id)",
        'settings'=>"id INT PRIMARY KEY,config MEDIUMTEXT NOT NULL",
        'google_accounts'=>"sub VARCHAR(255) CHARACTER SET ascii COLLATE ascii_bin PRIMARY KEY,member_id BIGINT UNSIGNED NOT NULL UNIQUE,linked_at DATETIME NOT NULL",
        'throttle'=>"bucket CHAR(64) PRIMARY KEY,attempts INT NOT NULL,expires_at BIGINT NOT NULL"
        ];
        foreach($ddl as $table=>$columns)$this->q('CREATE TABLE IF NOT EXISTS '.$this->t($table).' ('.$columns.') ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');
        $default=['legal_name'=>'','payment_enabled'=>false,'issuance_enabled'=>false,'bank_name'=>'','account_name'=>'','account_number'=>'','bank_branch'=>'','routing'=>'','swift'=>'','routing_note'=>'','chairman_id'=>0,'md_id'=>0,'policy_reference'=>'','google_client_id'=>'','google_enabled'=>false];
        $this->q('INSERT IGNORE INTO '.$this->t('settings').' (id,config) VALUES (1,?)',[json_encode($default)]);
    }

    public function installAccountProfileSchema()
    {
        $this->q('CREATE TABLE IF NOT EXISTS ' . $this->t('account_profiles') . ' (
            member_id BIGINT UNSIGNED PRIMARY KEY,
            nid VARBINARY(128) NULL,
            tin VARBINARY(128) NULL,
            photo MEDIUMBLOB NULL,
            tax_certificate MEDIUMBLOB NULL,
            tax_mime VARCHAR(32) NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');
    }

    private function accountProfileCipher()
    {
        return new HaoAccountProfile(@file_get_contents($this->dir . '/account-profile.key'));
    }

    public function accountProfile($member)
    {
        $profile = $this->q('SELECT nid, tin, photo IS NOT NULL AS has_photo, tax_certificate IS NOT NULL AS has_tax FROM ' . $this->t('account_profiles') . ' WHERE member_id=?', [$member])->fetch();
        if (!$profile) {
            return ['nid'=>'', 'tin'=>'', 'has_photo'=>false, 'has_tax'=>false];
        }
        foreach (['nid','tin'] as $field) {
            $profile[$field] = $profile[$field] === null ? '' : substr($this->accountProfileCipher()->open($profile[$field], $member, $field), -4);
        }
        return $profile;
    }

    public function investmentSummary($member)
    {
        $account = $this->t('account_profiles');
        $applications = $this->t('applications');
        $payments = $this->t('payments');
        $hasPhoto = $this->q('SELECT photo IS NOT NULL FROM ' . $account . ' WHERE member_id=?', [$member])->fetchColumn();
        $cents = $this->q("SELECT COALESCE(SUM(p.amount_cents),0) FROM $payments p JOIN $applications a ON a.id=p.application_id
            WHERE a.member_id=? AND p.status='verified' AND p.verified_at IS NOT NULL
              AND a.category IN ('company-shareholder','branch-shareholder','health-point-investor','health-point-authority-ship')", [$member])->fetchColumn();
        return ['has_photo'=>(bool)$hasPhoto, 'invested_cents'=>(int)$cents];
    }

    public function saveAccountProfile($member, array $form, array $files)
    {
        $name = trim($form['name']);
        $phone = HaoAccountProfile::digits($form['phone']);
        if (mb_strlen($name) < 2 || mb_strlen($name) > 150 || preg_match('/\p{Cc}/u', $name) || !preg_match('/^[+0-9 ()-]{7,35}$/D', $phone) || strlen(preg_replace('/\D/', '', $phone)) < 7) {
            throw new InvalidArgumentException('contact');
        }
        $fields = [];
        $cipher = $this->accountProfileCipher();
        foreach (['nid','tin'] as $field) {
            $value = HaoAccountProfile::identifier($form[$field]);
            if ($value !== '') {
                $fields[$field] = $cipher->seal($value, $member, $field);
            } elseif (!empty($form['remove_' . $field])) {
                $fields[$field] = null;
            }
        }
        foreach (['photo','tax_certificate'] as $kind) {
            $file = HaoAccountProfile::upload($files[$kind] ?? [], $kind);
            if ($file !== null || !empty($form['remove_' . $kind])) {
                $fields[$kind] = $file === null ? null : $cipher->seal($file['bytes'], $member, $kind);
                if ($kind === 'tax_certificate') {
                    $fields['tax_mime'] = $file['mime'] ?? null;
                }
            }
        }

        $this->db->beginTransaction();
        try {
            $members = $this->t('members');
            if (!$this->q("SELECT id FROM $members WHERE id=? FOR UPDATE", [$member])->fetchColumn()) {
                throw new RuntimeException('HAO member unavailable.');
            }
            $this->q("UPDATE $members SET name=?, phone=? WHERE id=?", [$name, $phone, $member]);
            if ($fields) {
                $table = $this->t('account_profiles');
                $this->q("INSERT IGNORE INTO $table (member_id) VALUES (?)", [$member]);
                $assignments = implode(', ', array_map(static function ($key) { return $key . '=?'; }, array_keys($fields)));
                $this->q("UPDATE $table SET $assignments WHERE member_id=?", array_merge(array_values($fields), [$member]));
            }
            $this->db->commit();
        } catch (Throwable $error) {
            $this->db->rollBack();
            throw $error;
        }
    }

    public function accountProfileDocument($member, $kind)
    {
        if (!in_array($kind, ['photo','tax_certificate'], true)) {
            return null;
        }
        $row = $this->q('SELECT ' . $kind . ' AS sealed, tax_mime FROM ' . $this->t('account_profiles') . ' WHERE member_id=?', [$member])->fetch();
        if (!$row || $row['sealed'] === null) {
            return null;
        }
        return ['mime'=>$kind === 'photo' ? 'image/jpeg' : $row['tax_mime'], 'bytes'=>$this->accountProfileCipher()->open($row['sealed'], $member, $kind)];
    }

    public function ready(){try{$this->q('SELECT id FROM '.$this->t('settings').' LIMIT 1');return true;}catch(Exception $e){return false;}}
    public function settings(){return json_decode($this->q('SELECT config FROM '.$this->t('settings').' WHERE id=1')->fetchColumn(),true)+['swift'=>'','routing_note'=>'','google_client_id'=>'','google_enabled'=>false];}
    private function event($id,$kind,$actor,$action,$detail=''){$this->q('INSERT INTO '.$this->t('events').' (application_id,actor_type,actor_id,action,detail,created_at) VALUES (?,?,?,?,?,UTC_TIMESTAMP())',[$id,$kind,$actor,$action,$detail]);}
    public function saveSettings(array $s,$actor){
        if(!$this->isAdmin($actor))throw new RuntimeException('Not authorised.');
        $out=[];foreach(['legal_name','bank_name','account_name','account_number','bank_branch','routing','swift','routing_note','policy_reference','google_client_id'] as $key){$out[$key]=trim((string)($s[$key]??''));if(mb_strlen($out[$key])>250)throw new RuntimeException('A setting is too long.');}
        $out['google_enabled']=!empty($s['google_enabled']);
        if($out['google_client_id']&&!preg_match('/^[0-9]+-[A-Za-z0-9_-]+\.apps\.googleusercontent\.com$/D',$out['google_client_id']))throw new RuntimeException('Enter a valid Google Web application client ID.');
        if($out['google_enabled']&&!$out['google_client_id'])throw new RuntimeException('Configure a Google Web client ID before enabling Google sign-in.');
        $out['payment_enabled']=!empty($s['payment_enabled']);$out['issuance_enabled']=!empty($s['issuance_enabled']);
        foreach(['chairman_id','md_id'] as $k)$out[$k]=(int)($s[$k]??0);
        if($out['payment_enabled']&&(!$out['legal_name']||!$out['policy_reference']||!$out['bank_name']||!$out['account_name']||!$out['account_number']))throw new RuntimeException('Approved policy reference, legal issuer and official bank details are required before enabling payments.');
        if($out['issuance_enabled']&&(!$out['legal_name']||!$out['policy_reference']))throw new RuntimeException('Approved issuer and policy details are required.');
        foreach(['chairman_id','md_id'] as $k)if($out[$k]&&!$this->staff($out[$k]))throw new RuntimeException('Select an active staff signatory.');
        $this->q('UPDATE '.$this->t('settings').' SET config=? WHERE id=1',[json_encode($out,JSON_UNESCAPED_UNICODE)]);$this->event(null,'staff',$actor,'settings_updated');
    }
    public function staff($id){return $this->q('SELECT id,name,surname FROM staff WHERE id=? AND is_active=1',[(int)$id])->fetch()?:null;}
    public function staffList(){return $this->q('SELECT id,name,surname FROM staff WHERE is_active=1 ORDER BY name')->fetchAll();}
    public function isAdmin($id){return (bool)$this->q('SELECT s.id FROM staff s JOIN staff_roles r ON r.staff_id=s.id WHERE s.id=? AND s.is_active=1 AND r.role_id=7 LIMIT 1',[(int)$id])->fetchColumn();}
    public function isSigner($id){$s=$this->settings();return $id&&$this->staff($id)&&in_array((int)$id,[(int)$s['chairman_id'],(int)$s['md_id']],true);}
    private function takeLimit($key,$max,$seconds){
        $key=hash('sha256',$key);$now=time();$this->db->beginTransaction();
        try{$this->q('INSERT IGNORE INTO '.$this->t('throttle').' (bucket,attempts,expires_at) VALUES (?,0,?)',[$key,$now+$seconds]);$r=$this->q('SELECT * FROM '.$this->t('throttle').' WHERE bucket=? FOR UPDATE',[$key])->fetch();$attempts=$r['expires_at']<$now?1:(int)$r['attempts']+1;$expires=$r['expires_at']<$now?$now+$seconds:$r['expires_at'];$this->q('UPDATE '.$this->t('throttle').' SET attempts=?,expires_at=? WHERE bucket=?',[$attempts,$expires,$key]);$this->db->commit();if($attempts>$max)throw new RuntimeException('Too many attempts. Please try again later.');}catch(Exception $e){if($this->db->inTransaction())$this->db->rollBack();throw $e;}
    }
    public function register($name,$email,$phone,$password,$ip){
        $this->takeLimit('register:'.$ip,8,3600);$name=trim($name);$email=strtolower(trim($email));$phone=trim($phone);
        if(mb_strlen($name)<2||mb_strlen($name)>150||!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($email)>190||!preg_match('/^[+0-9 ()-]{7,35}$/D',$phone)||mb_strlen($password)<6||mb_strlen($password)>128||strlen($password)>512)throw new RuntimeException('Enter a valid name, email, phone and a password of 6–128 characters.');
        try{$this->q('INSERT INTO '.$this->t('members').' (name,email,phone,password_hash,created_at) VALUES (?,?,?,?,UTC_TIMESTAMP())',[$name,$email,$phone,password_hash($password,PASSWORD_ARGON2ID)]);}catch(PDOException $e){if($e->getCode()==='23000')throw new RuntimeException('Unable to create this account. If you already have an HAO account, sign in or contact Medimine.');throw $e;}
        return (int)$this->db->lastInsertId();
    }
    public function login($email,$password,$ip){
        $email=strtolower(trim($email));$this->takeLimit('login:'.$ip,25,900);$this->takeLimit('login-email:'.$email,8,900);
        $r=$this->q('SELECT * FROM '.$this->t('members').' WHERE email=?',[$email])->fetch();
        $dummy='$2y$10$OHLz2lnsF1Q8T3H2ftgk0eh.D8dUIYmOnAk7V7pLAKv4urYdNvyMu';
        if(!password_verify($password,$r?$r['password_hash']:$dummy)||!$r)throw new RuntimeException('Email or password is incorrect.');
        return (int)$r['id'];
    }
    public function member($id){return $this->q('SELECT id,name,email,phone,created_at FROM '.$this->t('members').' WHERE id=?',[(int)$id])->fetch()?:null;}
    public function apply($member,$category,$branch){
        if(!in_array($category,self::ACTIVE_CATEGORIES,true))throw new RuntimeException('Select a valid HAO category.');
        $branch=trim($branch);if((strpos($category,'branch-')===0||strpos($category,'health-point-')===0)&&mb_strlen($branch)<2)throw new RuntimeException('Specify the Center you wish to discuss.');if(mb_strlen($branch)>150)throw new RuntimeException('Center name is too long.');
        $this->db->beginTransaction();try{
            $profile=$this->q('SELECT id,phone FROM '.$this->t('members').' WHERE id=? FOR UPDATE',[$member])->fetch();if(!$profile||$profile['phone']==='')throw new RuntimeException('Complete your profile before applying.');
            $existing=$this->q('SELECT ref FROM '.$this->t('applications')." WHERE member_id=? AND category=? AND status NOT IN ('rejected','revoked') ORDER BY id DESC LIMIT 1",[$member,$category])->fetchColumn();
            if($existing){$this->db->commit();return $existing;}
            $ref='HAO-'.strtoupper(bin2hex(random_bytes(8)));$this->q('INSERT INTO '.$this->t('applications').' (ref,member_id,category,branch,created_at,updated_at) VALUES (?,?,?,?,UTC_TIMESTAMP(),UTC_TIMESTAMP())',[$ref,$member,$category,$branch]);$id=$this->db->lastInsertId();$this->event($id,'member',$member,'application_submitted');$this->db->commit();return $ref;
        }catch(Exception $e){if($this->db->inTransaction())$this->db->rollBack();throw $e;}
    }
    public function applications($member=null){return $member?$this->q('SELECT * FROM '.$this->t('applications').' WHERE member_id=? ORDER BY id DESC',[$member])->fetchAll():$this->q('SELECT a.*,m.name FROM '.$this->t('applications').' a JOIN '.$this->t('members').' m ON m.id=a.member_id ORDER BY a.id DESC LIMIT 250')->fetchAll();}
    public function application($ref,$member=null){$sql='SELECT * FROM '.$this->t('applications').' WHERE ref=?';$args=[$ref];if($member!==null){$sql.=' AND member_id=?';$args[]=$member;}$a=$this->q($sql,$args)->fetch();if(!$a)throw new RuntimeException('Application not found.');return $a;}
    public function payments($app){$rows=$this->q('SELECT * FROM '.$this->t('payments').' WHERE application_id=? ORDER BY id DESC',[$app])->fetchAll();foreach($rows as &$row)$row['proof_count']=count($this->proofFiles($row['proof_file']));return $rows;}
    public function events($app){return $this->q('SELECT actor_type,action,detail,created_at FROM '.$this->t('events').' WHERE application_id=? ORDER BY id DESC LIMIT 100',[$app])->fetchAll();}
    private function installTermsFiles(){
        $this->q('CREATE TABLE IF NOT EXISTS '.$this->t('terms_files').' (id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,application_id BIGINT UNSIGNED NOT NULL,slot TINYINT UNSIGNED NOT NULL DEFAULT 1,original_name VARCHAR(190) NOT NULL,size_bytes INT UNSIGNED NOT NULL,sha256 CHAR(64) NOT NULL,content MEDIUMBLOB NOT NULL,uploaded_by BIGINT UNSIGNED NOT NULL,created_at DATETIME NOT NULL,removed_at DATETIME NULL,INDEX application_lookup(application_id)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');
        // Tables made when only one PDF was allowed have no slot; their files become the first PDF.
        if(!$this->q('SHOW COLUMNS FROM '.$this->t('terms_files')." LIKE 'slot'")->fetch())$this->q('ALTER TABLE '.$this->t('terms_files').' ADD COLUMN slot TINYINT UNSIGNED NOT NULL DEFAULT 1 AFTER application_id');
    }
    /** The PDFs currently attached to an application's terms, keyed by slot, without their content. Replaced files stay on record. */
    public function termsFiles($app){
        $read=function()use($app){$files=[];foreach($this->q('SELECT id,slot,original_name,size_bytes,sha256,created_at FROM '.$this->t('terms_files').' WHERE application_id=? AND removed_at IS NULL ORDER BY slot,id',[(int)$app])->fetchAll() as $row)$files[(int)$row['slot']]=$row;return $files;};
        try{return $read();}
        catch(PDOException $e){if($e->getCode()==='42S02')return [];if($e->getCode()!=='42S22')throw $e;$this->installTermsFiles();return $read();}
    }
    /** Applicants can open the PDFs only once the terms have been sent to them. */
    public function termsFileContent($ref,$member=null,$slot=1){
        $a=$this->application($ref,$member);
        if($member!==null&&(empty($a['bank_snapshot'])||in_array($a['status'],['submitted','changes_requested'],true)))throw new RuntimeException('File not found.');
        $file=$this->termsFiles($a['id'])[$slot]??null;if(!$file)throw new RuntimeException('File not found.');
        return $this->q('SELECT content FROM '.$this->t('terms_files').' WHERE id=?',[$file['id']])->fetchColumn();
    }
    /** $pdfs maps a slot to ['name'=>original file name,'content'=>checked PDF bytes]; $removeSlots lists attached PDFs to drop. */
    public function quote($ref,$actor,$cents,$terms,$revision,$note,$contactVerified,array $pdfs=[],array $removeSlots=[]){
        if(!$this->isAdmin($actor))throw new RuntimeException('Not authorised.');
        $terms=trim($terms);$revision=trim($revision);
        if(!$contactVerified||!is_int($cents)||$cents<0||$cents>999999999999||($terms!==''&&mb_strlen($terms)<40)||mb_strlen($terms)>30000||mb_strlen($revision)>80)throw new RuntimeException('Confirm the contact and check the amount and terms provided.');
        if(array_diff(array_merge(array_keys($pdfs),$removeSlots),self::TERMS_PDF_SLOTS))throw new RuntimeException('Unknown terms PDF.');
        if($pdfs)$this->installTermsFiles(); // Creating a table ends a transaction, so do it first.
        $hasPdf=$pdfs||array_diff(array_keys($this->termsFiles($this->application($ref)['id'])),$removeSlots);
        $ready=$cents>0&&($terms!==''||$hasPdf);
        $s=$this->settings();if($ready&&!$s['payment_enabled'])throw new RuntimeException('An administrator must configure the approved policy and official bank details before offering payment.');
        $this->mutate($ref,$actor,function($a)use($actor,$cents,$terms,$revision,$note,$s,$ready,$pdfs,$removeSlots){if($a['category']===self::REVIEW_ONLY_CATEGORY)throw new RuntimeException('One Person Center currently accepts applications for review only.');if(!in_array($a['status'],['submitted','changes_requested','quoted'],true))throw new RuntimeException('This application cannot receive revised terms in its current state.');
            $current=$this->termsFiles($a['id']);
            foreach(self::TERMS_PDF_SLOTS as $slot){
                $pdf=$pdfs[$slot]??null;$old=$current[$slot]??null;
                if($old&&($pdf||in_array($slot,$removeSlots,true))){$this->q('UPDATE '.$this->t('terms_files').' SET removed_at=UTC_TIMESTAMP() WHERE application_id=? AND slot=? AND removed_at IS NULL',[$a['id'],$slot]);if(!$pdf)$this->event($a['id'],'staff',$actor,'terms_pdf_removed',json_encode(['slot'=>$slot,'sha256'=>$old['sha256']]));}
                if($pdf){$hash=hash('sha256',$pdf['content']);$this->q('INSERT INTO '.$this->t('terms_files').' (application_id,slot,original_name,size_bytes,sha256,content,uploaded_by,created_at) VALUES (?,?,?,?,?,?,?,UTC_TIMESTAMP())',[$a['id'],$slot,mb_substr($pdf['name'],0,190),strlen($pdf['content']),$hash,$pdf['content'],$actor]);$this->event($a['id'],'staff',$actor,'terms_pdf_attached',json_encode(['slot'=>$slot,'sha256'=>$hash]));}
            }
            if($ready&&$terms===''&&!$this->termsFiles($a['id']))throw new RuntimeException('The terms PDF has changed. Reload and try again.');
            return ['status'=>$ready?'quoted':($a['status']==='changes_requested'?'changes_requested':'submitted'),'amount_cents'=>$cents,'terms'=>$terms,'terms_version'=>$ready&&$revision===''?'HAO-'.($a['version']+1):$revision,'accepted_at'=>null,'bank_snapshot'=>$ready?json_encode(array_intersect_key($s,array_flip(['legal_name','bank_name','account_name','account_number','bank_branch','routing','swift','routing_note'])),JSON_UNESCAPED_UNICODE):null,'review_note'=>mb_substr(trim($note),0,2000)];},$ready?'terms_approved':'terms_draft_saved');
        return $ready;
    }
    public function accept($ref,$member,$version){$this->mutate($ref,$member,function($a)use($member,$version){if((int)$a['member_id']!==$member||$a['status']!=='quoted'||(int)$a['version']!==$version)throw new RuntimeException('Terms have changed or are unavailable. Reload and review the current terms.');return ['status'=>'accepted','accepted_at'=>gmdate('Y-m-d H:i:s')];},'terms_accepted','member');}
    private function mutate($ref,$actor,$fn,$event,$kind='staff'){
        $this->db->beginTransaction();try{$a=$this->q('SELECT * FROM '.$this->t('applications').' WHERE ref=? FOR UPDATE',[$ref])->fetch();if(!$a)throw new RuntimeException('Application not found.');$changes=$fn($a);$columns=[];$args=[];foreach($changes as $key=>$value){$columns[]='`'.$key.'`=?';$args[]=$value;}$args[]=$a['id'];$this->q('UPDATE '.$this->t('applications').' SET '.implode(',',$columns).',version=version+1,updated_at=UTC_TIMESTAMP() WHERE id=?',$args);$audit=['from'=>$a['status'],'to'=>$changes['status']??$a['status'],'version'=>(int)$a['version']+1];if(isset($changes['terms']))$audit+=['terms_sha256'=>hash('sha256',$changes['terms']),'terms_version'=>$changes['terms_version'],'amount_cents'=>$changes['amount_cents']];$this->event($a['id'],$kind,$actor,$event,json_encode($audit));$this->db->commit();}catch(Exception $e){if($this->db->inTransaction())$this->db->rollBack();throw $e;}
    }
    public function submitPayment($ref,$member,$reference,$date,$proof){
        $reference=trim($reference);$normalized=strtoupper(preg_replace('/[^A-Za-z0-9]/','',$reference));
        if(strlen($normalized)<4||strlen($reference)>100||!preg_match('/^\d{4}-\d{2}-\d{2}$/D',$date)||!strtotime($date)||gmdate('Y-m-d',strtotime($date))!==$date||strtotime($date)>time()+86400||!preg_match('/^[a-f0-9]{48}\.(jpg|png|pdf|json)$/D',$proof))throw new RuntimeException('Provide a valid bank reference, transfer date and receipt image.');
        $this->mutate($ref,$member,function($a)use($member,$reference,$normalized,$date,$proof){
            if((int)$a['member_id']!==$member||$a['status']!=='accepted'||!$a['accepted_at'])throw new RuntimeException('Review and accept the approved terms before submitting payment proof.');
            if(!$this->settings()['payment_enabled'])throw new RuntimeException('Payment submissions are temporarily unavailable. Please contact Medimine.');
            $existing=$this->q('SELECT * FROM '.$this->t('payments').' WHERE reference_hash=? FOR UPDATE',[hash('sha256',$normalized)])->fetch();
            if($existing){
                if((int)$existing['application_id']!==(int)$a['id']||$existing['status']!=='rejected')throw new RuntimeException('This bank reference has already been submitted. Contact Medimine rather than submitting it again.');
                $this->event($a['id'],'member',$member,'rejected_proof_replaced',json_encode(['previous_proof'=>$existing['proof_file']]));
                $this->q('UPDATE '.$this->t('payments')." SET proof_file=?,transfer_date=?,status='submitted',review_note=NULL WHERE id=?",[$proof,$date,$existing['id']]);
            }else{
                try{$this->q('INSERT INTO '.$this->t('payments').' (application_id,bank_reference,reference_hash,transfer_date,amount_cents,proof_file,created_at) VALUES (?,?,?,?,?,?,UTC_TIMESTAMP())',[$a['id'],$reference,hash('sha256',$normalized),$date,$a['amount_cents'],$proof]);}catch(PDOException $e){if($e->getCode()==='23000')throw new RuntimeException('This transaction reference has already been used.');throw $e;}
            }
            return ['status'=>'payment_submitted'];
        },'payment_proof_submitted','member');
    }
    public function reviewPayment($ref,$actor,$verify,$note,$statementChecked){
        if(!$this->isAdmin($actor))throw new RuntimeException('Not authorised.');
        if($verify&&!$statementChecked)throw new RuntimeException('Confirm the bank statement, recipient, amount and transaction reference first.');
        if(!$verify&&!trim($note))throw new RuntimeException('Explain why the proof could not be verified.');
        $this->mutate($ref,$actor,function($a)use($actor,$verify,$note){
            if($a['status']!=='payment_submitted')throw new RuntimeException('No payment is awaiting verification.');
            $p=$this->q('SELECT * FROM '.$this->t('payments')." WHERE application_id=? AND status='submitted' ORDER BY id DESC LIMIT 1 FOR UPDATE",[$a['id']])->fetch();
            if(!$p||(int)$p['amount_cents']!==(int)$a['amount_cents'])throw new RuntimeException('Payment and approved amount do not match.');
            $serial=$verify?'MM-R-'.gmdate('Ymd').'-'.strtoupper(bin2hex(random_bytes(5))):null;
            $this->q('UPDATE '.$this->t('payments').' SET status=?,review_note=?,receipt_serial=?,verified_by=?,verified_at=? WHERE id=?',[$verify?'verified':'rejected',mb_substr(trim($note),0,2000),$serial,$actor,$verify?gmdate('Y-m-d H:i:s'):null,$p['id']]);
            return ['status'=>$verify?'payment_verified':'accepted','review_note'=>mb_substr(trim($note),0,2000)];
        },$verify?'bank_payment_verified':'bank_proof_rejected');
    }
    public function reviewApplication($ref,$actor,$action,$note){
        if(!$this->isAdmin($actor)||!in_array($action,['changes_requested','rejected'],true)||!trim($note))throw new RuntimeException('An authorised review and reason are required.');
        $this->mutate($ref,$actor,function($a)use($action,$note){if(!in_array($a['status'],['submitted','changes_requested','quoted'],true))throw new RuntimeException('This application cannot be rejected or revised at this stage.');return ['status'=>$action,'review_note'=>mb_substr(trim($note),0,2000)];},$action);
    }
    public function approveAndIssue($ref,$actor,$instrument,$note,$confirmed){
  if(!$this->isAdmin($actor)||!$confirmed||!trim($instrument)||strlen($instrument)>190)throw new RuntimeException('Confirm the application, bank payment and legal documentation before approval.');
  $s=$this->settings();$staff=$this->staff($actor);if(!$staff||empty($s['issuance_enabled'])||empty($s['legal_name'])||empty($s['policy_reference']))throw new RuntimeException('Certificate issuance is unavailable or issuer details are incomplete.');
  $this->mutate($ref,$actor,function($a)use($actor,$instrument,$note,$s,$staff){if($a['category']===self::REVIEW_ONLY_CATEGORY)throw new RuntimeException('One Person Center currently accepts applications for review only.');
   if(!in_array($a['status'],['payment_submitted','payment_verified','awaiting_signatures'],true)||!$a['accepted_at']||(!$a['terms']&&!$this->termsFiles($a['id'])))throw new RuntimeException('Accepted terms and payment documents are required before approval.');
   $p=$this->q("SELECT * FROM ".$this->t('payments')." WHERE application_id=? AND status IN ('submitted','verified') ORDER BY id DESC LIMIT 1 FOR UPDATE",[$a['id']])->fetch();
   if(!$p||(int)$p['amount_cents']!==(int)$a['amount_cents'])throw new RuntimeException('Payment evidence and the approved amount must match.');
   foreach($this->proofFiles($p['proof_file']) as $file)if(!is_file($this->dir.'/proofs/'.$file))throw new RuntimeException('A payment document is missing.');
   $now=gmdate('Y-m-d H:i:s');$receipt=$p['receipt_serial']?:'MM-R-'.gmdate('Ymd').'-'.strtoupper(bin2hex(random_bytes(5)));
   $this->q("UPDATE ".$this->t('payments')." SET status='verified',review_note=?,receipt_serial=?,verified_by=?,verified_at=? WHERE id=?",[mb_substr(trim($note),0,2000),$receipt,$actor,$now,$p['id']]);
   $types=['company-advisor'=>'Central Advisor Certificate','company-shareholder'=>'Shareholding Confirmation','branch-advisor'=>'Center Advisor Certificate','branch-shareholder'=>'Participation Certificate','health-point-investor'=>'Center Investor Participation Certificate','health-point-authority-ship'=>'Center Authority-ship Certificate','one-person-center'=>'One Person Center Participation Certificate'];
   $m=$this->member((int)$a['member_id']);$snapshot=['workflow'=>'single_review','type'=>$types[$a['category']],'holder'=>$m['name'],'issuer'=>$s['legal_name'],'category'=>$a['category'],'branch'=>$a['branch'],'instrument'=>trim($instrument),'policy_reference'=>$s['policy_reference'],'approved_by'=>$actor,'approver_name'=>trim($staff['name'].' '.$staff['surname']),'approved_at'=>$now];
   return ['status'=>'issued','instrument_ref'=>trim($instrument),'review_note'=>mb_substr(trim($note),0,2000),'document_snapshot'=>json_encode($snapshot,JSON_UNESCAPED_UNICODE),'certificate_serial'=>'MM-HAO-'.gmdate('Y').'-'.strtoupper(bin2hex(random_bytes(6))),'certificate_issued_at'=>$now,'verification_token'=>bin2hex(random_bytes(24))];
  },'application_payment_approved_certificate_issued');
 }
 public function prepareDocument($ref,$actor,$instrument,$confirmed){
        if(!$this->isAdmin($actor)||!$confirmed||!trim($instrument)||strlen($instrument)>190)throw new RuntimeException('Record the approved appointment/allotment or legal instrument reference.');
        $s=$this->settings();if(!$s['issuance_enabled'])throw new RuntimeException('Certificate issuance has not been enabled with approved issuer and signatories.');
        $chair=$this->staff($s['chairman_id']);$md=$this->staff($s['md_id']);if(!$chair||!$md||$chair['id']===$md['id'])throw new RuntimeException('Two different active signatories are required.');
        $this->mutate($ref,$actor,function($a)use($instrument,$s,$chair,$md){
            if($a['status']!=='payment_verified')throw new RuntimeException('Verify payment before preparing a certificate.');
            $p=$this->q('SELECT id FROM '.$this->t('payments')." WHERE application_id=? AND status='verified'",[$a['id']])->fetchColumn();if(!$p)throw new RuntimeException('Verified payment evidence is missing.');
            $m=$this->member($a['member_id']);
            $types=['company-advisor'=>'Central Advisor Certificate','company-shareholder'=>'Shareholding Confirmation','branch-advisor'=>'Center Advisor Certificate','branch-shareholder'=>'Participation Certificate','health-point-investor'=>'Center Investor Participation Certificate','health-point-authority-ship'=>'Center Authority-ship Certificate','one-person-center'=>'One Person Center Participation Certificate'];$type=$types[$a['category']];
            $snapshot=['type'=>$type,'holder'=>$m['name'],'issuer'=>$s['legal_name'],'category'=>$a['category'],'branch'=>$a['branch'],'instrument'=>trim($instrument),'policy_reference'=>$s['policy_reference'],'chairman_id'=>(int)$chair['id'],'chairman_name'=>trim($chair['name'].' '.$chair['surname']),'md_id'=>(int)$md['id'],'md_name'=>trim($md['name'].' '.$md['surname'])];
            return ['status'=>'awaiting_signatures','instrument_ref'=>trim($instrument),'document_snapshot'=>json_encode($snapshot,JSON_UNESCAPED_UNICODE)];
        },'document_prepared');
    }
    public function sign($ref,$actor,$slot){
        if(!in_array($slot,['chairman','md'],true))throw new RuntimeException('Invalid approval role.');
        $this->mutate($ref,$actor,function($a)use($actor,$slot){
            if($a['status']!=='awaiting_signatures'||!$this->staff($actor))throw new RuntimeException('This certificate is not awaiting approval.');
            $snapshot=json_decode($a['document_snapshot'],true);if((int)$snapshot[$slot.'_id']!==$actor)throw new RuntimeException('Only the assigned signatory may give this approval.');
            if($a[$slot.'_approved_at'])throw new RuntimeException('This approval is already recorded.');
            $changes=[$slot.'_approved_by'=>$actor,$slot.'_approved_at'=>gmdate('Y-m-d H:i:s')];
            $other=$slot==='chairman'?'md':'chairman';
            if($a[$other.'_approved_at']){
                if((int)$a[$other.'_approved_by']===$actor)throw new RuntimeException('Two different signatories are required.');
                if(!$this->settings()['issuance_enabled'])throw new RuntimeException('Certificate issuance is currently paused.');
                $changes+=['status'=>'issued','certificate_serial'=>'MM-HAO-'.gmdate('Ymd').'-'.strtoupper(bin2hex(random_bytes(6))),'certificate_issued_at'=>gmdate('Y-m-d H:i:s'),'verification_token'=>bin2hex(random_bytes(24))];
            }
            return $changes;
        },$slot.'_approved');
    }
    public function revoke($ref,$actor,$reason){
        if(!$this->isAdmin($actor)||mb_strlen(trim($reason))<5)throw new RuntimeException('An authorised revocation reason is required.');
        $this->mutate($ref,$actor,function($a)use($reason){if($a['status']!=='issued')throw new RuntimeException('Only an issued certificate can be revoked.');return ['status'=>'revoked','revoke_reason'=>mb_substr(trim($reason),0,2000)];},'certificate_revoked');
    }
    public function receipt($ref,$member=null){$a=$this->application($ref,$member);$p=$this->q('SELECT * FROM '.$this->t('payments')." WHERE application_id=? AND status='verified' ORDER BY id DESC LIMIT 1",[$a['id']])->fetch();if(!$p)throw new RuntimeException('A receipt is available only after bank verification.');return ['application'=>$a,'payment'=>$p,'member'=>$this->member($a['member_id'])];}
    public function certificate($ref,$member=null){$a=$this->application($ref,$member);$snap=json_decode($a['document_snapshot']?:'{}',true);$approved=($snap['workflow']??'')==='single_review'?!empty($snap['approved_by'])&&!empty($snap['approved_at']):!empty($a['chairman_approved_at'])&&!empty($a['md_approved_at']);if($a['status']!=='issued'||!$approved||!$a['certificate_serial'])throw new RuntimeException('The certificate is not issued or is no longer valid.');return $a;}
    public function verifyCertificate($token){if(!preg_match('/^[a-f0-9]{48}$/D',$token))return null;$a=$this->q('SELECT status,certificate_serial,certificate_issued_at,document_snapshot FROM '.$this->t('applications').' WHERE verification_token=?',[$token])->fetch();if(!$a)return null;$snap=json_decode($a['document_snapshot'],true);return ['valid'=>$a['status']==='issued','serial'=>$a['certificate_serial'],'issued'=>$a['certificate_issued_at'],'type'=>$snap['type']];}
    private function proofFiles($name){
  if(!preg_match('/^[a-f0-9]{48}\.(jpg|png|pdf|json)$/D',$name))throw new RuntimeException('File not found.');
  if(substr($name,-5)!=='.json')return [$name];$path=$this->dir.'/proofs/'.$name;if(!is_file($path))throw new RuntimeException('File not found.');$files=json_decode(file_get_contents($path),true);if(!is_array($files)||count($files)<1||count($files)>5)throw new RuntimeException('File not found.');foreach($files as $f)if(!is_string($f)||!preg_match('/^[a-f0-9]{48}\.(jpg|png|pdf)$/D',$f))throw new RuntimeException('File not found.');return $files;
 }
 public function proof($payment,$member=null,$index=0){$p=$this->q('SELECT p.*,a.member_id FROM '.$this->t('payments').' p JOIN '.$this->t('applications').' a ON a.id=p.application_id WHERE p.id=?',[(int)$payment])->fetch();if(!$p||($member!==null&&(int)$p['member_id']!==$member))throw new RuntimeException('File not found.');$files=$this->proofFiles($p['proof_file']);if($index<0||!isset($files[$index]))throw new RuntimeException('File not found.');return $this->dir.'/proofs/'.$files[$index];}


    public function limitGoogleAttempt($ip){$this->takeLimit('google-token:'.$ip,25,900);}
    private function installMhsAccounts(){
        $this->q('CREATE TABLE IF NOT EXISTS '.$this->t('mhs_accounts').' (mhs_account BIGINT UNSIGNED PRIMARY KEY,member_id BIGINT UNSIGNED NOT NULL UNIQUE,linked_at DATETIME NOT NULL) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');
    }
    /** The HAO member that an MHS account was connected to, or 0. */
    public function mhsMember($account){
        try{return (int)$this->q('SELECT m.id FROM '.$this->t('mhs_accounts').' a JOIN '.$this->t('members').' m ON m.id=a.member_id WHERE a.mhs_account=?',[(int)$account])->fetchColumn();}
        catch(PDOException $e){if($e->getCode()==='42S02')return 0;throw $e;}
    }
    /** One MHS account opens one HAO profile. Connecting again replaces the earlier connection of either one. */
    public function linkMhs($account,$member){
        if((int)$account<1||!$this->member($member))throw new RuntimeException('This MHS account could not be connected.');
        $this->installMhsAccounts(); // Before the transaction: creating a table would end it.
        $this->db->beginTransaction();try{
            $this->q('DELETE FROM '.$this->t('mhs_accounts').' WHERE mhs_account=? OR member_id=?',[(int)$account,(int)$member]);
            $this->q('INSERT INTO '.$this->t('mhs_accounts').' (mhs_account,member_id,linked_at) VALUES (?,?,UTC_TIMESTAMP())',[(int)$account,(int)$member]);
            $this->event(null,'member',(int)$member,'mhs_account_linked','MHS account '.(int)$account);$this->db->commit();
        }catch(Throwable $e){if($this->db->inTransaction())$this->db->rollBack();throw $e;}
    }
    public function googleLinked($member){return (bool)$this->q('SELECT sub FROM '.$this->t('google_accounts').' WHERE member_id=?',[(int)$member])->fetchColumn();}
    public function googleAuthenticate(array $claims,$intent,$member,$linkPassword,$ip){
        $this->takeLimit('google:'.$ip,20,900);
        $sub=(string)($claims['sub']??'');$email=strtolower(trim((string)($claims['email']??'')));
        if(!preg_match('/^[A-Za-z0-9_-]{1,255}$/D',$sub)||!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($email)>190||($claims['email_verified']??false)!==true||!in_array($intent,['signin','signup','link'],true))throw new RuntimeException('Google identity could not be verified.');
        $this->db->beginTransaction();try{
            $linked=$this->q('SELECT member_id FROM '.$this->t('google_accounts').' WHERE sub=? FOR UPDATE',[$sub])->fetchColumn();
            if($linked){if($intent==='link'&&(int)$linked!==$member)throw new RuntimeException('This Google account is linked to a different HAO profile.');$this->db->commit();return (int)$linked;}
            if($intent==='link'){
                $account=$this->q('SELECT * FROM '.$this->t('members').' WHERE id=? FOR UPDATE',[$member])->fetch();
                if(!$account||!password_verify($linkPassword,$account['password_hash']))throw new RuntimeException('Enter your current HAO password to link Google.');
                if($this->googleLinked($member))throw new RuntimeException('This HAO profile already has a Google account linked.');
                $id=(int)$member;
            }else{
                if($intent!=='signup')throw new RuntimeException('No HAO profile is linked to this Google account. Use Create account to register with Google.');
                $exists=$this->q('SELECT id FROM '.$this->t('members').' WHERE email=? FOR UPDATE',[$email])->fetchColumn();
                if($exists)throw new RuntimeException('An HAO account already uses this email. Sign in with your HAO password, then link Google from your profile.');
                $name=trim((string)($claims['name']??''));if(mb_strlen($name)<2)$name='Google account holder';$name=mb_substr($name,0,150);
                $this->q('INSERT INTO '.$this->t('members').' (name,email,phone,password_hash,created_at) VALUES (?,?,?,?,UTC_TIMESTAMP())',[$name,$email,'',password_hash(bin2hex(random_bytes(48)),PASSWORD_ARGON2ID)]);$id=(int)$this->db->lastInsertId();
            }
            $this->q('INSERT INTO '.$this->t('google_accounts').' (sub,member_id,linked_at) VALUES (?,?,UTC_TIMESTAMP())',[$sub,$id]);$this->event(null,'member',$id,$intent==='link'?'google_account_linked':'google_account_created');$this->db->commit();return $id;
        }catch(Throwable $e){if($this->db->inTransaction())$this->db->rollBack();if($e instanceof PDOException&&$e->getCode()==='23000')throw new RuntimeException('This Google identity or email is already registered. Sign in or contact Medimine.');throw $e;}
    }
    public function completeGoogleProfile($member,$name,$phone){
        $name=trim($name);$phone=trim($phone);if(mb_strlen($name)<2||mb_strlen($name)>150||!preg_match('/^[+0-9 ()-]{7,35}$/D',$phone))throw new RuntimeException('Enter your full name and a valid phone number.');
        $this->db->beginTransaction();try{$a=$this->q('SELECT * FROM '.$this->t('members').' WHERE id=? FOR UPDATE',[$member])->fetch();if(!$a||$a['phone']!==''||!$this->googleLinked($member))throw new RuntimeException('Profile completion is not available for this account.');$this->q('UPDATE '.$this->t('members').' SET name=?,phone=? WHERE id=?',[$name,$phone,$member]);$this->event(null,'member',$member,'google_profile_completed');$this->db->commit();}catch(Throwable $e){if($this->db->inTransaction())$this->db->rollBack();throw $e;}
    }
}
