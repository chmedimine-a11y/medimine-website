<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ship extends Admin_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->database();
        $this->load->helper(['url', 'form']);
        $this->load->library('upload');
    }

    public function registration() {
        $this->load->view('admin/ship/registration');
    }

    /* ==========================
       GET LATEST MEDIMINE ID
    =========================== */
    public function get_latest_medimine_id() {
        $this->load->model('Patient_mhid_model');
        $id=$this->Patient_mhid_model->preview($this->input->post('mobileno',true));
        $this->output->set_content_type('application/json')->set_output(json_encode(array('success'=>true,'status'=>'success','next_id'=>$id,'next_medimine_id'=>$id)));
    }

    /* ==========================
       SAVE STUDENT
    =========================== */
    public function save_student() {

        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request']);
            return;
        }

        $errors = [];

        /* ==========================
           GENERATE MEDIMINE ID
        =========================== */
        $medimine_id = trim($this->input->post('medimine_id', true));

        if ($medimine_id === '') {
            $this->db->select('medimine_id');
            $this->db->order_by('CAST(medimine_id AS UNSIGNED)', 'DESC');
            $this->db->limit(1);
            $q = $this->db->get('patients');

            $last = ($q->num_rows() > 0) ? (int)$q->row()->medimine_id : 10000;
            $medimine_id = (string)($last + 1);
        }

        /* ==========================
           IMAGE UPLOAD
        =========================== */
        $image_path = null;

        if (!empty($_FILES['profile_image']['name'])) {

            if (!is_dir(FCPATH . 'uploads/profiles')) {
                mkdir(FCPATH . 'uploads/profiles', 0777, true);
            }

            $config = [
                'upload_path'   => FCPATH . 'uploads/profiles/',
                'allowed_types' => 'jpg|jpeg|png|webp',
                'max_size'      => 2048,
                'encrypt_name'  => true
            ];

            $this->upload->initialize($config);

            if (!$this->upload->do_upload('profile_image')) {
                $errors['profile_image'] = strip_tags($this->upload->display_errors());
            } else {
                $img = $this->upload->data();
                $image_path = 'uploads/profiles/' . $img['file_name'];
            }
        }

        /* ==========================
           COLLECT DATA
        =========================== */
        $data = [
            'patient_name'      => trim($this->input->post('patient_name', true)),
            'father_name'       => trim($this->input->post('father_name', true)),
            'father_mobile'     => trim($this->input->post('father_mobile', true)),
            'mother_name'       => trim($this->input->post('mother_name', true)),
            'mother_mobile'     => trim($this->input->post('mother_mobile', true)),
            'guardian_name'     => trim($this->input->post('guardian_name', true)),
            'guardian_mobile'   => trim($this->input->post('guardian_mobile', true)),
            'mobileno'          => trim($this->input->post('guardian_mobile', true)),
            'address'           => trim($this->input->post('present_address', true)),
            'permanent_address' => trim($this->input->post('permanent_address', true)),
            'present_address'   => trim($this->input->post('present_address', true)),
            'institute_id'      => $this->input->post('institute_id', true),
            'institute_name'    => trim($this->input->post('institute_name', true)),
            'class'             => $this->input->post('class', true),
            'section'           => $this->input->post('section', true),
            'group_name'        => $this->input->post('group_name', true),
            'roll'              => $this->input->post('roll', true),
            'student_id'        => trim($this->input->post('student_id', true)),
            'blood_group'       => $this->input->post('blood_group', true),
            'dob'               => $this->input->post('dob', true),
            'gender'            => $this->input->post('gender', true),
            'age'               => (int)$this->input->post('age', true),
            'medimine_id'       => $medimine_id,
            'patient_type'      => $this->input->post('patient_type', true) ?: 'SHIP',
            'date_entry'        => $this->input->post('date_entry', true) ?: date('Y-m-d'),
            'image'             => $image_path,
           
            'is_active'         => 'yes',
            'created_at'        => date('Y-m-d H:i:s'),
            'updated_at'        => date('Y-m-d H:i:s'),
        ];

        /* ==========================
           VALIDATION
        =========================== */
        $required = [
            'patient_name','father_name','mother_name','guardian_name',
            'guardian_mobile','student_id','dob','gender',
            'permanent_address','present_address'
        ];

        foreach ($required as $f) {
            if (empty($data[$f])) {
                $errors[$f] = 'এই তথ্যটি আবশ্যক';
            }
        }

        if (!preg_match('/^01[3-9]\d{8}$/', $data['guardian_mobile'])) {
            $errors['guardian_mobile'] = 'সঠিক মোবাইল নম্বর দিন';
        }

                

        if (!empty($errors)) {
            echo json_encode([
                'success' => false,
                'field_errors' => $errors
            ]);
            return;
        }

        /* ==========================
           INSERT
        =========================== */
        if ($this->db->insert('patients', $data)) {
            $saved_id=$this->db->insert_id();
            $medimine_id=$this->db->select('medimine_id')->get_where('patients',array('id'=>$saved_id))->row()->medimine_id;
            echo json_encode([
                'success' => true,
                'message' => 'রেজিস্ট্রেশন সফল হয়েছে',
                'medimine_id' => $medimine_id
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'ডাটাবেসে সংরক্ষণ ব্যর্থ'
            ]);
        }
    }
}
