<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Task_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    /**
     * Insert a new task
     */
    public function insert_task($data) {
        $this->db->insert('tasks', $data);
        return $this->db->insert_id();
    }

    /**
     * Update a task
     */
    public function update_task($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('tasks', $data);
    }

    /**
     * Get task by ID
     */
    public function get_task_by_id($id) {
        $this->db
            ->select('tasks.*, assigned.name as assigned_by_name, assigned.surname as assigned_by_surname, assignee.name as assigned_to_name, assignee.surname as assigned_to_surname')
            ->join('staff as assigned', 'assigned.id = tasks.assigned_by', 'left')
            ->join('staff as assignee', 'assignee.id = tasks.assigned_to', 'left')
            ->where('tasks.id', $id)
            ->where('tasks.is_deleted', 0);
        
        $query = $this->db->get('tasks');
        return $query->row_array();
    }

    /**
     * Get tasks by assignee
     */
    public function get_tasks_by_assignee($staff_id) {
        $this->db
            ->select('tasks.*, assigned.name as assigned_by_name, assigned.surname as assigned_by_surname')
            ->join('staff as assigned', 'assigned.id = tasks.assigned_by', 'left')
            ->where('tasks.assigned_to', $staff_id)
            ->where('tasks.is_deleted', 0)
            ->order_by('tasks.created_at', 'DESC');
        
        $query = $this->db->get('tasks');
        return $query->result_array();
    }

    /**
     * Get tasks by assigner
     */
    public function get_tasks_by_assigner($staff_id) {
        $this->db
            ->select('tasks.*, assignee.name as assigned_to_name, assignee.surname as assigned_to_surname')
            ->join('staff as assignee', 'assignee.id = tasks.assigned_to', 'left')
            ->where('tasks.assigned_by', $staff_id)
            ->where('tasks.is_deleted', 0)
            ->order_by('tasks.created_at', 'DESC');
        
        $query = $this->db->get('tasks');
        return $query->result_array();
    }

    /**
     * Get task history
     */
    public function get_task_history($task_id) {
        $this->db
            ->select('task_history.*, staff.name, staff.surname')
            ->join('staff', 'staff.id = task_history.performed_by', 'left')
            ->where('task_history.task_id', $task_id)
            ->order_by('task_history.created_at', 'DESC');
        
        $query = $this->db->get('task_history');
        return $query->result_array();
    }

    /**
     * Get task messages
     */
    public function get_task_messages($task_id) {
        $this->db
            ->select('task_messages.*, staff.name, staff.surname, staff.image')
            ->join('staff', 'staff.id = task_messages.staff_id', 'left')
            ->where('task_messages.task_id', $task_id)
            ->order_by('task_messages.created_at', 'ASC');
        
        $query = $this->db->get('task_messages');
        return $query->result_array();
    }

    /**
     * Insert a task message
     */
    public function insert_message($data) {
        $this->db->insert('task_messages', $data);
        return $this->db->insert_id();
    }

    /**
     * Get task attachments
     */
    public function get_task_attachments($task_id) {
        $this->db
            ->where('task_id', $task_id)
            ->order_by('created_at', 'DESC');
        
        $query = $this->db->get('task_attachments');
        return $query->result_array();
    }

    /**
     * Get task rating
     */
    public function get_task_rating($task_id) {
        $this->db->where('task_id', $task_id);
        $query = $this->db->get('task_ratings');
        return $query->row_array();
    }

    /**
     * Insert task rating
     */
    public function insert_rating($data) {
        $this->db->insert('task_ratings', $data);
        return $this->db->insert_id();
    }

    /**
     * Get staff performance
     */
    public function get_staff_performance() {
        $this->db
            ->select('staff_performance_points.*, staff.name, staff.surname, staff.email, staff.image')
            ->join('staff', 'staff.id = staff_performance_points.staff_id', 'left')
            ->order_by('staff_performance_points.total_points', 'DESC');
        
        $query = $this->db->get('staff_performance_points');
        return $query->result_array();
    }

    /**
     * Get top performers
     */
    public function get_top_performers($limit = 10) {
        $this->db
            ->select('staff_performance_points.*, staff.name, staff.surname, staff.email, staff.image')
            ->join('staff', 'staff.id = staff_performance_points.staff_id', 'left')
            ->order_by('staff_performance_points.total_points', 'DESC')
            ->limit($limit);
        
        $query = $this->db->get('staff_performance_points');
        return $query->result_array();
    }

    /**
     * Search tasks with filters
     */
    public function search_tasks($filters) {
        $this->db
            ->select('tasks.*, assigned.name as assigned_by_name, assigned.surname as assigned_by_surname, assignee.name as assigned_to_name, assignee.surname as assigned_to_surname')
            ->join('staff as assigned', 'assigned.id = tasks.assigned_by', 'left')
            ->join('staff as assignee', 'assignee.id = tasks.assigned_to', 'left')
            ->where('tasks.is_deleted', 0);

        if (!empty($filters['assigned_to'])) {
            $this->db->where('tasks.assigned_to', $filters['assigned_to']);
        }
        if (!empty($filters['assigned_by'])) {
            $this->db->where('tasks.assigned_by', $filters['assigned_by']);
        }
        if (!empty($filters['role_id'])) {
            $this->db->where('tasks.role_id', $filters['role_id']);
        }
        if (!empty($filters['department_id'])) {
            $this->db->where('tasks.department_id', $filters['department_id']);
        }
        if (!empty($filters['status'])) {
            $this->db->where('tasks.status', $filters['status']);
        }
        if (!empty($filters['progress'])) {
            $this->db->where('tasks.progress', $filters['progress']);
        }
        if (!empty($filters['priority'])) {
            $this->db->where('tasks.priority', $filters['priority']);
        }
        if (!empty($filters['date_from'])) {
            $this->db->where('tasks.created_at >=', $filters['date_from']);
        }
        if (!empty($filters['date_to'])) {
            $this->db->where('tasks.created_at <=', $filters['date_to']);
        }
        if (!empty($filters['search'])) {
            $this->db->group_start();
            $this->db->like('tasks.task_id', $filters['search']);
            $this->db->or_like('tasks.task_title', $filters['search']);
            $this->db->or_like('tasks.task_description', $filters['search']);
            $this->db->group_end();
        }

        $this->db->order_by('tasks.created_at', 'DESC');
        $query = $this->db->get('tasks');
        return $query->result_array();
    }

    /**
     * Get assignment permissions
     */
    public function get_assignment_permissions() {
        $this->db
            ->select('task_assignment_permissions.*, assigner.name as assigner_role_name, assignee.name as assignee_role_name')
            ->join('roles as assigner', 'assigner.id = task_assignment_permissions.assigner_role_id', 'left')
            ->join('roles as assignee', 'assignee.id = task_assignment_permissions.assignee_role_id', 'left');
        
        $query = $this->db->get('task_assignment_permissions');
        return $query->result_array();
    }

    /**
     * Update assignment permissions
     */
    public function update_assignment_permissions($permissions) {
        // Delete existing
        $this->db->truncate('task_assignment_permissions');
        
        // Insert new
        if (!empty($permissions)) {
            $insert_data = array();
            foreach ($permissions as $assigner_id => $assignees) {
                foreach ($assignees as $assignee_id => $can_assign) {
                    $insert_data[] = array(
                        'assigner_role_id' => $assigner_id,
                        'assignee_role_id' => $assignee_id,
                        'can_assign' => $can_assign ? 1 : 0
                    );
                }
            }
            if (!empty($insert_data)) {
                $this->db->insert_batch('task_assignment_permissions', $insert_data);
            }
        }
    }
}