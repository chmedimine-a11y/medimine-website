<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Investor_accounts {
    private $db;
    private $upload_root;
    public function __construct($params = array()) {
        $this->db = isset($params['db']) ? $params['db'] : get_instance()->db;
        $this->upload_root = rtrim($params['upload_root'] ?? FCPATH . 'uploads/investor_documents', '/\\') . '/';
    }
    public function document_types() {
        return array('nid_front'=>'NID front','nid_back'=>'NID back','tin'=>'TIN','bin'=>'BIN',
            'birth_certificate'=>'Birth certificate','passport'=>'Passport','bank_statement'=>'Bank statement',
            'nominee_nid_front'=>'Nominee NID front','nominee_nid_back'=>'Nominee NID back','nominee_document'=>'Nominee supporting documents');
    }
    public function validate($input, $editing = false) {
        $limits = array('name'=>200,'surname'=>200,'email'=>200,'contact_no'=>200,'gender'=>50,
            'father_name'=>200,'mother_name'=>200,'local_address'=>300,'permanent_address'=>200,
            'account_title'=>200,'bank_name'=>200,'bank_account_no'=>200,'bank_branch'=>100,'routing_number'=>200,'note'=>200,'dob'=>10,'religion'=>100,'marital_status'=>100,
            'nominee_name'=>200,'nominee_relationship'=>100,'nominee_contact_no'=>200,'nominee_information'=>3000);
        $data = array();
        foreach ($limits as $key=>$limit) {
            $value = $input[$key] ?? '';
            if (!is_string($value) || mb_strlen($value,'UTF-8') > $limit) return array('error'=>'Please enter a valid ' . str_replace('_',' ',$key) . '.');
            $data[$key] = trim($value);
        }
        foreach (array('name'=>'Name','email'=>'Email','contact_no'=>'Phone number') as $key=>$label) {
            if ($data[$key] === '') return array('error'=>$label . ' is required.');
        }
        $data['email'] = strtolower($data['email']);
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) return array('error'=>'Enter a valid email address.');
        if ($data['gender'] !== '' && !in_array($data['gender'],array('Male','Female','Other'),true)) return array('error'=>'Please select a valid gender.');
        if ($data['dob'] !== '') {
            $date = DateTimeImmutable::createFromFormat('!Y-m-d', $data['dob']);
            if (!$date || $date->format('Y-m-d') !== $data['dob'] || $data['dob'] > (new DateTimeImmutable('now',new DateTimeZone('Asia/Dhaka')))->format('Y-m-d')) return array('error'=>'Enter a valid date of birth.');
        }
        $branches = $input['branch_ids'] ?? array($input['hospital_branch_id'] ?? '');
        if (!is_array($branches) || !$branches || count($branches)>100) return array('error'=>'Select at least one hospital branch.');
        $ids=array();
        foreach ($branches as $branch) {
            if (!is_scalar($branch) || !ctype_digit((string)$branch) || (int)$branch<1) return array('error'=>'Select valid hospital branches.');
            $ids[]=(int)$branch;
        }
        $data['branch_ids']=array_values(array_unique($ids));
        $data['hospital_branch_id']=$data['branch_ids'][0];
        if ($data['marital_status']!=='' && !in_array($data['marital_status'],array('Single','Married','Divorced','Widowed','Other'),TRUE)) return array('error'=>'Select a valid marital status.');
        $nominee_status=$input['nominee_status']??'0';
        if (!in_array($nominee_status,array('0','1'),TRUE)) return array('error'=>'Select a valid nominee status.');
        $data['nominee_status']=(int)$nominee_status;
        $password = $input['password'] ?? '';
        $confirmation = $input['confirm_password'] ?? '';
        if ($editing && $password === '' && $confirmation === '') { $data['password']=''; return array('data'=>$data); }
        if (!is_string($password) || $password==='') return array('error'=>'Enter a password.');
        if (!is_string($confirmation) || $password !== $confirmation) return array('error'=>'Password confirmation does not match.');
        $data['password'] = $password;
        return array('data'=>$data);
    }

    // All uploads are optional. Validated files are saved beneath the protected investor_documents/profiles folder.
    public function prepare_files($files, $require_http_upload = true) {
        $prepared = array();
        if (isset($files['profile_image'])) $this->prepare_one($files['profile_image'],'profile_photo',$prepared,$require_http_upload);
        if (isset($files['documents'])) {
            $documents = $files['documents'];
            if (!isset($documents['name']) || !is_array($documents['name'])) throw new RuntimeException('Invalid document upload.');
            foreach ($documents['name'] as $type=>$names) {
                if (!array_key_exists($type,$this->document_types()) || !is_array($names)) throw new RuntimeException('Invalid document category.');
                foreach ($names as $index=>$name) {
                    $file = array();
                    foreach (array('name','tmp_name','error','size') as $key) $file[$key]=$documents[$key][$type][$index]??null;
                    $this->prepare_one($file,$type,$prepared,$require_http_upload);
                }
            }
        }
        if (count($prepared)>20 || array_sum(array_column($prepared,'file_size'))>20*1024*1024) throw new RuntimeException('Upload up to 20 files, with a combined size of 20 MB.');
        return $prepared;
    }
    private function prepare_one($file,$type,&$prepared,$require_http_upload) {
        if (isset($file['error']) && (int)$file['error']===UPLOAD_ERR_NO_FILE) return;
        if (!isset($file['error']) || (int)$file['error']!==UPLOAD_ERR_OK) throw new RuntimeException('A file could not be uploaded. Please select it again.');
        foreach (array('name','tmp_name') as $key) if (!isset($file[$key]) || !is_string($file[$key])) throw new RuntimeException('Invalid uploaded file.');
        $path=$file['tmp_name'];
        if (($require_http_upload && !is_uploaded_file($path)) || !is_file($path)) throw new RuntimeException('Invalid uploaded file.');
        $size=filesize($path);
        $maximum=$type==='profile_photo'?3*1024*1024:5*1024*1024;
        if ($size<1 || $size>$maximum) throw new RuntimeException($type==='profile_photo'?'Profile photo must be at most 3 MB.':'Each document must be at most 5 MB.');
        $mime=(new finfo(FILEINFO_MIME_TYPE))->file($path);
        $allowed=$type==='profile_photo'?array('image/jpeg','image/png'):array('image/jpeg','image/png','application/pdf');
        if (!in_array($mime,$allowed,true)) throw new RuntimeException('Use JPG or PNG for photos, and PDF, JPG or PNG for documents.');
        if (strpos($mime,'image/')===0) {
            $image=@getimagesize($path);
            if (!$image || $image[0]>10000 || $image[1]>10000) throw new RuntimeException('The uploaded image is invalid or too large.');
        }
        if (count($prepared)>=20 || array_sum(array_column($prepared,'file_size'))+$size>20*1024*1024) throw new RuntimeException('Upload up to 20 files, with a combined size of 20 MB.');
        $content=file_get_contents($path);
        if ($mime==='application/pdf' && substr($content,0,5)!=='%PDF-') throw new RuntimeException('The uploaded PDF is invalid.');
        $prepared[]=array('document_type'=>$type,'original_name'=>mb_substr(basename(str_replace('\\','/',$file['name'])),0,255,'UTF-8'),
            'mime_type'=>$mime,'file_size'=>$size,'file_content'=>$content);
    }

    public function create($data,$files,$created_by) {
        $lock='medimine_inv_email_'.substr(hash('sha256',$data['email']),0,40);
        $locked=$this->db->query('SELECT GET_LOCK(?, 10) AS acquired',array($lock))->row_array();
        if (empty($locked['acquired'])) throw new RuntimeException('Account creation is busy. Please try again.');
        $transaction=false;
        $created_paths=array();
        try {
            if ($this->db->where('email',$data['email'])->count_all_results('staff')) throw new RuntimeException('This email is already registered.');
            $staff=array_fill_keys(array('specialist','qualification','work_exp','specialization','name','surname','father_name','mother_name','contact_no',
                'emergency_contact_no','email','marital_status','local_address','permanent_address','note','image','password','gender','blood_group','account_title',
                'bank_account_no','bank_name','ifsc_code','bank_branch','payscale','basic_salary','epf_no','contract_type','shift','location','facebook','twitter',
                'linkedin','instagram','resume','joining_letter','resignation_letter','other_document_name','other_document_file','verification_code',
                'zoom_api_key','zoom_api_secret','pan_number','identification_number','local_identification_number'), '');
            foreach (array('name','surname','father_name','mother_name','contact_no','email','local_address','permanent_address','note','gender','marital_status','account_title','bank_account_no','bank_name','bank_branch') as $key) $staff[$key]=$data[$key];
            $now=(new DateTimeImmutable('now',new DateTimeZone('Asia/Dhaka')))->format('Y-m-d H:i:s');
            $staff=array_merge($staff,array('hospital_branch_id'=>$data['hospital_branch_id'],'lang_id'=>4,'user_id'=>0,'salary'=>0,
                'password'=>password_hash($data['password'],PASSWORD_ARGON2ID),'ifsc_code'=>$data['routing_number'], 'dob'=>$data['dob']?:null,
                'is_active'=>1,'status'=>'Approved','role'=>'Investor','whatsapp_status'=>'No','generated_by'=>(int)$created_by,'created_at'=>$now,'updated_at'=>$now));
            $this->db->trans_begin(); $transaction=true;
            if (!$this->db->insert('staff',$staff)) throw new RuntimeException('Could not create the investor account.');
            $id=$this->db->insert_id();
            if (!$id || !$this->db->insert('staff_roles',array('staff_id'=>$id,'role_id'=>27))) throw new RuntimeException('Could not assign the investor role.');
            foreach ($data['branch_ids'] as $branch_id) {
                if (!$this->db->insert('investor_branches',array('staff_id'=>$id,'hospital_branch_id'=>$branch_id))) throw new RuntimeException('Could not save investor branches.');
            }
            $details=array('staff_id'=>$id);
            foreach (array('religion','nominee_status','nominee_name','nominee_relationship','nominee_contact_no','nominee_information') as $field) $details[$field]=$data[$field];
            if (!$this->db->insert('investor_account_details',$details)) throw new RuntimeException('Could not save nominee details.');
            foreach ($files as $file) {
                $file['file_path']=$this->store_file($id,$file);
                $created_paths[]=$file['file_path'];
                $file['file_content']=NULL;
                $file['staff_id']=$id;$file['uploaded_by']=(int)$created_by;$file['created_at']=$now;
                if (!$this->db->insert('investor_profile_documents',$file)) throw new RuntimeException('Could not save an investor document.');
            }
            if (!$this->db->trans_status() || !$this->db->trans_commit()) throw new RuntimeException('Could not save the investor account.');
            $transaction=false;
            return $id;
        } finally {
            if ($transaction) {
                $this->db->trans_rollback();
                foreach ($created_paths as $path) $this->remove_stored_file($path);
            }
            $this->db->query('SELECT RELEASE_LOCK(?)',array($lock));
        }
    }
    public function update($id, $data, $files, $updated_by) {
        $lock='medimine_inv_email_'.substr(hash('sha256',$data['email']),0,40);
        $locked=$this->db->query('SELECT GET_LOCK(?, 10) AS acquired',array($lock))->row_array();
        if (empty($locked['acquired'])) throw new RuntimeException('Account update is busy. Please try again.');
        $transaction=false; $created_paths=array();
        try {
            if ($this->db->where('email',$data['email'])->where('id !=',(int)$id)->count_all_results('staff')) throw new RuntimeException('This email is already registered.');
            $staff=array();
            foreach (array('name','surname','father_name','mother_name','contact_no','email','local_address','permanent_address','note','gender','marital_status','account_title','bank_account_no','bank_name','bank_branch') as $key) $staff[$key]=$data[$key];
            $now=(new DateTimeImmutable('now',new DateTimeZone('Asia/Dhaka')))->format('Y-m-d H:i:s');
            $staff['hospital_branch_id']=$data['hospital_branch_id'];
            $staff['ifsc_code']=$data['routing_number']; $staff['dob']=$data['dob']?:NULL; $staff['updated_at']=$now;
            if ($data['password']!=='') $staff['password']=password_hash($data['password'],PASSWORD_ARGON2ID);
            $this->db->trans_begin(); $transaction=true;
            if (!$this->db->where('id',(int)$id)->update('staff',$staff)) throw new RuntimeException('Could not update investor information.');
            if (!$this->db->where('staff_id',(int)$id)->delete('investor_branches')) throw new RuntimeException('Could not update branches.');
            foreach ($data['branch_ids'] as $branch) if (!$this->db->insert('investor_branches',array('staff_id'=>(int)$id,'hospital_branch_id'=>$branch))) throw new RuntimeException('Could not save branches.');
            $details=array();
            foreach (array('religion','nominee_status','nominee_name','nominee_relationship','nominee_contact_no','nominee_information') as $key) $details[$key]=$data[$key];
            $exists=$this->details($id);
            $saved=$exists?$this->db->where('staff_id',(int)$id)->update('investor_account_details',$details):$this->db->insert('investor_account_details',array_merge($details,array('staff_id'=>(int)$id)));
            if (!$saved) throw new RuntimeException('Could not save nominee details.');
            foreach ($files as $file) {
                $file['file_path']=$this->store_file($id,$file); $created_paths[]=$file['file_path'];
                $file['file_content']=NULL; $file['staff_id']=(int)$id; $file['uploaded_by']=(int)$updated_by; $file['created_at']=$now;
                if (!$this->db->insert('investor_profile_documents',$file)) throw new RuntimeException('Could not save document.');
            }
            if (!$this->db->trans_status() || !$this->db->trans_commit()) throw new RuntimeException('Could not save investor changes.');
            $transaction=false;
        } finally {
            if ($transaction) { $this->db->trans_rollback(); foreach ($created_paths as $path) $this->remove_stored_file($path); }
            $this->db->query('SELECT RELEASE_LOCK(?)',array($lock));
        }
    }

    private function store_file($staff_id,$file) {
        $extensions=array('image/jpeg'=>'jpg','image/png'=>'png','application/pdf'=>'pdf');
        if ((int)$staff_id<1 || !isset($extensions[$file['mime_type']]) || !is_string($file['file_content'])) throw new RuntimeException('Invalid document data.');
        $private_root=$this->upload_root.'profiles';
        if (!is_dir($private_root) && !mkdir($private_root,0750,TRUE) && !is_dir($private_root)) throw new RuntimeException('Document storage is unavailable.');
        if (!is_file($private_root.'/.htaccess')) {
            $policy="Options -Indexes\n<IfModule mod_authz_core.c>\nRequire all denied\n</IfModule>\n<IfModule !mod_authz_core.c>\nOrder allow,deny\nDeny from all\n</IfModule>\n";
            if (file_put_contents($private_root.'/.htaccess',$policy,LOCK_EX) === FALSE) throw new RuntimeException('Could not protect document storage.');
        }
        $directory=$private_root.'/'.(int)$staff_id;
        if (!is_dir($directory) && !mkdir($directory,0750,TRUE) && !is_dir($directory)) throw new RuntimeException('Could not create the investor upload folder.');
        $type=preg_replace('/[^a-z_]/','',$file['document_type']);
        $relative='profiles/'.(int)$staff_id.'/'.$type.'_'.bin2hex(random_bytes(20)).'.'.$extensions[$file['mime_type']];
        $absolute=$this->upload_root.$relative;
        $handle=fopen($absolute,'xb');
        if (!$handle) throw new RuntimeException('Could not save the uploaded file.');
        $content=$file['file_content']; $length=strlen($content); $written=0;
        try {
            while ($written<$length) {
                $bytes=fwrite($handle,substr($content,$written));
                if ($bytes===FALSE || $bytes===0) throw new RuntimeException('Could not finish saving the uploaded file.');
                $written+=$bytes;
            }
        } catch (Exception $e) {
            fclose($handle);@unlink($absolute);throw $e;
        }
        fclose($handle);chmod($absolute,0640);
        return $relative;
    }

    private function stored_path($path) {
        if (!is_string($path) || !preg_match('~\Aprofiles/[1-9][0-9]*/[a-z_]+_[a-f0-9]{40}\.(jpg|png|pdf)\z~D',$path)) return FALSE;
        $root=realpath($this->upload_root);
        $absolute=realpath($this->upload_root.$path);
        if (!$root || !$absolute || strpos($absolute,$root.DIRECTORY_SEPARATOR)!==0 || !is_file($absolute)) return FALSE;
        return $absolute;
    }

    private function remove_stored_file($path) {
        $absolute=$this->stored_path($path);
        if ($absolute) @unlink($absolute);
    }

    // Used by the one-time CLI migration; old blobs remain readable until migrated.
    public function migrate_legacy_document($id) {
        $file=$this->db->where('id',(int)$id)->get('investor_profile_documents')->row_array();
        if (!$file || !empty($file['file_path']) || $file['file_content']===NULL) return FALSE;
        $path=$this->store_file($file['staff_id'],$file);
        $absolute=$this->stored_path($path);
        if (!$absolute || hash_file('sha256',$absolute)!==hash('sha256',$file['file_content'])) {
            $this->remove_stored_file($path);throw new RuntimeException('Migrated document verification failed.');
        }
        $saved=$this->db->where('id',(int)$id)->where('file_path',NULL)->update('investor_profile_documents',array('file_path'=>$path,'file_content'=>NULL));
        if (!$saved || $this->db->affected_rows()!==1) { $this->remove_stored_file($path);throw new RuntimeException('Could not update document metadata.'); }
        return $path;
    }

    public function details($staff_id) {
        return $this->db->where('staff_id',(int)$staff_id)->get('investor_account_details')->row_array();
    }
    public function branches($staff_id) {
        $id=(int)$staff_id;
        return $this->db->select('hospital_branch.id, hospital_branch.branch_name')->from('hospital_branch')
            ->where("(hospital_branch.id=(SELECT hospital_branch_id FROM staff WHERE id=".$id.") OR EXISTS (SELECT 1 FROM investor_branches WHERE staff_id=".$id." AND hospital_branch_id=hospital_branch.id))",NULL,FALSE)
            ->order_by('branch_name','ASC')->get()->result_array();
    }
    public function branch_names($staff_ids) {
        if (!$staff_ids) return array();
        $rows=$this->db->select('investor_branches.staff_id, hospital_branch.branch_name')->from('investor_branches')
            ->join('hospital_branch','hospital_branch.id=investor_branches.hospital_branch_id')->where_in('staff_id',array_map('intval',$staff_ids))->order_by('branch_name','ASC')->get()->result_array();
        $names=array();foreach ($rows as $row) $names[$row['staff_id']][]=$row['branch_name'];
        return $names;
    }

    public function documents($staff_id) {
        return $this->db->select('id, document_type, original_name, mime_type, file_size, file_path, created_at')->where('staff_id',(int)$staff_id)
            ->order_by('id','DESC')->get('investor_profile_documents')->result_array();
    }
    public function document($staff_id,$id) {
        $document=$this->db->where('staff_id',(int)$staff_id)->where('id',(int)$id)->get('investor_profile_documents')->row_array();
        if (!$document) return array();
        if (!empty($document['file_path'])) {
            if (strpos($document['file_path'],'profiles/'.(int)$staff_id.'/')!==0) return array();
            $path=$this->stored_path($document['file_path']);
            if (!$path || !is_readable($path)) return array();
            $document['file_content']=file_get_contents($path);
            if ($document['file_content']===FALSE) return array();
        }
        return $document;
    }

    public function delete_profile($id,$deleted_by) {
        $now=(new DateTimeImmutable('now',new DateTimeZone('Asia/Dhaka')))->format('Y-m-d H:i:s');
        return $this->db->where('id',(int)$id)->where('investor_deleted_at',NULL)
            ->where('EXISTS (SELECT 1 FROM staff_roles WHERE staff_roles.staff_id=staff.id AND staff_roles.role_id=27)',NULL,FALSE)
            ->update('staff',array('is_active'=>0,'investor_deleted_at'=>$now,'investor_deleted_by'=>(int)$deleted_by,'updated_at'=>$now));
    }
}
