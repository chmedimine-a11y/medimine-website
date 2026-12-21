<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Students_profile extends CI_Controller {

    public function __construct() {
        parent::__construct();
        
        // Load libraries and models
        $this->load->library(['session', 'upload']);
        $this->load->helper(['url', 'file', 'form', 'directory']);
        $this->load->model('Ship_project_modle');

        // SESSION PROTECTION: Redirect if not a student
        if (!$this->session->userdata('logged_in') || $this->session->userdata('user_type') !== 'student') {
            redirect('ship_auth'); 
            exit;
        }
    }

    /**
     * Private helper to render views with Sidebar and Header
     */
    private function _render($view_path, $data = []) {
        $student_id = $this->session->userdata('user_id');
        
        // Always fetch student profile data to display in sidebar/header
        $data['student'] = $this->db->get_where('patients', array('id' => $student_id))->row_array();
        
        // Combine all parts of the professional layout
        $this->load->view('students/header', $data);
        $this->load->view('students/sidebar', $data);
        $this->load->view('students/' . $view_path, $data);
        $this->load->view('students/footer', $data);
    }

    // --- VIEW PROFILE ---
    public function view_profile() {
        $data['title'] = "My Profile";
        $this->_render('view_profile', $data);
    }

    // --- UPDATE PROFILE IMAGE (AJAX) ---
    public function update_profile_image() {
        $student_id = $this->session->userdata('user_id');
        
        // Check if it's an AJAX request
        $is_ajax = $this->input->is_ajax_request();
        
        // Get absolute path to uploads folder - FIXED PATH
        $upload_path = APPPATH . '../uploads/profiles/';
        
        // Create directory recursively with proper permissions
        if (!is_dir($upload_path)) {
            mkdir($upload_path, 0755, true);
            
            // Create index.html to prevent directory listing
            $index_content = '<!DOCTYPE html><html><head><title>403 Forbidden</title></head><body><p>Directory access is forbidden.</p></body></html>';
            file_put_contents($upload_path . 'index.html', $index_content);
            
            // Create .htaccess for extra security
            $htaccess_content = "Options -Indexes\nDeny from all";
            file_put_contents($upload_path . '.htaccess', $htaccess_content);
        }
        
        // Debug: Check if directory exists and is writable
        if (!is_dir($upload_path)) {
            $error = "Failed to create upload directory: " . $upload_path;
            $this->_return_error($error, $is_ajax);
            return;
        }
        
        if (!is_writable($upload_path)) {
            $error = "Upload directory is not writable: " . $upload_path;
            $this->_return_error($error, $is_ajax);
            return;
        }
        
        // Configure upload
        $config['upload_path']   = $upload_path;
        $config['allowed_types'] = 'jpg|jpeg|png|gif|webp';
        $config['max_size']      = 2048; // 2MB
        $config['max_width']     = 2000;
        $config['max_height']    = 2000;
        $config['file_name']     = 'profile_' . $student_id . '_' . time();
        $config['overwrite']     = false;
        
        $this->upload->initialize($config);
        
        // Check if file was uploaded
        if (!isset($_FILES['profile_pic']) || empty($_FILES['profile_pic']['name'])) {
            $error = 'Please select an image file to upload';
            $this->_return_error($error, $is_ajax);
            return;
        }
        
        if ($_FILES['profile_pic']['error'] !== UPLOAD_ERR_OK) {
            $error = $this->_get_upload_error($_FILES['profile_pic']['error']);
            $this->_return_error($error, $is_ajax);
            return;
        }
        
        // Attempt upload
        if (!$this->upload->do_upload('profile_pic')) {
            $error = strip_tags($this->upload->display_errors());
            $this->_return_error($error, $is_ajax);
            return;
        }
        
        // Upload successful
        $upload_data = $this->upload->data();
        $filename = $upload_data['file_name'];
        
        // Delete old profile image if exists (except default)
        $old_image = $this->db->select('image')
                             ->where('id', $student_id)
                             ->get('patients')
                             ->row()
                             ->image;
        
        if ($old_image && $old_image != 'default.jpg' && file_exists($upload_path . $old_image)) {
            @unlink($upload_path . $old_image);
        }
        
        // Update database
        $update_data = [
            'image' => $filename,
            'updated_at' => date('Y-m-d H:i:s')
        ];
        
        $this->db->where('id', $student_id)->update('patients', $update_data);
        
        // Prepare response
        $new_image_url = base_url('uploads/profiles/' . $filename . '?t=' . time());
        
        if ($is_ajax) {
            echo json_encode([
                'status' => 'success',
                'message' => 'Profile picture updated successfully!',
                'new_path' => $new_image_url,
                'filename' => $filename
            ]);
        } else {
            $this->session->set_flashdata('success', 'Profile picture updated successfully!');
            redirect('students_profile/view_profile');
        }
    }
    
    // --- HELPER: RETURN ERROR ---
    private function _return_error($error, $is_ajax = true) {
        if ($is_ajax) {
            echo json_encode([
                'status' => 'error',
                'message' => $error
            ]);
        } else {
            $this->session->set_flashdata('error', $error);
            redirect('students_profile/view_profile');
        }
    }
    
    // --- HELPER: GET UPLOAD ERROR MESSAGE ---
    private function _get_upload_error($error_code) {
        $errors = [
            UPLOAD_ERR_INI_SIZE => 'The uploaded file exceeds the upload_max_filesize directive in php.ini',
            UPLOAD_ERR_FORM_SIZE => 'The uploaded file exceeds the MAX_FILE_SIZE directive that was specified in the HTML form',
            UPLOAD_ERR_PARTIAL => 'The uploaded file was only partially uploaded',
            UPLOAD_ERR_NO_FILE => 'No file was uploaded',
            UPLOAD_ERR_NO_TMP_DIR => 'Missing a temporary folder',
            UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk',
            UPLOAD_ERR_EXTENSION => 'A PHP extension stopped the file upload'
        ];
        
        return $errors[$error_code] ?? 'Unknown upload error';
    }

    // --- DASHBOARD ---
    public function dashboard() {
        $data['title'] = "Student Dashboard";
        $this->_render('Ship_dashboard', $data);
    }

    // --- MY REPORT (FIXED) ---
    public function my_report() {
        $student_id = $this->session->userdata('user_id');
        $data['title'] = "Medical Reports";
        
        // Initialize reports as empty array
        $data['reports'] = [];
        
        try {
            // Check if ship_data table exists (where the data actually is)
            if ($this->db->table_exists('ship_data')) {
                // Fetch data from ship_data table - this is where your data is
                $this->db->select('*');
                $this->db->from('ship_data');
                $this->db->where('patient_id', $student_id);
                $this->db->order_by('create_at', 'DESC');
                
                $query = $this->db->get();
                
                if ($query !== false) {
                    if ($query->num_rows() > 0) {
                        $data['reports'] = $query->result_array();
                        
                        // Debug output (remove in production)
                        // echo "<!-- Found " . count($data['reports']) . " reports in ship_data table -->";
                        // echo "<!-- First report: " . print_r($data['reports'][0], true) . " -->";
                    } else {
                        // Also check pathology_reports table as fallback
                        if ($this->db->table_exists('pathology_reports')) {
                            $this->db->select('*');
                            $this->db->from('pathology_reports');
                            $this->db->where('patient_id', $student_id);
                            $this->db->order_by('created_at', 'DESC');
                            
                            $query2 = $this->db->get();
                            if ($query2 !== false && $query2->num_rows() > 0) {
                                $data['reports'] = $query2->result_array();
                            }
                        }
                    }
                }
            }
        } catch (Exception $e) {
            log_message('error', 'Exception in my_report(): ' . $e->getMessage());
        }
        
        $this->_render('my_report', $data);
    }

    public function health_record() {
        $student_id = $this->session->userdata('user_id');
        
        // Initialize data arrays
        $data['vitals'] = [];
        $data['bills'] = [];
        $data['docs'] = [];
        
        // Fetch vitals data
        $vitals_query = $this->db->select('height, weight, doctor_name, cc, investigation, treatment, create_at')
                                 ->where('patient_id', $student_id)
                                 ->order_by('create_at', 'DESC')
                                 ->get('ship_data');
        
        if ($vitals_query !== false) {
            $data['vitals'] = $vitals_query->result();
        }
        
        // Fetch bills data
        $bills_query = $this->db->select('bill_no, date, doctor_name, grand_total, paid_amount, due_amount, status')
                                ->where('patient_id', $student_id)
                                ->order_by('date', 'DESC')
                                ->get('bills');
        
        if ($bills_query !== false) {
            $data['bills'] = $bills_query->result();
        }
        
        // Fetch documents data
        $docs_query = $this->db->select('document_type, file_path, description, date_upload')
                               ->where('patient_id', $student_id)
                               ->order_by('date_upload', 'DESC')
                               ->get('ship_patient_history');
        
        if ($docs_query !== false) {
            $data['docs'] = $docs_query->result();
        }
        
        $data['title'] = "Medical History";
        $this->_render('health_record', $data);
    }

    public function ship_profile() {
        $data['title'] = "SHIP Program Info";
        $this->_render('ship_profile', $data);
    }

    public function edit_profile() {
        $student_id = $this->session->userdata('user_id');
        
        if ($this->input->post()) {
            $update_data = [
                'patient_name' => $this->input->post('patient_name'),
                'mobileno' => $this->input->post('mobileno'),
                'email' => $this->input->post('email'),
                'blood_group' => $this->input->post('blood_group'),
                'father_name' => $this->input->post('father_name'),
                'father_mobile' => $this->input->post('father_mobile'),
                'mother_name' => $this->input->post('mother_name'),
                'mother_mobile' => $this->input->post('mother_mobile'),
                'guardian_name' => $this->input->post('guardian_name'),
                'guardian_mobile' => $this->input->post('guardian_mobile'),
                'address' => $this->input->post('address'),
                'permanent_address' => $this->input->post('permanent_address'),
                'present_address' => $this->input->post('present_address'),
                'known_allergies' => $this->input->post('known_allergies'),
                'note' => $this->input->post('note'),
                'updated_at' => date('Y-m-d H:i:s')
            ];
            
            $this->db->where('id', $student_id)->update('patients', $update_data);
            $this->session->set_flashdata('success', 'Profile updated successfully');
            redirect('students_profile/view_profile');
        }
        
        $data['title'] = "Update Profile";
        $this->_render('edit_profile', $data);
    }
}