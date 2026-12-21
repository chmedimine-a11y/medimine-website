<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Task_management extends Admin_Controller {

    public function __construct() {
        parent::__construct();
        
        if (!$this->session->userdata('hospitaladmin')) {
            redirect('site/login');
        }
        
        $this->load->database();
        $this->load->helper('url');
        $this->load->helper('form');
        $this->load->library('session');
        $this->load->library('form_validation');
        $this->load->model('Document_model');
        
        $this->admin_session = $this->session->userdata('hospitaladmin');
        $this->staff_id = $this->admin_session['id'] ?? 0;
    }

    /**
     * Task Dashboard
     */
    public function dashboard() {
        $staff_id = $this->staff_id;
        $is_task_manager = $this->is_task_manager();
        $task_view = $this->input->get('task_view') ?: ($is_task_manager ? 'all' : 'mine');
        $selected_staff_id = (int) $this->input->get('staff_id');
        
        $data['statistics'] = $this->get_task_statistics($staff_id);
        $data['recent_tasks'] = $this->get_recent_tasks($staff_id);
        $data['upcoming_deadlines'] = $this->get_upcoming_deadlines($staff_id);
        $data['overdue_tasks'] = $this->get_overdue_tasks($staff_id);
        $data['status_distribution'] = $this->get_status_distribution($staff_id);
        $data['department_distribution'] = $this->get_department_distribution($staff_id, $is_task_manager);
        $data['dashboard_tasks'] = $this->get_dashboard_tasks($staff_id, $task_view, $selected_staff_id);
        $data['task_staff'] = $this->get_task_staff();
        $data['task_view'] = $task_view;
        $data['selected_staff_id'] = $selected_staff_id;
        $data['is_task_manager'] = $is_task_manager;
        $data['staff_info'] = $this->get_staff_info($staff_id);
        $data['title'] = 'Task Dashboard';
        
        $this->load->view('layout/header', $data);
        $this->load->view('admin/task/dashboard', $data);
        $this->load->view('layout/footer', $data);
    }

    /**
     * Create New Task
     */
    public function create() {
        $staff_id = $this->staff_id;
        $admin_session = $this->admin_session;
        
        if ($this->input->post()) {
            $this->form_validation->set_rules('task_title', 'Task Title', 'required');
            $this->form_validation->set_rules('task_description', 'Description', 'required');
            $this->form_validation->set_rules('assigned_to', 'Assigned To', 'required');
            $this->form_validation->set_rules('deadline', 'Deadline', 'required');
            
            if ($this->form_validation->run() == TRUE) {
                $assigned_to = (int) $this->input->post('assigned_to');
                $role_id = (int) $this->input->post('role_id');
                if (!$this->can_assign_task_to($assigned_to, $role_id)) {
                    $this->session->set_flashdata('error', 'You do not have permission to assign this task to the selected staff member in that role.');
                    redirect('admin/task_management/create');
                }

                $task_data = array(
                    'task_id' => $this->generate_task_id(),
                    'task_title' => $this->input->post('task_title'),
                    'task_description' => $this->input->post('task_description'),
                    'assigned_by' => $staff_id,
                    'assigned_to' => $assigned_to,
                    'role_id' => $role_id,
                    'department_id' => $this->input->post('department_id'),
                    'priority' => $this->input->post('priority'),
                    'deadline' => $this->input->post('deadline'),
                    'task_type' => $this->input->post('task_type'),
                    'category' => $this->input->post('category'),
                    'estimated_hours' => $this->input->post('estimated_hours'),
                    'status' => 'not_started',
                    'progress' => 0,
                    'is_deleted' => 0,
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s')
                );
                
                $inserted = $this->db->insert('tasks', $task_data);
                $task_id = $this->db->insert_id();
                
                if ($inserted && $task_id) {
                    // Add initial status to task_status table
                    $status_data = array(
                        'task_id' => $task_id,
                        'status' => 'not_started',
                        'action_by' => $staff_id,
                        'created_at' => date('Y-m-d H:i:s')
                    );
                    $this->db->insert('task_status', $status_data);
                    
                    // Handle document uploads
                    $uploaded_files = array();
                    $upload_errors = array();
                    
                    if (isset($_FILES['documents']) && !empty($_FILES['documents']['name'][0])) {
                        $document_notes = $this->input->post('document_notes');
                        $note = isset($document_notes[0]) ? trim($document_notes[0]) : '';
                        
                        $result = $this->Document_model->upload_documents(
                            $_FILES['documents'],
                            $task_id,
                            $staff_id,
                            $note
                        );
                        
                        if ($result['success']) {
                            $uploaded_files = $result['uploaded'];
                        }
                        if (!empty($result['errors'])) {
                            $upload_errors = $result['errors'];
                        }
                    }
                    
                    // Add to history
                    $history_description = 'Task created by ' . ($admin_session['name'] ?? 'System');
                    if (!empty($uploaded_files)) {
                        $history_description .= ' with ' . count($uploaded_files) . ' document(s) uploaded';
                    }
                    if (!empty($upload_errors)) {
                        $history_description .= ' (Some documents failed to upload)';
                    }
                    
                    $history_data = array(
                        'task_id' => $task_id,
                        'action_type' => 'created',
                        'action_description' => $history_description,
                        'performed_by' => $staff_id,
                        'created_at' => date('Y-m-d H:i:s')
                    );
                    $this->db->insert('task_history', $history_data);

                    $this->notify_task_assignee($task_data['assigned_to'], $task_id, $task_data['task_title']);
                    
                    $success_message = 'Task created successfully!';
                    if (!empty($uploaded_files)) {
                        $success_message .= ' ' . count($uploaded_files) . ' document(s) uploaded.';
                    }
                    if (!empty($upload_errors)) {
                        $success_message .= ' Warning: ' . implode(' ', $upload_errors);
                    }
                    
                    $this->session->set_flashdata('success', $success_message);
                    redirect('admin/task_management/view/' . $task_id);
                } else {
                    log_message('error', 'Task creation failed: ' . json_encode($this->db->error()));
                    $this->session->set_flashdata('error', 'Task could not be created. Please check the task table columns.');
                }
            }
        }
        
        // Get current user's roles
        $user_roles = array();
        if ($this->db->table_exists('staff_roles')) {
            $user_roles_query = $this->db
                ->select('role_id')
                ->where('staff_id', $staff_id)
                ->get('staff_roles');
            $user_roles = ($user_roles_query) ? $user_roles_query->result_array() : array();
        }
        
        $user_role_ids = array_column($user_roles, 'role_id');
        
        $permitted_roles = array();
        $is_superadmin = $this->check_is_admin();
        
        if ($is_superadmin) {
            $roles_query = $this->db->get('roles');
            $permitted_roles = ($roles_query) ? $roles_query->result_array() : array();
            
            foreach ($permitted_roles as &$role) {
                $staff_count = $this->db
                    ->join('staff', 'staff.id = staff_roles.staff_id')
                    ->where('role_id', $role['id'])
                    ->where('staff.is_active', 1)
                    ->count_all_results('staff_roles');
                $role['staff_count'] = $staff_count;
            }
        } else if (!empty($user_role_ids)) {
            $this->db->select('DISTINCT task_assignment_permissions.assignee_role_id, roles.*');
            $this->db->join('roles', 'roles.id = task_assignment_permissions.assignee_role_id');
            $this->db->where('task_assignment_permissions.can_assign', 1);
            $this->db->group_start();
            $this->db->where_in('task_assignment_permissions.assigner_role_id', $user_role_ids);
            $this->db->or_where('task_assignment_permissions.asigner_staff_id', $staff_id);
            $this->db->group_end();
            $this->db->order_by('roles.name', 'ASC');
            $permitted_query = $this->db->get('task_assignment_permissions');
            $permitted_roles = ($permitted_query) ? $permitted_query->result_array() : array();
            
            foreach ($permitted_roles as &$role) {
                $staff_count = $this->db
                    ->join('staff', 'staff.id = staff_roles.staff_id')
                    ->where('role_id', $role['id'])
                    ->where('staff.is_active', 1)
                    ->count_all_results('staff_roles');
                $role['staff_count'] = $staff_count;
            }
        }
        
        $data['permitted_staff'] = array();
        if (!empty($permitted_roles)) {
            $permitted_role_ids = array_column($permitted_roles, 'id');
            
            if (!empty($permitted_role_ids)) {
                $staff_query = $this->db
                    ->select('staff.*, roles.name as role_name, roles.id as role_id')
                    ->join('staff_roles', 'staff_roles.staff_id = staff.id')
                    ->join('roles', 'roles.id = staff_roles.role_id')
                    ->where_in('staff_roles.role_id', $permitted_role_ids)
                    ->where('staff.is_active', 1)
                    ->where('staff.id !=', $staff_id)
                    ->order_by('staff.name', 'ASC')
                    ->get('staff');
                $data['permitted_staff'] = ($staff_query) ? $staff_query->result_array() : array();
            }
        }
        
        $role_mapping = array();
        if (!empty($user_role_ids)) {
            foreach ($user_role_ids as $assigner_role_id) {
                $this->db->select('roles.*');
                $this->db->join('roles', 'roles.id = task_assignment_permissions.assignee_role_id');
                $this->db->where('task_assignment_permissions.asigner_staff_id', $staff_id);
                $this->db->where('task_assignment_permissions.assigner_role_id', $assigner_role_id);
                $this->db->where('task_assignment_permissions.can_assign', 1);
                $assignees_query = $this->db->get('task_assignment_permissions');
                $assignees = ($assignees_query) ? $assignees_query->result_array() : array();
                
                if (!empty($assignees)) {
                    $role_mapping[$assigner_role_id] = $assignees;
                }
            }
        }
        
        $departments_query = $this->db->get('department');
        $data['departments'] = ($departments_query) ? $departments_query->result_array() : array();
        
        $my_roles_query = $this->db
            ->select('roles.*')
            ->join('roles', 'roles.id = staff_roles.role_id')
            ->where('staff_roles.staff_id', $staff_id)
            ->get('staff_roles');
        $data['my_roles'] = ($my_roles_query) ? $my_roles_query->result_array() : array();
        
        $data['permitted_roles'] = $permitted_roles;
        $data['staff_info'] = $this->get_staff_info($staff_id);
        $data['role_mapping'] = $role_mapping;
        $data['title'] = 'Create Task';
        
        $this->load->view('layout/header', $data);
        $this->load->view('admin/task/create', $data);
        $this->load->view('layout/footer', $data);
    }

    /**
     * Upload Document (AJAX or Form)
     */
    public function upload_document($task_id) {
        $staff_id = $this->staff_id;
        
        $task = $this->db->where('id', $task_id)->get('tasks')->row_array();
        if (!$task) {
            $this->session->set_flashdata('error', 'Task not found.');
            redirect('admin/task_management/dashboard');
        }
        if (!$this->can_manage_task($task)) {
            $this->session->set_flashdata('error', 'You are not authorized to update this task.');
            redirect('admin/task_management/view/' . $task_id);
        }
        
        if ($this->input->post()) {
            $note = $this->input->post('note') ? trim($this->input->post('note')) : '';
            
            $result = $this->Document_model->upload_documents(
                $_FILES['documents'],
                $task_id,
                $staff_id,
                $note
            );
            
            if ($result['success']) {
                $history_data = array(
                    'task_id' => $task_id,
                    'action_type' => 'document_uploaded',
                    'action_description' => 'Uploaded ' . count($result['uploaded']) . ' document(s)',
                    'performed_by' => $staff_id,
                    'created_at' => date('Y-m-d H:i:s')
                );
                $this->db->insert('task_history', $history_data);
            }
            
            $this->session->set_flashdata('success', $result['message']);
            redirect('admin/task_management/view/' . $task_id);
        }
        
        redirect('admin/task_management/view/' . $task_id);
    }

    /**
     * Delete Document (AJAX)
     */
    public function delete_document($doc_id) {
        $staff_id = $this->staff_id;
        
        $doc = $this->Document_model->get_document($doc_id);
        if (empty($doc)) {
            echo json_encode(['status' => 'error', 'message' => 'Document not found.']);
            return;
        }
        $task_query = $this->db->where('id', $doc['task_id'])->get('tasks');
        $task = ($task_query) ? $task_query->row_array() : array();
        if (!$task || !$this->can_manage_task($task)) {
            echo json_encode(['status' => 'error', 'message' => 'You are not authorized to delete this document.']);
            return;
        }
        
        if ($this->Document_model->delete_document($doc_id)) {
            $history_data = array(
                'task_id' => $doc['task_id'],
                'action_type' => 'document_deleted',
                'action_description' => 'Deleted document: ' . basename($doc['documents']),
                'performed_by' => $staff_id,
                'created_at' => date('Y-m-d H:i:s')
            );
            $this->db->insert('task_history', $history_data);
            
            echo json_encode(['status' => 'success', 'message' => 'Document deleted successfully.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to delete document.']);
        }
    }

    /**
     * Update Task Status - Uses task_status table
     */
    public function update_status($id) {
        $staff_id = $this->staff_id;
        $admin_session = $this->admin_session;
        
        $task_query = $this->db->where('id', $id)->get('tasks');
        $task = ($task_query) ? $task_query->row_array() : array();
        if (!$task) {
            show_404();
        }
        if (!$this->can_manage_task($task)) {
            $this->session->set_flashdata('error', 'You are not authorized to update this task.');
            redirect('admin/task_management/view/' . $id);
        }
        
        $status = $this->input->post('status');
        $progress = $this->input->post('progress');
        
        $old_status = $task['status'];
        
        // Update tasks table
        $update_data = array(
            'status' => $status,
            'progress' => $progress,
            'updated_at' => date('Y-m-d H:i:s')
        );
        
        if ($status == 'completed') {
            $update_data['completed_date'] = date('Y-m-d H:i:s');
            $this->update_performance_points($task['assigned_to'], $task['deadline']);
        }
        
        $this->db->where('id', $id)->update('tasks', $update_data);
        
        // Add status entry to task_status table
        $status_data = array(
            'task_id' => $id,
            'status' => $status,
            'action_by' => $staff_id,
            'created_at' => date('Y-m-d H:i:s')
        );
        $this->db->insert('task_status', $status_data);
        
        // Add to history
        if ($old_status != $status) {
            $history_data = array(
                'task_id' => $id,
                'action_type' => 'status_changed',
                'action_description' => 'Status changed from ' . $old_status . ' to ' . $status . ' by ' . ($admin_session['name'] ?? 'System'),
                'previous_value' => $old_status,
                'new_value' => $status,
                'performed_by' => $staff_id,
                'created_at' => date('Y-m-d H:i:s')
            );
            $this->db->insert('task_history', $history_data);
        }
        
        if ($old_status != $status) {
            $this->session->set_flashdata('success', 'Task status updated successfully!');
        } else {
            $this->session->set_flashdata('info', 'Task status updated successfully!');
        }
        redirect('admin/task_management/view/' . $id);
    }

    /**
     * Quick Complete Task - For staff assigned to the task
     */
    public function quick_complete($id) {
        $staff_id = $this->staff_id;
        $admin_session = $this->admin_session;
        
        $task_query = $this->db->where('id', $id)->get('tasks');
        $task = ($task_query) ? $task_query->row_array() : array();
        if (!$task) {
            $this->session->set_flashdata('error', 'Task not found.');
            redirect('admin/task_management/dashboard');
        }
        
        // Check if staff is assigned to this task or is admin
        if (!$this->can_manage_task($task)) {
            $this->session->set_flashdata('error', 'You are not authorized to complete this task.');
            redirect('admin/task_management/view/' . $id);
        }
        
        $old_status = $task['status'];
        $status = 'completed';
        $progress = 100;
        
        // Update tasks table
        $update_data = array(
            'status' => $status,
            'progress' => $progress,
            'completed_date' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        );
        
        $this->db->where('id', $id)->update('tasks', $update_data);
        
        // Update performance points
        $this->update_performance_points($task['assigned_to'], $task['deadline']);
        
        // Add status entry to task_status table
        $status_data = array(
            'task_id' => $id,
            'status' => $status,
            'action_by' => $staff_id,
            'created_at' => date('Y-m-d H:i:s')
        );
        $this->db->insert('task_status', $status_data);
        
        // Add to history
        $history_data = array(
            'task_id' => $id,
            'action_type' => 'status_changed',
            'action_description' => 'Task marked as completed by ' . ($admin_session['name'] ?? 'System'),
            'previous_value' => $old_status,
            'new_value' => 'completed',
            'performed_by' => $staff_id,
            'created_at' => date('Y-m-d H:i:s')
        );
        $this->db->insert('task_history', $history_data);
        
        $this->session->set_flashdata('success', 'Task marked as completed successfully!');
        redirect('admin/task_management/view/' . $id);
    }

    /**
     * AJAX: Get staff by role
     */
    public function get_staff_by_role() {
        $staff_id = $this->staff_id;
        $role_id = $this->input->post('role_id');
        $is_superadmin = $this->check_is_admin();
        
        if (empty($role_id)) {
            if ($is_superadmin) {
                $staff_query = $this->db
                    ->select('staff.id, staff.name, staff.surname, staff.email, roles.name as role_name')
                    ->join('staff_roles', 'staff_roles.staff_id = staff.id', 'left')
                    ->join('roles', 'roles.id = staff_roles.role_id', 'left')
                    ->where('staff.is_active', 1)
                    ->where('staff.id !=', $staff_id)
                    ->order_by('staff.name', 'ASC')
                    ->get('staff');
                $staff = ($staff_query) ? $staff_query->result_array() : array();
            } else {
                $user_roles_query = $this->db
                    ->select('role_id')
                    ->where('staff_id', $staff_id)
                    ->get('staff_roles');
                $user_roles = ($user_roles_query) ? $user_roles_query->result_array() : array();
                $user_role_ids = array_column($user_roles, 'role_id');
                
                $permitted_role_ids = array();
                if (!empty($user_role_ids)) {
                    $permitted_query = $this->db
                        ->select('DISTINCT assignee_role_id')
                        ->where('asigner_staff_id', $staff_id)
                        ->where_in('assigner_role_id', $user_role_ids)
                        ->where('can_assign', 1)
                        ->get('task_assignment_permissions');
                    $permitted_roles = ($permitted_query) ? $permitted_query->result_array() : array();
                    $permitted_role_ids = array_column($permitted_roles, 'assignee_role_id');
                }
                
                if (!empty($permitted_role_ids)) {
                    $staff_query = $this->db
                        ->select('staff.id, staff.name, staff.surname, staff.email, roles.name as role_name')
                        ->join('staff_roles', 'staff_roles.staff_id = staff.id')
                        ->join('roles', 'roles.id = staff_roles.role_id')
                        ->where_in('staff_roles.role_id', $permitted_role_ids)
                        ->where('staff.is_active', 1)
                        ->where('staff.id !=', $staff_id)
                        ->order_by('staff.name', 'ASC')
                        ->get('staff');
                    $staff = ($staff_query) ? $staff_query->result_array() : array();
                } else {
                    $staff = array();
                }
            }
        } else {
            if ($is_superadmin) {
                $staff_query = $this->db
                    ->select('staff.id, staff.name, staff.surname, staff.email, roles.name as role_name')
                    ->join('staff_roles', 'staff_roles.staff_id = staff.id')
                    ->join('roles', 'roles.id = staff_roles.role_id')
                    ->where('staff_roles.role_id', $role_id)
                    ->where('staff.is_active', 1)
                    ->where('staff.id !=', $staff_id)
                    ->order_by('staff.name', 'ASC')
                    ->get('staff');
                $staff = ($staff_query) ? $staff_query->result_array() : array();
            } else {
                $user_roles_query = $this->db
                    ->select('role_id')
                    ->where('staff_id', $staff_id)
                    ->get('staff_roles');
                $user_roles = ($user_roles_query) ? $user_roles_query->result_array() : array();
                $user_role_ids = array_column($user_roles, 'role_id');
                
                $has_permission = false;
                if (!empty($user_role_ids)) {
                    $check_query = $this->db
                        ->where('asigner_staff_id', $staff_id)
                        ->where_in('assigner_role_id', $user_role_ids)
                        ->where('assignee_role_id', $role_id)
                        ->where('can_assign', 1)
                        ->get('task_assignment_permissions');
                    $check = ($check_query) ? $check_query->row_array() : array();
                    $has_permission = !empty($check);
                }
                
                if ($has_permission) {
                    $staff_query = $this->db
                        ->select('staff.id, staff.name, staff.surname, staff.email, roles.name as role_name')
                        ->join('staff_roles', 'staff_roles.staff_id = staff.id')
                        ->join('roles', 'roles.id = staff_roles.role_id')
                        ->where('staff_roles.role_id', $role_id)
                        ->where('staff.is_active', 1)
                        ->where('staff.id !=', $staff_id)
                        ->order_by('staff.name', 'ASC')
                        ->get('staff');
                    $staff = ($staff_query) ? $staff_query->result_array() : array();
                } else {
                    $staff = array();
                }
            }
        }
        
        echo json_encode($staff);
    }

    /**
     * AJAX: Get assignee roles by staff ID
     */
    public function get_assignee_roles_by_staff() {
        $staff_id = $this->input->post('staff_id');
        
        if (empty($staff_id)) {
            echo json_encode(['error' => 'Staff ID is required']);
            return;
        }
        
        $staff_roles = array();
        if ($this->db->table_exists('staff_roles')) {
            $staff_roles_query = $this->db
                ->select('role_id')
                ->where('staff_id', $staff_id)
                ->get('staff_roles');
            $staff_roles = ($staff_roles_query) ? $staff_roles_query->result_array() : array();
        }
        $staff_role_ids = array_column($staff_roles, 'role_id');
        
        $existing_permissions = array();
        $permissions_query = $this->db
            ->where('asigner_staff_id', $staff_id)
            ->get('task_assignment_permissions');
        $permissions = ($permissions_query) ? $permissions_query->result_array() : array();
        
        foreach ($permissions as $perm) {
            $existing_permissions[$perm['assigner_role_id']][$perm['assignee_role_id']] = $perm['can_assign'];
        }
        
        $roles_query = $this->db
            ->order_by('name', 'ASC')
            ->get('roles');
        $all_roles = ($roles_query) ? $roles_query->result_array() : array();
        
        $assigner_roles = array();
        if (!empty($staff_role_ids)) {
            $assigner_roles_query = $this->db
                ->where_in('id', $staff_role_ids)
                ->get('roles');
            $assigner_roles = ($assigner_roles_query) ? $assigner_roles_query->result_array() : array();
        }
        
        $response = array(
            'staff_roles' => $assigner_roles,
            'all_roles' => $all_roles,
            'existing_permissions' => $existing_permissions
        );
        
        echo json_encode($response);
    }

    /**
     * AJAX: Get staff roles by staff ID
     */
    public function get_staff_roles() {
        $staff_id = $this->input->post('staff_id');
        
        if (empty($staff_id)) {
            echo json_encode([]);
            return;
        }
        
        $roles_query = $this->db
            ->select('roles.*')
            ->join('roles', 'roles.id = staff_roles.role_id')
            ->where('staff_roles.staff_id', $staff_id)
            ->get('staff_roles');
        $roles = ($roles_query) ? $roles_query->result_array() : array();
        
        echo json_encode($roles);
    }

    /**
     * View Task
     */
    public function view($id) {
        $staff_id = $this->staff_id;
        
        $task_query = $this->db
            ->select('tasks.*, assigned.name as assigned_by_name, assigned.surname as assigned_by_surname, assignee.name as assigned_to_name, assignee.surname as assigned_to_surname')
            ->join('staff as assigned', 'assigned.id = tasks.assigned_by', 'left')
            ->join('staff as assignee', 'assignee.id = tasks.assigned_to', 'left')
            ->where('tasks.id', $id)
            ->where('(tasks.is_deleted = 0 OR tasks.is_deleted IS NULL)', null, false)
            ->get('tasks');
        
        $task = ($task_query) ? $task_query->row_array() : array();
        
        if (!$task) {
            show_404();
        }
        
        $data['task'] = $task;
        $data['title'] = 'Task Details - ' . $task['task_id'];
        
        // Get task status history
        $status_history_query = $this->db
            ->select('task_status.*, staff.name, staff.surname')
            ->join('staff', 'staff.id = task_status.action_by', 'left')
            ->where('task_status.task_id', $id)
            ->order_by('task_status.created_at', 'DESC')
            ->get('task_status');
        $data['status_history'] = ($status_history_query) ? $status_history_query->result_array() : array();
        
        // Get current status with action by
        $current_status_query = $this->db
            ->select('task_status.*, staff.name, staff.surname')
            ->join('staff', 'staff.id = task_status.action_by', 'left')
            ->where('task_status.task_id', $id)
            ->order_by('task_status.id', 'DESC')
            ->limit(1)
            ->get('task_status');
        $data['current_status'] = ($current_status_query) ? $current_status_query->row_array() : array();
        
        // Get ALL staff for transfer/handover
        $staff_query = $this->db
            ->select('staff.*, roles.name as role_name')
            ->join('staff_roles', 'staff_roles.staff_id = staff.id', 'left')
            ->join('roles', 'roles.id = staff_roles.role_id', 'left')
            ->order_by('staff.name', 'ASC')
            ->get('staff');
        $data['staff'] = ($staff_query) ? $staff_query->result_array() : array();
        
        // Get all roles for transfer filter
        $roles_query = $this->db->get('roles');
        $data['roles'] = ($roles_query) ? $roles_query->result_array() : array();
        
        // Get history
        $history_query = $this->db
            ->select('task_history.*, staff.name, staff.surname')
            ->join('staff', 'staff.id = task_history.performed_by', 'left')
            ->where('task_history.task_id', $id)
            ->order_by('task_history.created_at', 'DESC')
            ->get('task_history');
        $data['history'] = ($history_query) ? $history_query->result_array() : array();
        
        // Get messages
        $messages_query = $this->db
            ->select('task_messages.*, staff.name, staff.surname, staff.image')
            ->join('staff', 'staff.id = task_messages.staff_id', 'left')
            ->where('task_messages.task_id', $id)
            ->order_by('task_messages.created_at', 'ASC')
            ->get('task_messages');
        $data['messages'] = ($messages_query) ? $messages_query->result_array() : array();
        
        // Get rating
        $rating_query = $this->db->where('task_id', $id)->get('task_ratings');
        $data['rating'] = ($rating_query) ? $rating_query->row_array() : array();
        
        // Get documents
        $data['documents'] = $this->Document_model->get_task_documents($id);
        $data['document_count'] = $this->Document_model->count_task_documents($id);
        
        // Check if current user is assigned to this task
        $data['is_assigned'] = ($task['assigned_to'] == $staff_id);
        $data['is_admin'] = $this->is_task_manager();
        
        $this->load->view('layout/header', $data);
        $this->load->view('admin/task/view', $data);
        $this->load->view('layout/footer', $data);
    }

    /**
     * My Tasks
     */
    public function my_tasks() {
        $staff_id = $this->staff_id;
        
        $tasks_query = $this->db
            ->select('tasks.*, assigned.name as assigned_by_name, assigned.surname as assigned_by_surname, 
                     (SELECT status FROM task_status WHERE task_id = tasks.id ORDER BY id DESC LIMIT 1) as current_status,
                     (SELECT action_by FROM task_status WHERE task_id = tasks.id ORDER BY id DESC LIMIT 1) as last_action_by')
            ->join('staff as assigned', 'assigned.id = tasks.assigned_by', 'left')
            ->where('tasks.assigned_to', $staff_id)
            ->where('(tasks.is_deleted = 0 OR tasks.is_deleted IS NULL)', null, false)
            ->order_by('tasks.created_at', 'DESC')
            ->get('tasks');
        
        $data['tasks'] = ($tasks_query) ? $tasks_query->result_array() : array();
        $data['title'] = 'My Tasks';
        
        $this->load->view('layout/header', $data);
        $this->load->view('admin/task/my_tasks', $data);
        $this->load->view('layout/footer', $data);
    }

    /**
     * Assigned Tasks
     */
    public function assigned_tasks() {
        $staff_id = $this->staff_id;
        
        $tasks_query = $this->db
            ->select('tasks.*, assignee.name as assigned_to_name, assignee.surname as assigned_to_surname,
                     (SELECT status FROM task_status WHERE task_id = tasks.id ORDER BY id DESC LIMIT 1) as current_status,
                     (SELECT action_by FROM task_status WHERE task_id = tasks.id ORDER BY id DESC LIMIT 1) as last_action_by')
            ->join('staff as assignee', 'assignee.id = tasks.assigned_to', 'left')
            ->where('tasks.assigned_by', $staff_id)
            ->where('(tasks.is_deleted = 0 OR tasks.is_deleted IS NULL)', null, false)
            ->order_by('tasks.created_at', 'DESC')
            ->get('tasks');
        
        $data['tasks'] = ($tasks_query) ? $tasks_query->result_array() : array();
        $data['title'] = 'Assigned Tasks';
        
        $this->load->view('layout/header', $data);
        $this->load->view('admin/task/assigned_tasks', $data);
        $this->load->view('layout/footer', $data);
    }

    /**
     * All Tasks
     */
    public function all_tasks() {
        $staff_id = $this->staff_id;
        $is_task_manager = $this->is_task_manager();
        $this->db
            ->select('tasks.*, assigned.name as assigned_by_name, assigned.surname as assigned_by_surname, assignee.name as assigned_to_name, assignee.surname as assigned_to_surname,
                     (SELECT status FROM task_status WHERE task_id = tasks.id ORDER BY id DESC LIMIT 1) as current_status,
                     (SELECT action_by FROM task_status WHERE task_id = tasks.id ORDER BY id DESC LIMIT 1) as last_action_by')
            ->join('staff as assigned', 'assigned.id = tasks.assigned_by', 'left')
            ->join('staff as assignee', 'assignee.id = tasks.assigned_to', 'left')
            ->where('(tasks.is_deleted = 0 OR tasks.is_deleted IS NULL)', null, false)
            ->order_by('tasks.created_at', 'DESC');

        if (!$is_task_manager) {
            $this->db->where("(tasks.assigned_to = {$staff_id} OR tasks.assigned_by = {$staff_id})");
        }

        $tasks_query = $this->db->get('tasks');
        
        $data['tasks'] = ($tasks_query) ? $tasks_query->result_array() : array();
        $data['title'] = 'All Tasks';
        
        $this->load->view('layout/header', $data);
        $this->load->view('admin/task/all_tasks', $data);
        $this->load->view('layout/footer', $data);
    }

    /**
     * Transfer Task
     */
    public function transfer($id) {
        $staff_id = $this->staff_id;
        $admin_session = $this->admin_session;
        
        $task_query = $this->db->where('id', $id)->get('tasks');
        $task = ($task_query) ? $task_query->row_array() : array();
        if (!$task) {
            show_404();
        }
        if (!$this->can_manage_task($task)) {
            $this->session->set_flashdata('error', 'You are not authorized to transfer this task.');
            redirect('admin/task_management/view/' . $id);
        }
        
        $new_assignee = $this->input->post('new_assignee');
        $reason = $this->input->post('reason');
        $old_assignee = $task['assigned_to'];
        
        $update_data = array(
            'assigned_to' => $new_assignee,
            'updated_at' => date('Y-m-d H:i:s')
        );
        
        $this->db->where('id', $id)->update('tasks', $update_data);
        
        // Add status entry
        $status_data = array(
            'task_id' => $id,
            'status' => 'transferred',
            'action_by' => $staff_id,
            'created_at' => date('Y-m-d H:i:s')
        );
        $this->db->insert('task_status', $status_data);
        
        $history_data = array(
            'task_id' => $id,
            'action_type' => 'transferred',
            'action_description' => 'Task transferred from ' . $this->get_staff_name($old_assignee) . ' to ' . $this->get_staff_name($new_assignee) . '. Reason: ' . $reason,
            'previous_value' => $old_assignee,
            'new_value' => $new_assignee,
            'performed_by' => $staff_id,
            'created_at' => date('Y-m-d H:i:s')
        );
        $this->db->insert('task_history', $history_data);
        
        $this->session->set_flashdata('success', 'Task transferred successfully!');
        redirect('admin/task_management/view/' . $id);
    }

    /**
     * Handover Task
     */
    public function handover($id) {
        $staff_id = $this->staff_id;
        $admin_session = $this->admin_session;
        
        $task_query = $this->db->where('id', $id)->get('tasks');
        $task = ($task_query) ? $task_query->row_array() : array();
        if (!$task) {
            show_404();
        }
        if (!$this->can_manage_task($task)) {
            $this->session->set_flashdata('error', 'You are not authorized to hand over this task.');
            redirect('admin/task_management/view/' . $id);
        }
        
        $new_assignee = $this->input->post('new_assignee');
        $reason = $this->input->post('reason');
        $old_assignee = $task['assigned_to'];
        
        $update_data = array(
            'assigned_to' => $new_assignee,
            'updated_at' => date('Y-m-d H:i:s')
        );
        
        $this->db->where('id', $id)->update('tasks', $update_data);
        
        // Add status entry
        $status_data = array(
            'task_id' => $id,
            'status' => 'handed_over',
            'action_by' => $staff_id,
            'created_at' => date('Y-m-d H:i:s')
        );
        $this->db->insert('task_status', $status_data);
        
        $history_data = array(
            'task_id' => $id,
            'action_type' => 'handed_over',
            'action_description' => 'Task handed over from ' . $this->get_staff_name($old_assignee) . ' to ' . $this->get_staff_name($new_assignee) . '. Reason: ' . $reason,
            'previous_value' => $old_assignee,
            'new_value' => $new_assignee,
            'performed_by' => $staff_id,
            'created_at' => date('Y-m-d H:i:s')
        );
        $this->db->insert('task_history', $history_data);
        
        $this->session->set_flashdata('success', 'Task handed over successfully!');
        redirect('admin/task_management/view/' . $id);
    }

    /**
     * Add Message
     */
    public function add_message($id) {
        $staff_id = $this->staff_id;
        $admin_session = $this->admin_session;
        $task_query = $this->db->where('id', $id)->get('tasks');
        $task = ($task_query) ? $task_query->row_array() : array();
        if (!$task || !$this->can_manage_task($task)) {
            $this->session->set_flashdata('error', 'You are not authorized to update this task.');
            redirect('admin/task_management/view/' . $id);
        }
        
        $message = $this->input->post('message');
        $is_issue = $this->input->post('is_issue') ? 1 : 0;
        
        $message_data = array(
            'task_id' => $id,
            'staff_id' => $staff_id,
            'message_type' => $is_issue ? 'issue' : 'message',
            'message' => $message,
            'is_issue' => $is_issue,
            'created_at' => date('Y-m-d H:i:s')
        );
        
        $this->db->insert('task_messages', $message_data);
        
        $history_data = array(
            'task_id' => $id,
            'action_type' => 'message_added',
            'action_description' => 'Message added by ' . ($admin_session['name'] ?? 'System') . ': ' . substr($message, 0, 100),
            'performed_by' => $staff_id,
            'created_at' => date('Y-m-d H:i:s')
        );
        $this->db->insert('task_history', $history_data);
        
        $this->session->set_flashdata('success', 'Message added successfully!');
        redirect('admin/task_management/view/' . $id);
    }

    /**
     * Add Rating
     */
    public function add_rating($id) {
        $staff_id = $this->staff_id;
        $admin_session = $this->admin_session;
        
        $task_query = $this->db->where('id', $id)->get('tasks');
        $task = ($task_query) ? $task_query->row_array() : array();
        if (!$task) {
            show_404();
        }
        if (!$this->can_manage_task($task)) {
            $this->session->set_flashdata('error', 'You are not authorized to rate this task.');
            redirect('admin/task_management/view/' . $id);
        }
        
        $rating_data = array(
            'task_id' => $id,
            'staff_id' => $task['assigned_to'],
            'rated_by' => $staff_id,
            'rating' => $this->input->post('rating'),
            'quality_score' => $this->input->post('quality_score'),
            'punctuality_score' => $this->input->post('punctuality_score'),
            'deadline_adherence_score' => $this->input->post('deadline_adherence_score'),
            'feedback' => $this->input->post('feedback'),
            'created_at' => date('Y-m-d H:i:s')
        );
        
        $this->db->insert('task_ratings', $rating_data);
        
        $history_data = array(
            'task_id' => $id,
            'action_type' => 'rating_added',
            'action_description' => 'Rating added: ' . $rating_data['rating'] . '/5 for ' . $this->get_staff_name($task['assigned_to']),
            'performed_by' => $staff_id,
            'created_at' => date('Y-m-d H:i:s')
        );
        $this->db->insert('task_history', $history_data);
        
        $this->update_staff_performance($task['assigned_to']);
        
        $this->session->set_flashdata('success', 'Rating added successfully!');
        redirect('admin/task_management/view/' . $id);
    }

    /**
     * Search Tasks
     */
    public function search() {
        $staff_id = $this->staff_id;
        
        $filters = array(
            'assigned_to' => $this->input->get('assigned_to'),
            'assigned_by' => $this->input->get('assigned_by'),
            'status' => $this->input->get('status'),
            'priority' => $this->input->get('priority'),
            'progress' => $this->input->get('progress'),
            'date_from' => $this->input->get('date_from'),
            'date_to' => $this->input->get('date_to'),
            'search' => $this->input->get('search')
        );
        
        $is_admin = $this->is_task_manager();

        $this->db->select('tasks.*, assigned.name as assigned_by_name, assigned.surname as assigned_by_surname, assignee.name as assigned_to_name, assignee.surname as assigned_to_surname,
                          (SELECT status FROM task_status WHERE task_id = tasks.id ORDER BY id DESC LIMIT 1) as current_status');
        $this->db->join('staff as assigned', '(assigned.id = tasks.assigned_by OR assigned.employee_id = tasks.assigned_by)', 'left', false);
        $this->db->join('staff as assignee', '(assignee.id = tasks.assigned_to OR assignee.employee_id = tasks.assigned_to)', 'left', false);
        $this->db->where('(tasks.is_deleted = 0 OR tasks.is_deleted IS NULL)', null, false);
        
        if (!$is_admin) {
            $this->db->where("(tasks.assigned_to = $staff_id OR tasks.assigned_by = $staff_id)");
        }
        
        if (!empty($filters['assigned_to'])) {
            $this->db->where('tasks.assigned_to', $filters['assigned_to']);
        }
        if (!empty($filters['assigned_by'])) {
            $this->db->where('tasks.assigned_by', $filters['assigned_by']);
        }
        if ($filters['status'] === 'overdue') {
            $this->db->where('tasks.deadline <', date('Y-m-d H:i:s'));
            $this->db->where('tasks.status !=', 'completed');
        } elseif (!empty($filters['status'])) {
            $this->db->where('tasks.status', $filters['status']);
        }
        if (!empty($filters['priority'])) {
            $this->db->where('tasks.priority', $filters['priority']);
        }
        if (!empty($filters['progress'])) {
            $this->db->where('tasks.progress', $filters['progress']);
        }
        if (!empty($filters['date_from'])) {
            $this->db->where('tasks.deadline >=', $filters['date_from'] . ' 00:00:00');
        }
        if (!empty($filters['date_to'])) {
            $this->db->where('tasks.deadline <=', $filters['date_to'] . ' 23:59:59');
        }
        if (!empty($filters['search'])) {
            $this->db->group_start();
            $this->db->like('tasks.task_id', $filters['search']);
            $this->db->or_like('tasks.task_title', $filters['search']);
            $this->db->or_like('tasks.task_description', $filters['search']);
            $this->db->group_end();
        }
        
        $this->db->order_by('tasks.created_at', 'DESC');
        $tasks_query = $this->db->get('tasks');
        $data['tasks'] = ($tasks_query) ? $tasks_query->result_array() : array();
        $data['filters'] = $filters;
        $data['title'] = 'Search Tasks';
        
        $staff_query = $this->db
            ->select('staff.*, roles.name as role_name')
            ->join('staff_roles', 'staff_roles.staff_id = staff.id', 'left')
            ->join('roles', 'roles.id = staff_roles.role_id', 'left')
            ->order_by('staff.name', 'ASC')
            ->get('staff');
        $data['staff'] = ($staff_query) ? $staff_query->result_array() : array();
        
        $this->load->view('layout/header', $data);
        $this->load->view('admin/task/search', $data);
        $this->load->view('layout/footer', $data);
    }

    /**
     * Performance Dashboard
     */
    public function performance() {
        $performance_query = $this->db
            ->select('staff_performance_points.*, staff.name, staff.surname, staff.email, staff.image')
            ->join('staff', 'staff.id = staff_performance_points.staff_id', 'left')
            ->order_by('staff_performance_points.total_points', 'DESC')
            ->get('staff_performance_points');
        $data['staff_performance'] = ($performance_query) ? $performance_query->result_array() : array();
        
        $top_query = $this->db
            ->select('staff_performance_points.*, staff.name, staff.surname, staff.email, staff.image')
            ->join('staff', 'staff.id = staff_performance_points.staff_id', 'left')
            ->order_by('staff_performance_points.total_points', 'DESC')
            ->limit(10)
            ->get('staff_performance_points');
        $data['top_performers'] = ($top_query) ? $top_query->result_array() : array();
        
        $data['title'] = 'Staff Performance';
        
        $this->load->view('layout/header', $data);
        $this->load->view('admin/task/performance', $data);
        $this->load->view('layout/footer', $data);
    }

    /**
     * Settings - Admin Only
     */
    public function settings() {
        if (!$this->check_is_admin()) {
            $this->session->set_flashdata('error', 'You do not have permission to access settings.');
            redirect('admin/task_management/dashboard');
        }
        
        if ($this->input->post()) {
            $this->form_validation->set_rules('staff_id', 'Staff', 'required|numeric');
            
            if ($this->form_validation->run() == TRUE) {
                $staff_id = $this->input->post('staff_id');
                $permissions = $this->input->post('permissions');
                
                $staff_roles_query = $this->db
                    ->select('role_id')
                    ->where('staff_id', $staff_id)
                    ->get('staff_roles');
                $staff_roles = ($staff_roles_query) ? $staff_roles_query->result_array() : array();
                $staff_role_ids = array_column($staff_roles, 'role_id');
                
                if (empty($staff_role_ids)) {
                    $this->session->set_flashdata('error', 'Selected staff has no role assigned.');
                    redirect('admin/task_management/settings');
                }
                
                $this->db->where('asigner_staff_id', $staff_id)->delete('task_assignment_permissions');
                
                if (!empty($permissions) && is_array($permissions)) {
                    $insert_data = array();
                    foreach ($permissions as $assigner_role_id => $assignees) {
                        foreach ($assignees as $assignee_role_id => $can_assign) {
                            $insert_data[] = array(
                                'asigner_staff_id' => $staff_id,
                                'assigner_role_id' => $assigner_role_id,
                                'assignee_role_id' => $assignee_role_id,
                                'can_assign' => $can_assign ? 1 : 0,
                                'created_at' => date('Y-m-d H:i:s'),
                                'updated_at' => date('Y-m-d H:i:s')
                            );
                        }
                    }
                    
                    if (!empty($insert_data)) {
                        $this->db->insert_batch('task_assignment_permissions', $insert_data);
                    }
                }
                
                $this->session->set_flashdata('success', 'Staff assignment permissions updated successfully!');
                redirect('admin/task_management/settings');
            }
        }
        
        $staff_query = $this->db
            ->select('staff.*, GROUP_CONCAT(DISTINCT roles.name SEPARATOR ", ") as role_names')
            ->join('staff_roles', 'staff_roles.staff_id = staff.id', 'left')
            ->join('roles', 'roles.id = staff_roles.role_id', 'left')
            ->group_by('staff.id')
            ->order_by('staff.name', 'ASC')
            ->get('staff');
        $data['staff_list'] = ($staff_query) ? $staff_query->result_array() : array();
        
        $roles_query = $this->db
            ->order_by('name', 'ASC')
            ->get('roles');
        $data['roles'] = ($roles_query) ? $roles_query->result_array() : array();
        
        $permissions_query = $this->db
            ->select('task_assignment_permissions.*, 
                      staff.name as staff_name, staff.surname as staff_surname,
                      assigner.name as assigner_role_name, 
                      assignee.name as assignee_role_name')
            ->join('staff', 'staff.id = task_assignment_permissions.asigner_staff_id', 'left')
            ->join('roles as assigner', 'assigner.id = task_assignment_permissions.assigner_role_id', 'left')
            ->join('roles as assignee', 'assignee.id = task_assignment_permissions.assignee_role_id', 'left')
            ->order_by('staff.name', 'ASC')
            ->get('task_assignment_permissions');
        $data['assignment_permissions'] = ($permissions_query) ? $permissions_query->result_array() : array();
        
        $permissions_matrix = array();
        if (!empty($data['assignment_permissions'])) {
            foreach ($data['assignment_permissions'] as $perm) {
                $permissions_matrix[$perm['asigner_staff_id']][$perm['assigner_role_id']][$perm['assignee_role_id']] = $perm['can_assign'];
            }
        }
        $data['permissions_matrix'] = $permissions_matrix;
        
        $data['title'] = 'Task Settings';
        
        $this->load->view('layout/header', $data);
        $this->load->view('admin/task/settings', $data);
        $this->load->view('layout/footer', $data);
    }

    /**
     * Delete Task (Soft Delete)
     */
    public function delete($id) {
        $staff_id = $this->staff_id;
        $admin_session = $this->admin_session;
        
        $task_query = $this->db->where('id', $id)->get('tasks');
        $task = ($task_query) ? $task_query->row_array() : array();
        if (!$task) {
            show_404();
        }
        if (!$this->can_manage_task($task)) {
            $this->session->set_flashdata('error', 'You are not authorized to delete this task.');
            redirect('admin/task_management/view/' . $id);
        }
        
        $this->db->where('id', $id)->update('tasks', array(
            'is_deleted' => 1,
            'updated_at' => date('Y-m-d H:i:s')
        ));
        
        $history_data = array(
            'task_id' => $id,
            'action_type' => 'deleted',
            'action_description' => 'Task deleted by ' . ($admin_session['name'] ?? 'System'),
            'performed_by' => $staff_id,
            'created_at' => date('Y-m-d H:i:s')
        );
        $this->db->insert('task_history', $history_data);
        
        $this->session->set_flashdata('success', 'Task deleted successfully!');
        redirect('admin/task_management/all_tasks');
    }

    // ----------------------- Helper Functions -----------------------

    private function can_assign_task_to($assigned_to, $role_id) {
        if (!$assigned_to || !$role_id) {
            return false;
        }

        $target_exists = $this->db
            ->where('staff_roles.staff_id', $assigned_to)
            ->where('staff_roles.role_id', $role_id)
            ->join('staff', 'staff.id = staff_roles.staff_id')
            ->where('staff.is_active', 1)
            ->count_all_results('staff_roles');
        if (!$target_exists) {
            return false;
        }
        if ($this->check_is_admin()) {
            return true;
        }
        if (!$this->db->table_exists('task_assignment_permissions')) {
            return false;
        }

        $role_ids = array_column($this->db
            ->select('role_id')
            ->where('staff_id', $this->staff_id)
            ->get('staff_roles')
            ->result_array(), 'role_id');
        $this->db->where('assignee_role_id', $role_id)
            ->where('can_assign', 1)
            ->group_start()
            ->where('asigner_staff_id', $this->staff_id);
        if (!empty($role_ids)) {
            $this->db->or_where_in('assigner_role_id', $role_ids);
        }
        return $this->db->group_end()->count_all_results('task_assignment_permissions') > 0;
    }

    private function check_is_admin() {
        $staff_id = $this->staff_id;
        
        $user_role_query = $this->db
            ->select('roles.is_superadmin, roles.is_system')
            ->join('roles', 'roles.id = staff_roles.role_id')
            ->where('staff_roles.staff_id', $staff_id)
            ->get('staff_roles');
        $user_role = ($user_role_query) ? $user_role_query->row_array() : array();
        
        if ($user_role && ($user_role['is_superadmin'] == 1 || $user_role['is_system'] == 1)) {
            return true;
        }
        
        return false;
    }

    private function is_task_manager() {
        if ($this->check_is_admin()) {
            return true;
        }

        $roles_query = $this->db
            ->select('roles.name')
            ->join('roles', 'roles.id = staff_roles.role_id')
            ->where('staff_roles.staff_id', $this->staff_id)
            ->get('staff_roles');

        if (!$roles_query) {
            return false;
        }

        foreach ($roles_query->result_array() as $role) {
            $role_name = strtolower(trim($role['name'] ?? ''));
            if (in_array($role_name, array('ceo', 'md', 'managing director'), true)) {
                return true;
            }
        }

        return false;
    }

    private function can_manage_task($task) {
        return $this->is_task_manager()
            || (int) ($task['assigned_to'] ?? 0) === (int) $this->staff_id
            || (int) ($task['assigned_by'] ?? 0) === (int) $this->staff_id;
    }

    private function get_task_staff() {
        $query = $this->db
            ->select('staff.id, staff.name, staff.surname, roles.name as role_name')
            ->join('staff_roles', 'staff_roles.staff_id = staff.id', 'left')
            ->join('roles', 'roles.id = staff_roles.role_id', 'left')
            ->where('staff.is_active', 1)
            ->order_by('staff.name', 'ASC')
            ->get('staff');

        return $query ? $query->result_array() : array();
    }

    private function get_dashboard_tasks($staff_id, $task_view, $selected_staff_id) {
        $is_task_manager = $this->is_task_manager();
        $this->db
            ->select('tasks.*, assigned.name as assigned_by_name, assigned.surname as assigned_by_surname, assignee.name as assigned_to_name, assignee.surname as assigned_to_surname')
            ->join('staff as assigned', 'assigned.id = tasks.assigned_by', 'left')
            ->join('staff as assignee', 'assignee.id = tasks.assigned_to', 'left')
            ->where('(tasks.is_deleted = 0 OR tasks.is_deleted IS NULL)', null, false);

        if (!$is_task_manager) {
            $this->db->where("(tasks.assigned_to = {$staff_id} OR tasks.assigned_by = {$staff_id})");
        } elseif ($task_view === 'mine') {
            $this->db->where("(tasks.assigned_to = {$staff_id} OR tasks.assigned_by = {$staff_id})");
        } elseif ($task_view === 'staff' && $selected_staff_id > 0) {
            $this->db->where('tasks.assigned_to', $selected_staff_id);
        }

        return $this->db->order_by('tasks.created_at', 'DESC')->get('tasks')->result_array();
    }

    private function get_staff_name($staff_id) {
        $staff_query = $this->db->select('name, surname')->where('id', $staff_id)->get('staff');
        $staff = ($staff_query) ? $staff_query->row_array() : array();
        if ($staff) {
            return trim($staff['name'] . ' ' . $staff['surname']);
        }
        return 'Unknown Staff';
    }

    private function get_staff_info($staff_id) {
        $staff_query = $this->db->where('id', $staff_id)->get('staff');
        return ($staff_query) ? $staff_query->row_array() : array();
    }

    private function generate_task_id() {
        $year = date('Y');
        $last_task_query = $this->db->order_by('id', 'DESC')->limit(1)->get('tasks');
        $last_task = ($last_task_query) ? $last_task_query->row_array() : array();
        $number = $last_task ? intval(substr($last_task['task_id'], -4)) + 1 : 1;
        return 'TASK-' . $year . '-' . str_pad($number, 4, '0', STR_PAD_LEFT);
    }

    private function update_staff_performance($staff_id) {
        $avg_rating_query = $this->db
            ->select_avg('rating')
            ->where('staff_id', $staff_id)
            ->get('task_ratings');
        $avg_rating = ($avg_rating_query) ? $avg_rating_query->row_array() : array();
        
        if ($avg_rating && isset($avg_rating['rating']) && $avg_rating['rating'] > 0) {
            $existing_query = $this->db->where('staff_id', $staff_id)->get('staff_performance_points');
            $existing = ($existing_query) ? $existing_query->row_array() : array();
            
            if ($existing) {
                $this->db->where('staff_id', $staff_id);
                $this->db->update('staff_performance_points', array(
                    'average_rating' => $avg_rating['rating'],
                    'updated_at' => date('Y-m-d H:i:s')
                ));
            } else {
                $this->db->insert('staff_performance_points', array(
                    'staff_id' => $staff_id,
                    'average_rating' => $avg_rating['rating'],
                    'total_points' => 0,
                    'completed_tasks' => 0,
                    'on_time_completion' => 0
                ));
            }
        }
    }

    private function update_performance_points($staff_id, $deadline) {
        $completed_on_time = strtotime($deadline) >= strtotime(date('Y-m-d H:i:s'));
        $points = $completed_on_time ? 10 : 5;
        
        $existing_query = $this->db->where('staff_id', $staff_id)->get('staff_performance_points');
        $existing = ($existing_query) ? $existing_query->row_array() : array();
        
        if ($existing) {
            $this->db->set('total_points', 'total_points + ' . $points, FALSE);
            $this->db->set('completed_tasks', 'completed_tasks + 1', FALSE);
            if ($completed_on_time) {
                $this->db->set('on_time_completion', 'on_time_completion + 1', FALSE);
            }
            $this->db->where('staff_id', $staff_id);
            $this->db->update('staff_performance_points');
        } else {
            $this->db->insert('staff_performance_points', array(
                'staff_id' => $staff_id,
                'total_points' => $points,
                'completed_tasks' => 1,
                'on_time_completion' => $completed_on_time ? 1 : 0
            ));
        }
    }

    private function notify_task_assignee($staff_id, $task_id, $title) {
        if (!$this->db->table_exists('staff_device_tokens')) {
            return;
        }

        $device = $this->db
            ->where('staff_id', (int) $staff_id)
            ->order_by('updated_at', 'DESC')
            ->get('staff_device_tokens')
            ->row_array();

        if (empty($device['token'])) {
            return;
        }

        try {
            $this->load->library('Pushnotification');
            $this->pushnotification->send(
                $device['token'],
                array('title' => 'New task assigned', 'body' => $title),
                'task:' . (int) $task_id
            );
        } catch (Throwable $exception) {
            log_message('error', 'Task notification failed: ' . $exception->getMessage());
        }
    }

    private function get_task_statistics($staff_id) {
        $stats = array();
        $statuses = ['total', 'pending', 'completed', 'not_started', 'in_progress', 'overdue', 'transferred', 'handed_over'];
        
        $is_admin = $this->is_task_manager();
        
        foreach ($statuses as $status) {
            $this->db->select('COUNT(*) as count');
            $this->db->from('tasks');
            $this->db->where('(is_deleted = 0 OR is_deleted IS NULL)', null, false);
            
            if (!$is_admin) {
                $this->db->where("(assigned_to = $staff_id OR assigned_by = $staff_id)");
            }
            
            if ($status == 'total') {
                // No additional filter
            } elseif ($status == 'overdue') {
                $this->db->where('deadline <', date('Y-m-d H:i:s'));
                $this->db->where('status !=', 'completed');
            } else {
                $status_key = $status == 'pending' ? 'pending' : 
                              ($status == 'not_started' ? 'not_started' : 
                              ($status == 'in_progress' ? 'in_progress' : 
                              ($status == 'completed' ? 'completed' : 
                              ($status == 'transferred' ? 'transferred' : 
                              ($status == 'handed_over' ? 'handed_over' : '')))));
                
                if ($status_key) {
                    $this->db->where('status', $status_key);
                }
            }
            
            $result_query = $this->db->get();
            $result = ($result_query) ? $result_query->row_array() : array();
            $stats[$status] = $result['count'] ?? 0;
        }
        
        return $stats;
    }

    private function get_recent_tasks($staff_id) {
        $is_admin = $this->is_task_manager();
        
        $this->db->select('tasks.*, assigned.name as assigned_by_name, assignee.name as assigned_to_name');
        $this->db->join('staff as assigned', 'assigned.id = tasks.assigned_by', 'left');
        $this->db->join('staff as assignee', 'assignee.id = tasks.assigned_to', 'left');
        $this->db->where('(tasks.is_deleted = 0 OR tasks.is_deleted IS NULL)', null, false);
        
        if (!$is_admin) {
            $this->db->where("(tasks.assigned_to = $staff_id OR tasks.assigned_by = $staff_id)");
        }
        
        $this->db->order_by('tasks.created_at', 'DESC');
        $this->db->limit(10);
        
        $query = $this->db->get('tasks');
        return ($query) ? $query->result_array() : array();
    }

    private function get_upcoming_deadlines($staff_id) {
        $is_admin = $this->is_task_manager();
        
        $this->db->select('tasks.*, assigned.name as assigned_by_name, assignee.name as assigned_to_name');
        $this->db->join('staff as assigned', 'assigned.id = tasks.assigned_by', 'left');
        $this->db->join('staff as assignee', 'assignee.id = tasks.assigned_to', 'left');
        $this->db->where('tasks.status !=', 'completed');
        $this->db->where('(tasks.is_deleted = 0 OR tasks.is_deleted IS NULL)', null, false);
        $this->db->where('tasks.deadline >', date('Y-m-d H:i:s'));
        
        if (!$is_admin) {
            $this->db->where("(tasks.assigned_to = $staff_id OR tasks.assigned_by = $staff_id)");
        }
        
        $this->db->order_by('tasks.deadline', 'ASC');
        $this->db->limit(10);
        
        $query = $this->db->get('tasks');
        return ($query) ? $query->result_array() : array();
    }

    private function get_overdue_tasks($staff_id) {
        $is_admin = $this->is_task_manager();
        
        $this->db->select('tasks.*, assigned.name as assigned_by_name, assignee.name as assigned_to_name');
        $this->db->join('staff as assigned', 'assigned.id = tasks.assigned_by', 'left');
        $this->db->join('staff as assignee', 'assignee.id = tasks.assigned_to', 'left');
        $this->db->where('tasks.status !=', 'completed');
        $this->db->where('(tasks.is_deleted = 0 OR tasks.is_deleted IS NULL)', null, false);
        $this->db->where('tasks.deadline <', date('Y-m-d H:i:s'));
        
        if (!$is_admin) {
            $this->db->where("(tasks.assigned_to = $staff_id OR tasks.assigned_by = $staff_id)");
        }
        
        $this->db->order_by('tasks.deadline', 'ASC');
        $this->db->limit(10);
        
        $query = $this->db->get('tasks');
        return ($query) ? $query->result_array() : array();
    }

    private function get_status_distribution($staff_id) {
        $is_admin = $this->is_task_manager();
        
        $this->db->select('status, COUNT(*) as count');
        $this->db->where('(is_deleted = 0 OR is_deleted IS NULL)', null, false);
        
        if (!$is_admin) {
            $this->db->where("(assigned_to = $staff_id OR assigned_by = $staff_id)");
        }
        
        $this->db->group_by('status');
        $query = $this->db->get('tasks');
        return ($query) ? $query->result_array() : array();
    }

    private function get_department_distribution($staff_id = 0, $include_all = false) {
        $this->db
            ->select('department.department_name, COUNT(tasks.id) as task_count')
            ->join('department', 'department.id = tasks.department_id', 'left')
            ->where('(tasks.is_deleted = 0 OR tasks.is_deleted IS NULL)', null, false)
            ->group_by('tasks.department_id');

        if (!$include_all) {
            $this->db->where("(tasks.assigned_to = {$staff_id} OR tasks.assigned_by = {$staff_id})");
        }

        $query = $this->db->get('tasks');
        return ($query) ? $query->result_array() : array();
    }
}