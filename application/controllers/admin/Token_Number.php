<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Token_Number extends Admin_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->database();
        $this->load->helper(['url', 'form']);
        $this->load->library(['session', 'form_validation', 'pagination']);
    }

    /**
     * Display entry page and token history with pagination
     */
    public function index($offset = 0) {
        $data['title'] = 'Token Number Management';

        // Fetch logged in staff info
        $current_staff = $this->getCurrentStaffInfo();
        $data['current_staff'] = $current_staff;

        // Pagination Configuration
        $config['base_url'] = site_url('admin/Token_Number/index');
        $config['total_rows'] = $this->db->count_all('token_code');
        $config['per_page'] = 50;
        $config['uri_segment'] = 4;

        // Bootstrap 4 Pagination Markup
        $config['full_tag_open']   = '<ul class="pagination pagination-sm m-0 float-right">';
        $config['full_tag_close']  = '</ul>';
        $config['num_tag_open']    = '<li class="page-item">';
        $config['num_tag_close']   = '</li>';
        $config['cur_tag_open']    = '<li class="page-item active"><a class="page-link" href="#">';
        $config['cur_tag_close']   = '</a></li>';
        $config['next_tag_open']   = '<li class="page-item">';
        $config['next_tag_close']  = '</li>';
        $config['prev_tag_open']   = '<li class="page-item">';
        $config['prev_tag_close']  = '</li>';
        $config['first_tag_open']  = '<li class="page-item">';
        $config['first_tag_close'] = '</li>';
        $config['last_tag_open']   = '<li class="page-item">';
        $config['last_tag_close']  = '</li>';
        $config['attributes']      = array('class' => 'page-link');

        $this->pagination->initialize($config);

        // Fetch tokens with staff details using LEFT JOIN (50 per page, latest entries first)
        $this->db->select("token_code.*, COALESCE(NULLIF(CONCAT_WS(' ', staff.name, staff.surname), ''), staff.employee_id, 'System') AS staff_name, staff.employee_id", FALSE);
        $this->db->from('token_code');
        $this->db->join('staff', 'staff.id = token_code.created_by', 'left');
        $this->db->order_by('token_code.id', 'DESC');
        $this->db->limit($config['per_page'], $offset);
        $data['tokens'] = $this->db->get()->result_array();

        $data['pagination'] = $this->pagination->create_links();
        $data['offset']     = (int)$offset;

        $this->load->view('layout/header', $data);
        $this->load->view('admin/survey/entry_token', $data);
        $this->load->view('layout/footer');
    }

    /**
     * Insert or update token number
     */
    public function save() {
        $this->form_validation->set_rules('token_number', 'Token Number', 'required|trim');
        $this->form_validation->set_rules('less_amount', 'Less Amount', 'required|trim');
        $this->form_validation->set_rules('date_issued', 'Date Issued', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
        } else {
            $id = $this->input->post('id');
            $current_staff = $this->getCurrentStaffInfo();
            $created_by = $current_staff['id'];

            $data = [
                'token_number' => $this->input->post('token_number'),
                'date_issued'  => $this->input->post('date_issued'),
                'less_amount'  => $this->input->post('less_amount'),
                'created_by'   => $created_by
            ];

            if (!empty($id)) {
                $this->db->where('id', $id)->update('token_code', $data);
                $this->session->set_flashdata('success', 'Token updated successfully.');
            } else {
                $data['created_at'] = date('Y-m-d H:i:s');
                $this->db->insert('token_code', $data);
                $this->session->set_flashdata('success', 'Token saved successfully.');
            }
        }
        redirect('admin/Token_Number');
    }

    /**
     * Delete token record
     */
    public function delete($id) {
        if ($id) {
            $this->db->where('id', $id)->delete('token_code');
            $this->session->set_flashdata('success', 'Token deleted successfully.');
        }
        redirect('admin/Token_Number');
    }

    /**
     * Get active logged-in staff info
     */
    private function getCurrentStaffInfo() {
        $admin_session = $this->session->userdata('admin');
        $staff_id = 0;
        $staff_data = null;

        if ($admin_session && isset($admin_session['id'])) {
            $staff_id = $admin_session['id'];
        } else {
            $user_session = $this->session->userdata('user');
            if ($user_session && isset($user_session['staff_id'])) {
                $staff_id = $user_session['staff_id'];
            } else {
                $userdata = $this->customlib->getUserData();
                if ($userdata && isset($userdata['id'])) {
                    $staff_id = $userdata['id'];
                }
            }
        }

        if ($staff_id > 0) {
            $this->db->where('id', $staff_id);
            $query = $this->db->get('staff');
            $staff_data = $query->row_array();
        }

        if (!$staff_data && $admin_session && isset($admin_session['user_id'])) {
            $this->db->where('user_id', $admin_session['user_id']);
            $query = $this->db->get('staff');
            $staff_data = $query->row_array();
            if ($staff_data) {
                $staff_id = $staff_data['id'];
            }
        }

        if (!$staff_data) {
            return array(
                'id' => 0,
                'name' => 'System',
                'surname' => '',
                'full_name' => 'System User',
                'employee_id' => 'N/A',
                'role' => 'System',
                'email' => 'system@localhost',
                'contact_no' => '',
                'department_id' => null,
                'staff_designation_id' => null,
                'image' => ''
            );
        }

        $full_name = trim(($staff_data['name'] ?? '') . ' ' . ($staff_data['surname'] ?? ''));
        if (empty($full_name)) {
            $full_name = $staff_data['email'] ?? 'Staff';
        }

        return array(
            'id' => (int)$staff_id,
            'name' => $staff_data['name'] ?? '',
            'surname' => $staff_data['surname'] ?? '',
            'full_name' => $full_name,
            'employee_id' => $staff_data['employee_id'] ?? 'N/A',
            'role' => $staff_data['role'] ?? 'Staff',
            'email' => $staff_data['email'] ?? '',
            'contact_no' => $staff_data['contact_no'] ?? '',
            'department_id' => $staff_data['department_id'] ?? null,
            'staff_designation_id' => $staff_data['staff_designation_id'] ?? null,
            'image' => $staff_data['image'] ?? ''
        );
    }
}