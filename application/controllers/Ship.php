<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ship extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->database();
    }

    // C001-F001: Main Page Loader
    public function load_page($page = 'dashboard') {
        // C001-F001-01: Define allowed pages
        $allowed_pages = [
            'dashboard', 'registration', 'patient_list', 'student_list',
            'insert_data', 'schools', 'reports', 'settings', 'help',
            'isnert_data_ship', 'isnert_ship_additional_data_ship',
            'create_ship_programm', 'ship_manage_project', 'students_manage',
            'health_ecord_ship_chart', 'generate_card'
        ];
        
        // C001-F001-02: Validate page
        if (!in_array($page, $allowed_pages)) {
            show_404();
        }
        
        // C001-F001-03: Get page data based on page name
        $page_data = $this->get_page_data($page);
        
        // C001-F001-04: Load common layout
        $this->load_common_layout($page, $page_data);
    }
    
    // C001-F002: Get Page Data
    private function get_page_data($page) {
        $data = [];
        
        switch($page) {
            case 'dashboard':
                $data['title'] = 'SHIP Dashboard | School Health Insurance';
                $data['stats'] = $this->get_dashboard_stats();
                break;
                
            case 'patient_list':
           case 'student_list':
    $data['title'] = 'SHIP Patient List | School Health Insurance';
    $data['patients'] = $this->get_all_ship_patients();
    $data['institutes'] = $this->get_ship_institutes(); // ✅ add
    break;
                
            case 'registration':
                $data['title'] = 'Student Registration | SHIP';
                $data['schools'] = $this->get_schools_list();
                break;
                
            case 'schools':
                $data['title'] = 'Schools Management | SHIP';
                $data['schools_list'] = $this->get_all_schools();
                break;
                
            case 'reports':
                $data['title'] = 'Reports | SHIP';
                $data['report_types'] = $this->get_report_types();
                break;
                
            default:
                $data['title'] = 'SHIP | School Health Insurance';
                break;
        }
        
        return $data;
    }
    
    // C001-F003: Load Common Layout
    private function load_common_layout($page, $data) {
        // C001-F003-01: Add active menu identifier
        $data['active_menu'] = $page;
        
        // C001-F003-02: Add user data for header/sidebar
        if (!isset($data['user'])) {
            $data['user'] = [
                'name' => 'John Administrator',
                'role' => 'SHIP Admin',
                'avatar' => 'JA'
            ];
        }
        
        // C001-F003-03: Load header
        $this->load->view('ship/header', $data);
        
        // C001-F003-04: Load sidebar with active menu data
        $this->load->view('ship/sidebar', $data);
        
        // C001-F003-05: Load the specific page content
        $view_file = 'ship/' . $page;
        
        // Check if view file exists
        if (file_exists(APPPATH . 'views/' . $view_file . '.php')) {
            $this->load->view($view_file, $data);
        } else {
            // If view doesn't exist, create a basic template
            $this->load->view('ship/page_template', $data);
        }
        
      
    }
    
    // C001-F004: Common Ship View Loader
    private function load_ship_view($view, $data = []) {
        $default_data = [
            'title' => 'SHIP | School Health Insurance',
            'page_title' => ucfirst(str_replace('_', ' ', $view)),
            'user' => [
                'name' => 'John Administrator',
                'role' => 'SHIP Admin',
                'avatar' => 'JA'
            ],
            'active_menu' => $view
        ];

        $data = array_merge($default_data, $data);

        $this->load->view('ship/header', $data);
        $this->load->view('ship/sidebar', $data);
        $this->load->view('ship/' . $view, $data);
  
    }
    
    // ==================== MAIN PAGE ROUTES ====================
    
    // C001-F005: Default Dashboard Route
    public function index() {
        $this->load_page('dashboard');
    }
    
    // C001-F006: Direct Page Routes (for backward compatibility)
    public function dashboard() { $this->load_page('dashboard'); }
    public function registration() { $this->load_page('registration'); }
    public function patient_list() { $this->load_page('patient_list'); }
    public function student_list() { $this->load_page('student_list'); }
    public function insert_data() { $this->load_page('insert_data'); }
    public function schools() { $this->load_page('schools'); }
    public function reports() { $this->load_page('reports'); }
    public function settings() { $this->load_page('settings'); }
    public function help() { $this->load_page('help'); }
    
    // C001-F007: Special Pages with underscores
    public function isnert_data_ship() { $this->load_page('isnert_data_ship'); }
    public function isnert_ship_additional_data_ship() { $this->load_page('isnert_ship_additional_data_ship'); }
    public function create_ship_programm() { $this->load_page('create_ship_programm'); }
    public function ship_manage_project() { $this->load_page('ship_manage_project'); }
    public function students_manage() { $this->load_page('students_manage'); }
    public function health_ecord_ship_chart() { $this->load_page('health_ecord_ship_chart'); }
    
    // C001-F008: View Single Patient
    public function view_patient($id = null) {
        if (!$id) {
            redirect('ship/patient_list');
        }
        
        // Get patient data directly from database
        $patient = $this->get_patient_by_id($id);
        
        if (!$patient) {
            show_404();
        }
        
        $data = [
            'title' => 'Patient Details | SHIP',
            'active_menu' => 'patient_list',
            'patient' => $patient,
            'user' => [
                'name' => 'John Administrator',
                'role' => 'SHIP Admin',
                'avatar' => 'JA'
            ]
        ];
        
        $this->load_common_layout('view_patient', $data);
    }
    
    // C001-F009: Alternative Route Names
    public function students() {
        $this->load_ship_view('students', ['title' => 'Students List | SHIP']);
    }

    public function view_info($student_id = null) {
        if (!$student_id) redirect('ship/students');
        $this->load_ship_view('view_info', ['student_id' => $student_id]);
    }

    public function student_edit($student_id = null) {
        if (!$student_id) redirect('ship/students');
        $this->load_ship_view('student_edit', ['student_id' => $student_id]);
    }
    
    // ==================== GENERATE CARD METHOD ====================
    
    // C001-F010: Generate Health Card
    public function generate_card($id = null) {
        if (!$id) {
            redirect('ship/patient_list');
        }
        
        // Get patient data directly from database
        $patient = $this->get_patient_by_id($id);
        
        if (!$patient) {
            show_404();
        }
        
        // Get ship_data records for this patient using medimine_id
        $medimine_id = $patient['medimine_id'];
        $ship_data = [];
        
        try {
            $this->db->select('id, medimine_id,investigation, height, weight, doctor_name, month, 
                              cc, treatment, doctor_sign, create_at, create_by')
                    ->where('medimine_id', $medimine_id)
                    ->order_by('month', 'ASC');
            
            $query = $this->db->get('ship_data');
            
            if ($query && $query->num_rows() > 0) {
                $ship_data = $query->result_array();
            }
        } catch (Exception $e) {
            log_message('error', 'Error fetching ship_data: ' . $e->getMessage());
            $ship_data = [];
        }
        
        // Prepare data for view
        $data = [
            'title' => 'Generate Health Card | SHIP',
            'active_menu' => 'generate_card',
            'patient' => $patient,
            'ship_data' => $ship_data,
            'user' => [
                'name' => 'John Administrator',
                'role' => 'SHIP Admin',
                'avatar' => 'JA'
            ]
        ];
        
        $this->load_common_layout('generate_card', $data);
    }
    
    // C001-F023: Print Card Page
    public function print_card($id = null) {
        if (!$id) {
            // Try to get ID from POST if not in URL
            $id = $this->input->get('id') ?: $this->input->post('id');
            if (!$id) {
                redirect('ship/patient_list');
            }
        }
        
        // Get patient data directly from database
        $patient = $this->get_patient_by_id($id);
        
        if (!$patient) {
            show_404();
        }
        
        // Get ship_data records for this patient using medimine_id
        $medimine_id = $patient['medimine_id'];
        $ship_data = [];
        
        try {
            $this->db->select('id, medimine_id,investigation, height, weight, doctor_name, month, 
                              cc, treatment, doctor_sign, create_at, create_by')
                    ->where('medimine_id', $medimine_id)
                    ->order_by('month', 'ASC');
            
            $query = $this->db->get('ship_data');
            
            if ($query && $query->num_rows() > 0) {
                $ship_data = $query->result_array();
            }
        } catch (Exception $e) {
            log_message('error', 'Error fetching ship_data: ' . $e->getMessage());
            $ship_data = [];
        }
        
        // Prepare data for print view (no layout, just the print content)
        $data = [
            'title' => 'Health Card - ' . $patient['patient_name'],
            'patient' => $patient,
            'ship_data' => $ship_data
        ];
        
        // Load the print card view without header/sidebar
        $this->load->view('ship/print_card', $data);
    }
    

// Get active institutes
private function get_ship_institutes() {
    return $this->db
        ->select('id, institute')
        ->where('status', 1)
        ->order_by('institute', 'ASC')
        ->get('ship_school')
        ->result_array();
}


















    
    // ==================== DATA METHODS ====================
    
    // C001-F011: Get Dashboard Statistics
    private function get_dashboard_stats() {
        try {
            $total_students = $this->db->where(['patient_type' => 'SHIP', 'is_active' => 'yes'])
                                      ->count_all_results('patients');
            
            $active_today = $this->db->where(['patient_type' => 'SHIP', 'is_active' => 'yes'])
                                    ->where('DATE(created_at)', date('Y-m-d'))
                                    ->count_all_results('patients');
            
            // Check if ship_school table exists
            if ($this->db->table_exists('ship_school')) {
                $total_schools = $this->db->count_all('ship_school');
            } else {
                $total_schools = 0;
            }
            
            $today_registrations = $this->db->where(['patient_type' => 'SHIP'])
                                          ->where('DATE(date_entry)', date('Y-m-d'))
                                          ->count_all_results('patients');
            
            return [
                'total_students' => $total_students,
                'active_today' => $active_today,
                'total_schools' => $total_schools,
                'today_registrations' => $today_registrations
            ];
        } catch (Exception $e) {
            log_message('error', 'Error in get_dashboard_stats: ' . $e->getMessage());
            return [
                'total_students' => 0,
                'active_today' => 0,
                'total_schools' => 0,
                'today_registrations' => 0
            ];
        }
    }
    
    // C001-F012: Get All SHIP Patients
   private function get_all_ship_patients() {
    $institute = $this->input->get('institute', TRUE);

    $this->db->select('id, patient_name, guardian_mobile, institute_name, class, roll,
                       student_id, medimine_id, gender, age, blood_group, created_at')
             ->from('patients')
             ->where([
                 'patient_type' => 'SHIP',
                 'is_active' => 'yes'
             ]);

    if (!empty($institute)) {
        $this->db->where('institute_name', $institute);
    }

    $this->db->order_by('created_at', 'DESC');

    return $this->db->get()->result_array();
}

    
    // C001-F013: Get Patient by ID
    private function get_patient_by_id($id) {
        try {
            $this->db->where('id', $id);
            $query = $this->db->get('patients');
            
            if ($query && $query->num_rows() > 0) {
                return $query->row_array();
            }
            
            return false;
        } catch (Exception $e) {
            log_message('error', 'Error in get_patient_by_id: ' . $e->getMessage());
            return false;
        }
    }
    
    // C001-F014: Get Schools List
    private function get_schools_list() {
        try {
            // First check if the table exists
            if (!$this->db->table_exists('ship_school')) {
                log_message('error', 'Table ship_school does not exist');
                return [];
            }
            
            $this->db->select('id, school_name, address, contact_person, contact_number');
            
            // Check if status column exists
            $fields = $this->db->list_fields('ship_school');
            if (in_array('status', $fields)) {
                $this->db->where('status', 1);
            }
            
            $this->db->order_by('school_name', 'ASC');
            
            $query = $this->db->get('ship_school');
            
            if ($query === FALSE) {
                $error = $this->db->error();
                log_message('error', 'Database error in get_schools_list: ' . $error['message']);
                return [];
            }
            
            return $query->result_array();
        } catch (Exception $e) {
            log_message('error', 'Exception in get_schools_list: ' . $e->getMessage());
            return [];
        }
    }
    
    // C001-F015: Get All Schools
    private function get_all_schools() {
        try {
            // Check if table exists
            if (!$this->db->table_exists('ship_school')) {
                log_message('error', 'Table ship_school does not exist in get_all_schools');
                return [];
            }
            
            $query = $this->db->get('ship_school');
            
            if ($query === FALSE) {
                $error = $this->db->error();
                log_message('error', 'Database error in get_all_schools: ' . $error['message']);
                return [];
            }
            
            return $query->result_array();
        } catch (Exception $e) {
            log_message('error', 'Exception in get_all_schools: ' . $e->getMessage());
            return [];
        }
    }
    
    // C001-F016: Get Report Types
    private function get_report_types() {
        return [
            'student_report' => 'Student Report',
            'school_report' => 'School Report',
            'health_report' => 'Health Report',
            'insurance_report' => 'Insurance Report'
        ];
    }
    
    // ==================== AJAX METHODS ====================
    
    // C001-F017: Search Students
    public function search_global() {
        header('Content-Type: application/json');
        $response = ['success' => false, 'data' => []];
        $search_term = $this->input->post('search_term', TRUE);
        
        if (!$search_term) { 
            echo json_encode($response); 
            return; 
        }

        try {
            $this->db->select('id, patient_name, father_name, mother_name, guardian_mobile, 
                               father_mobile, institute_name, class, section, group_name, 
                               roll, student_id, medimine_id, gender, age, blood_group')
                     ->from('patients')
                     ->where(['patient_type' => 'SHIP', 'is_active' => 'yes'])
                     ->group_start()
                     ->like('roll', $search_term)
                     ->or_like('medimine_id', $search_term)
                     ->or_like('student_id', $search_term)
                     ->or_like('patient_name', $search_term)
                     ->or_like('father_name', $search_term)
                     ->or_like('mother_name', $search_term)
                     ->or_like('guardian_name', $search_term)
                     ->or_like('institute_name', $search_term)
                     ->group_end()
                     ->order_by('patient_name', 'ASC')
                     ->limit(15);
            
            $query = $this->db->get();
            
            if ($query === FALSE) {
                $error = $this->db->error();
                $response['message'] = 'Database error: ' . $error['message'];
                echo json_encode($response);
                return;
            }
            
            if ($query->num_rows() > 0) {
                $response = ['success' => true, 'data' => $query->result_array()];
            }
        } catch (Exception $e) {
            $response['message'] = 'Error: ' . $e->getMessage();
            log_message('error', 'Error in search_global: ' . $e->getMessage());
        }
        
        echo json_encode($response);
    }

    // C001-F018: Get Single Student Details
    public function get_student_details($id) {
        header('Content-Type: application/json');
        
        try {
            $this->db->where(['id' => $id, 'patient_type' => 'SHIP']);
            $query = $this->db->get('patients');
            
            if ($query === FALSE) {
                $error = $this->db->error();
                echo json_encode(['success' => false, 'message' => 'Database error: ' . $error['message']]);
                return;
            }
            
            if ($query->num_rows()) {
                echo json_encode(['success' => true, 'data' => $query->row_array()]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Student not found']);
            }
        } catch (Exception $e) {
            log_message('error', 'Error in get_student_details: ' . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'Error retrieving student details']);
        }
    }

    // C001-F019: Get SHIP Stats (AJAX)
    public function get_stats() {
        header('Content-Type: application/json');
        
        try {
            $today = date('Y-m-d');

            $total_students = $this->db->where(['patient_type' => 'SHIP', 'is_active' => 'yes'])
                                      ->count_all_results('patients');
            
            $active_today = $this->db->where(['patient_type' => 'SHIP', 'is_active' => 'yes'])
                                    ->where('DATE(created_at)', $today)
                                    ->count_all_results('patients');
            
            // Check if ship_school table exists
            $total_schools = 0;
            if ($this->db->table_exists('ship_school')) {
                $total_schools = $this->db->where('status', 1)->count_all_results('ship_school');
            }
            
            $today_registrations = $this->db->where(['patient_type' => 'SHIP'])
                                          ->where('DATE(date_entry)', $today)
                                          ->count_all_results('patients');

            echo json_encode([
                'success' => true,
                'data' => compact('total_students', 'active_today', 'total_schools', 'today_registrations')
            ]);
        } catch (Exception $e) {
            log_message('error', 'Error in get_stats: ' . $e->getMessage());
            echo json_encode([
                'success' => false,
                'message' => 'Error retrieving statistics',
                'data' => [
                    'total_students' => 0,
                    'active_today' => 0,
                    'total_schools' => 0,
                    'today_registrations' => 0
                ]
            ]);
        }
    }

    // C001-F020: Save Student (Add/Edit)
    public function save_student() {
        header('Content-Type: application/json');
        $response = ['success' => false, 'message' => '', 'medimine_id' => ''];

        try {
            $medimine_id = trim($this->input->post('medimine_id', TRUE));
            
            // Generate new Medimine ID if not provided
            if (!$medimine_id) $medimine_id='AUTO';

            $data = [
                'patient_name' => trim($this->input->post('patient_name', TRUE)),
                'father_name' => trim($this->input->post('father_name', TRUE)),
                'father_mobile' => trim($this->input->post('father_mobile', TRUE)),
                'mother_name' => trim($this->input->post('mother_name', TRUE)),
                'mother_mobile' => trim($this->input->post('mother_mobile', TRUE)),
                'guardian_name' => trim($this->input->post('guardian_name', TRUE)),
                'guardian_mobile' => trim($this->input->post('guardian_mobile', TRUE)),
                'institute_id' => $this->input->post('institute_id', TRUE),
                'institute_name' => trim($this->input->post('institute_name', TRUE)),
                'class' => $this->input->post('class', TRUE),
                'section' => $this->input->post('section', TRUE),
                'group_name' => $this->input->post('group_name', TRUE),
                'roll' => $this->input->post('roll', TRUE),
                'student_id' => trim($this->input->post('student_id', TRUE)),
                'blood_group' => $this->input->post('blood_group', TRUE),
                'dob' => $this->input->post('dob', TRUE),
                'gender' => $this->input->post('gender', TRUE),
                'permanent_address' => trim($this->input->post('permanent_address', TRUE)),
                'present_address' => trim($this->input->post('present_address', TRUE)),
                'medimine_id' => $medimine_id,
                'patient_type' => $this->input->post('patient_type', TRUE) ?: 'SHIP',
                'date_entry' => $this->input->post('date_entry', TRUE) ?: date('Y-m-d'),
                'age' => $this->input->post('age', TRUE) ?: 0,
                'mobileno' => trim($this->input->post('guardian_mobile', TRUE)),
                'address' => trim($this->input->post('present_address', TRUE)),
                'is_active' => 'yes',
                'lang_id' => 1,
                'organisation_id' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ];

            $student_id = $this->input->post('student_id_edit', TRUE);
            
            if ($student_id) {
                // Update existing student
                $this->db->where(['id' => $student_id, 'patient_type' => 'SHIP']);
                $result = $this->db->update('patients', $data);
                
                if ($result) {
                    $response = [
                        'success' => true,
                        'message' => 'Student updated successfully!',
                        'medimine_id' => $medimine_id
                    ];
                } else {
                    $error = $this->db->error();
                    $response['message'] = 'Update failed: ' . $error['message'];
                }
            } else {
                // Insert new student
                $result = $this->db->insert('patients', $data);
                $saved_id=$this->db->insert_id();
                if ($result) $medimine_id=$this->db->select('medimine_id')->get_where('patients',array('id'=>$saved_id))->row()->medimine_id;
                
                if ($result) {
                    $response = [
                        'success' => true,
                        'message' => 'Student registered successfully!',
                        'medimine_id' => $medimine_id,
                        'insert_id' => $saved_id
                    ];
                } else {
                    $error = $this->db->error();
                    $response['message'] = 'Insert failed: ' . $error['message'];
                }
            }
        } catch (Exception $e) {
            log_message('error', 'Error in save_student: ' . $e->getMessage());
            $response['message'] = 'Error: ' . $e->getMessage();
        }

        echo json_encode($response);
    }

    // C001-F021: Delete Student
    public function delete_student() {
        header('Content-Type: application/json');
        $response = ['success' => false, 'message' => 'Student ID required'];
        
        try {
            $student_id = $this->input->post('student_id', TRUE);
            
            if ($student_id) {
                unset($data['medimine_id']);
                $existing=$this->db->select('medimine_id')->get_where('patients',array('id'=>$student_id,'patient_type'=>'SHIP'))->row_array();
                if (!$existing) throw new Exception('Student not found');
                $medimine_id=$existing['medimine_id'];
                $this->db->where(['id' => $student_id, 'patient_type' => 'SHIP']);
                $result = $this->db->update('patients', [
                    'is_active' => 'no',
                    'updated_at' => date('Y-m-d H:i:s')
                ]);
                
                if ($result) {
                    $response = ['success' => true, 'message' => 'Student deleted successfully'];
                } else {
                    $error = $this->db->error();
                    $response['message'] = 'Delete failed: ' . $error['message'];
                }
            }
        } catch (Exception $e) {
            log_message('error', 'Error in delete_student: ' . $e->getMessage());
            $response['message'] = 'Error: ' . $e->getMessage();
        }
        
        echo json_encode($response);
    }
    
     public function generate_idcard()
{
    $patients = $this->db
        ->select('id, patient_name, medimine_id, institute_name, class, roll, image')
        ->where([
            'patient_type' => 'SHIP',
            'is_active'    => 'yes'
        ])
        ->order_by('medimine_id', 'ASC')
        ->get('patients')
        ->result_array();

    $data = [
        'title'       => 'Generate ID Cards | SHIP',
        'active_menu' => 'generate_idcard',
        'patients'    => $patients
    ];

    $this->load_common_layout('generate_idcard', $data);
}


public function edit_patient($id = null) {
    if (!$id) {
        redirect('ship/patient_list');
    }
    
    // Get patient data
    $patient = $this->get_patient_by_id($id);
    
    if (!$patient) {
        show_404();
    }
    
    // Get schools for dropdown
    $schools = $this->get_schools_list();
    
    $data = [
        'title' => 'Edit Patient | SHIP',
        'active_menu' => 'patient_list',
        'patient' => $patient,
        'schools' => $schools,
        'user' => [
            'name' => 'John Administrator',
            'role' => 'SHIP Admin',
            'avatar' => 'JA'
        ]
    ];
    
    $this->load_common_layout('edit_patient', $data);
}

    // C001-F022: Debug method to check database tables
    public function check_tables() {
        // This method can be called temporarily to debug table issues
        echo "Checking database tables:<br>";
        echo "patients table exists: " . ($this->db->table_exists('patients') ? 'YES' : 'NO') . "<br>";
        echo "ship_school table exists: " . ($this->db->table_exists('ship_school') ? 'YES' : 'NO') . "<br>";
        
        if ($this->db->table_exists('ship_school')) {
            echo "<br>ship_school table fields:<br>";
            $fields = $this->db->list_fields('ship_school');
            foreach ($fields as $field) {
                echo "- " . $field . "<br>";
            }
        }
    }

}