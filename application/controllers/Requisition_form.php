<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Requisition_form extends Admin_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->library('session');
        $this->load->library('form_validation');
        $this->load->helper(array('form', 'url'));
        $this->load->database();
    }

    // 1. Create Requisition Form View
    public function index() {
        $data['staff'] = $this->getCurrentStaffInfo();
        
        // Active Departments Query
        $this->db->group_start();
        $this->db->where('is_active', 1);
        $this->db->or_where('is_active', '1');
        $this->db->or_where('is_active', 'yes');
        $this->db->group_end();
        
        $dept_query = $this->db->get('department');
        $data['departments'] = ($dept_query) ? $dept_query->result_array() : array();

        // Fallback: If no active department found, load all
        if (empty($data['departments'])) {
            $all_dept = $this->db->get('department');
            $data['departments'] = ($all_dept) ? $all_dept->result_array() : array();
        }

        $this->load->view('layout/header', $data);
        $this->load->view('staff/staff_requsition_form', $data);
        $this->load->view('layout/footer', $data);
    }

    // 2. Requisition List View (Includes Specification Items via JOIN)
    public function requisition_list() {
        $data['staff'] = $this->getCurrentStaffInfo();

        // Department dropdown list for filter
        $dept_query = $this->db->get('department');
        $data['departments'] = ($dept_query) ? $dept_query->result_array() : array();

        // Filter Inputs
        $department_id = $this->input->get('department_id', TRUE);
        $status        = $this->input->get('status', TRUE);

        // Main Query JOINing requisition_item to retrieve specifications, qty, purpose, required_date
        $this->db->select('
            requisition.id as req_id,
            requisition.department_id,
            requisition.department,
            requisition.note,
            requisition.status,
            requisition.created_by,
            requisition.created_at,
            staff.name as staff_name,
            staff.surname as staff_surname,
            requisition_item.id as item_id,
            requisition_item.specification,
            requisition_item.qty,
            requisition_item.required_date,
            requisition_item.purpose
        ');
        $this->db->from('requisition');
        $this->db->join('requisition_item', 'requisition_item.requisition_id = requisition.id', 'left');
        $this->db->join('staff', 'staff.id = requisition.created_by', 'left');

        // Flexible check for is_delete = 0
        $this->db->group_start();
        $this->db->where('requisition.is_delete', 0);
        $this->db->or_where('requisition.is_delete', '0');
        $this->db->or_where('requisition.is_delete', 'no');
        $this->db->or_where('requisition.is_delete IS NULL', NULL, FALSE);
        $this->db->group_end();

        // Optional Filters
        if ($department_id !== NULL && $department_id !== '') {
            $this->db->where('requisition.department_id', $department_id);
        }
        if ($status !== NULL && $status !== '') {
            $this->db->where('requisition.status', $status);
        }

        $this->db->order_by('requisition.id', 'DESC');
        $data['requisitions'] = $this->db->get()->result_array();

        $this->load->view('layout/header', $data);
        $this->load->view('staff/requisition_list', $data);
        $this->load->view('layout/footer', $data);
    }

    // 3. Save Form Submission (Inserts current logged-in staff ID)
    public function save() {
        $this->form_validation->set_rules('department_id', 'Department', 'required|numeric');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('Requisition_form');
            return;
        }

        // Get active logged-in staff ID
        $staff_id      = $this->getCurrentStaffId();
        $department_id = $this->input->post('department_id');

        // Fetch Department Name
        $dept_row = $this->db->get_where('department', array('id' => $department_id))->row_array();
        $department_name = '';
        if ($dept_row) {
            $department_name = !empty($dept_row['department_name']) ? $dept_row['department_name'] : ($dept_row['department'] ?? '');
        }

        $this->db->trans_start();

        // Insert Master Record with logged-in staff ID in created_by
        $requisition_data = array(
            'department_id' => $department_id,
            'department'    => $department_name,
            'note'          => $this->input->post('note'),
            'status'        => 'pending',
            'created_by'    => $staff_id,
            'created_at'    => date('Y-m-d H:i:s'),
            'is_delete'     => 0
        );

        $this->db->insert('requisition', $requisition_data);
        $requisition_id = $this->db->insert_id();

        // Save Items Batch
        $specifications = $this->input->post('specification');
        $qtys           = $this->input->post('qty');
        $required_dates = $this->input->post('required_date');
        $purposes       = $this->input->post('purpose');

        if (!empty($specifications) && is_array($specifications)) {
            $items_batch = array();
            for ($i = 0; $i < count($specifications); $i++) {
                if (!empty($specifications[$i])) {
                    $items_batch[] = array(
                        'requisition_id' => $requisition_id,
                        'specification'  => $specifications[$i],
                        'qty'            => !empty($qtys[$i]) ? $qtys[$i] : 0,
                        'required_date'  => !empty($required_dates[$i]) ? $required_dates[$i] : NULL,
                        'purpose'        => $purposes[$i] ?? '',
                        'created_at'     => date('Y-m-d H:i:s')
                    );
                }
            }
            if (!empty($items_batch)) {
                $this->db->insert_batch('requisition_item', $items_batch);
            }
        }

        // Save Uploaded Documents
        if (!empty($_FILES['documents']['name'][0])) {
            $upload_path = './uploads/requisition_documents/';
            if (!is_dir($upload_path)) {
                mkdir($upload_path, 0777, true);
            }

            $config['upload_path']   = $upload_path;
            $config['allowed_types'] = 'jpg|jpeg|png|pdf|doc|docx';
            $config['max_size']      = 5120;

            $this->load->library('upload', $config);

            $filesCount = count($_FILES['documents']['name']);
            for ($i = 0; $i < $filesCount; $i++) {
                $_FILES['file']['name']     = $_FILES['documents']['name'][$i];
                $_FILES['file']['type']     = $_FILES['documents']['type'][$i];
                $_FILES['file']['tmp_name'] = $_FILES['documents']['tmp_name'][$i];
                $_FILES['file']['error']    = $_FILES['documents']['error'][$i];
                $_FILES['file']['size']     = $_FILES['documents']['size'][$i];

                $this->upload->initialize($config);

                if ($this->upload->do_upload('file')) {
                    $uploadData = $this->upload->data();
                    $document_data = array(
                        'requisition_id' => $requisition_id,
                        'documents'      => $uploadData['file_name'],
                        'created_at'     => time()
                    );
                    $this->db->insert('requisition_documents', $document_data);
                }
            }
        }

        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            $this->session->set_flashdata('error', 'Failed to submit requisition.');
        } else {
            $this->session->set_flashdata('success', 'Requisition created successfully!');
        }

        redirect('Requisition_form');
    }

    // 4. Update Requisition Status
    public function update_status($id, $status) {
        $status_lower = strtolower($status);
        $valid_statuses = array('approved', 'rejected', 'cancelled', 'pending', 'given');
        
        if (in_array($status_lower, $valid_statuses)) {
            $this->db->where('id', (int)$id);
            $this->db->update('requisition', array(
                'status'     => $status_lower,
                'updated_at' => date('Y-m-d H:i:s')
            ));

            $this->session->set_flashdata('success', 'Requisition #' . $id . ' status changed to ' . ucfirst($status_lower) . '.');
        } else {
            $this->session->set_flashdata('error', 'Invalid status update attempt.');
        }

        redirect('Requisition_form/requisition_list');
    }

    // 5. Fetch Details for AJAX Modal View
    public function get_requisition_details($id) {
        $id = (int)$id;

        $this->db->select('requisition.*, staff.name as staff_name, staff.surname as staff_surname, staff.employee_id');
        $this->db->from('requisition');
        $this->db->join('staff', 'staff.id = requisition.created_by', 'left');
        $this->db->where('requisition.id', $id);
        
        $data['requisition'] = $this->db->get()->row_array();

        if (!empty($data['requisition'])) {
            $data['items']     = $this->db->get_where('requisition_item', array('requisition_id' => $id))->result_array();
            $data['documents'] = $this->db->get_where('requisition_documents', array('requisition_id' => $id))->result_array();

            $this->load->view('staff/_requisition_invoice_modal', $data);
        } else {
            echo '<div class="alert alert-danger">Requisition record not found.</div>';
        }
    }

    // 6. Delete Requisition (Soft Delete)
    public function delete($id) {
        $id = (int)$id;

        if ($id > 0) {
            $this->db->where('id', $id);
            $updated = $this->db->update('requisition', array(
                'is_delete'  => 1,
                'updated_at' => date('Y-m-d H:i:s')
            ));

            if ($updated) {
                $this->session->set_flashdata('success', 'Requisition #' . $id . ' has been deleted.');
            } else {
                $this->session->set_flashdata('error', 'Failed to delete requisition.');
            }
        } else {
            $this->session->set_flashdata('error', 'Invalid requisition ID.');
        }

        redirect('Requisition_form/requisition_list');
    }

    /**
     * Get current staff ID from session
     */
    private function getCurrentStaffId() {
        $admin_session = $this->session->userdata('admin');
        $staff_id = 0;

        // 1. Try to get staff ID from admin session
        if ($admin_session && isset($admin_session['id'])) {
            $staff_id = $admin_session['id'];
        } else {
            // 2. Fallback: try to get from user session
            $user_session = $this->session->userdata('user');
            if ($user_session && isset($user_session['staff_id'])) {
                $staff_id = $user_session['staff_id'];
            } else {
                // 3. Try from customlib if available
                if (isset($this->customlib) && method_exists($this->customlib, 'getUserData')) {
                    $userdata = $this->customlib->getUserData();
                    if ($userdata && isset($userdata['id'])) {
                        $staff_id = $userdata['id'];
                    }
                }
            }
        }

        // 4. If staff_id is still 0, try to find staff by user_id
        if ($staff_id == 0 && $admin_session && isset($admin_session['user_id'])) {
            $this->db->where('user_id', $admin_session['user_id']);
            $query = $this->db->get('staff');
            $staff_data = $query->row_array();
            if ($staff_data) {
                $staff_id = $staff_data['id'];
            }
        }

        return (int)$staff_id;
    }

    /**
     * Get full info for the currently logged-in staff
     */
    private function getCurrentStaffInfo() {
        $staff_id = $this->getCurrentStaffId();
        $staff_data = null;

        if ($staff_id > 0) {
            $this->db->where('id', $staff_id);
            $query = $this->db->get('staff');
            $staff_data = $query->row_array();
        }

        if (!$staff_data) {
            return array(
                'id'                   => 0,
                'name'                 => 'System',
                'surname'              => '',
                'full_name'            => 'System User',
                'employee_id'          => 'N/A',
                'role'                 => 'System',
                'email'                => 'system@localhost',
                'contact_no'           => '',
                'department_id'        => null,
                'staff_designation_id' => null,
                'image'                => ''
            );
        }

        $full_name = trim(($staff_data['name'] ?? '') . ' ' . ($staff_data['surname'] ?? ''));
        if (empty($full_name)) {
            $full_name = $staff_data['email'] ?? 'Staff';
        }

        return array(
            'id'                   => (int)$staff_id,
            'name'                 => $staff_data['name'] ?? '',
            'surname'              => $staff_data['surname'] ?? '',
            'full_name'            => $full_name,
            'employee_id'          => $staff_data['employee_id'] ?? 'N/A',
            'role'                 => $staff_data['role'] ?? 'Staff',
            'email'                => $staff_data['email'] ?? '',
            'contact_no'           => $staff_data['contact_no'] ?? '',
            'department_id'        => $staff_data['department_id'] ?? null,
            'staff_designation_id' => $staff_data['staff_designation_id'] ?? null,
            'image'                => $staff_data['image'] ?? ''
        );
    }
}