<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Purchase_management extends Admin_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->database();
        $this->load->model('Purchase_model');
        $this->load->library('pagination');
        $this->load->library('form_validation');
    }

    private function get_current_staff_id() {
        $admin = $this->session->userdata('hospitaladmin');
        return isset($admin['id']) ? $admin['id'] : 1;
    }

    // Dashboard - Anyone can access
    public function dashboard() {
        $data['stats'] = $this->Purchase_model->get_dashboard_stats();
        $data['departments'] = $this->Purchase_model->get_departments();

        // Pagination & Filtering
        $filters = [
            'department_id' => $this->input->get('department_id', TRUE),
            'status'        => $this->input->get('status', TRUE),
            'issue_filter'  => $this->input->get('issue_filter', TRUE),
            'from_date'     => $this->input->get('from_date', TRUE),
            'to_date'       => $this->input->get('to_date', TRUE)
        ];

        $config = [];
        $config["base_url"] = base_url() . "admin/purchase_management/dashboard";
        $config["total_rows"] = $this->Purchase_model->get_purchases_count($filters);
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;
        $config['reuse_query_string'] = TRUE;

        // Bootstrap 4 Pagination Styling
        $config['full_tag_open'] = '<ul class="pagination pagination-sm m-0 float-right">';
        $config['full_tag_close'] = '</ul>';
        $config['num_tag_open'] = '<li class="page-item">';
        $config['num_tag_close'] = '</li>';
        $config['cur_tag_open'] = '<li class="page-item active"><a class="page-link" href="#">';
        $config['cur_tag_close'] = '</a></li>';
        $config['next_tag_open'] = '<li class="page-item">';
        $config['next_tag_close'] = '</li>';
        $config['prev_tag_open'] = '<li class="page-item">';
        $config['prev_tag_close'] = '</li>';
        $config['attributes'] = array('class' => 'page-link');

        $this->pagination->initialize($config);

        $page = ($this->uri->segment(4)) ? $this->uri->segment(4) : 0;
        $data["purchases"] = $this->Purchase_model->get_purchases($config["per_page"], $page, $filters);
        $data["links"] = $this->pagination->create_links();
        $data["filters"] = $filters;

        $this->load->view('layout/header');
        $this->load->view('admin/purchase/dashboard', $data);
        $this->load->view('layout/footer');
    }

    // Add Purchase Page - Anyone can access
    public function add() {
        $data['departments'] = $this->Purchase_model->get_departments();
        $data['staff_list'] = $this->Purchase_model->get_staff_list();

        $this->load->view('layout/header');
        $this->load->view('admin/purchase/purchase_add', $data);
        $this->load->view('layout/footer');
    }

    // Store Purchase - Anyone can access
    public function store() {
        $staff_id = $this->get_current_staff_id();

        $purchase_data = [
            'department_id'         => $this->input->post('department_id', TRUE),
            'purchased_by_staff_id' => $this->input->post('purchased_by_staff_id', TRUE),
            'payment_method'        => $this->input->post('payment_method', TRUE),
            'total_amount'          => $this->input->post('total_amount', TRUE),
            'status'                => 'pending',
            'created_at'            => date('Y-m-d H:i:s'),
            'created_by'            => $staff_id,
            'is_delate'             => '0'
        ];

        $this->db->insert('purchase', $purchase_data);
        $purchase_id = $this->db->insert_id();

        // Items Handling
        $items = $this->input->post('items');
        if (!empty($items) && is_array($items)) {
            foreach ($items as $item) {
                if (!empty($item['item_name'])) {
                    $this->db->insert('purchase_item', [
                        'purchase_id' => $purchase_id,
                        'item_name'   => $item['item_name'],
                        'quanity'     => $item['quanity'],
                        'unit'        => $item['unit'],
                        'total_price' => $item['total_price'],
                        'amount'      => $item['amount']
                    ]);
                }
            }
        }

        // Multiple Document Uploads
        $this->upload_documents($purchase_id);

        // Activity Log
        $this->Purchase_model->log_activity($purchase_id, 'Created', 'Purchase created with status Pending.', $staff_id);

        $this->session->set_flashdata('msg', '<div class="alert alert-success">Purchase entry added successfully!</div>');
        redirect('admin/purchase_management/dashboard');
    }

    // Edit Purchase - Anyone can access
    public function edit($id) {
        $data['purchase'] = $this->Purchase_model->get_purchase_by_id($id);
        if (!$data['purchase']) {
            show_404();
        }

        $data['departments'] = $this->Purchase_model->get_departments();
        $data['staff_list']  = $this->Purchase_model->get_staff_list();
        $data['items']       = $this->Purchase_model->get_purchase_items($id);
        $data['invoices']    = $this->Purchase_model->get_purchase_invoices($id);

        $this->load->view('layout/header');
        $this->load->view('admin/purchase/purchase_edit', $data);
        $this->load->view('layout/footer');
    }

    // Update Purchase - Anyone can access
    public function update($id) {
        $staff_id = $this->get_current_staff_id();
        $old_purchase = $this->Purchase_model->get_purchase_by_id($id);

        $update_data = [
            'department_id'         => $this->input->post('department_id', TRUE),
            'purchased_by_staff_id' => $this->input->post('purchased_by_staff_id', TRUE),
            'payment_method'        => $this->input->post('payment_method', TRUE),
            'total_amount'          => $this->input->post('total_amount', TRUE),
            'status'                => $this->input->post('status', TRUE)
        ];

        $this->db->where('id', $id);
        $this->db->update('purchase', $update_data);

        // Update Items: Remove old items, re-insert
        $this->db->where('purchase_id', $id)->delete('purchase_item');
        $items = $this->input->post('items');
        if (!empty($items) && is_array($items)) {
            foreach ($items as $item) {
                if (!empty($item['item_name'])) {
                    $this->db->insert('purchase_item', [
                        'purchase_id' => $id,
                        'item_name'   => $item['item_name'],
                        'quanity'     => $item['quanity'],
                        'unit'        => $item['unit'],
                        'total_price' => $item['total_price'],
                        'amount'      => $item['amount']
                    ]);
                }
            }
        }

        // Upload New Documents
        $this->upload_documents($id);

        // Activity Log
        $details = "Updated purchase details.";
        if (isset($old_purchase['status']) && $old_purchase['status'] !== $update_data['status']) {
            $details .= " Status changed from '{$old_purchase['status']}' to '{$update_data['status']}'.";
        }

        $this->Purchase_model->log_activity($id, 'Updated', $details, $staff_id);

        $this->session->set_flashdata('msg', '<div class="alert alert-success">Purchase record updated successfully!</div>');
        redirect('admin/purchase_management/dashboard');
    }

    // Soft Delete Purchase - Anyone can access
    public function delete($id) {
        $staff_id = $this->get_current_staff_id();

        $this->db->where('id', $id);
        $this->db->update('purchase', ['is_delate' => '1']);

        $this->Purchase_model->log_activity($id, 'Deleted', 'Purchase was soft deleted.', $staff_id);

        $this->session->set_flashdata('msg', '<div class="alert alert-success">Purchase deleted successfully.</div>');
        redirect('admin/purchase_management/dashboard');
    }

    // View Purchase - Anyone can access
    public function view($id) {
        $data['purchase']   = $this->Purchase_model->get_purchase_by_id($id);
        $data['items']      = $this->Purchase_model->get_purchase_items($id);
        $data['invoices']   = $this->Purchase_model->get_purchase_invoices($id);
        $data['activities'] = $this->Purchase_model->get_purchase_activities($id);

        $this->load->view('layout/header');
        $this->load->view('admin/purchase/purchase_view', $data);
        $this->load->view('layout/footer');
    }

    // Remove Uploaded Document
    public function remove_document($doc_id, $purchase_id) {
        $doc = $this->db->get_where('purchase_invoice', ['id' => $doc_id])->row_array();
        if ($doc) {
            $file_path = './uploads/purchase_invoices/' . $doc['file'];
            if (file_exists($file_path)) {
                @unlink($file_path);
            }
            $this->db->where('id', $doc_id)->delete('purchase_invoice');

            $staff_id = $this->get_current_staff_id();
            $this->Purchase_model->log_activity($purchase_id, 'Document Removed', "File {$doc['file']} was removed.", $staff_id);
        }

        redirect('admin/purchase_management/edit/' . $purchase_id);
    }

    // AJAX Fetch Messages
    public function fetch_messages() {
        $purchase_id = $this->input->post('purchase_id');
        $messages = $this->Purchase_model->get_purchase_messages($purchase_id);
        echo json_encode(['status' => 'success', 'data' => $messages, 'current_user' => $this->get_current_staff_id()]);
    }

    // AJAX Send Message
    public function send_message() {
        $purchase_id  = $this->input->post('purchase_id', TRUE);
        $message      = $this->input->post('message', TRUE);
        $issue_status = $this->input->post('issue_status', TRUE);
        $sender_id    = $this->get_current_staff_id();

        if (empty($purchase_id) || empty($message)) {
            echo json_encode(['status' => 'error', 'message' => 'Message cannot be empty.']);
            return;
        }

        // 1. Insert message record
        $msg_data = [
            'purchase_table_id' => $purchase_id,
            'sender_id'         => $sender_id,
            'message'           => $message,
            'issue_status'      => $issue_status,
            'created_at'        => date('Y-m-d H:i:s')
        ];
        $this->db->insert('purchase_message', $msg_data);

        // 2. Update primary purchase table if issue_status was selected
        $issue_updated = false;
        if (!empty($issue_status)) {
            $this->db->where('id', $purchase_id);
            $this->db->update('purchase', ['issue_status' => $issue_status]);
            $issue_updated = true;
        }

        echo json_encode([
            'status'        => 'success',
            'issue_updated' => $issue_updated
        ]);
    }

public function get_staff_by_department()
{
    $department_id = $this->input->post('department_id');
    
    // Replace 'staff' or 'get_staff_by_dept' with your actual model method/table
    $this->db->where('department_id', $department_id);
    $staff = $this->db->get('staff')->result_array();

    echo json_encode($staff);
}


public function purchase_item_list() {
    // Get filters
    $filters = [
        'department_id' => $this->input->get('department_id', TRUE),
        'status'        => $this->input->get('status', TRUE),
        'payment_method'=> $this->input->get('payment_method', TRUE),
        'from_date'     => $this->input->get('from_date', TRUE),
        'to_date'       => $this->input->get('to_date', TRUE)
    ];

    // Get departments for filter dropdown
    $data['departments'] = $this->Purchase_model->get_departments();
    $data['filters'] = $filters;

    // Pagination configuration
    $config = [];
    $config["base_url"] = base_url() . "admin/purchase_management/purchase_item_list";
    $config["total_rows"] = $this->Purchase_model->get_purchase_items_count($filters);
    $config["per_page"] = 20;
    $config["uri_segment"] = 4;
    $config['reuse_query_string'] = TRUE;
    $config['full_tag_open'] = '<ul class="pagination pagination-sm m-0">';
    $config['full_tag_close'] = '</ul>';
    $config['num_tag_open'] = '<li class="page-item">';
    $config['num_tag_close'] = '</li>';
    $config['cur_tag_open'] = '<li class="page-item active"><a class="page-link" href="#">';
    $config['cur_tag_close'] = '</a></li>';
    $config['next_tag_open'] = '<li class="page-item">';
    $config['next_tag_close'] = '</li>';
    $config['prev_tag_open'] = '<li class="page-item">';
    $config['prev_tag_close'] = '</li>';
    $config['attributes'] = array('class' => 'page-link');

    $this->pagination->initialize($config);

    $page = ($this->uri->segment(4)) ? $this->uri->segment(4) : 0;
    $data["purchase_items"] = $this->Purchase_model->get_purchase_items_list($config["per_page"], $page, $filters);
    $data["links"] = $this->pagination->create_links();
    $data["total_count"] = $config["total_rows"];

    $this->load->view('layout/header');
    $this->load->view('admin/purchase/purchase_item_list', $data);
    $this->load->view('layout/footer');
}
    // Helper for multi-file upload
    private function upload_documents($purchase_id) {
        if (!empty($_FILES['invoices']['name'][0])) {
            $config['upload_path']   = './uploads/purchase_invoices/';
            $config['allowed_types'] = 'jpg|jpeg|png|pdf|doc|docx';
            $config['encrypt_name']  = TRUE;

            if (!is_dir($config['upload_path'])) {
                mkdir($config['upload_path'], 0777, TRUE);
            }

            $this->load->library('upload', $config);

            $filesCount = count($_FILES['invoices']['name']);
            for ($i = 0; $i < $filesCount; $i++) {
                $_FILES['file']['name']     = $_FILES['invoices']['name'][$i];
                $_FILES['file']['type']     = $_FILES['invoices']['type'][$i];
                $_FILES['file']['tmp_name'] = $_FILES['invoices']['tmp_name'][$i];
                $_FILES['file']['error']    = $_FILES['invoices']['error'][$i];
                $_FILES['file']['size']     = $_FILES['invoices']['size'][$i];

                $this->upload->initialize($config);
                if ($this->upload->do_upload('file')) {
                    $fileData = $this->upload->data();
                    $this->db->insert('purchase_invoice', [
                        'purchase_table_id' => $purchase_id,
                        'file'              => $fileData['file_name'],
                        'uplaoded_at'       => date('Y-m-d H:i:s')
                    ]);
                }
            }
        }
    }






}