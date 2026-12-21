<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Doctors extends Front_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library('captchalib');
    }

    public function index()
    {
        $this->data['doctors'] = $this->doctor_query()->get()->result_array();
        $this->data['departments'] = $this->db
            ->distinct()
            ->select("department.id, REPLACE(department.department_name, ' (24/7)', '') as department_name",false)
            ->from('department')
            ->join('staff', 'staff.department_id = department.id', 'inner')
            ->join('staff_roles', 'staff_roles.staff_id = staff.id', 'inner')
            ->where('staff_roles.role_id', 3)
            ->where('staff.is_active', 1)
            ->order_by('department.department_name', 'asc')
            ->get()
            ->result_array();
        $this->data['search'] = trim((string) $this->input->get('search', true));
        $this->data['department_id'] = (int) $this->input->get('department_id', true);
        $this->data['pageTitle'] = 'Find Your Doctor';
        $this->data['partnershipPage'] = TRUE;
        $this->data['page'] = $this->page_data('Find Your Doctor | Medimine Healthcare Ltd', 'Browse Medimine doctor profiles, search by specialty or department, and request an appointment.');
        $this->load_theme('doctors');
    }

    public function search()
    {
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(array_map(function($doctor) {
                return array_intersect_key($doctor,array_flip(array('id','name','surname','image','specialist','qualification','work_exp','specialization','designation','department_id','department')));
            },$this->doctor_query()->get()->result_array())));
    }

    public function view($id = 0)
    {
        if ((int) $id === 0) {
            redirect('doctors');
            return;
        }
        $doctor = $this->doctor_query()->where('staff.id', (int) $id)->get()->row_array();
        if (!$doctor) {
            show_404();
        }

        $this->data['doctor'] = $doctor;
        $this->data['pageTitle'] = trim($doctor['name'] . ' ' . $doctor['surname']) . ' | Doctor Profile';
        $this->data['partnershipPage'] = TRUE;
        $this->data['page'] = $this->page_data(trim($doctor['name'] . ' ' . $doctor['surname']), 'Doctor profile and appointment information.');
        $this->load_theme('doctor_detail');
    }

    public function request()
    {
        $this->config->load('medimine_care',true);
        $packages=$this->config->item('packages','medimine_care');
        $key=$this->input->get('package',true);
        $key=is_string($key)&&isset($packages[$key])?$key:'';
        $doctor_id=(int)$this->input->get('doctor',true);
        $doctors=$this->doctor_query()->get()->result_array();
        foreach($doctors as $doctor) {
            if($doctor_id>0 && (int)$doctor['id']===$doctor_id) { redirect('doctors/appointment/'.$doctor_id.($key!==''?'?package='.rawurlencode($key):'')); return; }
        }
        $this->data['doctors']=$doctors;
        $this->data['package_key']=$key;
        $this->data['selected_package']=$key!==''?$packages[$key]:null;
        $this->data['page']=$this->page_data('Request an appointment | Medimine','Choose a doctor and request a consultation in Arshinagar. Your preferred appointment time is subject to confirmation.');
        $this->load_theme('@themes/medimine_care/appointments');
    }

    public function appointment($doctor_id = 0)
    {
        $this->data['doctor'] = $this->doctor_query()->where('staff.id', (int) $doctor_id)->get()->row_array();
        if (!$this->data['doctor']) {
            show_404();
        }

        $this->config->load('medimine_care',true);
        $packages=$this->config->item('packages','medimine_care');
        $key=$this->input->get('package',true);
        $this->data['package_key']=is_string($key)&&isset($packages[$key])?$key:'';
        $this->data['selected_package']=$this->data['package_key']!==''?$packages[$key]:null;
        $token=$this->session->userdata('public_appointment_csrf');
        if(!is_string($token)||!preg_match('/^[a-f0-9]{64}$/D',$token)){ $token=bin2hex(random_bytes(32)); $this->session->set_userdata('public_appointment_csrf',$token); }
        $this->data['appointment_csrf']=$token;
        $this->output->set_header('Cache-Control: no-store, private');
        $this->data['page'] = $this->page_data('Book an Appointment', 'Request an appointment with a Medimine doctor. The team will confirm the arrangements.');
        $this->load_theme('doctor_appointment');
    }

    public function submit_appointment()
    {
        if($this->input->method(true)!=='POST'){ $this->output->set_status_header(405)->set_header('Allow: POST')->set_output('Please use the appointment request form.'); return; }
        $token=$this->input->post('appointment_csrf',false);
        $expected=$this->session->userdata('public_appointment_csrf');
        if(!is_string($token)||!is_string($expected)||!hash_equals($expected,$token)) { $this->output->set_status_header(403)->set_output('Your form has expired. Please reopen the appointment page and try again.'); return; }
        $this->db->db_debug=false;
        $this->config->load('medimine_care',true);
        $packages=$this->config->item('packages','medimine_care');
        $key=$this->input->post('requested_package',true);
        $key=is_string($key)&&isset($packages[$key])?$key:'';
        $this->load->model('Patient_registration_model','appointment_guard');
        if(!$this->appointment_guard->consume_limit('appointment-request',$this->input->ip_address(),10,15)){ $this->output->set_status_header(429)->set_output('Too many requests. Please try again later or call Medimine.'); return; }

        $doctor_id = (int) $this->input->post('doctor_id', true);
        $doctor = $this->doctor_query()->where('staff.id', $doctor_id)->get()->row_array();
        if (!$doctor) {
            show_404();
        }

        $this->load->library('form_validation');
        $this->form_validation->set_rules('patient_name', 'Patient name', 'required|trim|max_length[100]');
        $this->form_validation->set_rules('gender', 'Gender', 'required|in_list[male,female,others]');
        $this->form_validation->set_rules('phone', 'Phone', 'required|trim|max_length[32]');
        $this->form_validation->set_rules('date_appointment', 'Appointment date', 'required');

        if (!$this->form_validation->run()) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('doctors/appointment/' . $doctor_id.($key!==''?'?package='.rawurlencode($key):''));
        }

        $gender = strtolower(trim((string) $this->input->post('gender', true)));
        if (!in_array($gender, array('male', 'female', 'others'), true)) {
            $gender = 'male';
        }
        $age_year = (int) $this->input->post('age_year', true);
        $age_month = (int) $this->input->post('age_month', true);
        $age_day = (int) $this->input->post('age_day', true);

        $date_input=$this->input->post('date_appointment',true);
        $date=is_string($date_input)?DateTimeImmutable::createFromFormat('!Y-m-d\TH:i',$date_input,new DateTimeZone('Asia/Dhaka')):false;
        if(!$date||$date->format('Y-m-d\TH:i')!==$date_input||$date->getTimestamp()<time()-60||$age_year<0||$age_year>120||$age_month<0||$age_month>12||$age_day<0||$age_day>31){
            $this->session->set_flashdata('error','Please check the preferred date/time and patient age.');
            redirect('doctors/appointment/'.$doctor_id.($key!==''?'?package='.rawurlencode($key):'')); return;
        }
        $description=(string)$this->input->post('description',true);
        if($key!=='') $description='Requested package: '.$packages[$key]['name'].' (published price BDT '.$packages[$key]['price'].'). '.$description;
        $saved=$this->db->insert('patient_appointment', array(
            'doctor_id' => $doctor_id,
            'department_id' => (int) $doctor['department_id'],
            'patient_name' => $this->input->post('patient_name', true),
            'age' => $age_year > 0 ? $age_year : 0,
            'year' => $age_year,
            'month' => $age_month,
            'day' => $age_day,
            'gender' => $gender,
            'phone' => $this->input->post('phone', true),
            'email' => $this->input->post('email', true),
            'description' => mb_substr($description,0,4000),
            'date_appointment' => $date->format('Y-m-d H:i:s'),
            'status' => 'pending',
            'method_appointment' => 'Online',
            'created_at' => date('Y-m-d H:i:s'),
            'created_by' => 0,
            'updated_at' => date('Y-m-d H:i:s'),
            'updated_by' => 0
        ));

        if(!$saved){ log_message('error','Public appointment request could not be saved.'); $this->session->set_flashdata('error','We could not save your request. Please try again or call Medimine.'); }
        else { $this->session->set_flashdata('success','Your appointment request (reference #'.(int)$this->db->insert_id().') was submitted and is pending confirmation.'); }

        redirect('doctors/appointment/' . $doctor_id.($key!==''?'?package='.rawurlencode($key):''));
    }

    private function doctor_query()
    {
        $this->db->select('staff.id, staff.name, staff.surname, staff.image, staff.note, staff.specialist, staff.qualification, staff.work_exp, staff.specialization, staff_designation.designation, department.id as department_id')
            ->select("REPLACE(department.department_name, ' (24/7)', '') as department",false)
            ->from('staff')
            ->join('staff_designation', 'staff_designation.id = staff.staff_designation_id', 'left')
            ->join('department', 'department.id = staff.department_id', 'left')
            ->join('staff_roles', 'staff_roles.staff_id = staff.id', 'inner')
            ->where('staff_roles.role_id', 3)
            ->where('staff.is_active', 1)
            ->order_by('staff.name', 'asc')
            ->group_by('staff.id');
            
        $search = trim((string) $this->input->get('search', true));
        $department_id = (int) $this->input->get('department_id', true);
        
        if ($search !== '') {
            $this->db->group_start()
                ->like('staff.name', $search)
                ->or_like('staff.surname', $search)
                ->or_like('staff_designation.designation', $search)
                ->or_like('department.department_name', $search)
                ->or_like('staff.specialist', $search)
                ->or_like('staff.specialization', $search)
                ->or_like('staff.qualification', $search)
                ->group_end();
        }
        
        if ($department_id > 0) {
            $this->db->where('department.id', $department_id);
        }
        
        return $this->db;
    }

    private function page_data($title, $description)
    {
        return array(
            'title' => $title, 
            'meta_title' => $title, 
            'meta_keyword' => 'Medimine doctors, specialists, healthcare', 
            'meta_description' => $description
        );
    }
}