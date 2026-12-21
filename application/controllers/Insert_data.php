<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Insert_data extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // Standard helpers and libraries
        $this->load->helper(['url', 'form']);
        $this->load->library(['session', 'form_validation', 'pagination']);
        
        // Use Uppercase for the Model to match Linux filename
        $this->load->model('Insert_data_model'); 
        
        date_default_timezone_set('Asia/Dhaka'); 
    }

    /**
     * Main Form Page
     */
    public function index() {
        $data['title'] = 'SHIP | Health Record Entry';
        $data['active_menu'] = 'insert_data';
        
        // Fetch last 5 records using the model
        $data['recent_data'] = $this->Insert_data_model->get_recent_records(5);
        
        $this->load->view('ship/header', $data);
        $this->load->view('ship/sidebar', $data);
        $this->load->view('ship/insert_data', $data);
    }

    /**
     * Student List with Pagination
     */
    public function students($offset = 0) {
        $limit = 15; 
        
        // Pagination Config
        $config['base_url'] = base_url('insert_data/students');
        $config['total_rows'] = $this->db->where('patient_type', 'SHIP')->count_all_results('patients');
        $config['per_page'] = $limit;
        $config['uri_segment'] = 3;
        
        // Styling pagination for Bootstrap 4/5
        $config['full_tag_open'] = '<ul class="pagination justify-content-center">';
        $config['full_tag_close'] = '</ul>';
        $config['num_tag_open'] = '<li class="page-item">';
        $config['num_tag_close'] = '</li>';
        $config['cur_tag_open'] = '<li class="page-item active"><a class="page-link">';
        $config['cur_tag_close'] = '</a></li>';
        $config['next_tag_open'] = '<li class="page-item">';
        $config['next_tag_close'] = '</li>';
        $config['prev_tag_open'] = '<li class="page-item">';
        $config['prev_tag_close'] = '</li>';
        $config['attributes'] = array('class' => 'page-link');

        $this->pagination->initialize($config);

        // Fetch Data
        $this->db->where('patient_type', 'SHIP');
        $this->db->limit($limit, $offset);
        $data['students'] = $this->db->get('patients')->result_array();
        
        $data['pagination'] = $this->pagination->create_links();
        $data['title'] = 'SHIP | Student List';
        $data['active_menu'] = 'student_list';

        $this->load->view('ship/header', $data);
        $this->load->view('ship/sidebar', $data);
        $this->load->view('ship/students', $data);
    }

    /**
     * Save Health Entry
     */
    public function save() {
        $this->form_validation->set_rules('medimine_id', 'Medimine ID', 'required|trim');
        $this->form_validation->set_rules('month', 'Assessment Month', 'required');
        $this->form_validation->set_rules('cc', 'Chief Complaints', 'required|trim');
        $this->form_validation->set_rules('treatment', 'Treatment', 'required|trim');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error_message', validation_errors());
            redirect('insert_data');
        } else {
            $admin_session = $this->session->userdata('admin');
            $created_by = (isset($admin_session['id']) && $admin_session['id'] > 0) ? $admin_session['id'] : 1;

            $insert_data = [
                
                'medimine_id'  => $this->input->post('medimine_id', TRUE),
                'investigation'  => $this->input->post('investigation', TRUE),
                'patient_id'  => $this->input->post('patient_id', TRUE),
                'height'  => $this->input->post('height', TRUE),
                'weight'  => $this->input->post('weight', TRUE),
                'doctor_name'  => $this->input->post('doctor_name', TRUE) ?: 'N/A', 
                'month'        => $this->input->post('month', TRUE),
                'cc'           => $this->input->post('cc', TRUE),
                'treatment'    => $this->input->post('treatment', TRUE),
                'doctor_sign'  => $this->input->post('doctor_sign', TRUE) ?: '', 
                'create_at'    => date('Y-m-d H:i:s'),
                'create_by'    => $created_by
            ];

            if ($this->Insert_data_model->insert_ship_data($insert_data)) {
                $this->session->set_flashdata('message', 'Record saved successfully!');
                redirect('insert_data');
            } else {
                $db_error = $this->db->error();
                $this->session->set_flashdata('error_message', 'Database Error: ' . $db_error['message']);
                redirect('insert_data');
            }
        }
    }

    

    /**
     * AJAX Live Search
     */
 public function fetch_student_live()
{
    if (!$this->input->is_ajax_request()) {
        exit('No direct access allowed');
    }

    $id = trim($this->input->post('medimine_id'));

    $this->db->select('*');
    $this->db->from('patients');
    $this->db->where('medimine_id', $id);
    $this->db->where('patient_type', 'SHIP');
    $this->db->where('is_active', 'yes');
    $this->db->limit(1);

    $query = $this->db->get();

    if ($query->num_rows() === 1) {
        echo json_encode([
            'success' => true,
            'patient' => $query->row_array()
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'No active SHIP student found'
        ]);
    }
}


}


