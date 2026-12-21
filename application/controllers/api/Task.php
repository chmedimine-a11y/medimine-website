 <?php

defined('BASEPATH') OR exit('No direct script access allowed');


class Task extends CI_Controller

{

    private $staff_id;

    private $staff;


    public function __construct()

    {

        parent::__construct();

        $this->load->database();

        $this->load->model('staff_model');

        $this->load->library('Enc_lib');

        $this->output->set_content_type('application/json');

    }


    public function login()

    {

        $body = $this->request_body();

        $result = $this->staff_model->checkLogin(array(

            'email' => trim($body['username'] ?? $body['email'] ?? ''),

            'password' => (string) ($body['password'] ?? '')

        ));


        if (!$result || !(int) $result->is_active) {

            return $this->respond(array('error' => 'Invalid username or password.'), 401);

        }


        $this->staff_id = (int) $result->id;

        $this->staff = $result;

        return $this->respond(array(

            'token' => $this->make_token($this->staff_id),

            'user' => $this->staff_payload($result)

        ));

    }


    public function dashboard()

    {

        if (!$this->require_auth()) return;

        $this->load->model('Task_model');

        $my_tasks = $this->visible_tasks('my_tasks');

        return $this->respond(array(

            'statistics' => $this->statistics_from_tasks($my_tasks),

            'tasks' => $my_tasks,

            'staff_id' => $this->staff_id,

            'count' => count($my_tasks),

            'user' => $this->staff_payload($this->staff)

        ));

    }


    public function tasks()

    {

        if (!$this->require_auth()) return;

        return $this->respond(array('tasks' => $this->visible_tasks($this->input->get('view'), $this->input->get('search'))));

    }


    public function my_tasks()

    {

        if (!$this->require_auth()) return;

        $tasks = $this->visible_tasks('my_tasks', $this->input->get('search'));

        return $this->respond(array('staff_id' => $this->staff_id, 'count' => count($tasks), 'tasks' => $tasks));

    }


    public function staff()
    {
        if (!$this->require_auth()) return;
        $db_debug = $this->db->db_debug;
        $this->db->db_debug = false;

        if (!$this->db->table_exists('task_assignment_permissions')) { 
            $this->db->db_debug = $db_debug; 
            return $this->respond(array('staff' => array(), 'roles' => array())); 
        }

        // ১. লগইনকৃত স্টাফের সক্রিয় রোলগুলো বের করা
        $this->db->reset_query();
        $role_query = $this->db->select('role_id')
                               ->where('staff_id', $this->staff_id)
                               ->where('is_active', 0)
                               ->get('staff_roles');
        if (!$role_query) { 
            $this->db->db_debug = $db_debug; 
            return $this->respond(array('staff' => array(), 'roles' => array())); 
        }
        $role_ids = array_column($role_query->result_array(), 'role_id');
        if (empty($role_ids)) { 
            $this->db->db_debug = $db_debug; 
            return $this->respond(array('staff' => array(), 'roles' => array())); 
        }

        // ২. লগইনকৃত স্টাফ যে সমস্ত রোলে টাস্ক অ্যাসাইন করার অনুমতি রাখে
        $this->db->reset_query();
        $permission_query = $this->db->select('permissions.assignee_role_id as id, roles.name')
                                     ->from('task_assignment_permissions as permissions')
                                     ->join('roles', 'roles.id = permissions.assignee_role_id')
                                     ->where('permissions.asigner_staff_id', $this->staff_id)
                                     ->where_in('permissions.assigner_role_id', $role_ids)
                                     ->where('permissions.can_assign', 1)
                                     ->where('roles.is_active', 0)
                                     ->group_by(array('permissions.assignee_role_id', 'roles.name'))
                                     ->order_by('roles.name', 'ASC')
                                     ->get();

        if (!$permission_query) { 
            $this->db->db_debug = $db_debug; 
            return $this->respond(array('staff' => array(), 'roles' => array())); 
        }

        $permitted_roles = $permission_query->result_array();
        $permitted_role_ids = array_column($permitted_roles, 'id');

        if (empty($permitted_role_ids)) { 
            $this->db->db_debug = $db_debug; 
            return $this->respond(array('staff' => array(), 'roles' => array())); 
        }

        // ৩. পারমিটেড রোলসমূহের অধীনস্থ স্টাফদের নিয়ে আসা
        $this->db->reset_query();
        $this->db->distinct()
                 ->select('staff.id, staff.name, staff.surname, staff.email, roles.id as role_id, roles.name as role_name')
                 ->from('staff')
                 ->join('staff_roles', 'staff_roles.staff_id = staff.id')
                 ->join('roles', 'roles.id = staff_roles.role_id')
                 ->where('staff.is_active', 1)
                 ->where('staff_roles.is_active', 0)
                 ->where('staff.id !=', $this->staff_id)
                 ->where_in('staff_roles.role_id', $permitted_role_ids);
        
        $query = $this->db->order_by('staff.name', 'ASC')->get();
        $rows = $query ? $query->result_array() : array();
        
        $this->db->db_debug = $db_debug;
        return $this->respond(array('staff' => $rows, 'roles' => $permitted_roles));
    }


    public function create()

    {

        if (!$this->require_auth()) return;

        $body = $this->request_body();

        foreach (array('task_title', 'task_description', 'assigned_to', 'deadline') as $field) {

            if (empty($body[$field])) return $this->respond(array('error' => $field . ' is required.'), 422);

        }

        $assigned_to = (int) $body['assigned_to'];

        $role_id = (int) ($body['role_id'] ?? 0);

        if (!$role_id) return $this->respond(array('error' => 'A permitted assignee role is required.'), 422);

        $assignee = $this->db->select('id')->where('id', $assigned_to)->where('is_active', 1)->get('staff')->row_array();

        if (!$assignee) return $this->respond(array('error' => 'The selected staff member is not active.'), 422);

        if (!$this->can_assign_to($assigned_to, $role_id)) return $this->respond(array('error' => 'You do not have permission to assign tasks to this staff member in the selected role.'), 403);

        $data = array(

            'task_id' => $this->next_task_id(), 'task_title' => trim($body['task_title']),

            'task_description' => trim($body['task_description']), 'assigned_by' => $this->staff_id,

            'assigned_to' => $assigned_to, 'role_id' => $role_id,

            'department_id' => (int) ($body['department_id'] ?? 0), 'priority' => $body['priority'] ?? 'medium',

            'deadline' => $body['deadline'], 'task_type' => $body['task_type'] ?? null,

            'category' => $body['category'] ?? null, 'estimated_hours' => $body['estimated_hours'] ?? null,

            'status' => 'not_started', 'progress' => 0, 'is_deleted' => 0, 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')

        );

        $inserted = $this->db->insert('tasks', $data);

        $id = $this->db->insert_id();

        if (!$inserted || !$id) return $this->respond(array('error' => 'Task could not be created.', 'database_error' => $this->db->error()), 500);

        $this->db->insert('task_status', array('task_id' => $id, 'status' => 'not_started', 'action_by' => $this->staff_id, 'created_at' => date('Y-m-d H:i:s')));

        $this->history($id, 'created', '', $data['task_title']);

        $role = $this->db->select('name')->where('id', $role_id)->get('roles')->row_array();

        $this->notify_assignee((int) $data['assigned_to'], $data['task_title'], $data['task_description'], $id, $role['name'] ?? 'Assigned role');

        return $this->respond(array('task' => $this->task_record($id)), 201);

    }


    public function task($id)

    {

        if (!$this->require_auth()) return;

        $task = $this->task_record($id);

        if (!$task) return $this->respond(array('error' => 'Task not found.'), 404);

        if (!$this->can_manage($task)) return $this->respond(array('error' => 'Forbidden.'), 403);

        $task['history'] = $this->db->select('task_history.*, staff.name, staff.surname')->from('task_history')->join('staff', 'staff.id = task_history.performed_by', 'left')->where('task_id', $id)->order_by('task_history.created_at', 'DESC')->get()->result_array();

        $task['messages'] = $this->db->select('task_messages.*, staff.name, staff.surname')->from('task_messages')->join('staff', 'staff.id = task_messages.staff_id', 'left')->where('task_id', $id)->order_by('task_messages.created_at', 'ASC')->get()->result_array();

        $task['documents'] = $this->db->where('task_id', $id)->order_by('created_at', 'DESC')->get('task_documents')->result_array();

        return $this->respond(array('task' => $task));

    }


    public function status($id)

    {

        if (!$this->require_auth()) return;

        $task = $this->task_record($id);

        if (!$task || !$this->can_manage($task)) return $this->respond(array('error' => 'Forbidden.'), 403);

        $body = $this->request_body();

        $status = (string) ($body['status'] ?? '');

        $allowed = array('not_started', 'in_progress', 'pending', 'on_hold', 'completed');

        if (!in_array($status, $allowed, true)) return $this->respond(array('error' => 'Invalid status.'), 422);

        $progress = max(0, min(100, (int) ($body['progress'] ?? ($status === 'completed' ? 100 : $task['progress']))));

        $update = array('status' => $status, 'progress' => $progress, 'updated_at' => date('Y-m-d H:i:s'));

        if ($status === 'completed') $update['completed_date'] = date('Y-m-d H:i:s');

        $this->db->where('id', $id)->update('tasks', $update);

        $this->db->insert('task_status', array('task_id' => $id, 'status' => $status, 'action_by' => $this->staff_id, 'created_at' => date('Y-m-d H:i:s')));

        $this->history($id, 'status_changed', $task['status'], $status);

        return $this->respond(array('task' => $this->task_record($id)));

    }


    public function complete($id)

    {

        $_POST['status'] = 'completed';

        $_POST['progress'] = 100;

        return $this->status($id);

    }


    public function message($id)

    {

        if (!$this->require_auth()) return;

        $task = $this->task_record($id);

        if (!$task || !$this->can_manage($task)) return $this->respond(array('error' => 'Forbidden.'), 403);

        $body = $this->request_body();

        $message = trim((string) ($body['message'] ?? ''));

        if ($message === '') return $this->respond(array('error' => 'Message is required.'), 422);

        $this->db->insert('task_messages', array('task_id' => $id, 'staff_id' => $this->staff_id, 'message_type' => !empty($body['is_issue']) ? 'issue' : 'message', 'message' => $message, 'is_issue' => !empty($body['is_issue']) ? 1 : 0, 'created_at' => date('Y-m-d H:i:s')));

        $this->history($id, 'message_added', '', substr($message, 0, 100));

        return $this->respond(array('message' => 'Message added.'));

    }


    public function rating($id)

    {

        if (!$this->require_auth()) return;

        $task = $this->task_record($id);

        if (!$task || !$this->can_manage($task)) return $this->respond(array('error' => 'Forbidden.'), 403);

        $body = $this->request_body();

        $rating = max(1, min(5, (int) ($body['rating'] ?? 0)));

        if (!$rating) return $this->respond(array('error' => 'Rating is required.'), 422);

        $this->db->insert('task_ratings', array('task_id' => $id, 'staff_id' => $task['assigned_to'], 'rated_by' => $this->staff_id, 'rating' => $rating, 'quality_score' => (int) ($body['quality_score'] ?? $rating), 'punctuality_score' => (int) ($body['punctuality_score'] ?? $rating), 'deadline_adherence_score' => (int) ($body['deadline_adherence_score'] ?? $rating), 'feedback' => trim((string) ($body['feedback'] ?? '')), 'created_at' => date('Y-m-d H:i:s')));

        return $this->respond(array('message' => 'Rating added.'));

    }


    public function transfer($id)

    {

        if (!$this->require_auth()) return;

        $task = $this->task_record($id);

        if (!$task || !$this->can_manage($task)) return $this->respond(array('error' => 'Forbidden.'), 403);

        $body = $this->request_body();

        $assignee = (int) ($body['new_assignee'] ?? 0);

        if (!$assignee) return $this->respond(array('error' => 'new_assignee is required.'), 422);

        $this->db->where('id', $id)->update('tasks', array('assigned_to' => $assignee, 'updated_at' => date('Y-m-d H:i:s')));

        $this->db->insert('task_status', array('task_id' => $id, 'status' => 'transferred', 'action_by' => $this->staff_id, 'created_at' => date('Y-m-d H:i:s')));

        $this->history($id, 'transferred', $task['assigned_to'], $assignee);

        return $this->respond(array('task' => $this->task_record($id)));

    }


    public function device_token()

    {

        if (!$this->require_auth()) return;

        if (!$this->db->table_exists('staff_device_tokens')) {

            return $this->respond(array('error' => 'The staff_device_tokens table is not installed.'), 503);

        }

        $body = $this->request_body();

        $token = trim((string) ($body['token'] ?? ''));

        if ($token === '') return $this->respond(array('error' => 'token is required.'), 422);

        $device = array('staff_id' => $this->staff_id, 'token' => $token, 'platform' => 'android', 'updated_at' => date('Y-m-d H:i:s'));

        $existing = $this->db->select('id')->where('token', $token)->get('staff_device_tokens')->row_array();

        if ($existing) {

            $saved = $this->db->where('id', $existing['id'])->update('staff_device_tokens', $device);

        } else {

            $saved = $this->db->insert('staff_device_tokens', $device);

            if (!$saved) {

                $next_id = (int) $this->db->select_max('id')->get('staff_device_tokens')->row()->id + 1;

                $saved = $this->db->insert('staff_device_tokens', array('id' => $next_id) + $device);

            }

        }

        if (!$saved) return $this->respond(array('error' => 'Device could not be registered.', 'database_error' => $this->db->error()), 500);

        return $this->respond(array('message' => 'Device registered.', 'staff_id' => $this->staff_id));

    }


    private function authenticate()

    {

        $header = $this->input->get_request_header('Authorization');

        if (preg_match('/^Bearer\s+(.+)$/i', $header, $match)) {

            $parts = explode('.', $match[1]);

            if (count($parts) === 2 && hash_equals($this->signature($parts[0]), $parts[1])) {

                $payload = json_decode(base64_decode(strtr($parts[0], '-_', '+/')), true);

                if ($payload && ($payload['exp'] ?? 0) > time()) $this->staff_id = (int) $payload['staff_id'];

            }

        }

        if ($this->staff_id) $this->staff = $this->db->where('id', $this->staff_id)->where('is_active', 1)->get('staff')->row();

    }


    private function require_auth()

    {

        if (!$this->staff_id) {

            $this->authenticate();

        }

        if (!$this->staff_id || !$this->staff) { $this->respond(array('error' => 'Authentication required.'), 401); return false; }

        return true;

    }


    private function request_body() { $body = json_decode($this->input->raw_input_stream, true); return is_array($body) ? $body : $this->input->post(NULL, true); }

    private function respond($data, $status = 200) { return $this->output->set_status_header($status)->set_output(json_encode($data)); }

    private function make_token($staff_id) { $payload = rtrim(strtr(base64_encode(json_encode(array('staff_id' => $staff_id, 'exp' => time() + 604800))), '+/', '-_'), '='); return $payload . '.' . $this->signature($payload); }

    private function signature($value) { return hash_hmac('sha256', $value, (string) $this->config->item('encryption_key')); }

    private function staff_payload($staff) { return array('id' => (int) $staff->id, 'name' => trim($staff->name . ' ' . $staff->surname), 'email' => $staff->email, 'image' => $staff->image ?? null); }

    private function is_manager() { $row = $this->db->select('roles.name, roles.is_superadmin, roles.is_system')->from('staff_roles')->join('roles', 'roles.id = staff_roles.role_id')->where('staff_roles.staff_id', $this->staff_id)->get()->result_array(); foreach ($row as $role) if ((int) $role['is_superadmin'] || (int) $role['is_system'] || in_array(strtolower(trim($role['name'])), array('ceo', 'md', 'managing director'), true)) return true; return false; }

    private function can_assign_to($assignee_id, $role_id) { $target = $this->db->from('staff_roles')->where('staff_id', $assignee_id)->where('role_id', $role_id)->count_all_results(); if (!$target) return false; if ($this->is_manager()) return true; if (!$this->db->table_exists('task_assignment_permissions')) return false; $roles = $this->db->select('role_id')->where('staff_id', $this->staff_id)->get('staff_roles')->result_array(); $role_ids = array_column($roles, 'role_id'); if (empty($role_ids)) return false; return $this->db->from('task_assignment_permissions')->where('assignee_role_id', $role_id)->where_in('assigner_role_id', $role_ids)->where('can_assign', 1)->count_all_results() > 0; }

    private function can_manage($task) { return $this->is_manager() || (int) $task['assigned_to'] === $this->staff_id || (int) $task['assigned_by'] === $this->staff_id; }

    private function task_select() { return 'tasks.id, tasks.task_id, tasks.task_title, tasks.task_description, tasks.assigned_by, tasks.assigned_to, tasks.role_id, tasks.department_id, COALESCE(tasks.priority, "medium") as priority, tasks.deadline, tasks.task_type, tasks.category, tasks.estimated_hours, COALESCE(tasks.status, "not_started") as status, COALESCE(tasks.progress, 0) as progress, tasks.completed_date, tasks.created_at, tasks.updated_at, assigned.name as assigned_by_name, assigned.surname as assigned_by_surname, CONCAT_WS(" ", assigned.name, assigned.surname) as provided_by, assignee.name as assigned_to_name, assignee.surname as assigned_to_surname'; }

    private function task_record($id) { return $this->db->select($this->task_select(), false)->from('tasks')->join('staff as assigned', 'assigned.id = tasks.assigned_by', 'left')->join('staff as assignee', 'assignee.id = tasks.assigned_to', 'left')->where('tasks.id', $id)->where('(tasks.is_deleted = 0 OR tasks.is_deleted IS NULL)', null, false)->get()->row_array(); }

    private function visible_tasks($view = null, $search = null) { $this->db->select($this->task_select(), false)->from('tasks')->join('staff as assigned', 'assigned.id = tasks.assigned_by', 'left')->join('staff as assignee', 'assignee.id = tasks.assigned_to', 'left')->where('(tasks.is_deleted = 0 OR tasks.is_deleted IS NULL)', null, false); if ($view === 'my_tasks') $this->db->where('tasks.assigned_to', $this->staff_id); elseif ($view === 'assigned') $this->db->where('tasks.assigned_by', $this->staff_id); elseif (!$this->is_manager() || $view === 'mine') $this->db->where('(tasks.assigned_to = ' . (int) $this->staff_id . ' OR tasks.assigned_by = ' . (int) $this->staff_id . ')', null, false); if ($search) { $this->db->group_start()->like('tasks.task_id', $search)->or_like('tasks.task_title', $search)->or_like('tasks.task_description', $search)->group_end(); } $query = $this->db->order_by('tasks.created_at', 'DESC')->get(); return $query ? $query->result_array() : array(); }

    private function statistics($view = null) { return $this->statistics_from_tasks($this->visible_tasks($view)); }

    private function statistics_from_tasks($tasks) { $stats = array('total' => count($tasks), 'completed' => 0, 'overdue' => 0, 'active' => 0); foreach ($tasks as $task) { if ($task['status'] === 'completed') $stats['completed']++; else { $stats['active']++; if (!empty($task['deadline']) && strtotime($task['deadline']) < time()) $stats['overdue']++; } } return $stats; }

    private function history($id, $type, $previous, $new) { $this->db->insert('task_history', array('task_id' => $id, 'action_type' => $type, 'action_description' => $type, 'previous_value' => (string) $previous, 'new_value' => (string) $new, 'performed_by' => $this->staff_id, 'created_at' => date('Y-m-d H:i:s'))); }

    private function next_task_id() { $row = $this->db->order_by('id', 'DESC')->limit(1)->get('tasks')->row_array(); return 'TASK-' . date('Y') . '-' . str_pad($row ? ((int) substr($row['task_id'], -4) + 1) : 1, 4, '0', STR_PAD_LEFT); }

    private function notify_assignee($staff_id, $title, $description, $task_id, $role_name) { if (!$this->db->table_exists('staff_device_tokens')) { log_message('error', 'Task notification skipped: staff_device_tokens table is missing.'); return; } $rows = $this->db->where('staff_id', $staff_id)->order_by('updated_at', 'DESC')->get('staff_device_tokens')->result_array(); if (!$rows) { log_message('error', 'Task notification skipped: no device token for staff ID ' . (int) $staff_id . '.'); return; } foreach ($rows as $row) { try { $this->load->library('Pushnotification'); $this->pushnotification->send($row['token'], array('title' => $title, 'body' => $description . "\nRole: " . $role_name . "\nTask ID: " . $task_id, 'role_name' => $role_name), 'task:' . $task_id); } catch (Throwable $exception) { log_message('error', 'Task notification failed for staff ID ' . (int) $staff_id . ': ' . $exception->getMessage()); } } }

}