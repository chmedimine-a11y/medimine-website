<?php
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Leave_taken extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('leave_taken_model');
        $this->load->library('form_validation');
        $this->load->helper('file');
        $this->load->helper('url');
        $this->load->helper('html');
    }

    /**
     * Main page - Staff Leave Taken List View
     */
    public function index()
    {
        if (!$this->rbac->hasPrivilege('staff_leave', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'HR');
        $this->session->set_userdata('sub_menu', 'admin/leave_taken/index');

        $data['staff_list'] = $this->leave_taken_model->getStaffList();
        $data['leave_types'] = $this->leave_taken_model->getLeaveTypes();
        $data['page_title'] = 'Staff Leave Taken';

        $this->load->view('layout/header', $data);
        $this->load->view('admin/leave_taken/index', $data);
        $this->load->view('layout/footer', $data);
    }

    /**
     * Save leave with deductions (primary + alternatives)
     * This handles the "Submit with Deductions" button
     */
    public function save_with_deductions()
    {
        // Debug: Log the request
        error_log('=== save_with_deductions called ===');
        error_log('POST data: ' . print_r($_POST, true));
        
        $is_ajax = $this->input->is_ajax_request();
        
        if (!$this->rbac->hasPrivilege('staff_leave', 'can_add')) {
            if ($is_ajax) {
                echo json_encode(array('status' => 'error', 'message' => 'Permission denied'));
                return;
            } else {
                $this->session->set_flashdata('error', 'Permission denied');
                redirect('admin/leave_taken');
                return;
            }
        }

        $this->form_validation->set_rules('staff_id', 'Staff', 'required|numeric');
        $this->form_validation->set_rules('leave_type_id', 'Leave Type', 'required|numeric');
        $this->form_validation->set_rules('leave_from', 'Leave From', 'required');
        $this->form_validation->set_rules('leave_to', 'Leave To', 'required');

        if ($this->form_validation->run() == FALSE) {
            $error_message = validation_errors('<div class="text-danger">', '</div>');
            if ($is_ajax) {
                echo json_encode(array('status' => 'error', 'message' => $error_message));
                return;
            } else {
                $this->session->set_flashdata('error', $error_message);
                redirect('admin/leave_taken');
                return;
            }
        }

        $staff_id = $this->input->post('staff_id');
        $primary_leave_type_id = $this->input->post('leave_type_id');
        $leave_from = $this->input->post('leave_from');
        $leave_to = $this->input->post('leave_to');
        $note = $this->input->post('note');
        $use_alternative = $this->input->post('use_alternative');
        
        error_log('Staff ID: ' . $staff_id);
        error_log('Primary Leave Type ID: ' . $primary_leave_type_id);
        error_log('Use Alternative: ' . $use_alternative);

        $from_date = new DateTime($leave_from);
        $to_date = new DateTime($leave_to);
        $interval = $from_date->diff($to_date);
        $days_needed = $interval->days + 1;
        
        error_log('Days Needed: ' . $days_needed);

        // Check primary balance
        $primary_balance = $this->leave_taken_model->getLeaveBalance($staff_id, $primary_leave_type_id);
        error_log('Primary Balance: ' . print_r($primary_balance, true));
        
        // ============================================================
        // CASE 1: Primary balance is sufficient - Save directly
        // ============================================================
        if ($primary_balance['balance'] >= $days_needed) {
            // Prepare leave data
            $leave_data = array(
                'staff_id' => $staff_id,
                'leave_types_id' => $primary_leave_type_id,
                'staff_leave_details_id' => 0,
                'leave_from' => $leave_from,
                'leave_to' => $leave_to,
                'number_of_days' => $days_needed,
                'approved_by' => 0,
                'submitted_by' => $this->customlib->getStaffID(),
                'note' => $note,
                'status' => 'Pending',
                'is_delete' => 'no',
                'deleted_date' => '0000-00-00 00:00:00',
                'delete_note' => '',
                'updated_by' => 0,
                'updated_date' => '0000-00-00 00:00:00'
            );

            $leave_id = $this->leave_taken_model->saveLeaveTaken($leave_data);
            error_log('Leave ID (primary sufficient): ' . $leave_id);

            if ($leave_id) {
                // Save primary deduction
                $deduction_data = array(
                    'staff_id' => $staff_id,
                    'staff_leaves_taken_id' => $leave_id,
                    'leave_type_id' => $primary_leave_type_id,
                    'leave_quantities' => $days_needed,
                    'note' => 'Primary leave deduction (sufficient balance)',
                    'created_at' => date('Y-m-d H:i:s'),
                    'created_by' => $this->customlib->getStaffID()
                );
                $deduction_result = $this->leave_taken_model->saveLeaveDeduction($deduction_data);
                error_log('Primary deduction saved: ' . ($deduction_result ? 'YES (ID: ' . $deduction_result . ')' : 'NO'));

                // Save initial status to history
                $this->saveLeaveStatus($leave_id, 'Pending');

                // Handle file upload
                $file_paths = $this->uploadDocuments($leave_id);
                
                if ($is_ajax) {
                    echo json_encode(array(
                        'status' => 'success',
                        'message' => 'Leave submitted successfully with primary deduction',
                        'leave_id' => $leave_id,
                        'files' => $file_paths
                    ));
                } else {
                    $this->session->set_flashdata('success', 'Leave submitted successfully with primary deduction');
                    redirect('admin/leave_taken/view/' . $leave_id);
                }
                return;
            } else {
                if ($is_ajax) {
                    echo json_encode(array('status' => 'error', 'message' => 'Failed to submit leave'));
                } else {
                    $this->session->set_flashdata('error', 'Failed to submit leave');
                    redirect('admin/leave_taken');
                }
                return;
            }
        }

        // ============================================================
        // CASE 2: Insufficient balance AND user selected 'no' or didn't select
        // ============================================================
        if ($use_alternative == 'no' || $use_alternative === NULL || $use_alternative === '') {
            $message = 'Leave request cancelled due to insufficient balance.';
            if ($is_ajax) {
                echo json_encode(array(
                    'status' => 'info', 
                    'message' => $message,
                    'cancelled' => true
                ));
            } else {
                $this->session->set_flashdata('info', $message);
                redirect('admin/leave_taken');
            }
            return;
        }

        // ============================================================
        // CASE 3: Insufficient balance AND user selected 'yes' - Process alternatives
        // ============================================================
        if ($use_alternative == 'yes') {
            $deductions_to_save = array();
            $remaining_days = $days_needed;
            
            // First, deduct from primary leave type if it has balance
            if ($primary_balance['balance'] > 0) {
                $deduct_from_primary = min($primary_balance['balance'], $remaining_days);
                if ($deduct_from_primary > 0) {
                    $deductions_to_save[] = array(
                        'leave_type_id' => $primary_leave_type_id,
                        'quantity' => $deduct_from_primary,
                        'is_primary' => true
                    );
                    $remaining_days -= $deduct_from_primary;
                }
            }
            
            error_log('After primary deduction, remaining days: ' . $remaining_days);

            // Get alternative deductions from POST
            if ($remaining_days > 0) {
                $alternative_leave_types = $this->input->post('alternative_leave_types');
                $alternative_quantities = $this->input->post('alternative_quantities');
                
                error_log('Alternative types: ' . print_r($alternative_leave_types, true));
                error_log('Alternative quantities: ' . print_r($alternative_quantities, true));
                
                if (!empty($alternative_leave_types) && !empty($alternative_quantities)) {
                    foreach ($alternative_leave_types as $index => $alt_type_id) {
                        if (!empty($alt_type_id) && isset($alternative_quantities[$index]) && $alternative_quantities[$index] > 0) {
                            $quantity = (int)$alternative_quantities[$index];
                            if ($quantity > 0 && $remaining_days > 0) {
                                // Check if this alternative has balance
                                $alt_balance = $this->leave_taken_model->getLeaveBalance($staff_id, $alt_type_id);
                                error_log('Alt type ' . $alt_type_id . ' balance: ' . $alt_balance['balance']);
                                
                                $deduct_quantity = min($alt_balance['balance'], $quantity, $remaining_days);
                                
                                if ($deduct_quantity > 0) {
                                    $deductions_to_save[] = array(
                                        'leave_type_id' => $alt_type_id,
                                        'quantity' => $deduct_quantity,
                                        'is_primary' => false
                                    );
                                    $remaining_days -= $deduct_quantity;
                                    error_log('Deducting ' . $deduct_quantity . ' from alt type ' . $alt_type_id . ', remaining: ' . $remaining_days);
                                }
                            }
                        }
                    }
                }
            }

            // Check if total deductions cover the required days
            if ($remaining_days > 0) {
                $error_msg = 'Insufficient leave balance across all selected leave types. Still need ' . $remaining_days . ' days.';
                error_log($error_msg);
                if ($is_ajax) {
                    echo json_encode(array('status' => 'error', 'message' => $error_msg));
                } else {
                    $this->session->set_flashdata('error', $error_msg);
                    redirect('admin/leave_taken');
                }
                return;
            }

            // Prepare leave data
            $leave_data = array(
                'staff_id' => $staff_id,
                'leave_types_id' => $primary_leave_type_id,
                'staff_leave_details_id' => 0,
                'leave_from' => $leave_from,
                'leave_to' => $leave_to,
                'number_of_days' => $days_needed,
                'approved_by' => 0,
                'submitted_by' => $this->customlib->getStaffID(),
                'note' => $note,
                'status' => 'Pending',
                'is_delete' => 'no',
                'deleted_date' => '0000-00-00 00:00:00',
                'delete_note' => '',
                'updated_by' => 0,
                'updated_date' => '0000-00-00 00:00:00'
            );

            $leave_id = $this->leave_taken_model->saveLeaveTaken($leave_data);
            error_log('Leave ID (with alternatives): ' . $leave_id);

            if ($leave_id) {
                // Save all deductions
                $deduction_count = 0;
                foreach ($deductions_to_save as $deduction) {
                    $deduction_data = array(
                        'staff_id' => $staff_id,
                        'staff_leaves_taken_id' => $leave_id,
                        'leave_type_id' => $deduction['leave_type_id'],
                        'leave_quantities' => $deduction['quantity'],
                        'note' => $deduction['is_primary'] ? 'Primary leave deduction' : 'Alternative leave deduction',
                        'created_at' => date('Y-m-d H:i:s'),
                        'created_by' => $this->customlib->getStaffID()
                    );
                    $result = $this->leave_taken_model->saveLeaveDeduction($deduction_data);
                    if ($result) {
                        $deduction_count++;
                        error_log('Saved deduction ID: ' . $result . ' for leave type: ' . $deduction['leave_type_id']);
                    } else {
                        error_log('FAILED to save deduction for leave type: ' . $deduction['leave_type_id']);
                    }
                }
                error_log('Total deductions saved: ' . $deduction_count);

                // Save initial status to history
                $this->saveLeaveStatus($leave_id, 'Pending');

                // Handle file upload
                $file_paths = $this->uploadDocuments($leave_id);
                
                if ($is_ajax) {
                    echo json_encode(array(
                        'status' => 'success',
                        'message' => 'Leave submitted successfully with ' . $deduction_count . ' deduction(s)',
                        'leave_id' => $leave_id,
                        'files' => $file_paths,
                        'deductions' => $deductions_to_save
                    ));
                } else {
                    $this->session->set_flashdata('success', 'Leave submitted successfully with deductions');
                    redirect('admin/leave_taken/view/' . $leave_id);
                }
                return;
            } else {
                if ($is_ajax) {
                    echo json_encode(array('status' => 'error', 'message' => 'Failed to submit leave'));
                } else {
                    $this->session->set_flashdata('error', 'Failed to submit leave');
                    redirect('admin/leave_taken');
                }
                return;
            }
        }
        
        // Fallback
        $this->session->set_flashdata('error', 'Invalid submission');
        redirect('admin/leave_taken');
    }

    /**
     * Save leave directly without any deductions
     * This handles the "Submit Direct (No Deductions)" button
     */
    public function save_direct()
    {
        // Debug: Log the request
        error_log('=== save_direct called ===');
        error_log('POST data: ' . print_r($_POST, true));
        
        $is_ajax = $this->input->is_ajax_request();
        
        if (!$this->rbac->hasPrivilege('staff_leave', 'can_add')) {
            if ($is_ajax) {
                echo json_encode(array('status' => 'error', 'message' => 'Permission denied'));
                return;
            } else {
                $this->session->set_flashdata('error', 'Permission denied');
                redirect('admin/leave_taken');
                return;
            }
        }

        $this->form_validation->set_rules('staff_id', 'Staff', 'required|numeric');
        $this->form_validation->set_rules('leave_type_id', 'Leave Type', 'required|numeric');
        $this->form_validation->set_rules('leave_from', 'Leave From', 'required');
        $this->form_validation->set_rules('leave_to', 'Leave To', 'required');

        if ($this->form_validation->run() == FALSE) {
            $error_message = validation_errors('<div class="text-danger">', '</div>');
            if ($is_ajax) {
                echo json_encode(array('status' => 'error', 'message' => $error_message));
                return;
            } else {
                $this->session->set_flashdata('error', $error_message);
                redirect('admin/leave_taken');
                return;
            }
        }

        $staff_id = $this->input->post('staff_id');
        $primary_leave_type_id = $this->input->post('leave_type_id');
        $leave_from = $this->input->post('leave_from');
        $leave_to = $this->input->post('leave_to');
        $note = $this->input->post('note');
        
        error_log('Staff ID: ' . $staff_id);
        error_log('Primary Leave Type ID: ' . $primary_leave_type_id);

        $from_date = new DateTime($leave_from);
        $to_date = new DateTime($leave_to);
        $interval = $from_date->diff($to_date);
        $days_needed = $interval->days + 1;
        
        error_log('Days Needed: ' . $days_needed);

        // Prepare leave data - DIRECT SUBMISSION WITHOUT DEDUCTIONS
        $leave_data = array(
            'staff_id' => $staff_id,
            'leave_types_id' => $primary_leave_type_id,
            'staff_leave_details_id' => 0,
            'leave_from' => $leave_from,
            'leave_to' => $leave_to,
            'number_of_days' => $days_needed,
            'approved_by' => 0,
            'submitted_by' => $this->customlib->getStaffID(),
            'note' => $note . ' (Direct submission - no deductions)',
            'status' => 'Pending',
            'is_delete' => 'no',
            'deleted_date' => '0000-00-00 00:00:00',
            'delete_note' => '',
            'updated_by' => 0,
            'updated_date' => '0000-00-00 00:00:00'
        );

        $leave_id = $this->leave_taken_model->saveLeaveTaken($leave_data);
        error_log('Leave ID (direct): ' . $leave_id);

        if ($leave_id) {
            // Save initial status to history
            $this->saveLeaveStatus($leave_id, 'Pending');

            // Handle file upload
            $file_paths = $this->uploadDocuments($leave_id);
            
            if ($is_ajax) {
                echo json_encode(array(
                    'status' => 'success',
                    'message' => 'Leave submitted directly without deductions',
                    'leave_id' => $leave_id,
                    'files' => $file_paths
                ));
            } else {
                $this->session->set_flashdata('success', 'Leave submitted directly without deductions');
                redirect('admin/leave_taken/view/' . $leave_id);
            }
        } else {
            if ($is_ajax) {
                echo json_encode(array('status' => 'error', 'message' => 'Failed to submit leave'));
            } else {
                $this->session->set_flashdata('error', 'Failed to submit leave');
                redirect('admin/leave_taken');
            }
        }
    }

    /**
     * Save leave status history
     */
    private function saveLeaveStatus($leave_id, $status)
    {
        $data = array(
            'staff_leaves_taken_id' => $leave_id,
            'status' => $status,
            'created_by' => $this->customlib->getStaffID(),
            'created_at' => date('Y-m-d H:i:s')
        );
        return $this->leave_taken_model->saveLeaveStatus($data);
    }

    /**
     * Upload documents
     */
    private function uploadDocuments($leave_id)
    {
        $uploaded_files = array();
        
        // Check if any files were uploaded
        if (empty($_FILES['documents']['name'][0]) || empty($_FILES['documents']['tmp_name'][0])) {
            return $uploaded_files;
        }
        
        // Create upload directory if it doesn't exist
        $upload_path = './uploads/leave_documents/';
        if (!is_dir($upload_path)) {
            mkdir($upload_path, 0777, true);
        }
        
        // Configure upload
        $config['upload_path'] = $upload_path;
        $config['allowed_types'] = 'jpg|jpeg|png|gif|pdf|doc|docx';
        $config['max_size'] = 2048; // 2MB
        $config['encrypt_name'] = true;
        
        $this->load->library('upload', $config);
        
        $files = $_FILES['documents'];
        $file_count = count($files['name']);
        
        for ($i = 0; $i < $file_count; $i++) {
            if ($files['error'][$i] == 0 && !empty($files['tmp_name'][$i])) {
                $_FILES['file'] = array(
                    'name' => $files['name'][$i],
                    'type' => $files['type'][$i],
                    'tmp_name' => $files['tmp_name'][$i],
                    'error' => $files['error'][$i],
                    'size' => $files['size'][$i]
                );
                
                if ($this->upload->do_upload('file')) {
                    $upload_data = $this->upload->data();
                    $file_path = 'uploads/leave_documents/' . $upload_data['file_name'];
                    
                    // Save to database
                    $doc_id = $this->leave_taken_model->saveLeaveDocument($leave_id, $file_path);
                    if ($doc_id) {
                        $uploaded_files[] = $file_path;
                        error_log('Document uploaded: ' . $file_path);
                    }
                } else {
                    error_log('Upload error: ' . $this->upload->display_errors());
                }
            }
        }
        
        return $uploaded_files;
    }

    /**
     * Update leave taken
     */
    public function update()
    {
        // Check if this is a form submission (not AJAX)
        if (!$this->input->is_ajax_request()) {
            $id = $this->input->post('id');
            
            if (!$id) {
                $this->session->set_flashdata('error', 'Invalid request - No ID provided');
                redirect('admin/leave_taken');
                return;
            }
            
            $this->form_validation->set_rules('leave_from', 'Leave From', 'required');
            $this->form_validation->set_rules('leave_to', 'Leave To', 'required');

            if ($this->form_validation->run() == FALSE) {
                $this->session->set_flashdata('error', validation_errors());
                redirect('admin/leave_taken/view/' . $id);
                return;
            }

            $from_date = new DateTime($this->input->post('leave_from'));
            $to_date = new DateTime($this->input->post('leave_to'));
            $interval = $from_date->diff($to_date);
            $days = $interval->days + 1;

            $data = array(
                'leave_from' => $this->input->post('leave_from'),
                'leave_to' => $this->input->post('leave_to'),
                'number_of_days' => $days,
                'note' => $this->input->post('note'),
                'status' => $this->input->post('status'),
                'updated_by' => $this->customlib->getStaffID(),
                'updated_date' => date('Y-m-d H:i:s')
            );

            if ($this->leave_taken_model->updateLeaveTaken($id, $data)) {
                $this->uploadDocuments($id);
                // Save status change to history
                $this->saveLeaveStatus($id, $this->input->post('status'));
                $this->session->set_flashdata('success', 'Leave record updated successfully');
            } else {
                $this->session->set_flashdata('error', 'Failed to update record');
            }
            redirect('admin/leave_taken/view/' . $id);
            return;
        }

        // AJAX request handling
        $id = $this->input->post('id');
        $record = $this->leave_taken_model->getLeaveTakenById($id);

        if (!$record) {
            echo json_encode(array('status' => 'error', 'message' => 'Record not found'));
            return;
        }

        $this->form_validation->set_rules('leave_from', 'Leave From', 'required');
        $this->form_validation->set_rules('leave_to', 'Leave To', 'required');

        if ($this->form_validation->run() == FALSE) {
            echo json_encode(array('status' => 'error', 'message' => validation_errors()));
            return;
        }

        $from_date = new DateTime($this->input->post('leave_from'));
        $to_date = new DateTime($this->input->post('leave_to'));
        $interval = $from_date->diff($to_date);
        $days = $interval->days + 1;

        $data = array(
            'leave_from' => $this->input->post('leave_from'),
            'leave_to' => $this->input->post('leave_to'),
            'number_of_days' => $days,
            'note' => $this->input->post('note'),
            'status' => $this->input->post('status'),
            'updated_by' => $this->customlib->getStaffID(),
            'updated_date' => date('Y-m-d H:i:s')
        );

        if ($this->leave_taken_model->updateLeaveTaken($id, $data)) {
            $this->uploadDocuments($id);
            $this->saveLeaveStatus($id, $this->input->post('status'));
            echo json_encode(array('status' => 'success', 'message' => 'Leave record updated successfully'));
        } else {
            echo json_encode(array('status' => 'error', 'message' => 'Failed to update record'));
        }
    }

    /**
     * Delete leave taken (soft delete)
     */
    public function delete()
    {
        // Check if this is a form submission (not AJAX)
        if (!$this->input->is_ajax_request()) {
            $id = $this->input->post('id');
            $delete_note = $this->input->post('delete_note');
            
            if (!$id) {
                $this->session->set_flashdata('error', 'Invalid request - No ID provided');
                redirect('admin/leave_taken');
                return;
            }
            
            if ($this->leave_taken_model->deleteLeaveTaken($id, $delete_note)) {
                $this->session->set_flashdata('success', 'Leave record deleted successfully');
            } else {
                $this->session->set_flashdata('error', 'Failed to delete record');
            }
            redirect('admin/leave_taken');
            return;
        }

        // AJAX request
        $id = $this->input->post('id');
        $delete_note = $this->input->post('delete_note');

        if ($this->leave_taken_model->deleteLeaveTaken($id, $delete_note)) {
            echo json_encode(array('status' => 'success', 'message' => 'Leave record deleted successfully'));
        } else {
            echo json_encode(array('status' => 'error', 'message' => 'Failed to delete record'));
        }
    }

    /**
     * Update leave status
     */
    public function update_status()
    {
        // Check if this is a form submission (not AJAX)
        if (!$this->input->is_ajax_request()) {
            $id = $this->input->post('id');
            $status = $this->input->post('status');
            
            if (!$id || !$status) {
                $this->session->set_flashdata('error', 'Invalid request');
                redirect('admin/leave_taken');
                return;
            }
            
            $valid_statuses = array('Pending', 'Processing', 'Approved', 'Done', 'Cancelled');
            if (!in_array($status, $valid_statuses)) {
                $this->session->set_flashdata('error', 'Invalid status');
                redirect('admin/leave_taken/view/' . $id);
                return;
            }

            $approved_by = ($status == 'Approved') ? $this->customlib->getStaffID() : 0;

            if ($this->leave_taken_model->updateLeaveStatus($id, $status, $approved_by)) {
                // Save status history
                $this->saveLeaveStatus($id, $status);
                $this->session->set_flashdata('success', 'Status updated successfully to ' . $status);
            } else {
                $this->session->set_flashdata('error', 'Failed to update status');
            }
            redirect('admin/leave_taken/view/' . $id);
            return;
        }

        // AJAX request
        $id = $this->input->post('id');
        $status = $this->input->post('status');

        $valid_statuses = array('Pending', 'Processing', 'Approved', 'Done', 'Cancelled');
        if (!in_array($status, $valid_statuses)) {
            echo json_encode(array('status' => 'error', 'message' => 'Invalid status'));
            return;
        }

        $approved_by = ($status == 'Approved') ? $this->customlib->getStaffID() : 0;

        if ($this->leave_taken_model->updateLeaveStatus($id, $status, $approved_by)) {
            $this->saveLeaveStatus($id, $status);
            echo json_encode(array('status' => 'success', 'message' => 'Status updated successfully'));
        } else {
            echo json_encode(array('status' => 'error', 'message' => 'Failed to update status'));
        }
    }

    /**
     * Get single record for editing
     */
    public function get_record()
    {
        if (!$this->input->is_ajax_request()) {
            show_404();
        }

        $id = $this->input->post('id');
        $record = $this->leave_taken_model->getLeaveTakenById($id);
        
        if ($record) {
            echo json_encode(array(
                'status' => 'success',
                'record' => $record
            ));
        } else {
            echo json_encode(array(
                'status' => 'error',
                'message' => 'Record not found'
            ));
        }
    }

    /**
     * Check leave balance with alternatives
     */
    /**
 * Check leave balance with alternatives
 * ONLY 'Done' status leaves are counted
 */
public function check_balance()
{
    if (!$this->input->is_ajax_request()) {
        show_404();
    }

    $staff_id = $this->input->post('staff_id');
    $leave_type_id = $this->input->post('leave_type_id');
    $leave_from = $this->input->post('leave_from');
    $leave_to = $this->input->post('leave_to');

    if (empty($staff_id) || empty($leave_type_id) || empty($leave_from) || empty($leave_to)) {
        echo json_encode(array('status' => 'error', 'message' => 'Missing required parameters'));
        return;
    }

    $from_date = new DateTime($leave_from);
    $to_date = new DateTime($leave_to);
    $interval = $from_date->diff($to_date);
    $days_needed = $interval->days + 1;

    // Get all leave balances for this staff (ONLY 'Done' status counted)
    $all_balances = $this->leave_taken_model->getStaffAllLeaveBalances($staff_id);
    
    $current_balance = 0;
    $leave_type_name = '';
    $alternatives = array();
    $all_leave_types = array();
    
    // Find current leave type balance and build complete list
    foreach ($all_balances as $bal) {
        $all_leave_types[] = array(
            'leave_type_id' => $bal['leave_type_id'],
            'leave_type_name' => $bal['leave_type_name'],
            'balance' => $bal['balance'],
            'alloted' => $bal['alloted'],
            'taken' => $bal['taken']
        );
        
        if ($bal['leave_type_id'] == $leave_type_id) {
            $current_balance = $bal['balance'];
            $leave_type_name = $bal['leave_type_name'];
        }
    }
    
    // Get alternatives (any leave type with balance > 0, excluding current)
    foreach ($all_balances as $bal) {
        if ($bal['leave_type_id'] != $leave_type_id && $bal['balance'] > 0) {
            $alternatives[] = array(
                'leave_type_id' => $bal['leave_type_id'],
                'leave_type_name' => $bal['leave_type_name'],
                'balance' => $bal['balance'],
                'alloted' => $bal['alloted'],
                'taken' => $bal['taken'],
                'is_primary' => false,
                'sufficient' => ($bal['balance'] >= $days_needed)
            );
        }
    }
    
    echo json_encode(array(
        'status' => 'success',
        'available' => ($current_balance >= $days_needed),
        'current_balance' => $current_balance,
        'leave_type_name' => $leave_type_name,
        'days_needed' => $days_needed,
        'alternatives' => $alternatives,
        'all_balances' => $all_leave_types,
        'all_leave_types' => $all_leave_types
    ));
}
    /**
     * Get staff leave balances
     */
   /**
 * Get staff leave balances
 */
public function get_staff_leave_balances()
{
    if (!$this->input->is_ajax_request()) {
        show_404();
    }

    $staff_id = $this->input->post('staff_id');
    
    if (empty($staff_id)) {
        echo json_encode(array('status' => 'error', 'message' => 'Staff ID required'));
        return;
    }

    $all_balances = $this->leave_taken_model->getStaffAllLeaveBalances($staff_id);
    
    echo json_encode(array(
        'status' => 'success',
        'balances' => $all_balances
    ));
}
    /**
     * Get documents for a leave record
     */
    public function get_documents()
    {
        if (!$this->input->is_ajax_request()) {
            show_404();
        }

        $leave_id = $this->input->post('leave_id');
        $documents = $this->leave_taken_model->getLeaveDocuments($leave_id);

        echo json_encode(array(
            'status' => 'success',
            'documents' => $documents
        ));
    }

    /**
     * Save additional leave
     */
    public function add_additional_leave()
    {
        $leave_request_id = $this->input->post('leave_request_id');
        
        if (empty($leave_request_id)) {
            $leave_request_id = $this->input->post('staff_leave_taken_id');
        }

        $is_ajax = $this->input->is_ajax_request();

        $this->form_validation->set_rules('leave_request_id', 'Leave Request ID', 'required|numeric');
        $this->form_validation->set_rules('staff_id', 'Staff', 'required|numeric');
        $this->form_validation->set_rules('leave_from', 'Leave From', 'required');
        $this->form_validation->set_rules('leave_to', 'Leave To', 'required');

        if ($this->form_validation->run() == FALSE) {
            $error_message = validation_errors('<div class="text-danger">', '</div>');
            if ($is_ajax) {
                echo json_encode(array('status' => 'error', 'message' => $error_message));
                return;
            } else {
                $this->session->set_flashdata('error', $error_message);
                redirect('admin/leave_taken/view/' . $leave_request_id);
                return;
            }
        }

        $from_date = new DateTime($this->input->post('leave_from'));
        $to_date = new DateTime($this->input->post('leave_to'));
        $interval = $from_date->diff($to_date);
        $days = $interval->days + 1;

        $data = array(
            'staff_leave_taken_id' => $leave_request_id,
            'staff_id' => $this->input->post('staff_id'),
            'leave_from' => $this->input->post('leave_from'),
            'leave_to' => $this->input->post('leave_to'),
            'number_of_days' => $this->input->post('number_of_days') ? $this->input->post('number_of_days') : $days,
            'note' => $this->input->post('note'),
            'allowed_by' => $this->customlib->getStaffID(),
            'updated_by' => $this->customlib->getStaffID(),
            'updated_at' => date('Y-m-d H:i:s'),
            'is_delete' => 0,
            'deleted_by' => '',
            'deleted_at' => '0000-00-00 00:00:00'
        );

        $additional_id = $this->leave_taken_model->saveAdditionalLeave($data);

        if ($is_ajax) {
            if ($additional_id) {
                echo json_encode(array(
                    'status' => 'success',
                    'message' => 'Additional leave added successfully',
                    'additional_id' => $additional_id
                ));
            } else {
                echo json_encode(array(
                    'status' => 'error',
                    'message' => 'Failed to add additional leave'
                ));
            }
        } else {
            if ($additional_id) {
                $this->session->set_flashdata('success', 'Additional leave added successfully');
            } else {
                $this->session->set_flashdata('error', 'Failed to add additional leave');
            }
            redirect('admin/leave_taken/view/' . $leave_request_id);
        }
    }

    /**
     * Get additional leaves list
     */
    public function get_additional_leaves()
    {
        if (!$this->input->is_ajax_request()) {
            show_404();
        }

        $staff_leave_taken_id = $this->input->post('staff_leave_taken_id');
        $additional = $this->leave_taken_model->getAdditionalLeaves($staff_leave_taken_id);

        echo json_encode(array(
            'status' => 'success',
            'additional' => $additional
        ));
    }

    /**
     * View detailed single profile transaction dataset
     */
    public function view($id)
    {
        if (!$this->rbac->hasPrivilege('staff_leave', 'can_view')) {
            access_denied();
        }

        $this->session->set_userdata('top_menu', 'HR');
        $this->session->set_userdata('sub_menu', 'admin/leave_taken/index');

        // Get leave record
        $data['record'] = $this->leave_taken_model->getLeaveTakenById($id);
        
        if (empty($data['record'])) {
            show_404();
        }

        // Get staff
        $data['staff'] = $this->leave_taken_model->getStaffById($data['record']['staff_id']);
        if (empty($data['staff'])) {
            $data['staff'] = array(
                'name' => 'N/A',
                'surname' => '',
                'employee_id' => 'N/A',
                'department_name' => 'N/A'
            );
        }
        
        // Get leave balance
        $data['balance'] = $this->leave_taken_model->getLeaveBalance(
            $data['record']['staff_id'], 
            $data['record']['leave_types_id']
        );
        
        // Get documents
        $data['documents'] = $this->leave_taken_model->getLeaveDocuments($id);
        
        // Get additional leaves
        $data['additional_leaves'] = $this->leave_taken_model->getAdditionalLeaves($id);
        
        // Get all balances
        $data['all_balances'] = $this->leave_taken_model->getStaffAllLeaveBalances($data['record']['staff_id']);
        
        // Get deductions
        $data['deductions'] = $this->leave_taken_model->getLeaveDeductions($id);
        
        // Get deduction summary
        $data['deduction_summary'] = $this->leave_taken_model->getDeductionSummary($id);
        
        // Get status history
        $data['status_history'] = $this->leave_taken_model->getLeaveStatusHistory($id);
        
        // Get approver details
        if ($data['record']['approved_by'] > 0) {
            $data['approver'] = $this->db->select('name, surname, employee_id')
                ->where('id', $data['record']['approved_by'])
                ->get('staff')
                ->row_array();
        } else {
            $data['approver'] = null;
        }
        
        // Get submitter
        if ($data['record']['submitted_by'] > 0) {
            $data['submitter'] = $this->db->select('name, surname, employee_id')
                ->where('id', $data['record']['submitted_by'])
                ->get('staff')
                ->row_array();
        } else {
            $data['submitter'] = null;
        }
        
        // Get updater
        if ($data['record']['updated_by'] > 0) {
            $data['updater'] = $this->db->select('name, surname, employee_id')
                ->where('id', $data['record']['updated_by'])
                ->get('staff')
                ->row_array();
        } else {
            $data['updater'] = null;
        }
        
        // Get leave type name
        if (!empty($data['record']['leave_types_id'])) {
            $leave_type = $this->db->select('type')
                ->where('id', $data['record']['leave_types_id'])
                ->get('leave_types')
                ->row_array();
            $data['record']['leave_type_name'] = $leave_type ? $leave_type['type'] : 'General Leave';
        } else {
            $data['record']['leave_type_name'] = 'General Leave';
        }
        
        $data['page_title'] = 'Leave Details';

        $this->load->view('layout/header', $data);
        $this->load->view('admin/leave_taken/view_info', $data);
        $this->load->view('layout/footer', $data);
    }

    /**
     * Get leave records for datatable (AJAX)
     */
    public function get_records()
    {
        if (!$this->input->is_ajax_request()) {
            show_404();
        }

        $page = $this->input->post('page') ? (int)$this->input->post('page') : 1;
        $search = $this->input->post('search') ? $this->input->post('search') : '';
        $limit = 30;
        $offset = ($page - 1) * $limit;

        $records = $this->leave_taken_model->getLeaveTakenRecords($limit, $offset, $search);
        $total = $this->leave_taken_model->getLeaveTakenCount($search);

        echo json_encode(array(
            'records' => $records,
            'total' => $total,
            'current_page' => $page,
            'per_page' => $limit,
            'total_pages' => ceil($total / $limit)
        ));
    }
}