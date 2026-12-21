<?php
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Leave_application extends Admin_Controller
{
    protected $upload_path;

    public function __construct()
    {
        parent::__construct();
        $this->load->library('form_validation');
        $this->load->helper(array('file', 'url', 'html', 'download'));
        $this->load->library('upload');
        
        error_reporting(E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED);
        ini_set('display_errors', 0);
        ini_set('log_errors', 1);
        
        $this->upload_path = FCPATH . 'uploads/leave_documents/';
        if (!is_dir($this->upload_path)) {
            mkdir($this->upload_path, 0755, true);
        }
    }

    public function index()
    {
        $staff_id = $this->customlib->getStaffID();
        if (!$staff_id) {
            $this->session->set_flashdata('error', 'Please login to access leave application');
            redirect('admin/dashboard');
            return;
        }

        $this->session->set_userdata('top_menu', 'HR');
        $this->session->set_userdata('sub_menu', 'admin/leave_application/index');

        if ($this->input->server('REQUEST_METHOD') == 'POST') {
            $this->process_leave_request($staff_id);
        }

        $data['all_balances'] = $this->getStaffAllLeaveBalances($staff_id);
        $data['my_leaves'] = $this->getStaffLeaveRequests($staff_id);
        $data['staff_id'] = $staff_id;

        $this->load->view('layout/header', $data);
        $this->load->view('staff/leave_application', $data);
        $this->load->view('layout/footer', $data);
    }

    private function process_leave_request($staff_id)
    {
        $this->form_validation->set_rules('leave_type_id', 'Primary Leave Type', 'required|numeric');
        $this->form_validation->set_rules('leave_from', 'Leave From', 'required');
        $this->form_validation->set_rules('leave_to', 'Leave To', 'required');
        $this->form_validation->set_rules('note', 'Reason/Note', 'required|trim');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            return;
        }

        $leave_type_id = $this->input->post('leave_type_id');
        $leave_from = $this->input->post('leave_from');
        $leave_to = $this->input->post('leave_to');
        $note = $this->input->post('note');
        $deductions = $this->input->post('deductions');

        $date1 = new DateTime($leave_from);
        $date2 = new DateTime($leave_to);
        $number_of_days = $date2->diff($date1)->format("%a") + 1;

        if ($number_of_days <= 0) {
            $this->session->set_flashdata('error', 'Invalid date range selected.');
            return;
        }

        $balances = $this->getStaffAllLeaveBalances($staff_id);
        $balance_map = array_column($balances, 'remaining_leave', 'leave_type_id');
        $details_map = array_column($balances, 'staff_leave_details_id', 'leave_type_id');
        
        $primary_available = isset($balance_map[$leave_type_id]) ? $balance_map[$leave_type_id] : 0;
        $filtered_deductions = array();

        if ($primary_available >= $number_of_days) {
            $filtered_deductions[$leave_type_id] = $number_of_days;
        } else {
            $total_deduction_qty = 0;
            if (!empty($deductions)) {
                foreach ($deductions as $type_id => $qty) {
                    $qty = (int)$qty;
                    if ($qty > 0) {
                        $total_deduction_qty += $qty;
                        $filtered_deductions[$type_id] = $qty;
                        
                        $avail = isset($balance_map[$type_id]) ? $balance_map[$type_id] : 0;
                        if ($qty > $avail) {
                            $this->session->set_flashdata('error', "Insufficient balance in selected split leave categories.");
                            return;
                        }
                    }
                }
            }

            if ($total_deduction_qty !== (int)$number_of_days) {
                $this->session->set_flashdata('error', "The total split allocation must match exactly {$number_of_days} days.");
                return;
            }
        }

        $staff_leave_details_id = isset($details_map[$leave_type_id]) ? $details_map[$leave_type_id] : 0;

        $this->db->trans_start();

        $leave_data = array(
            'staff_id' => $staff_id,
            'leave_types_id' => $leave_type_id,
            'staff_leave_details_id' => $staff_leave_details_id,
            'leave_from' => $leave_from,
            'leave_to' => $leave_to,
            'number_of_days' => $number_of_days,
            'note' => $note,
            'status' => 'Pending',
            'submitted_by' => $staff_id,
            'created_at' => date('Y-m-d H:i:s'),
            'is_delete' => 'no',
            'approved_by' => 0,
            'deleted_date' => '0000-00-00 00:00:00',
            'delete_note' => '',
            'updated_by' => 0,
            'updated_date' => '0000-00-00 00:00:00'
        );
        $this->db->insert('staff_leaves_taken', $leave_data);
        $leave_id = $this->db->insert_id();

        foreach ($filtered_deductions as $type_id => $qty) {
            $deduction_data = array(
                'staff_id' => $staff_id,
                'staff_leaves_taken_id' => $leave_id,
                'leave_type_id' => $type_id,
                'leave_quantities' => $qty,
                'note' => ($type_id == $leave_type_id) ? 'Primary leave deduction' : 'Alternative leave deduction',
                'created_at' => date('Y-m-d H:i:s'),
                'created_by' => $staff_id
            );
            $this->db->insert('staff_leave_deductions', $deduction_data);
        }

        if (!empty($_FILES['documents']['name'][0])) {
            $filesCount = count($_FILES['documents']['name']);
            for ($i = 0; $i < $filesCount; $i++) {
                $_FILES['file']['name']     = $_FILES['documents']['name'][$i];
                $_FILES['file']['type']     = $_FILES['documents']['type'][$i];
                $_FILES['file']['tmp_name'] = $_FILES['documents']['tmp_name'][$i];
                $_FILES['file']['error']    = $_FILES['documents']['error'][$i];
                $_FILES['file']['size']     = $_FILES['documents']['size'][$i];

                $config['upload_path']   = $this->upload_path;
                $config['allowed_types'] = 'jpg|jpeg|png|pdf|doc|docx';
                $config['file_name']     = 'leave_' . $leave_id . '_' . time() . '_' . $i;

                $this->upload->initialize($config);

                if ($this->upload->do_upload('file')) {
                    $uploadData = $this->upload->data();
                    $doc_data = array(
                        'leave_id' => $leave_id,
                        'file' => 'uploads/leave_documents/' . $uploadData['file_name'],
                        'uploaded_by' => $staff_id
                    );
                    $this->db->insert('leave_documents', $doc_data);
                }
            }
        }

        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            $this->session->set_flashdata('error', 'An error occurred while saving the request.');
        } else {
            $this->session->set_flashdata('success', 'Leave application submitted successfully.');
        }
        redirect('admin/leave_application');
    }

    private function getStaffAllLeaveBalances($staff_id)
    {
        $this->db->select('sld.id as staff_leave_details_id, sld.leave_type_id, sld.alloted_leave, lt.type');
        $this->db->from('staff_leave_details sld');
        $this->db->join('leave_types lt', 'lt.id = sld.leave_type_id');
        $this->db->where('sld.staff_id', $staff_id);
        $allotted = $this->db->get()->result_array();

        foreach ($allotted as &$row) {
            $this->db->select_sum('slded.leave_quantities');
            $this->db->from('staff_leave_deductions slded');
            $this->db->join('staff_leaves_taken slt', 'slt.id = slded.staff_leaves_taken_id');
            $this->db->where(array(
                'slded.staff_id' => $staff_id,
                'slded.leave_type_id' => $row['leave_type_id'],
                'slt.is_delete' => 'no'
            ));
            $this->db->where_in('slt.status', array('Approved', 'Done'));
            $query = $this->db->get()->row();

            $consumed = $query->leave_quantities ? (int)$query->leave_quantities : 0;
            $row['alloted_leave'] = (int)$row['alloted_leave'];
            $row['consumed_leave'] = $consumed;
            $row['remaining_leave'] = max(0, $row['alloted_leave'] - $consumed);
        }
        return $allotted;
    }

    private function getStaffLeaveRequests($staff_id)
    {
        $this->db->select('slt.*, lt.type as leave_type');
        $this->db->from('staff_leaves_taken slt');
        $this->db->join('leave_types lt', 'lt.id = slt.leave_types_id');
        $this->db->where('slt.staff_id', $staff_id);
        $this->db->where('slt.is_delete', 'no');
        $this->db->order_by('slt.id', 'DESC');
        $requests = $this->db->get()->result_array();

        foreach ($requests as &$req) {
            $req['documents'] = $this->db->get_where('leave_documents', array('leave_id' => $req['id']))->result_array();
            
            $this->db->select('slded.*, lt.type as type_name');
            $this->db->from('staff_leave_deductions slded');
            $this->db->join('leave_types lt', 'lt.id = slded.leave_type_id');
            $this->db->where('slded.staff_leaves_taken_id', $req['id']);
            $req['splits'] = $this->db->get()->result_array();
        }
        return $requests;
    }
}