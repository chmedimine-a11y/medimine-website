<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Corporate_expense extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('corporate_expense_model');
        $this->load->library('form_validation');
        $this->load->library('upload');
        $this->load->helper('url');
        $this->load->helper('date');
    }

    /**
     * Get current staff information from session
     */
    private function getCurrentStaffInfo()
    {
        $admin_session = $this->session->userdata('admin');
        $staff_id = 0;
        $staff_data = null;
        
        // Try to get staff ID from admin session
        if ($admin_session && isset($admin_session['id'])) {
            $staff_id = $admin_session['id'];
        } else {
            // Fallback: try to get from user session
            $user_session = $this->session->userdata('user');
            if ($user_session && isset($user_session['staff_id'])) {
                $staff_id = $user_session['staff_id'];
            } else {
                // Try from customlib
                $userdata = $this->customlib->getUserData();
                if ($userdata && isset($userdata['id'])) {
                    $staff_id = $userdata['id'];
                }
            }
        }
        
        // If we have a staff ID, fetch the staff data
        if ($staff_id > 0) {
            $this->db->where('id', $staff_id);
            $query = $this->db->get('staff');
            $staff_data = $query->row_array();
        }
        
        // If staff not found, try to find by user_id
        if (!$staff_data && $admin_session && isset($admin_session['user_id'])) {
            $this->db->where('user_id', $admin_session['user_id']);
            $query = $this->db->get('staff');
            $staff_data = $query->row_array();
            if ($staff_data) {
                $staff_id = $staff_data['id'];
            }
        }
        
        // If still no staff data, return default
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
        
        // Build full name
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

    /**
     * Get current staff ID from session
     */
    private function getCurrentStaffId()
    {
        $admin_session = $this->session->userdata('admin');
        $staff_id = 0;
        
        // Try to get staff ID from admin session
        if ($admin_session && isset($admin_session['id'])) {
            $staff_id = $admin_session['id'];
        } else {
            // Fallback: try to get from user session
            $user_session = $this->session->userdata('user');
            if ($user_session && isset($user_session['staff_id'])) {
                $staff_id = $user_session['staff_id'];
            } else {
                // Try from customlib
                $userdata = $this->customlib->getUserData();
                if ($userdata && isset($userdata['id'])) {
                    $staff_id = $userdata['id'];
                }
            }
        }
        
        // If staff_id is 0, try to find staff by user_id
        if ($staff_id == 0 && $admin_session && isset($admin_session['user_id'])) {
            $this->db->where('user_id', $admin_session['user_id']);
            $query = $this->db->get('staff');
            $staff_data = $query->row_array();
            if ($staff_data) {
                $staff_id = $staff_data['id'];
            }
        }
        
        return $staff_id;
    }

    /**
     * Get staff details by ID
     */
    private function getStaffDetails($staff_id)
    {
        if ($staff_id > 0) {
            $this->db->where('id', $staff_id);
            $query = $this->db->get('staff');
            return $query->row_array();
        }
        return null;
    }

    /**
     * Get unread query count for a specific expense
     */
    private function getUnreadQueryCountForExpense($expense_id, $staff_id)
    {
        if (!$staff_id) return 0;
        
        if (!$this->db->table_exists('corporate_query')) {
            return 0;
        }
        
        $this->db->select('COUNT(*) as total');
        $this->db->from('corporate_query');
        $this->db->where('corporate_expense_id', $expense_id);
        $this->db->where('status', 'unseen');
        $this->db->group_start();
        $this->db->where('sender_id', $staff_id);
        $this->db->or_where('receiver_id', $staff_id);
        $this->db->group_end();
        $query = $this->db->get();
        $result = $query->row();
        return $result->total ?? 0;
    }

    /**
     * Get total unread query count for current staff
     */
    private function getTotalUnreadQueryCount($staff_id)
    {
        if (!$staff_id) return 0;
        
        if (!$this->db->table_exists('corporate_query')) {
            return 0;
        }
        
        $this->db->select('COUNT(*) as total');
        $this->db->from('corporate_query');
        $this->db->where('status', 'unseen');
        $this->db->group_start();
        $this->db->where('sender_id', $staff_id);
        $this->db->or_where('receiver_id', $staff_id);
        $this->db->group_end();
        $query = $this->db->get();
        $result = $query->row();
        return $result->total ?? 0;
    }

    /**
     * Create messaging tables
     */
    private function createMessagingTables()
    {
        $sql = "CREATE TABLE IF NOT EXISTS `corporate_query` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `corporate_expense_id` int(11) NOT NULL,
            `sender_id` int(11) NOT NULL,
            `receiver_id` int(11) NOT NULL,
            `message` text NOT NULL,
            `status` enum('unseen','seen') DEFAULT 'unseen',
            `seen_time` datetime DEFAULT NULL,
            `created_at` datetime NOT NULL,
            PRIMARY KEY (`id`),
            KEY `corporate_expense_id` (`corporate_expense_id`),
            KEY `sender_id` (`sender_id`),
            KEY `receiver_id` (`receiver_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
        
        CREATE TABLE IF NOT EXISTS `corporate_query_replies` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `query_id` int(11) NOT NULL,
            `sender_id` int(11) NOT NULL,
            `receiver_id` int(11) NOT NULL,
            `message` text NOT NULL,
            `is_read` tinyint(1) DEFAULT 0,
            `read_at` datetime DEFAULT NULL,
            `created_at` datetime NOT NULL,
            PRIMARY KEY (`id`),
            KEY `query_id` (`query_id`),
            KEY `sender_id` (`sender_id`),
            KEY `receiver_id` (`receiver_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
        
        CREATE TABLE IF NOT EXISTS `corporate_notifications` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `user_id` int(11) NOT NULL,
            `from_id` int(11) NOT NULL,
            `module` varchar(50) NOT NULL,
            `module_id` int(11) NOT NULL,
            `message` text NOT NULL,
            `type` varchar(50) NOT NULL,
            `is_read` tinyint(1) DEFAULT 0,
            `created_at` datetime NOT NULL,
            PRIMARY KEY (`id`),
            KEY `user_id` (`user_id`),
            KEY `from_id` (`from_id`),
            KEY `module` (`module`,`module_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;";
        
        $this->db->query($sql);
    }

    /**
     * Create notification
     */
    private function createNotification($user_id, $from_id, $module, $module_id, $message, $type)
    {
        if (!$this->db->table_exists('corporate_notifications')) {
            $this->createMessagingTables();
        }

        $data = [
            'user_id' => $user_id,
            'from_id' => $from_id,
            'module' => $module,
            'module_id' => $module_id,
            'message' => $message,
            'type' => $type,
            'is_read' => 0,
            'created_at' => date('Y-m-d H:i:s')
        ];
        $this->db->insert('corporate_notifications', $data);
    }

    public function index()
    {

        
        $this->session->set_userdata('top_menu', 'expense');
        $this->session->set_userdata('sub_menu', 'corporate_expense/index');

        $data['title'] = 'Corporate Expenses';
        
        // Get current staff info
        $staff_info = $this->getCurrentStaffInfo();
        $data['current_staff'] = $staff_info;
        $data['current_staff_id'] = $staff_info['id'];
        
        // Fetch categories from database
        $this->db->where('status', 1);
        $categories = $this->db->get('corporate_expense_category')->result_array();
        
        // Format categories for dropdown
        $data['categories'] = array();
        foreach ($categories as $cat) {
            $data['categories'][$cat['id']] = $cat['category_name'];
        }
        
        // Pagination settings
        $per_page = 30;
        $page = $this->input->get('page') ? (int)$this->input->get('page') : 1;
        $offset = ($page - 1) * $per_page;
        
        // Get filter parameters
        $from_date = $this->input->get('from_date');
        $to_date = $this->input->get('to_date');
        $category_filter = $this->input->get('category_filter');
        
        // Build filters array
        $filters = array();
        if (!empty($from_date)) {
            $filters['from_date'] = $from_date;
        }
        if (!empty($to_date)) {
            $filters['to_date'] = $to_date;
        }
        if (!empty($category_filter)) {
            $filters['category_filter'] = $category_filter;
        }
        
        // Check if main table exists
        if (!$this->db->table_exists('corporate_expense')) {
            $this->corporate_expense_model->createTables();
        }
        
        // Get expenses with pagination
        $result = $this->corporate_expense_model->getExpensesWithPagination($filters, $page, $per_page);
        
        // Add unread query count for each expense
        foreach ($result['data'] as &$exp) {
            $exp['unread_query_count'] = $this->getUnreadQueryCountForExpense($exp['id'], $staff_info['id']);
        }
        
        $data['expense_list'] = $result['data'];
        
        // ONLY COUNT APPROVED EXPENSES FOR FINANCIAL TOTALS
        $data['total_expenses'] = $this->corporate_expense_model->getTotalExpenses($filters);
        $data['total_records'] = $this->corporate_expense_model->getTotalRecords($filters);
        $data['this_month_expenses'] = $this->corporate_expense_model->getThisMonthExpenses();
        $data['unread_query_count'] = $this->getTotalUnreadQueryCount($staff_info['id']);
        
        // Build pagination data
        $total_pages = ($result['total'] > 0) ? ceil($result['total'] / $per_page) : 0;
        $base_url = base_url('admin/corporate_expense/index');
        $query_string = '';
        if (!empty($from_date)) {
            $query_string .= '&from_date=' . $from_date;
        }
        if (!empty($to_date)) {
            $query_string .= '&to_date=' . $to_date;
        }
        if (!empty($category_filter)) {
            $query_string .= '&category_filter=' . $category_filter;
        }
        
        $data['pagination'] = array(
            'current_page' => $page,
            'per_page' => $per_page,
            'total_rows' => $result['total'],
            'total_pages' => $total_pages,
            'base_url' => $base_url,
            'query_string' => $query_string
        );

        $data['recent_activities'] = $this->corporate_expense_model->getAllActivities();

        $this->load->view('layout/header', $data);
        $this->load->view('staff/corporate_expense', $data);
        $this->load->view('layout/footer', $data);
    }

    public function save()
    {
        try {
            $id = $this->input->post('id');
            $is_edit = !empty($id);

            // Validation Rules - Category and Amount are OPTIONAL
            $this->form_validation->set_rules('corporate_category_id', 'Category', 'trim|numeric');
            $this->form_validation->set_rules('title', 'Title', 'required|trim');
            $this->form_validation->set_rules('expense_amount', 'Amount', 'trim|numeric');
            $this->form_validation->set_rules('expense_date', 'Date', 'required|trim');

            if ($this->form_validation->run() == FALSE) {
                $errors = $this->form_validation->error_array();
                echo json_encode(array(
                    'status' => 'fail', 
                    'error' => $errors,
                    'message' => 'Please fix the validation errors'
                ));
                return;
            }

            // Configure file upload settings
            $upload_path = './uploads/corporate_expense_documents/';
            if (!is_dir($upload_path)) {
                mkdir($upload_path, 0777, TRUE);
            }

            $config['upload_path'] = $upload_path;
            $config['allowed_types'] = 'jpg|jpeg|png|pdf|doc|docx|xlsx|xls|txt|gif';
            $config['max_size'] = 5120;
            $config['encrypt_name'] = TRUE;

            $this->upload->initialize($config);

            // Get current data for edit
            $old_data = null;
            if ($is_edit) {
                $old_data = $this->db->get_where('corporate_expense', array('id' => $id))->row_array();
                if (!$old_data) {
                    echo json_encode(array('status' => 'fail', 'message' => 'Record not found for editing'));
                    return;
                }
            }

            // Upload main parent document (OPTIONAL)
            $parent_document = NULL;
            if (isset($_FILES['parent_document']) && !empty($_FILES['parent_document']['name'])) {
                if ($this->upload->do_upload('parent_document')) {
                    $upload_data = $this->upload->data();
                    $parent_document = $upload_data['file_name'];
                    
                    if ($is_edit && $old_data && !empty($old_data['documents'])) {
                        $old_file_path = $upload_path . $old_data['documents'];
                        if (file_exists($old_file_path)) {
                            unlink($old_file_path);
                        }
                    }
                } else {
                    $upload_error = strip_tags($this->upload->display_errors());
                }
            }

            // Get current staff info using the helper method
            $staff_info = $this->getCurrentStaffInfo();
            $staff_id = $staff_info['id'];
            $username = $staff_info['full_name'];
            $user_role = $staff_info['role'];
            $employee_id = $staff_info['employee_id'];

            if ($staff_id == 0) {
                $admin_session = $this->session->userdata('admin');
                if ($admin_session && isset($admin_session['id'])) {
                    $staff_id = $admin_session['id'];
                } else {
                    $first_staff = $this->db->get('staff')->row_array();
                    if ($first_staff) {
                        $staff_id = $first_staff['id'];
                        $username = ($first_staff['name'] ?? '') . ' ' . ($first_staff['surname'] ?? '');
                        $user_role = $first_staff['role'] ?? 'Admin';
                        $employee_id = $first_staff['employee_id'] ?? 'N/A';
                    }
                }
            }

            $category_id = $this->input->post('corporate_category_id');
            
            error_log("Received category_id: " . ($category_id ?: 'NULL'));
            
            if ($category_id === '' || $category_id === NULL || $category_id === false) {
                $category_id = NULL;
            } else {
                $category_id = intval($category_id);
                
                if ($category_id > 0) {
                    $cat_check = $this->db->get_where('corporate_expense_category', array('id' => $category_id))->row_array();
                    if (!$cat_check) {
                        $category_id = NULL;
                        error_log("Category ID $category_id not found in database, setting to NULL");
                    } else {
                        error_log("Category found: " . $cat_check['category_name'] . " (ID: $category_id)");
                    }
                } else {
                    $category_id = NULL;
                }
            }

            $amount = $this->input->post('expense_amount');
            if ($amount === '' || $amount === NULL) {
                $amount = 0;
            } else {
                $amount = floatval($amount);
            }

            $expense_date = $this->input->post('expense_date');
            if (!empty($expense_date)) {
                $expense_date = date('Y-m-d', strtotime($expense_date));
            } else {
                $expense_date = date('Y-m-d');
            }

            // Build parent data - status is always 'pending' for new expenses
            $parent_data = array(
                'corporate_category_id' => $category_id,
                'title' => trim($this->input->post('title')),
                'description' => trim($this->input->post('description')) ?: null,
                'expense_amount' => $amount,
                'expense_date' => $expense_date,
                'payment_method' => $this->input->post('payment_method'),
                'created_by' => $staff_id,
                'status' => 'pending' // DEFAULT STATUS FOR NEW EXPENSES
            );

            error_log("Final parent_data: " . print_r($parent_data, true));

            if ($parent_document) {
                $parent_data['documents'] = $parent_document;
            }

            $this->db->trans_strict(FALSE);
            $this->db->trans_begin();

            $changes = array();
            $action = '';
            $summary = '';

            if ($is_edit) {
                // For edit, remove status and created_by from update
                unset($parent_data['status']);
                unset($parent_data['created_by']);
                
                $this->db->where('id', $id);
                $update_result = $this->db->update('corporate_expense', $parent_data);
                
                if (!$update_result) {
                    $error = $this->db->error();
                    throw new Exception('Failed to update expense: ' . $error['message']);
                }
                
                $parent_id = $id;
                
                if ($old_data) {
                    $old_category_name = 'Not set';
                    if (!empty($old_data['corporate_category_id'])) {
                        $cat = $this->db->get_where('corporate_expense_category', array('id' => $old_data['corporate_category_id']))->row_array();
                        $old_category_name = $cat['category_name'] ?? 'Not set';
                    }
                    
                    $new_category_name = 'Not set';
                    if (!empty($parent_data['corporate_category_id'])) {
                        $cat = $this->db->get_where('corporate_expense_category', array('id' => $parent_data['corporate_category_id']))->row_array();
                        $new_category_name = $cat['category_name'] ?? 'Not set';
                    }
                    
                    if (($old_data['corporate_category_id'] ?? '') != ($parent_data['corporate_category_id'] ?? '')) {
                        $changes[] = array('field' => 'Category', 'old' => $old_category_name, 'new' => $new_category_name);
                    }
                    if ($old_data['title'] != $parent_data['title']) {
                        $changes[] = array('field' => 'Title', 'old' => $old_data['title'], 'new' => $parent_data['title']);
                    }
                    if (($old_data['expense_amount'] ?? 0) != ($parent_data['expense_amount'] ?? 0)) {
                        $changes[] = array('field' => 'Amount', 'old' => '৳' . number_format($old_data['expense_amount'] ?? 0, 2), 'new' => '৳' . number_format($parent_data['expense_amount'] ?? 0, 2));
                    }
                    if (date('Y-m-d', strtotime($old_data['expense_date'])) != date('Y-m-d', strtotime($parent_data['expense_date']))) {
                        $changes[] = array('field' => 'Date', 'old' => date('d-M-Y', strtotime($old_data['expense_date'])), 'new' => date('d-M-Y', strtotime($parent_data['expense_date'])));
                    }
                    if (($old_data['description'] ?? '') != ($parent_data['description'] ?? '')) {
                        $changes[] = array('field' => 'Description', 'old' => $old_data['description'] ?? 'N/A', 'new' => $parent_data['description'] ?? 'N/A');
                    }
                    if (($old_data['documents'] ?? '') != ($parent_data['documents'] ?? '')) {
                        $changes[] = array('field' => 'Document', 'old' => $old_data['documents'] ? 'File Attached' : 'No File', 'new' => $parent_data['documents'] ? 'Updated' : 'Removed');
                    }
                }
                
                $summary = "Updated Corporate Expense: " . $parent_data['title'] . " (ID: " . $parent_id . ")";
                $action = 'updated';
                
            } else {
                $insert_result = $this->db->insert('corporate_expense', $parent_data);
                
                if (!$insert_result) {
                    $error = $this->db->error();
                    throw new Exception('Failed to insert expense: ' . $error['message']);
                }
                
                $parent_id = $this->db->insert_id();
                $summary = "Created New Corporate Expense: " . $parent_data['title'] . " (ID: " . $parent_id . ")";
                $action = 'created';
                $changes[] = array('field' => 'New Record', 'old' => 'N/A', 'new' => 'Created');
            }

            // Process Additional Items
            $item_names = $this->input->post('item_name');
            $item_amounts = $this->input->post('item_amount');
            $existing_item_ids = $this->input->post('item_id');

            $current_item_ids = array();
            
            if ($is_edit) {
                $old_sub_items = $this->db->select('*')->get_where('additional_corporate_expense', array('corporate_expense_id' => $id))->result_array();
                
                foreach ($old_sub_items as $item) {
                    if (!in_array($item['id'], $existing_item_ids ?: [])) {
                        if ($item['documents'] && file_exists($upload_path . $item['documents'])) {
                            unlink($upload_path . $item['documents']);
                        }
                        $this->db->where('id', $item['id'])->delete('additional_corporate_expense');
                        $changes[] = array('field' => 'Sub Item (REMOVED)', 'old' => $item['item_name'] . ' (৳' . number_format($item['expense_amount'], 2) . ')', 'new' => 'REMOVED');
                    } else {
                        $current_item_ids[$item['id']] = $item['documents'];
                    }
                }
            }

            if (!empty($item_names) && is_array($item_names)) {
                foreach ($item_names as $index => $item_name) {
                    if (trim($item_name) === '') continue;

                    $sub_doc = isset($existing_item_ids[$index]) && isset($current_item_ids[$existing_item_ids[$index]]) ? $current_item_ids[$existing_item_ids[$index]] : NULL;

                    if (isset($_FILES['sub_document']['name'][$index]) && !empty($_FILES['sub_document']['name'][$index])) {
                        $_FILES['temp_file']['name'] = $_FILES['sub_document']['name'][$index];
                        $_FILES['temp_file']['type'] = $_FILES['sub_document']['type'][$index];
                        $_FILES['temp_file']['tmp_name'] = $_FILES['sub_document']['tmp_name'][$index];
                        $_FILES['temp_file']['error'] = $_FILES['sub_document']['error'][$index];
                        $_FILES['temp_file']['size'] = $_FILES['sub_document']['size'][$index];

                        $this->upload->initialize($config);
                        if ($this->upload->do_upload('temp_file')) {
                            if ($sub_doc && file_exists($upload_path . $sub_doc)) {
                                unlink($upload_path . $sub_doc);
                            }
                            $sub_doc = $this->upload->data('file_name');
                        }
                    }

                    $child_data = array(
                        'corporate_expense_id' => $parent_id,
                        'item_name' => trim($item_name),
                        'expense_amount' => isset($item_amounts[$index]) && !empty($item_amounts[$index]) ? floatval($item_amounts[$index]) : 0,
                        'documents' => $sub_doc
                    );

                    if (!empty($existing_item_ids[$index])) {
                        $old_sub = $this->db->get_where('additional_corporate_expense', array('id' => $existing_item_ids[$index]))->row_array();
                        $this->db->where('id', $existing_item_ids[$index])->update('additional_corporate_expense', $child_data);
                        
                        if ($old_sub && $old_sub['item_name'] != $item_name) {
                            $changes[] = array('field' => 'Sub Item Name', 'old' => $old_sub['item_name'], 'new' => $item_name);
                        }
                        if ($old_sub && ($old_sub['expense_amount'] ?? 0) != ($item_amounts[$index] ?? 0)) {
                            $changes[] = array('field' => 'Sub Item Amount', 'old' => '৳' . number_format($old_sub['expense_amount'] ?? 0, 2), 'new' => '৳' . number_format($item_amounts[$index] ?? 0, 2));
                        }
                    } else {
                        $this->db->insert('additional_corporate_expense', $child_data);
                        $changes[] = array('field' => 'New Sub Item', 'old' => 'N/A', 'new' => $item_name . ' (৳' . number_format($item_amounts[$index] ?? 0, 2) . ')');
                    }
                }
            }

            $this->corporate_expense_model->logActivity(array(
                'module' => 'corporate_expense',
                'module_id' => $parent_id,
                'action' => $action,
                'performed_by' => $staff_id,
                'performed_by_name' => $username,
                'performed_by_role' => $user_role,
                'performed_by_employee_id' => $employee_id,
                'performed_at' => date('Y-m-d H:i:s'),
                'ip_address' => $this->input->ip_address(),
                'user_agent' => $this->input->user_agent(),
                'old_data' => $old_data ? json_encode($old_data) : null,
                'new_data' => json_encode($parent_data),
                'changes' => json_encode($changes),
                'summary' => $summary
            ));

            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $error = $this->db->error();
                throw new Exception('Transaction failed: ' . $error['message']);
            } else {
                $this->db->trans_commit();
                echo json_encode(array(
                    'status' => 'success', 
                    'message' => $is_edit ? 'Expense updated successfully' : 'Expense saved successfully',
                    'category_id' => $category_id,
                    'staff_id' => $staff_id
                ));
            }

        } catch (Exception $e) {
            $this->db->trans_rollback();
            echo json_encode(array(
                'status' => 'fail', 
                'message' => 'Error: ' . $e->getMessage()
            ));
        }
    }

    /**
     * Update expense status (approve/deny)
     */
    public function update_status()
    {
        header('Content-Type: application/json');
        
        if (!$this->rbac->hasPrivilege('corporate_expense', 'can_edit')) {
            echo json_encode(['status' => 'error', 'message' => 'Access denied']);
            return;
        }

        $expense_id = $this->input->post('expense_id');
        $status = $this->input->post('status');
        $comment = $this->input->post('comment');

        if (!$expense_id || !$status) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid request']);
            return;
        }

        $expense = $this->db->get_where('corporate_expense', ['id' => $expense_id])->row_array();
        if (!$expense) {
            echo json_encode(['status' => 'error', 'message' => 'Expense not found']);
            return;
        }

        $staff_id = $this->getCurrentStaffId();
        $staff_data = $this->getStaffDetails($staff_id);

        $this->db->trans_begin();

        try {
            $this->db->where('id', $expense_id);
            $this->db->update('corporate_expense', ['status' => $status]);

            $username = $staff_data ? $staff_data['name'] . ' ' . ($staff_data['surname'] ?? '') : 'System';
            $role = $staff_data['role'] ?? 'Admin';
            $employee_id = $staff_data['employee_id'] ?? 'N/A';

            $this->corporate_expense_model->logActivity(array(
                'module' => 'corporate_expense',
                'module_id' => $expense_id,
                'action' => $status == 'approved' ? 'approved' : 'denied',
                'performed_by' => $staff_id,
                'performed_by_name' => $username,
                'performed_by_role' => $role,
                'performed_by_employee_id' => $employee_id,
                'performed_at' => date('Y-m-d H:i:s'),
                'ip_address' => $this->input->ip_address(),
                'user_agent' => $this->input->user_agent(),
                'old_data' => json_encode($expense),
                'new_data' => json_encode(['status' => $status]),
                'changes' => json_encode(['comment' => $comment]),
                'summary' => ucfirst($status) . " Corporate Expense: " . ($expense['title'] ?? 'Untitled') . " by " . $username
            ));

            $this->createNotification(
                $expense['created_by'],
                $staff_id,
                'corporate_expense',
                $expense_id,
                'Your expense "' . ($expense['title'] ?? 'Untitled') . '" has been ' . $status . ($comment ? ": " . $comment : ""),
                'expense_' . $status
            );

            $this->db->trans_commit();
            echo json_encode(['status' => 'success', 'message' => 'Expense ' . $status . ' successfully']);

        } catch (Exception $e) {
            $this->db->trans_rollback();
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
        }
    }

    /**
     * Send a query about a corporate expense
     */
    public function send_query()
    {
        header('Content-Type: application/json');
        
        $expense_id = $this->input->post('expense_id');
        $message = $this->input->post('message');
        $receiver_id = $this->input->post('receiver_id');

        if (!$expense_id || !$message || !$receiver_id) {
            echo json_encode(['status' => 'error', 'message' => 'Missing required fields']);
            return;
        }

        $sender_id = $this->getCurrentStaffId();
        if (!$sender_id) {
            echo json_encode(['status' => 'error', 'message' => 'Please login to send query']);
            return;
        }

        if ($sender_id == $receiver_id) {
            echo json_encode(['status' => 'error', 'message' => 'You cannot send a message to yourself']);
            return;
        }

        if (!$this->db->table_exists('corporate_query')) {
            $this->createMessagingTables();
        }

        $data = [
            'corporate_expense_id' => $expense_id,
            'sender_id' => $sender_id,
            'receiver_id' => $receiver_id,
            'message' => $message,
            'status' => 'unseen',
            'created_at' => date('Y-m-d H:i:s')
        ];

        $this->db->insert('corporate_query', $data);
        $query_id = $this->db->insert_id();

        if ($query_id) {
            $sender_data = $this->getStaffDetails($sender_id);
            $sender_name = $sender_data ? $sender_data['name'] . ' ' . ($sender_data['surname'] ?? '') : 'Someone';
            
            $this->createNotification(
                $receiver_id,
                $sender_id,
                'corporate_query',
                $query_id,
                $sender_name . ' sent a query about an expense: ' . substr($message, 0, 50) . '...',
                'new_query'
            );
            
            echo json_encode(['status' => 'success', 'message' => 'Query sent successfully', 'query_id' => $query_id]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to send query']);
        }
    }

    /**
     * Get queries for a corporate expense
     */
    public function get_queries($expense_id)
    {
        header('Content-Type: application/json');
        
        $staff_id = $this->getCurrentStaffId();
        
        if (!$staff_id) {
            echo json_encode(['status' => 'error', 'message' => 'Please login']);
            return;
        }
        
        if (!$this->db->table_exists('corporate_query')) {
            echo json_encode(['status' => 'success', 'queries' => [], 'staff_id' => $staff_id]);
            return;
        }
        
        $this->db->select('corporate_query.*, 
                           CONCAT(sender.name, " ", sender.surname) as sender_name,
                           CONCAT(receiver.name, " ", receiver.surname) as receiver_name,
                           sender.employee_id as sender_employee_id,
                           receiver.employee_id as receiver_employee_id,
                           sender.image as sender_image,
                           receiver.image as receiver_image');
        $this->db->from('corporate_query');
        $this->db->join('staff as sender', 'sender.id = corporate_query.sender_id', 'left');
        $this->db->join('staff as receiver', 'receiver.id = corporate_query.receiver_id', 'left');
        $this->db->where('corporate_query.corporate_expense_id', $expense_id);
        $this->db->order_by('corporate_query.created_at', 'ASC');
        $queries_result = $this->db->get();
        $queries = $queries_result ? $queries_result->result_array() : [];

        if (!empty($queries)) {
            $this->db->where('corporate_expense_id', $expense_id);
            $this->db->where('receiver_id', $staff_id);
            $this->db->where('status', 'unseen');
            $this->db->update('corporate_query', ['status' => 'seen', 'seen_time' => date('Y-m-d H:i:s')]);
        }

        echo json_encode(['status' => 'success', 'queries' => $queries, 'staff_id' => $staff_id]);
    }

    /**
     * Send a reply to a query
     */
    public function send_reply()
    {
        header('Content-Type: application/json');
        
        $query_id = $this->input->post('query_id');
        $message = $this->input->post('message');

        if (!$query_id || !$message) {
            echo json_encode(['status' => 'error', 'message' => 'Missing required fields']);
            return;
        }

        $sender_id = $this->getCurrentStaffId();
        if (!$sender_id) {
            echo json_encode(['status' => 'error', 'message' => 'Please login to send message']);
            return;
        }

        if (!$this->db->table_exists('corporate_query_replies')) {
            $this->createMessagingTables();
        }

        $query = $this->db->get_where('corporate_query', ['id' => $query_id])->row_array();
        if (!$query) {
            echo json_encode(['status' => 'error', 'message' => 'Query not found']);
            return;
        }

        $receiver_id = ($sender_id == $query['sender_id']) ? $query['receiver_id'] : $query['sender_id'];

        if ($sender_id == $receiver_id) {
            echo json_encode(['status' => 'error', 'message' => 'You cannot reply to yourself']);
            return;
        }

        $data = [
            'query_id' => $query_id,
            'sender_id' => $sender_id,
            'receiver_id' => $receiver_id,
            'message' => $message,
            'is_read' => 0,
            'created_at' => date('Y-m-d H:i:s')
        ];

        $this->db->insert('corporate_query_replies', $data);
        $reply_id = $this->db->insert_id();

        if ($reply_id) {
            $this->db->where('id', $query_id);
            $this->db->update('corporate_query', ['status' => 'unseen']);
            
            $sender_data = $this->getStaffDetails($sender_id);
            $sender_name = $sender_data ? $sender_data['name'] . ' ' . ($sender_data['surname'] ?? '') : 'Someone';
            
            $this->createNotification(
                $receiver_id,
                $sender_id,
                'corporate_query_reply',
                $reply_id,
                $sender_name . ' replied to your query: ' . substr($message, 0, 50) . '...',
                'query_reply'
            );
            
            echo json_encode(['status' => 'success', 'message' => 'Reply sent successfully']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to send reply']);
        }
    }

    /**
     * Get unread query count for current staff
     */
    public function get_unread_query_count()
    {
        header('Content-Type: application/json');
        
        $staff_id = $this->getCurrentStaffId();
        if (!$staff_id) {
            echo json_encode(['status' => 'error', 'message' => 'Please login']);
            return;
        }
        
        if (!$this->db->table_exists('corporate_query')) {
            echo json_encode(['status' => 'success', 'count' => 0, 'expense_counts' => []]);
            return;
        }
        
        $count = $this->getTotalUnreadQueryCount($staff_id);
        
        $this->db->select('corporate_expense_id, COUNT(*) as count');
        $this->db->from('corporate_query');
        $this->db->where('status', 'unseen');
        $this->db->group_start();
        $this->db->where('sender_id', $staff_id);
        $this->db->or_where('receiver_id', $staff_id);
        $this->db->group_end();
        $this->db->group_by('corporate_expense_id');
        $result = $this->db->get();
        
        $expense_counts = [];
        if ($result) {
            foreach ($result->result_array() as $row) {
                $expense_counts[$row['corporate_expense_id']] = $row['count'];
            }
        }
        
        echo json_encode([
            'status' => 'success', 
            'count' => $count,
            'expense_counts' => $expense_counts
        ]);
    }

    /**
     * Get all queries for staff (message page)
     */
    public function message()
    {
        $this->session->set_userdata('top_menu', 'expense');
        $this->session->set_userdata('sub_menu', 'corporate_expense/message');

        $data['title'] = 'Corporate Expense Messages';
        $staff_info = $this->getCurrentStaffInfo();
        $data['current_staff'] = $staff_info;
        $staff_id = $staff_info['id'];
        $data['current_staff_id'] = $staff_id;

        if (!$this->db->table_exists('corporate_query')) {
            $this->createMessagingTables();
        }

        $this->db->select('corporate_query.*, 
                           corporate_expense.title as expense_title,
                           corporate_expense.expense_amount,
                           corporate_expense.expense_date,
                           corporate_expense.status as expense_status,
                           CONCAT(sender.name, " ", sender.surname) as sender_name,
                           sender.employee_id as sender_employee_id,
                           sender.image as sender_image,
                           CONCAT(receiver.name, " ", receiver.surname) as receiver_name,
                           receiver.employee_id as receiver_employee_id,
                           receiver.image as receiver_image');
        $this->db->from('corporate_query');
        $this->db->join('corporate_expense', 'corporate_expense.id = corporate_query.corporate_expense_id', 'left');
        $this->db->join('staff as sender', 'sender.id = corporate_query.sender_id', 'left');
        $this->db->join('staff as receiver', 'receiver.id = corporate_query.receiver_id', 'left');
        $this->db->where('corporate_query.sender_id', $staff_id);
        $this->db->or_where('corporate_query.receiver_id', $staff_id);
        $this->db->order_by('corporate_query.created_at', 'DESC');
        $queries = $this->db->get()->result_array();

        $grouped = [];
        foreach ($queries as $q) {
            $exp_id = $q['corporate_expense_id'];
            if (!isset($grouped[$exp_id])) {
                $grouped[$exp_id] = [
                    'expense_title' => $q['expense_title'] ?? 'Untitled',
                    'expense_amount' => $q['expense_amount'] ?? 0,
                    'expense_date' => $q['expense_date'] ?? '',
                    'expense_status' => $q['expense_status'] ?? 'pending',
                    'queries' => [],
                    'has_unread' => false
                ];
            }
            
            $is_unread = ($q['receiver_id'] == $staff_id && $q['status'] == 'unseen');
            $q['is_unread'] = $is_unread;
            $q['is_from_me'] = ($q['sender_id'] == $staff_id);
            
            $grouped[$exp_id]['queries'][] = $q;
            if ($is_unread) {
                $grouped[$exp_id]['has_unread'] = true;
            }
        }
        $data['grouped_queries'] = $grouped;
        $data['unread_query_count'] = $this->getTotalUnreadQueryCount($staff_id);

        $this->load->view('layout/header', $data);
        $this->load->view('staff/corporate_expense_message', $data);
        $this->load->view('layout/footer', $data);
    }

    /**
     * Get the latest query ID for an expense
     */
    public function get_latest_query_id($expense_id)
    {
        header('Content-Type: application/json');
        
        if (!$this->db->table_exists('corporate_query')) {
            echo json_encode(['status' => 'error', 'message' => 'No queries found']);
            return;
        }
        
        $this->db->select('id');
        $this->db->from('corporate_query');
        $this->db->where('corporate_expense_id', $expense_id);
        $this->db->order_by('created_at', 'DESC');
        $this->db->limit(1);
        $result = $this->db->get()->row_array();
        
        if ($result) {
            echo json_encode(['status' => 'success', 'query_id' => $result['id']]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'No query found']);
        }
    }

    /**
     * Mark all queries for an expense as seen
     */
    public function mark_queries_seen($expense_id)
    {
        header('Content-Type: application/json');
        
        $staff_id = $this->getCurrentStaffId();
        if (!$staff_id) {
            echo json_encode(['status' => 'error', 'message' => 'Please login']);
            return;
        }
        
        if (!$this->db->table_exists('corporate_query')) {
            echo json_encode(['status' => 'success']);
            return;
        }
        
        $this->db->where('corporate_expense_id', $expense_id);
        $this->db->where('receiver_id', $staff_id);
        $this->db->where('status', 'unseen');
        $this->db->update('corporate_query', ['status' => 'seen', 'seen_time' => date('Y-m-d H:i:s')]);
        
        echo json_encode(['status' => 'success']);
    }

    /**
     * Get the latest message for an expense (regardless of who sent it)
     */
    public function get_last_message_sender($expense_id)
    {
        header('Content-Type: application/json');
        
        $staff_id = $this->getCurrentStaffId();
        if (!$staff_id) {
            echo json_encode(['status' => 'error', 'message' => 'Please login']);
            return;
        }
        
        if (!$this->db->table_exists('corporate_query')) {
            echo json_encode(['status' => 'error', 'message' => 'No messages found']);
            return;
        }
        
        // Get the latest message for this expense - simply the newest record
        $this->db->select('corporate_query.*, 
                           CONCAT(sender.name, " ", sender.surname) as sender_name,
                           CONCAT(receiver.name, " ", receiver.surname) as receiver_name');
        $this->db->from('corporate_query');
        $this->db->join('staff as sender', 'sender.id = corporate_query.sender_id', 'left');
        $this->db->join('staff as receiver', 'receiver.id = corporate_query.receiver_id', 'left');
        $this->db->where('corporate_query.corporate_expense_id', $expense_id);
        $this->db->order_by('corporate_query.created_at', 'DESC');
        $this->db->limit(1);
        $result = $this->db->get()->row_array();
        
        if ($result) {
            // Get the other participant (the person to reply to)
            if ($result['sender_id'] == $staff_id) {
                $other_participant_id = $result['receiver_id'];
                $other_participant_name = $result['receiver_name'];
            } else {
                $other_participant_id = $result['sender_id'];
                $other_participant_name = $result['sender_name'];
            }
            
            echo json_encode([
                'status' => 'success',
                'receiver_id' => $other_participant_id,
                'receiver_name' => $other_participant_name,
                'last_message' => $result,
                'is_from_me' => ($result['sender_id'] == $staff_id)
            ]);
        } else {
            // No messages yet, fallback to expense submitter
            $this->db->select('corporate_expense.*, CONCAT(staff.name, " ", staff.surname) as staff_name');
            $this->db->from('corporate_expense');
            $this->db->join('staff', 'staff.id = corporate_expense.created_by', 'left');
            $this->db->where('corporate_expense.id', $expense_id);
            $expense = $this->db->get()->row_array();
            
            if ($expense && $expense['created_by'] && $expense['created_by'] != $staff_id) {
                echo json_encode([
                    'status' => 'success',
                    'receiver_id' => $expense['created_by'],
                    'receiver_name' => $expense['staff_name'] ?? 'Expense Submitter',
                    'last_message' => null,
                    'is_from_me' => false
                ]);
            } else {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'No receiver found. You are the only participant.'
                ]);
            }
        }
    }

    public function get_expense_data($id)
    {
        $expense = $this->corporate_expense_model->getExpenseById($id);
        
        if ($expense) {
            $sub_items = $this->corporate_expense_model->getAdditionalExpenses($id);
            echo json_encode(array(
                'status' => 'success', 
                'expense' => $expense, 
                'sub_items' => $sub_items
            ));
        } else {
            echo json_encode(array('status' => 'error', 'message' => 'Record not found'));
        }
    }

    public function get_expense_details($id)
    {
        $expense = $this->corporate_expense_model->getExpenseDetails($id);
        
        if ($expense) {
            $sub_items = $this->corporate_expense_model->getAdditionalExpenses($id);
            $sub_total = $this->corporate_expense_model->getSubTotal($id);
            
            // Get category name
            $category_name = 'No Category';
            if (!empty($expense['corporate_category_id'])) {
                $cat = $this->db->get_where('corporate_expense_category', array('id' => $expense['corporate_category_id']))->row_array();
                $category_name = $cat['category_name'] ?? 'No Category';
            }
            $expense['category_name'] = $category_name;
            
            echo json_encode(array(
                'status' => 'success',
                'expense' => $expense,
                'sub_items' => $sub_items,
                'sub_total' => $sub_total
            ));
        } else {
            echo json_encode(array('status' => 'error', 'message' => 'Record not found'));
        }
    }

    public function get_activities($id)
    {
        $activities = $this->corporate_expense_model->getActivities($id);
        echo json_encode(array('status' => 'success', 'activities' => $activities));
    }

    public function view_activities()
    {
        if (!$this->rbac->hasPrivilege('corporate_expense', 'can_view')) {
            access_denied();
        }
        
        $data['title'] = 'Corporate Expense Activities';
        $data['all_activities'] = $this->corporate_expense_model->getAllActivities();
        
        $this->load->view('layout/header', $data);
        $this->load->view('staff/corporate_expense_activities', $data);
        $this->load->view('layout/footer', $data);
    }

    public function delete($id)
    {
        if (!$this->rbac->hasPrivilege('corporate_expense', 'can_delete')) {
            $this->session->set_flashdata('error', 'Access denied');
            redirect('admin/corporate_expense');
        }

        $staff_info = $this->getCurrentStaffInfo();
        $staff_id = $staff_info['id'];
        $username = $staff_info['full_name'];
        $user_role = $staff_info['role'];
        $employee_id = $staff_info['employee_id'];

        if ($staff_id == 0) {
            $admin_session = $this->session->userdata('admin');
            if ($admin_session && isset($admin_session['id'])) {
                $staff_id = $admin_session['id'];
            } else {
                $first_staff = $this->db->get('staff')->row_array();
                if ($first_staff) {
                    $staff_id = $first_staff['id'];
                    $username = ($first_staff['name'] ?? '') . ' ' . ($first_staff['surname'] ?? '');
                    $user_role = $first_staff['role'] ?? 'Admin';
                    $employee_id = $first_staff['employee_id'] ?? 'N/A';
                }
            }
        }

        $expense_data = $this->corporate_expense_model->getExpenseById($id);
        
        if (!$expense_data) {
            $this->session->set_flashdata('error', 'Expense record not found');
            redirect('admin/corporate_expense');
        }

        $sub_items = $this->corporate_expense_model->getAdditionalExpenses($id);
        
        $category_name = 'No Category';
        if (!empty($expense_data['corporate_category_id'])) {
            $cat = $this->db->get_where('corporate_expense_category', array('id' => $expense_data['corporate_category_id']))->row_array();
            $category_name = $cat['category_name'] ?? 'No Category';
        }
        
        $changes = array(
            array('field' => 'Expense Record', 'old' => 'Active', 'new' => 'DELETED'),
            array('field' => 'Title', 'old' => $expense_data['title'], 'new' => 'DELETED'),
            array('field' => 'Category', 'old' => $category_name, 'new' => 'DELETED'),
            array('field' => 'Amount', 'old' => '৳' . number_format($expense_data['expense_amount'], 2), 'new' => 'DELETED')
        );
        
        if (!empty($sub_items)) {
            $sub_list = array();
            foreach ($sub_items as $item) {
                $sub_list[] = $item['item_name'] . ' (৳' . number_format($item['expense_amount'], 2) . ')';
            }
            $changes[] = array('field' => 'Sub Items', 'old' => implode(', ', $sub_list), 'new' => 'DELETED');
        }

        $result = $this->corporate_expense_model->deleteExpense($id);

        if ($result) {
            $this->corporate_expense_model->logActivity(array(
                'module' => 'corporate_expense',
                'module_id' => $id,
                'action' => 'deleted',
                'performed_by' => $staff_id,
                'performed_by_name' => $username,
                'performed_by_role' => $user_role,
                'performed_by_employee_id' => $employee_id,
                'performed_at' => date('Y-m-d H:i:s'),
                'ip_address' => $this->input->ip_address(),
                'user_agent' => $this->input->user_agent(),
                'old_data' => json_encode($expense_data),
                'new_data' => null,
                'changes' => json_encode($changes),
                'summary' => "DELETED Corporate Expense: " . $expense_data['title'] . " (ID: " . $id . ") by " . $username
            ));

            $this->session->set_flashdata('success', 'Expense deleted successfully');
        } else {
            $this->session->set_flashdata('error', 'Failed to delete expense');
        }
        
        redirect('admin/corporate_expense');
    }

    /**
     * Export expenses to Excel
     */
    public function export_excel()
    {
        if (ob_get_length()) ob_clean();

        $from_date = $this->input->get('from_date');
        $to_date = $this->input->get('to_date');
        $category_filter = $this->input->get('category_filter');

        // Get only APPROVED expenses for export
        $this->db->select('corporate_expense.*, 
                          corporate_expense_category.category_name,
                          CONCAT(staff.name, " ", IFNULL(staff.surname, "")) as staff_name,
                          staff.employee_id as staff_employee_id');
        $this->db->from('corporate_expense');
        $this->db->join('corporate_expense_category', 'corporate_expense_category.id = corporate_expense.corporate_category_id', 'left');
        $this->db->join('staff', 'staff.id = corporate_expense.created_by', 'left');
        $this->db->where('corporate_expense.is_delete', 0);
        $this->db->where('corporate_expense.status', 'approved');

        if (!empty($from_date)) {
            $this->db->where('corporate_expense.expense_date >=', date('Y-m-d', strtotime($from_date)));
        }
        if (!empty($to_date)) {
            $this->db->where('corporate_expense.expense_date <=', date('Y-m-d', strtotime($to_date)));
        }
        if (!empty($category_filter)) {
            $this->db->where('corporate_expense.corporate_category_id', $category_filter);
        }

        $this->db->order_by('corporate_expense.expense_date', 'DESC');
        $query = $this->db->get();
        $expenses = $query->result_array();

        if (!empty($from_date) && !empty($to_date)) {
            $filter_date_text = date('d-M-Y', strtotime($from_date)) . ' to ' . date('d-M-Y', strtotime($to_date));
        } elseif (!empty($from_date)) {
            $filter_date_text = 'From ' . date('d-M-Y', strtotime($from_date));
        } elseif (!empty($to_date)) {
            $filter_date_text = 'Until ' . date('d-M-Y', strtotime($to_date));
        } else {
            $filter_date_text = 'All Time';
        }

        $date_range = '';
        if (!empty($from_date) && !empty($to_date)) {
            $date_range = '_' . date('d-M-Y', strtotime($from_date)) . '_to_' . date('d-M-Y', strtotime($to_date));
        } elseif (!empty($from_date)) {
            $date_range = '_from_' . date('d-M-Y', strtotime($from_date));
        } elseif (!empty($to_date)) {
            $date_range = '_until_' . date('d-M-Y', strtotime($to_date));
        }
        $filename = 'Corporate_Expense_Report' . $date_range . '.xls';

        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=\"$filename\"");
        header("Pragma: no-cache");
        header("Expires: 0");

        echo '<html xmlns:x="urn:schemas-microsoft-com:office:excel">';
        echo '<head><meta charset="UTF-8"></head>';
        echo '<body>';
        echo '<table border="1">';
        
        echo '<tr><th colspan="8" style="font-size:16px; font-weight:bold; background-color:#1a252f; color:#ffffff; height:35px; text-align:center;">Corporate Expense Report (Approved Only)</th></tr>';
        echo '<tr><td colspan="8" style="font-weight:bold; background-color:#f4f6f7;">Expense Period: <span style="font-weight:normal;">' . $filter_date_text . '</span></td></tr>';
        echo '<tr><td colspan="8" style="font-weight:bold; background-color:#f4f6f7;">Generated On: <span style="font-weight:normal;">' . date('d-M-Y h:i A') . '</span></td></tr>';
        echo '<tr><td colspan="8"></td></tr>';

        echo '<tr style="background-color:#2c3e50; color:#ffffff; font-weight:bold;">';
        echo '<th>SL</th><th>Date</th><th>Category</th><th>Title</th><th>Amount (BDT)</th><th>Sub Items</th><th>Created By</th><th>Attachment</th>';
        echo '</tr>';

        $grand_total = 0;
        $sl = 1;
        $rows_rendered = 0;

        if (!empty($expenses)) {
            foreach ($expenses as $expense) {
                $sub_items = $this->db->select('id, item_name, expense_amount, documents')
                                      ->get_where('additional_corporate_expense', array('corporate_expense_id' => $expense['id']))
                                      ->result_array();

                $base_amount = floatval($expense['expense_amount'] ?? 0);
                $sub_total = 0;
                foreach ($sub_items as $sub) {
                    $sub_total += floatval($sub['expense_amount'] ?? 0);
                }
                $total_amount = $base_amount + $sub_total;

                if ($total_amount > 0) {
                    $grand_total += $total_amount;
                    $rows_rendered++;

                    $sub_items_list = array();
                    foreach ($sub_items as $sub) {
                        if (floatval($sub['expense_amount'] ?? 0) > 0) {
                            $sub_items_list[] = $sub['item_name'] . ' (৳' . number_format($sub['expense_amount'], 2) . ')';
                        }
                    }
                    $sub_items_display = !empty($sub_items_list) ? implode("\n", $sub_items_list) : '-';

                    echo '<tr>';
                    echo '<td style="text-align:center;">' . $sl++ . '</td>';
                    echo '<td style="text-align:center;">' . date('d-M-Y', strtotime($expense['expense_date'])) . '</td>';
                    echo '<td>' . htmlspecialchars($expense['category_name'] ?? 'No Category') . '</td>';
                    echo '<td>' . htmlspecialchars($expense['title'] ?? 'Untitled') . '</td>';
                    echo '<td style="text-align:right;">' . number_format($total_amount, 2) . '</td>';
                    echo '<td style="font-size:10px;">' . nl2br(htmlspecialchars($sub_items_display)) . '</td>';
                    echo '<td>' . htmlspecialchars($expense['staff_name'] ?? 'System') . ' (ID: ' . ($expense['created_by'] ?? 'N/A') . ')</td>';
                    echo '<td>' . ($expense['documents'] ? 'Yes' : 'No') . '</td>';
                    echo '</tr>';
                }
            }
        }

        if ($rows_rendered === 0) {
            echo '<tr><td colspan="8" style="text-align:center; color:#e74c3c;">No approved expense records found for the selected filter range.</td></tr>';
        }

        echo '<tr style="font-weight:bold; background-color:#e8f8f5;">';
        echo '<td colspan="4" style="text-align:right;">GRAND TOTAL (Approved Expenses)</td>';
        echo '<td style="text-align:right; color:#27ae60; font-size:13px;">BDT ' . number_format($grand_total, 2) . '</td>';
        echo '<td colspan="3"></td>';
        echo '</tr>';

        echo '</table>';
        echo '</body>';
        echo '</html>';
        exit;
    }
}