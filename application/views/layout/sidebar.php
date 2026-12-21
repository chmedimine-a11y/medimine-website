<aside class="main-sidebar" id="alert2">
    <?php if ($this->rbac->hasPrivilege('patient', 'can_view')) {?>
        <form class="navbar-form navbar-left search-form2" role="search"  action="<?php echo site_url('admin/admin/search'); ?>" method="POST">
            <?php echo $this->customlib->getCSRF(); ?>
            <div class="input-group ">
                <input type="text"  name="search_text" class="form-control search-form" placeholder="<?php echo $this->lang->line('search_by_name'); ?>">
                <span class="input-group-btn">
                    <button type="submit" name="search" id="search-btn" style="padding: 3px 12px !important;border-radius: 0px 30px 30px 0px; background: #fff;" class="btn btn-flat"><i class="fa fa-search"></i></button>
                </span>
            </div>
        </form>
    <?php }?>
    <section class="sidebar" id="sibe-box">
        <?php $this->load->view('layout/top_sidemenu');?>
        <ul class="sidebar-menu verttop">
           <?php if ($this->rbac->hasPrivilege('dashboard', 'can_view')): ?>
            <li class="treeview <?php echo set_Topmenu('dashboard'); ?>">
                <a href="<?php echo base_url(); ?>admin/admin/dashboard">
                   <i class="fas fa-television"></i> <span> <?php echo $this->lang->line('dashboard'); ?></span>
               </a>
           </li>
            <?php endif; ?>

           <!-- add here -->
           <?php if ($this->rbac->hasPrivilege('generate_bill', 'can_view')): ?>
           <li class="treeview <?php echo set_Topmenu('general_bill'); ?>">
               <a href="<?php echo base_url('admin/ABill'); ?>">
                   <i class="fas fa-file-invoice-dollar"></i> <span>General Bill</span>
               </a>
           </li>
           <?php endif; ?>

<!--
        <?php if ($this->module_lib->hasActive('expense') && $this->rbac->hasPrivilege('expense', 'can_view')): ?>
    <li class="<?php echo set_Submenu('expense/index'); ?>">
        <a href="<?php echo base_url('admin/expense'); ?>">
            <i class="fa fa-money-bill"></i> 
            <?php echo $this->lang->line('expenses'); ?>
        </a>
    </li>
<?php endif; ?> -->






<?php
// =====================================================
// EXPENSE MENU SECTION - COMPLETE FIX
// =====================================================
$investment_role = json_decode($this->customlib->getStaffRole());
$investment_role_name = strtolower(trim($investment_role->name ?? ''));
$investment_role_bypass = in_array($investment_role_name, array('md', 'ceo', 'chairman'), true);
$company_expense_can_view = $investment_role_bypass || $this->rbac->hasPrivilege('company_expense', 'can_view');
$company_expense_can_add = $investment_role_bypass || $this->rbac->hasPrivilege('company_expense', 'can_add');
$company_expense_method = $this->uri->segment(3);
$is_company_expense_active = $this->uri->segment(2) === 'manage_investment' && in_array($company_expense_method, array('company_expense', 'company_expense_list', 'add_company_expense', 'edit_company_expense', 'view_company_expense', 'delete_company_expense', 'activities'), true);
if ($company_expense_can_view || $company_expense_can_add || $this->rbac->hasPrivilege('expense', 'can_view') || 
    $this->rbac->hasPrivilege('branch_expense', 'can_view') || 
    $this->rbac->hasPrivilege('branch_expense_log', 'can_view') ||
    $this->rbac->hasPrivilege('corporate_expense', 'can_view') || 
    $this->rbac->hasPrivilege('corporate_expense_log', 'can_view')) {
    
    // Get current URL segments
    $current_controller = $this->uri->segment(2); // Gets 'branch_expense', 'expense', etc.
    $current_method = $this->uri->segment(3); // Gets 'view_activities', etc.
    
    // Check if we're on any expense page
    $expense_pages = array('expense', 'branch_expense', 'branch_expense_log', 'corporate_expense');
    $is_expense_active = $is_company_expense_active || in_array($current_controller, $expense_pages);
    
    // Also check for corporate expense view_activities
    if ($current_controller == 'corporate_expense' && $current_method == 'view_activities') {
        $is_expense_active = true;
    }
    
    // Also check if submenu function returns active (for safety)
    if (set_Submenu('admin/expense') == 'active' ||
        set_Submenu('admin/branch_expense') == 'active' ||
        set_Submenu('admin/branch_expense_log') == 'active' ||
        set_Submenu('admin/corporate_expense') == 'active' ||
        set_Submenu('admin/corporate_expense/view_activities') == 'active') {
        $is_expense_active = true;
    }
?>
    <li class="treeview <?php echo ($is_expense_active) ? 'active' : ''; ?>">
        <a href="#">
            <i class="fa fa-money"></i> <span>Expense</span>
            <i class="fa fa-angle-left pull-right"></i>
        </a>
        <ul class="treeview-menu" <?php echo ($is_expense_active) ? 'style="display: block;"' : ''; ?>>
            
            <?php if ($company_expense_can_view || $company_expense_can_add): ?>
                <li class="treeview <?php echo $is_company_expense_active ? 'active' : ''; ?>">
                    <a href="#"><i class="fa fa-angle-right"></i> <span>Company Expense</span><i class="fa fa-angle-left pull-right"></i></a>
                    <ul class="treeview-menu" <?php echo $is_company_expense_active ? 'style="display: block;"' : ''; ?>>
                        <?php if ($company_expense_can_view): ?>
                            <li class="<?php echo ($is_company_expense_active && $company_expense_method === 'company_expense') ? 'active' : ''; ?>"><a href="<?php echo base_url('admin/manage_investment/company_expense'); ?>"><i class="fa fa-angle-right"></i> Company Expense</a></li>
                        <?php endif; ?>
                        <?php if ($company_expense_can_view): ?>
                            <li class="<?php echo ($is_company_expense_active && in_array($company_expense_method, array('company_expense_list', 'view_company_expense', 'edit_company_expense'), true)) ? 'active' : ''; ?>"><a href="<?php echo base_url('admin/manage_investment/company_expense_list'); ?>"><i class="fa fa-angle-right"></i> Expense List</a></li>
                        <?php endif; ?>
                        <?php if ($company_expense_can_add): ?>
                            <li class="<?php echo ($is_company_expense_active && $company_expense_method === 'add_company_expense') ? 'active' : ''; ?>"><a href="<?php echo base_url('admin/manage_investment/add_company_expense'); ?>"><i class="fa fa-angle-right"></i> Add Company Expense</a></li>
                        <?php endif; ?>
                        <?php if ($company_expense_can_view): ?>
                            <li class="<?php echo ($is_company_expense_active && $company_expense_method === 'activities') ? 'active' : ''; ?>"><a href="<?php echo base_url('admin/manage_investment/activities'); ?>"><i class="fa fa-angle-right"></i> Expense Activities</a></li>
                        <?php endif; ?>
                    </ul>
                </li>
            <?php endif; ?>

            <!-- General Expense -->
            <?php if ($this->rbac->hasPrivilege('expense', 'can_view')) { ?>
                <li class="<?php echo ($current_controller == 'expense') ? 'active' : ''; ?>">
                    <a href="<?php echo base_url(); ?>admin/expense">
                        <i class="fa fa-angle-right"></i>General Expense
                    </a>
                </li>
            <?php } ?>

            <!-- Branch Expense -->
            <?php if ($this->rbac->hasPrivilege('branch_expense', 'can_view')) { ?>
                <li class="<?php echo ($current_controller == 'branch_expense' && $current_method != 'view_activities') ? 'active' : ''; ?>">
                    <a href="<?php echo base_url(); ?>admin/branch_expense">
                        <i class="fa fa-angle-right"></i>Branch Expense
                    </a>
                </li>
            <?php } ?>


             <?php if ($this->rbac->hasPrivilege('branch_expense_report', 'can_view')) { ?>
                <li class="<?php echo ($current_controller == 'branch_expense_report') ? 'active' : ''; ?>">
                    <a href="<?php echo base_url(); ?>admin/branch_expense/report">
                        <i class="fa fa-angle-right"></i>Branch Expense Report
                    </a>
                </li>
            <?php } ?>

            
            <!-- Branch Expense Log -->
            <?php if ($this->rbac->hasPrivilege('branch_expense_log', 'can_view')) { ?>
                <li class="<?php echo ($current_controller == 'branch_expense_log') ? 'active' : ''; ?>">
                    <a href="<?php echo base_url(); ?>admin/branch_expense/view_activities">
                        <i class="fa fa-angle-right"></i>Branch Expense Logs
                    </a>
                </li>
            <?php } ?>
            
            <!-- Corporate Expense -->
            <?php if ($this->rbac->hasPrivilege('corporate_expense', 'can_view')) { ?>
                <li class="<?php echo ($current_controller == 'corporate_expense' && $current_method != 'view_activities') ? 'active' : ''; ?>">
                    <a href="<?php echo base_url(); ?>admin/corporate_expense">
                        <i class="fa fa-angle-right"></i>Corporate Expense
                    </a>
                </li>
            <?php } ?>
            
            <!-- Corporate Expense Log -->
            <?php if ($this->rbac->hasPrivilege('corporate_expense_log', 'can_view')) { ?>
                <li class="<?php echo ($current_controller == 'corporate_expense' && $current_method == 'view_activities') ? 'active' : ''; ?>">
                    <a href="<?php echo base_url(); ?>admin/corporate_expense/view_activities">
                        <i class="fa fa-angle-right"></i>Corporate Expense Logs
                    </a>
                </li>
            <?php } ?>
            
        </ul>
    </li>
<?php } ?>


 <?php if ($this->rbac->hasPrivilege('hr_payrole_setting', 'can_view') || $this->rbac->hasPrivilege('generate_salary', 'can_view')): ?>
           <li class="treeview <?php echo set_Topmenu('hr_payrole_setting'); ?>">
               
   
        <a href="#">
            <i class="fa fa-calculator"></i> <span>Payroll</span>
            <i class="fa fa-angle-left pull-right"></i>
        </a>
        <ul class="treeview-menu" >
            
            <!-- Salary Month Setup -->
            <li >
                <a href="<?php echo base_url(); ?>admin/staff_salary_controller/entry_salary_month">
                    <i class="fa fa-angle-right"></i>Salary Month Setup
                </a>
            </li>

            <!-- Staff Penalty -->
            <li >
                <a href="<?php echo base_url(); ?>admin/staff_salary_controller/penalty_list">
                    <i class="fa fa-angle-right"></i>Staff Penalty
                </a>
            </li>

            <!-- Allowance -->
            <li>
                <a href="<?php echo base_url(); ?>admin/staff_salary_controller/allowance_list">
                    <i class="fa fa-angle-right"></i>Allowance
                </a>
            </li>

            <!-- Generate Staff Salary (Individual) -->
            <li>
                <a href="<?php echo base_url(); ?>admin/staff_salary_controller/generate_salary_view">
                    <i class="fa fa-angle-right"></i>Generate Staff Salary
                </a>
            </li>

            <!-- Bulk Generate Staff Salary -->
            <li>
                <a href="<?php echo base_url(); ?>admin/staff_salary_controller/generate_all_staff_salary">
                    <i class="fa fa-angle-right"></i>Bulk Generate Salary
                </a>
            </li>


            <li>
                <a href="<?php echo base_url(); ?>admin/auto_generated_salary">
                    <i class="fa fa-angle-right"></i>Auto Generated Salary
                </a>
            </li>
            
        </ul>
    </li>

     <?php endif; ?>

<!-- Landing Appointment Menu--> 
     <?php if ($this->rbac->hasPrivilege('landing_appointment', 'can_view')): ?>
    <li class="<?php echo set_Submenu('admin/patient_appointment/index'); ?>">
        <a href="<?php echo site_url('admin/patient_appointment/index'); ?>">
            <i class="fa fa-calendar-check-o"></i> Appointment
        </a>
    </li>
<?php endif; ?>

<?php
?>
<?php if ($investment_role_bypass || $this->rbac->hasPrivilege('investment', 'can_view')): ?>

    <li class="treeview <?php echo set_Topmenu('Investment'); ?>">
        <a href="#">
            <i class="fa fa-line-chart"></i> <span>Investment</span>
            <i class="fa fa-angle-left pull-right"></i>
        </a>

        <ul class="treeview-menu">

            <!-- Investment Dashboard -->
            <?php if ($investment_role_bypass || $this->rbac->hasPrivilege('investment_dashboard', 'can_view')): ?>
                <li class="<?php echo set_Submenu('admin/manage_investment'); ?>">
                    <a href="<?= base_url('admin/manage_investment'); ?>">
                        <i class="fa fa-angle-right"></i> Dashboard Overview
                    </a>
                </li>
            <?php endif; ?>

            <?php if ($investment_role_bypass || ($this->rbac->hasPrivilege('investor_accounts','can_view') && $this->rbac->hasPrivilege('investor_accounts','can_add'))): ?>
                <li class="<?php echo set_Submenu('admin/manage_investment/add_investor'); ?>"><a href="<?php echo base_url('admin/manage_investment/add_investor'); ?>"><i class="fa fa-angle-right"></i> Add Investor</a></li>
            <?php endif; ?>
            <?php if ($investment_role_bypass || $this->rbac->hasPrivilege('investor_accounts','can_view')): ?>
                <li class="<?php echo set_Submenu('admin/manage_investment/investor_list'); ?>"><a href="<?php echo base_url('admin/manage_investment/investor_list'); ?>"><i class="fa fa-angle-right"></i> Investor List</a></li>
            <?php endif; ?>

            <!-- Investor Accounts (Pending, Approved, Denied) -->
            <?php if ($investment_role_bypass || $this->rbac->hasPrivilege('investor_accounts', 'can_view')): ?>
                <li class="<?php echo set_Submenu('admin/manage_investment/staff_list/pending'); ?>">
                    <a href="<?= base_url('admin/manage_investment/staff_list/pending'); ?>">
                        <i class="fa fa-angle-right"></i> Pending Investors
                    </a>
                </li>
                <li class="<?php echo set_Submenu('admin/manage_investment/staff_list/approved'); ?>">
                    <a href="<?= base_url('admin/manage_investment/staff_list/approved'); ?>">
                        <i class="fa fa-angle-right"></i> Approved Investors
                    </a>
                </li>
            <?php endif; ?>

            <!-- Investments List (Transactions) -->
            <?php if ($investment_role_bypass || $this->rbac->hasPrivilege('investment_transactions', 'can_view')): ?>
                <li class="<?php echo set_Submenu('admin/manage_investment/investments/pending'); ?>">
                    <a href="<?= base_url('admin/manage_investment/investments/pending'); ?>">
                        <i class="fa fa-angle-right"></i> Pending Investments
                    </a>
                </li>
                <li class="<?php echo set_Submenu('admin/manage_investment/investments/approved'); ?>">
                    <a href="<?= base_url('admin/manage_investment/investments/approved'); ?>">
                        <i class="fa fa-angle-right"></i> Approved Investments
                    </a>
                </li>
            <?php endif; ?>

            <?php if ($investment_role_bypass || $this->rbac->hasPrivilege('investor_accounts', 'can_view') || $this->rbac->hasPrivilege('investment_transactions', 'can_view')): ?>
                <li class="<?php echo set_Submenu('admin/manage_investment/certificates'); ?>">
                    <a href="<?php echo base_url('admin/manage_investment/certificates'); ?>"><i class="fa fa-angle-right"></i> Generate Certificate</a>
                </li>
                <li class="<?php echo set_Submenu('admin/manage_investment/generated_certificates'); ?>">
                    <a href="<?php echo base_url('admin/manage_investment/generated_certificates'); ?>"><i class="fa fa-angle-right"></i> Generated Certificates</a>
                </li>
            <?php endif; ?>

            <!-- Add Investment -->
            <?php if ($investment_role_bypass || $this->rbac->hasPrivilege('add_investment', 'can_add')): ?>
                <li class="<?php echo set_Submenu('admin/manage_investment/add_investment'); ?>">
                    <a href="<?= base_url('admin/manage_investment/add_investment'); ?>">
                        <i class="fa fa-angle-right"></i> Add Investment
                    </a>
                </li>
            <?php endif; ?>



        </ul>
    </li>

<?php endif; ?>

<?php
// =====================================================
// TASK MANAGEMENT MENU SECTION
// =====================================================
$has_task_access = (
    $this->rbac->hasPrivilege('task_management', 'can_view') ||
    $this->rbac->hasPrivilege('task_management_dashboard', 'can_view') ||
    $this->rbac->hasPrivilege('task_management_my_tasks', 'can_view') ||
    $this->rbac->hasPrivilege('task_management_assigned_tasks', 'can_view') ||
    $this->rbac->hasPrivilege('task_management_create', 'can_view') ||
    $this->rbac->hasPrivilege('task_management_performance', 'can_view') ||
    $this->rbac->hasPrivilege('task_management_settings', 'can_view')
);

// Active state detection
$is_task_management = false;
$current_controller = $this->uri->segment(2);

if (
    $current_controller == 'task_management' ||
    set_Topmenu('task_management') == 'active' ||
    set_Submenu('admin/task_management/dashboard') == 'active' ||
    set_Submenu('admin/task_management/my_tasks') == 'active' ||
    set_Submenu('admin/task_management/assigned_tasks') == 'active' ||
    set_Submenu('admin/task_management/create') == 'active' ||
    set_Submenu('admin/task_management/performance') == 'active' ||
    set_Submenu('admin/task_management/settings') == 'active'
) {
    $is_task_management = true;
}
?>

<?php if ($has_task_access): ?>
    <li class="treeview <?php echo ($is_task_management) ? 'active' : set_Topmenu('task_management'); ?>">
        <a href="#">
             <?php 
            // Get pending tasks count
            $staff_id = $this->session->userdata('hospitaladmin')['id'] ?? 0;
            $pending_count = 0;
            if ($staff_id) {
                $this->db->select('COUNT(*) as count');
                $this->db->from('tasks');
                $this->db->where('assigned_to', $staff_id);
                $this->db->where('is_deleted', 0);
                $this->db->where_in('status', ['not_started', 'in_progress', 'pending', 'on_hold']);
                $query = $this->db->get();
                $result = $query->row_array();
                $pending_count = $result['count'] ?? 0;
            }
            ?>
            <i class="fas fa-tasks"></i> <span class="pull-right" style="color: red; font-weight: bold;"><?= $pending_count ?></span> <span>Task Management <?php if ($pending_count > 0): ?>
               
            <?php endif; ?></span>
            
        </a>
        <ul class="treeview-menu">

            <!-- Dashboard -->
            <?php if ($this->rbac->hasPrivilege('task_management_dashboard', 'can_view')): ?>
                <li class="<?php echo set_Submenu('admin/task_management/dashboard'); ?>">
                    <a href="<?= base_url('admin/task_management/dashboard'); ?>">
                        <i class="fa fa-angle-right"></i> Dashboard
                    </a>
                </li>
            <?php endif; ?>

            <!-- My Tasks -->
         <?php if ($this->rbac->hasPrivilege('task_management_my_tasks', 'can_view')): ?>
    <li class="<?php echo set_Submenu('admin/task_management/my_tasks'); ?>">
        <a href="<?= base_url('admin/task_management/my_tasks'); ?>">
            <i class="fa fa-angle-right"></i> My Tasks
            <?php 
            // Get pending tasks count
            $staff_id = $this->session->userdata('hospitaladmin')['id'] ?? 0;
            $pending_count = 0;
            if ($staff_id) {
                $this->db->select('COUNT(*) as count');
                $this->db->from('tasks');
                $this->db->where('assigned_to', $staff_id);
                $this->db->where('is_deleted', 0);
                $this->db->where_in('status', ['not_started', 'in_progress', 'pending', 'on_hold']);
                $query = $this->db->get();
                $result = $query->row_array();
                $pending_count = $result['count'] ?? 0;
            }
            ?>
            <?php if ($pending_count > 0): ?>
                <span class="pull-right" style="color: red; font-weight: bold;"><?= $pending_count ?></span>
            <?php endif; ?>
        </a>
    </li>
<?php endif; ?>

            <!-- Assigned Tasks -->
            <?php if ($this->rbac->hasPrivilege('task_management_assigned_tasks', 'can_view')): ?>
                <li class="<?php echo set_Submenu('admin/task_management/assigned_tasks'); ?>">
                    <a href="<?= base_url('admin/task_management/assigned_tasks'); ?>">
                        <i class="fa fa-angle-right"></i> Assigned Tasks
                    </a>
                </li>
            <?php endif; ?>

            <!-- Create Task -->
            <?php if ($this->rbac->hasPrivilege('task_management_create', 'can_view')): ?>
                <li class="<?php echo set_Submenu('admin/task_management/create'); ?>">
                    <a href="<?= base_url('admin/task_management/create'); ?>">
                        <i class="fa fa-angle-right"></i> Create Task
                    </a>
                </li>
            <?php endif; ?>

            <!-- Staff Performance -->
            <?php if ($this->rbac->hasPrivilege('task_management_performance', 'can_view')): ?>
                <li class="<?php echo set_Submenu('admin/task_management/performance'); ?>">
                    <a href="<?= base_url('admin/task_management/performance'); ?>">
                        <i class="fa fa-angle-right"></i> Staff Performance
                    </a>
                </li>
            <?php endif; ?>

            <!-- Settings -->
            <?php if ($this->rbac->hasPrivilege('task_management_settings', 'can_view')): ?>
                <li class="<?php echo set_Submenu('admin/task_management/settings'); ?>">
                    <a href="<?= base_url('admin/task_management/settings'); ?>">
                        <i class="fa fa-angle-right"></i> Settings
                    </a>
                </li>
            <?php endif; ?>

        </ul>
    </li>
<?php endif; ?>

<?php
// =====================================================
// PURCHASE MENU SECTION - COMPLETE FIX
// =====================================================
if (
    $this->rbac->hasPrivilege('purchase_department', 'can_view') ||
    $this->rbac->hasPrivilege('purchase_dashboard', 'can_view') ||
    $this->rbac->hasPrivilege('purchase_list', 'can_view') ||
    $this->rbac->hasPrivilege('entry_purchase', 'can_view')
) {
    // Get current URI segments
    $current_controller = $this->uri->segment(2); // e.g., 'purchase_management'
    $current_method     = $this->uri->segment(3); // e.g., 'dashboard', 'add', 'purchase_item_list'

    // Active state detection
    $is_purchase_active = false;

    if ($current_controller == 'purchase_management') {
        $is_purchase_active = true;
    }

    // Safety fallback via set_Topmenu or set_Submenu
    if (
        set_Topmenu('purchase_department') == 'active' ||
        set_Submenu('admin/purchase_management/dashboard') == 'active' ||
        set_Submenu('admin/purchase_management/add') == 'active' ||
        set_Submenu('admin/purchase_management/purchase_item_list') == 'active'
    ) {
        $is_purchase_active = true;
    }
?>

    <li class="treeview <?php echo ($is_purchase_active) ? 'active' : ''; ?>">
        <a href="#">
            <i class="fas fa-shopping-cart"></i> <span>Purchase</span>
            <i class="fa fa-angle-left pull-right"></i>
        </a>
        
        <ul class="treeview-menu" <?php echo ($is_purchase_active) ? 'style="display: block;"' : ''; ?>>

            <!-- Dashboard -->
            <?php if ($this->rbac->hasPrivilege('purchase_dashboard', 'can_view')) { ?>
                <li class="<?php echo ($current_controller == 'purchase_management' && $current_method == 'dashboard') ? 'active' : ''; ?>">
                    <a href="<?php echo base_url('admin/purchase_management/dashboard'); ?>">
                        <i class="fa fa-angle-right"></i>Dashboard
                    </a>
                </li>
            <?php } ?>

            <!-- New Entry -->
            <?php if ($this->rbac->hasPrivilege('entry_purchase', 'can_view')) { ?>
                <li class="<?php echo ($current_controller == 'purchase_management' && $current_method == 'add') ? 'active' : ''; ?>">
                    <a href="<?php echo base_url('admin/purchase_management/add'); ?>">
                        <i class="fa fa-angle-right"></i>New Entry
                    </a>
                </li>
            <?php } ?>

            <!-- Purchase List -->
            <?php if ($this->rbac->hasPrivilege('purchase_list', 'can_view')) { ?>
                <li class="<?php echo ($current_controller == 'purchase_management' && ($current_method == 'purchase_item_list' || empty($current_method))) ? 'active' : ''; ?>">
                    <a href="<?php echo base_url('admin/purchase_management/purchase_item_list'); ?>">
                        <i class="fa fa-angle-right"></i>Purchase List
                    </a>
                </li>
            <?php } ?>

            <?php if ($this->rbac->hasPrivilege('purchase_order', 'can_view')) { ?>
                <li class="<?php echo ($current_controller == 'purchase_management' && ($current_method == 'purchase_item_list' || empty($current_method))) ? 'active' : ''; ?>">
                    <a href="<?php echo base_url('admin/purchase_management/purchase_request'); ?>">
                        <i class="fa fa-angle-right"></i>Order Request
                    </a>
                </li>
            <?php } ?>

        </ul>
    </li>

<?php } ?>


<?php
if ($this->rbac->hasPrivilege('patient_feedback', 'can_view') || $this->rbac->hasPrivilege('patient_feedback', 'can_add')) {
?>
    <li class="treeview <?php echo set_Topmenu('feedback'); ?>">
        <a href="#">
          <i class="fa fa-clipboard"></i><span>Patient Feedback</span>
            <i class="fa fa-angle-left pull-right"></i>
        </a>
        <ul class="treeview-menu">
            <?php
            // Submenu: Patient Feedback Form
                if ($this->rbac->hasPrivilege('patient_feedback', 'can_add')) {
            ?>
                <li class="<?php echo set_Submenu('report/feedback'); ?>">
                    <a href="<?php echo base_url('admin/report/feedback'); ?>">
                        <i class="fas fa-angle-right"></i> Patient Feedback
                    </a>
                </li>
            <?php
                }

            // Submenu: Feedback List
                if ($this->rbac->hasPrivilege('patient_feedback', 'can_view')) {
            ?>
                <li class="<?php echo set_Submenu('report/patient_feedback_list'); ?>">
                    <a href="<?php echo base_url('admin/report/patient_feedback_list'); ?>">
                        <i class="fas fa-angle-right"></i> Feedback List
                    </a>
                </li>
            <?php
                }
            ?>
        </ul>
    </li>
<?php
}
?>



           <?php
           if($this->module_lib->hasActive('patient')){
                if ($this->rbac->hasPrivilege('patient', 'can_view')) { ?>
                    <li class="treeview <?php echo set_Topmenu('patient'); ?>">
                        <a href="<?php echo base_url(); ?>admin/admin/search">
                        <i class="fa fa-user"></i><span> <?php echo $this->lang->line('patient'); ?></span></a>
                    </li>
            <?php
                }
                } ?>
<?php if ($this->rbac->hasPrivilege('leave_application', 'can_view')): ?>
           <li class="treeview <?php echo set_Topmenu('leave_application'); ?>">
               <a href="<?php echo base_url('admin/leave_application'); ?>">
                   <i class="fas fa-calendar-alt"></i> <span><?php echo $this->lang->line('leave_application'); ?></span>
               </a>
           </li>
           <?php endif; ?>

             <?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Get logged in admin session
 */
$admin_session = $this->session->userdata('hospitaladmin');

/**
 * Default role name
 */
$role_name = '';

/**
 * Get role name safely
 */
$role_json = $this->customlib->getStaffRole();
if (!empty($role_json)) {
    $role_object = json_decode($role_json);
    if (isset($role_object->name)) {
        $role_name = trim($role_object->name);
    }
}

$hr_management_roles = array(
    'super admin',
    'admin',
    'hr',
    'hr manager',
    'human resource',
    'site admin',
    'authority',
    'authority / management',
    'ceo/admin',
    'md',
    'ceo',
    'cco',
    'cto',
    'cfo',
);
$can_manage_hr_people = in_array(strtolower($role_name), $hr_management_roles);
$can_view_self_hr = !empty($admin_session);
if (!empty($admin_session['id'])) {
    $can_manage_hr_people = false;
    $hr_role_rows = $this->db->select('roles.name')
        ->from('staff_roles')
        ->join('roles', 'roles.id = staff_roles.role_id', 'left')
        ->where('staff_roles.staff_id', $admin_session['id'])
        ->get()
        ->result_array();

    foreach ($hr_role_rows as $hr_role_row) {
        if (in_array(strtolower(trim($hr_role_row['name'])), $hr_management_roles)) {
            $can_manage_hr_people = true;
            break;
        }
    }

    $hr_profile_row = array();
    if ($this->db->table_exists('hr_staff_profiles')) {
        $hr_profile_query = $this->db->select('employment_category')
            ->where('staff_id', $admin_session['id'])
            ->get('hr_staff_profiles');
        $hr_profile_row = $hr_profile_query ? $hr_profile_query->row_array() : array();
    }
    if ($can_manage_hr_people || (!empty($hr_profile_row['employment_category']) && $hr_profile_row['employment_category'] == 'System User')) {
        $can_view_self_hr = false;
    }
}
?>

<!-- ================= SIDEBAR START ================= -->
<ul class="sidebar-menu" data-widget="tree">

    <!-- ================= COMMON DASHBOARD ================= -->



    <!-- ================= ROLE BASED DASHBOARD ================= -->
    <?php if (in_array($role_name, ['Super Admin', 'Ship Manager'])) { ?>
        <li>
            <a href="<?php echo base_url('ship/dashboard'); ?>">
                <i class="fa fa-ship"></i>
                <span>SHIP Dashbaord</span>
            </a>
        </li>
    <?php } ?>

    <!-- ================= OPTIONAL ROLE LABEL ================= -->


</ul>






            <?php if ($this->rbac->hasPrivilege('requisition_form', 'can_view')): ?>
           <li class="treeview <?php echo set_Topmenu('requisition_form'); ?>">
               <a href="<?php echo base_url('Requisition_form'); ?>">
                  <i class="fas fa-file-signature"></i> <span>Submit Requisition</span>
               </a>
           </li>
           <?php endif; ?>




























                <?php
if($this->module_lib->hasActive('SHIP')) {
    if ($this->rbac->hasPrivilege('SHIP', 'can_view')) { ?>
        <li class="treeview <?php echo set_Topmenu('ship'); ?>">
            <a href="<?php echo base_url(); ?>admin/admin/search">
                <i class="fa fa-user"></i>
                <span><!--<?php echo $this->lang->line('ship'); ?>--> SHIP Dashboard</span>
            </a>
        </li>
    <?php
    }
}
?>

<?php
if($this->module_lib->hasActive('survey_point')) {
    if ($this->rbac->hasPrivilege('survey_point', 'can_view')) { ?>
        <li class="treeview <?php echo set_Topmenu('survey_point'); ?>">
            <a href="<?php echo base_url(); ?>Survey/survey_point">
                <i class="fa fa-user"></i>
                <span>Health Awareness Test</span>
            </a>
        </li>
    <?php
    }
}
?>
<?php
if($this->module_lib->hasActive('survey_point')) {
    if ($this->rbac->hasPrivilege('entry_token', 'can_view')) { ?>
        <li class="treeview <?php echo set_Topmenu('entry_token'); ?>">
            <a href="<?php echo base_url(); ?>admin/Token_Number">
                <i class="fa fa-user"></i>
                <span>Entry Health Token</span>
            </a>
        </li>
    <?php
    }
}
?>
<?php if ($this->rbac->hasPrivilege('generate_prescription', 'can_view')): ?>
<li class="treeview <?php echo set_Topmenu('generate_prescription'); ?>">
    <a href="<?php echo base_url('Prescription_controll/generate_prescription'); ?>">
        <i class="fa fa-clipboard"></i>
        <span>Prescription</span>
    </a>
</li>
<?php endif; ?>

<?php
if($this->module_lib->hasActive('token')) {
    if ($this->rbac->hasPrivilege('token', 'can_view')) { ?>
        <li class="treeview <?php echo set_Topmenu('token'); ?>">
            <a href="<?php echo base_url(); ?>survey/manage_token">
                <i class="fa fa-ticket"></i>
                <span>Manage Gift Slip</span>
            </a>
        </li>
    <?php
    }
}
?>


         <!--       <?php
if ($this->module_lib->hasActive('ship')) {
    if ($this->rbac->hasPrivilege('ship_dashboard', 'can_view')) {
?>
    <li class="treeview <?php echo set_Topmenu('ship'); ?>">
        <a href="<?php echo base_url(); ?>ship/dashboard" >
            <i class="fa fa-university"></i>
            <span><?php echo $this->lang->line('ship'); ?></span>
        </a>
    </li>
<?php
    }
}
?>-->



           <?php
if($this->module_lib->hasActive('ship')) {
    if ($this->rbac->hasPrivilege('ship', 'can_view')) { ?>
        <li class="treeview <?php echo set_Topmenu('ship'); ?>">
            <a href="<?php echo base_url(); ?>admin/admin/search">
                <i class="fa fa-user"></i>
                <span><!--<?php echo $this->lang->line('ship'); ?>--> SHIP Dashboard</span>
            </a>
        </li>
    <?php
    }
}
?>

            <?php
                if($this->module_lib->hasActive('bill')){
                    if(($this->rbac->hasPrivilege('opd_billing','can_view')) ||
                        ($this->rbac->hasPrivilege('opd_billing_payment','can_view')) ||
                        ($this->rbac->hasPrivilege('ipd_billing','can_view')) ||
                        ($this->rbac->hasPrivilege('ipd_billing_payment','can_view')) ||
                        ($this->rbac->hasPrivilege('pharmacy_billing','can_view')) ||
                        ($this->rbac->hasPrivilege('pharmacy_billing_payment','can_view')) ||
                        ($this->rbac->hasPrivilege('pathology_billing','can_view')) ||
                        ($this->rbac->hasPrivilege('pathology_billing_payment','can_view')) ||
                        ($this->rbac->hasPrivilege('radiology_billing','can_view')) ||
                        ($this->rbac->hasPrivilege('radiology_billing_payment','can_view')) ||
                        ($this->rbac->hasPrivilege('blood_bank_billing','can_view')) ||
                        ($this->rbac->hasPrivilege('blood_bank_billing_payment','can_view')) ||
                        ($this->rbac->hasPrivilege('ambulance_billing','can_view')) ||
                        ($this->rbac->hasPrivilege('ambulance_billing_payment','can_view')) ||

                        ($this->rbac->hasPrivilege('generate_discharge_card','can_view'))){ ?>
                        <li class="treeview <?php echo set_Topmenu('bill'); ?>">
                            <a href="<?php echo site_url('admin/bill/dashboard'); ?>">
                                <i class="fas fa-file-invoice"></i> <span> <?php echo $this->lang->line('billing'); ?></span>
                            </a>
                        </li>
            <?php
                    }
                }
            ?>
            <?php
                if ($this->module_lib->hasActive('appointment')) {
                    if ($this->rbac->hasPrivilege('online_appointment_slot','can_view')||
                        $this->rbac->hasPrivilege('online_appointment_doctor_shift','can_view')||
                        $this->rbac->hasPrivilege('online_appointment_shift','can_view')||
                        $this->rbac->hasPrivilege('doctor_wise_appointment','can_view')||
                        $this->rbac->hasPrivilege('patient_queue','can_view')||
                        $this->rbac->hasPrivilege('appointment','can_view')||
                        $this->rbac->hasPrivilege('appointment_permission_slot','can_view')||
                        $this->rbac->hasPrivilege('reschedule','can_view')) {
                        ?>
                        <li class="treeview <?php echo set_Topmenu('appointment'); ?>">
                            <a  href="<?php echo base_url(); ?>admin/appointment/index">
                                <i class="fa fa-calendar-check-o"></i> <span><?php echo $this->lang->line('appointment'); ?></span>
                            </a>
                        </li>
            <?php
                    }
                }
            ?>
            <?php
                if ($this->module_lib->hasActive('opd')) {
                    if ($this->rbac->hasPrivilege('opd_patient', 'can_view')) {
                        ?>
                        <li class="treeview <?php echo set_Topmenu('OPD_Out_Patient'); ?>">
                            <a href="<?php echo base_url(); ?>admin/patient/search">
                                <i class="fas fa-stethoscope"></i> <span> <?php echo $this->lang->line('opd_out_patient'); ?></span>
                            </a>
                        </li>
            <?php
                    }
                }
            ?>
            <?php
                if ($this->module_lib->hasActive('ipd')) {
                    if ($this->rbac->hasPrivilege('ipd_patient', 'can_view')) {
                        ?>
                        <li class="treeview <?php echo set_Topmenu('IPD_in_patient'); ?>">
                            <a href="<?php echo base_url() ?>admin/patient/ipdsearch">
                                <i class="fas fa-procedures" aria-hidden="true"></i> <span> <?php echo $this->lang->line('ipd_in_patient'); ?></span>
                            </a>
                        </li>
            <?php
                    }
                }
            ?>
            <?php
                if ($this->module_lib->hasActive('pharmacy')) {
                    if ($this->rbac->hasPrivilege('pharmacy_bill', 'can_view')) {
                        ?>
                        <li class="treeview <?php echo set_Topmenu('pharmacy'); ?>">
                            <a href="<?php echo base_url(); ?>admin/pharmacy/bill">
                                <i class="fas fa-mortar-pestle"></i> <span> <?php echo $this->lang->line('pharmacy'); ?></span>
                            </a>
                        </li>
            <?php
                    }
                }
            ?>
            <?php
                if ($this->module_lib->hasActive('pathology')) {
                    if ($this->rbac->hasPrivilege('pathology_test', 'can_view')) {
                        ?>
                        <li class="treeview <?php echo set_Topmenu('pathology'); ?>">
                            <a href="<?php echo base_url(); ?>admin/pathology/gettestreportbatch">
                                <i class="fas fa-flask"></i> <span><?php echo $this->lang->line('pathology'); ?></span>
                            </a>
                        </li>
            <?php
                    }
                }
            ?>
            <?php
                if ($this->module_lib->hasActive('radiology')) {
                    if ($this->rbac->hasPrivilege('radiology_test', 'can_view')) {
                        ?>
                        <li class="treeview <?php echo set_Topmenu('radiology'); ?>">
                            <a href="<?php echo base_url() ?>admin/radio/gettestreportbatch">
                                <i class="fas fa-microscope"></i> <span><?php echo $this->lang->line('radiology'); ?></span>
                            </a>
                        </li>
            <?php
                    }
                }
            ?>
            <?php if ($this->rbac->hasPrivilege('pathology_test', 'can_view') || $this->rbac->hasPrivilege('pathology_test', 'can_add') || $this->rbac->hasPrivilege('pathology_test', 'can_edit') || $this->rbac->hasPrivilege('pathology_test', 'can_delete')): ?>
                <?php $lab_incharge_active = $this->uri->segment(2) === 'Lab_controller'; ?>
                <li class="treeview <?= $lab_incharge_active ? 'active' : '' ?>">
                    <a href="#"><i class="fas fa-file-medical"></i> <span>Lab Incharge</span><i class="fa fa-angle-left pull-right"></i></a>
                    <ul class="treeview-menu" <?= $lab_incharge_active ? 'style="display:block"' : '' ?>>
                        <?php if ($this->rbac->hasPrivilege('pathology_test', 'can_view')): ?>
                            <li class="<?= $this->uri->segment(3) === 'dashboard' ? 'active' : '' ?>"><a href="<?= site_url('admin/Lab_controller/dashboard') ?>"><i class="fa fa-angle-right"></i> Dashboard</a></li>
                            <li class="<?= $this->uri->segment(3) === 'manage_reports' ? 'active' : '' ?>"><a href="<?= site_url('admin/Lab_controller/manage_reports') ?>"><i class="fa fa-angle-right"></i> Manage Reports</a></li>
                        <?php endif; ?>
                        <?php if ($this->rbac->hasPrivilege('pathology_test', 'can_add')): ?>
                            <li class="<?= $this->uri->segment(3) === 'upload_report' ? 'active' : '' ?>"><a href="<?= site_url('admin/Lab_controller/upload_report') ?>"><i class="fa fa-angle-right"></i> Upload Report</a></li>
                        <?php endif; ?>
                    </ul>
                </li>
            <?php endif; ?>
            <?php
                if ($this->module_lib->hasActive('blood_bank')) {
                    if (($this->rbac->hasPrivilege('blood_issue', 'can_view')) ||
                        ($this->rbac->hasPrivilege('blood_donor', 'can_view')) ||
                        ($this->rbac->hasPrivilege('blood_stock', 'can_view')) ||
                        ($this->rbac->hasPrivilege('bloodbank_print_header_footer', 'can_view')) ||
                        ($this->rbac->hasPrivilege('blood_bank_product', 'can_view')) ||
                        ($this->rbac->hasPrivilege('blood_bank_components', 'can_view')) ||
                        ($this->rbac->hasPrivilege('issue_component', 'can_view')) ||
                        ($this->rbac->hasPrivilege('blood_bank_product', 'can_view'))
                        ) { ?>
                        <li class="treeview <?php echo set_Topmenu('blood_bank'); ?>">
                            <a href="<?php echo base_url() ?>admin/bloodbankstatus/">
                                <i class="fas fa-tint"></i> <span><?php echo $this->lang->line('blood_bank'); ?></span>
                            </a>
                        </li>
            <?php
                    }
                }
            ?>

            <?php
                if ($this->module_lib->hasActive('ambulance')) {
                    if ($this->rbac->hasPrivilege('ambulance_call', 'can_view')) {
                    ?>
                        <li class="treeview <?php echo set_Topmenu('Transport'); ?>">
                            <a href="<?php echo base_url(); ?>admin/vehicle/getcallambulance">
                                <i class="fas fa-ambulance" aria-hidden="true"></i>
                                <span> <?php echo $this->lang->line('ambulance'); ?></span>
                            </a>
                        </li>
            <?php
                    }
                }
            ?>

            <?php
                if ($this->module_lib->hasActive('front_office')) {
                    if(($this->rbac->hasPrivilege('visitor_book','can_view')) ||
                        ($this->rbac->hasPrivilege('phone_call_log','can_view')) ||
                        ($this->rbac->hasPrivilege('postal_dispatch','can_view')) ||
                        ($this->rbac->hasPrivilege('postal_receive','can_view')) ||
                        ($this->rbac->hasPrivilege('complain','can_view')) ||
                        ($this->rbac->hasPrivilege('setup_front_office','can_view')))
                        { ?>
                        <li class="treeview <?php echo set_Topmenu('front_office'); ?>">
                            <a  href="<?php echo base_url(); ?>admin/visitors">
                                <i class="fas fa-dungeon"></i> <span><?php echo $this->lang->line('front_office'); ?></span>
                            </a>
                        </li>
            <?php
                    }
                }
            ?>

            <?php
                if (($this->module_lib->hasActive('birth_death_report')) || ($this->module_lib->hasActive('birth_death_report'))) {
                    if (($this->rbac->hasPrivilege('birth_record', 'can_view')) || ($this->rbac->hasPrivilege('death_record', 'can_view'))) {
                        ?>
                        <li class="treeview <?php echo set_Topmenu('birthordeath'); ?>">
                            <a href="<?php echo base_url(); ?>admin/birthordeath"><i class="fa fa-birthday-cake" aria-hidden="true"></i><span> <?php echo $this->lang->line('birth_death_record'); ?></span><i class="fa fa-angle-left pull-right"></i></a>
                            <ul class="treeview-menu">
                            <?php
                                if ($this->module_lib->hasActive('birth_death_report')) {
                                    if ($this->rbac->hasPrivilege('birth_record', 'can_view')) {
                                ?>
                                    <li class="<?php echo set_Submenu('birthordeath/index'); ?>"><a href="<?php echo base_url(); ?>admin/birthordeath"><i class="fas fa-angle-right"></i> <?php echo $this->lang->line('birth_record'); ?> </a></li>
                            <?php
                                    }
                                }

                                if ($this->rbac->hasPrivilege('death_record', 'can_view')) {
                            ?>
                                <li class="<?php echo set_Submenu('birthordeath/death'); ?>"><a href="<?php echo base_url(); ?>admin/birthordeath/death"><i class="fas fa-angle-right"></i> <?php echo $this->lang->line('death_record'); ?></a></li>
                                <?php }?>
                            </ul>
                        </li>
            <?php
                    }
                }
            ?>

            <?php  if($this->module_lib->hasModule('multi_branch')){ ?>
            <?php  if($this->module_lib->hasActive('multi_branch')){ ?>
                    <?php if(($this->rbac->hasPrivilege('multi_branch_appointment_report','can_view')) ||
                        ($this->rbac->hasPrivilege('multi_branch_opd_report','can_view')) ||
                        ($this->rbac->hasPrivilege('multi_branch_ipd_report','can_view')) ||
                        ($this->rbac->hasPrivilege('multi_branch_pharmacy_report','can_view')) ||
                        ($this->rbac->hasPrivilege('multi_branch_medicine_expiry_report','can_view')) ||
                        ($this->rbac->hasPrivilege('multi_branch_pathology_report','can_view')) ||
                        ($this->rbac->hasPrivilege('multi_branch_radiology_report','can_view')) ||
                        ($this->rbac->hasPrivilege('multi_branch_blood_issue_report','can_view')) ||
                        ($this->rbac->hasPrivilege('multi_branch_component_issue_report','can_view')) ||
                        ($this->rbac->hasPrivilege('multi_branch_ambulance_report','can_view')) ||
                        ($this->rbac->hasPrivilege('multi_branch_birth_report','can_view')) ||
                        ($this->rbac->hasPrivilege('multi_branch_payroll_report','can_view')) ||
                        ($this->rbac->hasPrivilege('multi_branch_income_report','can_view')) ||
                        ($this->rbac->hasPrivilege('multi_branch_expense_report','can_view')) ||
                        ($this->rbac->hasPrivilege('multi_branch_live_consultation_report','can_view')) ||
                        ($this->rbac->hasPrivilege('multi_branch_ot_report','can_view')) ||
                        ($this->rbac->hasPrivilege('multi_branch_transaction_report','can_view')) ||
                        ($this->rbac->hasPrivilege('multi_branch_overview','can_view')) ||
                        ($this->rbac->hasPrivilege('multi_branch_setting','can_view')) ||
                        ($this->rbac->hasPrivilege('multi_branch_overview_appointment','can_view')) ||
                        ($this->rbac->hasPrivilege('multi_branch_overview_opd','can_view')) ||
                        ($this->rbac->hasPrivilege('multi_branch_overview_ipd','can_view')) ||
                        ($this->rbac->hasPrivilege('multi_branch_overview_operation_theatre','can_view')) ||
                        ($this->rbac->hasPrivilege('multi_branch_overview_pharmacy','can_view')) ||
                        ($this->rbac->hasPrivilege('multi_branch_overview_pathology','can_view')) ||
                        ($this->rbac->hasPrivilege('multi_branch_overview_radiology','can_view')) ||
                        ($this->rbac->hasPrivilege('multi_branch_overview_blood_donor','can_view')) ||
                        ($this->rbac->hasPrivilege('multi_branch_overview_blood_issue','can_view')) ||
                        ($this->rbac->hasPrivilege('multi_branch_overview_component_issue','can_view')) ||
                        ($this->rbac->hasPrivilege('multi_branch_overview_ambulance','can_view')) ||
                        ($this->rbac->hasPrivilege('multi_branch_overview_birth_record','can_view')) ||
                        ($this->rbac->hasPrivilege('multi_branch_overview_death_record','can_view')) ||
                        ($this->rbac->hasPrivilege('multi_branch_overview_staff_attendance','can_view'))||
                        ($this->rbac->hasPrivilege('multi_branch_overview_staff_payroll','can_view'))||
                        ($this->rbac->hasPrivilege('multi_branch_overview_transactions','can_view'))||
                        ($this->rbac->hasPrivilege('multi_branch_blood_donor_report','can_view')) ){ ?>

            <li class="treeview <?php echo set_Topmenu('multibranch'); ?>">
                <a href="#"><i class="fa fa-sitemap ftlayer"></i> <span> <?php echo $this->lang->line('multi_branch'); ?></span> <i class="fa fa-angle-left pull-right"></i></a>
                <ul class="treeview-menu">

                    <?php if(($this->rbac->hasPrivilege('multi_branch_overview','can_view')) ||
                         ($this->rbac->hasPrivilege('multi_branch_overview_appointment','can_view')) ||
                         ($this->rbac->hasPrivilege('multi_branch_overview_opd','can_view')) ||
                         ($this->rbac->hasPrivilege('multi_branch_overview_ipd','can_view')) ||
                         ($this->rbac->hasPrivilege('multi_branch_overview_operation_theatre','can_view')) ||
                         ($this->rbac->hasPrivilege('multi_branch_overview_pharmacy','can_view')) ||
                         ($this->rbac->hasPrivilege('multi_branch_overview_pathology','can_view')) ||
                         ($this->rbac->hasPrivilege('multi_branch_overview_radiology','can_view')) ||
                         ($this->rbac->hasPrivilege('multi_branch_overview_blood_donor','can_view')) ||
                         ($this->rbac->hasPrivilege('multi_branch_overview_blood_issue','can_view')) ||
                         ($this->rbac->hasPrivilege('multi_branch_overview_component_issue','can_view')) ||
                         ($this->rbac->hasPrivilege('multi_branch_overview_ambulance','can_view')) ||
                         ($this->rbac->hasPrivilege('multi_branch_overview_birth_record','can_view')) ||
                         ($this->rbac->hasPrivilege('multi_branch_overview_death_record','can_view')) ||
                         ($this->rbac->hasPrivilege('multi_branch_overview_staff_attendance','can_view'))||
                         ($this->rbac->hasPrivilege('multi_branch_overview_staff_payroll','can_view'))||
                         ($this->rbac->hasPrivilege('multi_branch_overview_transactions','can_view'))
                    ){ ?>
                    <li class="<?php echo set_Submenu('admin/multibranch/branch/overview'); ?>"><a href="<?php echo site_url('admin/multibranch/branch/overview'); ?>"><i class="fa fa-angle-double-right"></i> <?php echo $this->lang->line('overview'); ?></a></li>
                    <?php } ?>

                    <?php if(($this->rbac->hasPrivilege('multi_branch_appointment_report','can_view')) ||
                        ($this->rbac->hasPrivilege('multi_branch_opd_report','can_view')) ||
                        ($this->rbac->hasPrivilege('multi_branch_ipd_report','can_view')) ||
                        ($this->rbac->hasPrivilege('multi_branch_pharmacy_report','can_view')) ||
                        ($this->rbac->hasPrivilege('multi_branch_medicine_expiry_report','can_view')) ||
                        ($this->rbac->hasPrivilege('multi_branch_pathology_report','can_view')) ||
                        ($this->rbac->hasPrivilege('multi_branch_radiology_report','can_view')) ||
                        ($this->rbac->hasPrivilege('multi_branch_blood_issue_report','can_view')) ||
                        ($this->rbac->hasPrivilege('multi_branch_component_issue_report','can_view')) ||
                        ($this->rbac->hasPrivilege('multi_branch_ambulance_report','can_view')) ||
                        ($this->rbac->hasPrivilege('multi_branch_birth_report','can_view')) ||
                        ($this->rbac->hasPrivilege('multi_branch_payroll_report','can_view')) ||
                        ($this->rbac->hasPrivilege('multi_branch_income_report','can_view')) ||
                        ($this->rbac->hasPrivilege('multi_branch_expense_report','can_view')) ||
                        ($this->rbac->hasPrivilege('multi_branch_live_consultation_report','can_view')) ||
                        ($this->rbac->hasPrivilege('multi_branch_ot_report','can_view')) ||
                        ($this->rbac->hasPrivilege('multi_branch_transaction_report','can_view'))||
                        ($this->rbac->hasPrivilege('multi_branch_blood_donor_report','can_view'))  ){ ?>
                    <li class="<?php echo set_Submenu('admin/multibranch/branch/report'); ?>"><a href="<?php echo site_url('admin/multibranch/branch/report'); ?>"><i class="fa fa-angle-double-right"></i> <?php echo $this->lang->line('report'); ?></a></li>
                    <?php } ?>

                    <?php if($this->rbac->hasPrivilege('multi_branch_setting','can_view')){ ?>
                    <li class="<?php echo set_Submenu('admin/multibranch/branch'); ?>"><a href="<?php echo site_url('admin/multibranch/branch'); ?>"><i class="fa fa-angle-double-right"></i> <?php echo $this->lang->line('setting'); ?></a></li>
                    <?php } ?>


                </ul>
            </li>
            <?php } } } ?>

             <?php
// =====================================================
// HUMAN RESOURCE MENU
// =====================================================
if ($this->module_lib->hasActive('human_resource')) {

    if (
        $can_view_self_hr ||
        $this->rbac->hasPrivilege('hr_dashboard', 'can_view') ||
        $this->rbac->hasPrivilege('staff', 'can_view') ||
        $this->rbac->hasPrivilege('hr_employee_master', 'can_view') ||
        $this->rbac->hasPrivilege('staff_attendance', 'can_view') ||
        $this->rbac->hasPrivilege('staff_attendance_report', 'can_view') ||
        $this->rbac->hasPrivilege('staff_payroll', 'can_view') ||
        $this->rbac->hasPrivilege('hr_payroll_automation', 'can_view') ||
        $this->rbac->hasPrivilege('hr_chamber_doctors', 'can_view') ||
        $this->rbac->hasPrivilege('attendance_report', 'can_view') ||
        $this->rbac->hasPrivilege('hr_leave_entry', 'can_view') ||
        $this->rbac->hasPrivilege('hr_leave_balance', 'can_view') ||
        $this->rbac->hasPrivilege('approve_leave_request', 'can_view') ||
        $this->rbac->hasPrivilege('leave_application', 'can_view') ||
        $this->rbac->hasPrivilege('duty_performance', 'can_view') ||
        $this->rbac->hasPrivilege('manage_performance', 'can_view') ||
        $this->rbac->hasPrivilege('manage_roster', 'can_view') ||
        $this->rbac->hasPrivilege('view_duties_roster', 'can_view') ||
        $this->rbac->hasPrivilege('hr_activities_log', 'can_view') ||
        $this->rbac->hasPrivilege('hr_kpi_evaluation', 'can_view') ||
        $this->rbac->hasPrivilege('hr_documents_discipline', 'can_view') ||
        $this->rbac->hasPrivilege('payroll_report', 'can_view')
    ) {

        $is_human_resource = false;

        if (
            set_Submenu('admin/hr/my_profile') == 'active' ||
            set_Submenu('admin/hr/dashboard') == 'active' ||
            set_Submenu('admin/staff') == 'active' ||
            set_Submenu('admin/hr/employee_master') == 'active' ||
            set_Submenu('admin/staffattendance') == 'active' ||
            set_Submenu('admin/hr/payroll_automation') == 'active' ||
            set_Submenu('admin/hr/chamber_doctors') == 'active' ||
            set_Submenu('admin/hr/attendance_report') == 'active' ||
            set_Submenu('admin/hr/entry_leave') == 'active' ||
            set_Submenu('admin/hr/leave_balance') == 'active' ||
            set_Submenu('admin/leaverequest/leaverequest') == 'active' ||
            set_Submenu('admin/hr/kpi') == 'active' ||
            set_Submenu('admin/hr/documents') == 'active' ||
            set_Submenu('admin/newhrcontroller/duty_roster') == 'active' ||
            set_Submenu('admin/newhrcontroller/view_performance') == 'active' ||
            set_Submenu('admin/newhrcontroller/view_duties') == 'active' ||
            set_Submenu('admin/roster_controller/view_staff_roster') == 'active' ||
            set_Submenu('admin/newhrcontroller/view_activities') == 'active'
        ) {
            $is_human_resource = true;
        }
?>
    <li class="treeview <?php echo ($is_human_resource) ? 'active' : ''; ?>">
        <a href="#">
            <i class="fas fa-sitemap"></i> <span><?php echo $this->lang->line('human_resource'); ?></span>
            <i class="fa fa-angle-left pull-right"></i>
        </a>
        <ul class="treeview-menu" <?php echo ($is_human_resource) ? 'style="display: block;"' : ''; ?>>

            <?php if ($can_view_self_hr) { ?>
                <li class="<?php echo set_Submenu('admin/hr/my_profile'); ?>">
                    <a href="<?php echo base_url(); ?>admin/hr/my_profile">
                        <i class="fa fa-angle-right"></i> My HR Profile
                    </a>
                </li>
            <?php } ?>

            <?php if ($this->rbac->hasPrivilege('hr_dashboard', 'can_view') || $this->rbac->hasPrivilege('staff', 'can_view')) { ?>
                <li class="<?php echo set_Submenu('admin/hr/dashboard'); ?>">
                    <a href="<?php echo base_url(); ?>admin/hr/dashboard">
                        <i class="fa fa-angle-right"></i> HR Dashboard
                    </a>
                </li>
            <?php } ?>

            <?php if ($this->rbac->hasPrivilege('staff', 'can_view')) { ?>
                <li class="<?php echo set_Submenu('admin/staff'); ?>">
                    <a href="<?php echo base_url(); ?>admin/staff">
                        <i class="fa fa-angle-right"></i> User Directory
                    </a>
                </li>
            <?php } ?>

            <?php if ($this->rbac->hasPrivilege('hr_employee_master', 'can_view')) { ?>
                <li class="<?php echo set_Submenu('admin/hr/employee_master'); ?>">
                    <a href="<?php echo base_url(); ?>admin/hr/employee_master">
                        <i class="fa fa-angle-right"></i> Employee Master
                    </a>
                </li>
            <?php } ?>

            <?php if ($this->rbac->hasPrivilege('staff_attendance', 'can_view')) { ?>
                <li class="<?php echo set_Submenu('admin/attandance_list'); ?>">
                    <a href="<?php echo base_url(); ?>admin/attandance_list">
                        <i class="fa fa-angle-right"></i> <?php echo $this->lang->line('staff_attendance'); ?>
                    </a>
                </li>
            <?php } ?>

            <?php if ($this->rbac->hasPrivilege('staff_payroll', 'can_view') || $this->rbac->hasPrivilege('hr_payroll_automation', 'can_view')) { ?>
                <li class="<?php echo set_Submenu('admin/hr/payroll_automation'); ?>">
                    <a href="<?php echo base_url(); ?>admin/hr/payroll_automation">
                        <i class="fa fa-angle-right"></i> Payroll
                    </a>
                </li>
            <?php } ?>

            <?php if ($this->rbac->hasPrivilege('hr_chamber_doctors', 'can_view') || $this->rbac->hasPrivilege('hr_employee_master', 'can_view')) { ?>
                <li class="<?php echo set_Submenu('admin/hr/chamber_doctors'); ?>">
                    <a href="<?php echo base_url(); ?>admin/hr/chamber_doctors">
                        <i class="fa fa-angle-right"></i> Chamber Doctors
                    </a>
                </li>
            <?php } ?>
<!--
            <?php if ($this->rbac->hasPrivilege('attendance_report', 'can_view')) { ?>
                <li class="<?php echo set_Submenu('admin/hr/attendance_report'); ?>">
                    <a href="<?php echo base_url(); ?>admin/hr/attendance_report">
                        <i class="fa fa-angle-right"></i> Attendance Report
                    </a>
                </li>
            <?php } ?>


            <?php if ($this->rbac->hasPrivilege('staff_attendance_record', 'can_view')) { ?>
                <li class="<?php echo set_Submenu('admin/attendance_controll/attendance_report'); ?>">
                    <a href="<?php echo base_url(); ?>admin/attendance_controll/attendance_report">
                        <i class="fa fa-angle-right"></i> Attendance Record
                    </a>
                </li>
            <?php } ?>

-->
            <?php if ($this->rbac->hasPrivilege('generate_salary', 'can_view')) { ?>
                <li class="<?php echo set_Submenu('admin/staff_salary_controller/generate_salary_view'); ?>">
                    <a href="<?php echo base_url(); ?>admin/staff_salary_controller/generate_salary_view">
                        <i class="fa fa-angle-right"></i> Generate Salary
                    </a>
                </li>
            <?php } ?>
<!--
           <?php if ($this->rbac->hasPrivilege('roster_leave_type', 'can_view')) { ?>
                <li class="<?php echo set_Submenu('admin/Leave_type_controller/leave_type_action'); ?>">
                    <a href="<?php echo base_url(); ?>admin/Leave_type_controller/leave_type_action">
                        <i class="fa fa-angle-right"></i> Duty Hour & Leave Type
                    </a>
                </li>
            <?php } ?>


-->


            
            <?php if ($this->rbac->hasPrivilege('hr_leave_entry', 'can_view')) { ?>
                <li class="<?php echo set_Submenu('admin/hr/entry_leave'); ?>">
                    <a href="<?php echo base_url(); ?>admin/hr/entry_leave">
                        <i class="fa fa-angle-right"></i> Leave Entry
                    </a>
                </li>
            <?php } ?>

            <?php if ($this->rbac->hasPrivilege('leave_application', 'can_view')) { ?>
                <li class="<?php echo set_Submenu('admin/hr/attendance_report'); ?>">
                    <a href="<?php echo base_url(); ?>admin/hr/attendance_report">
                        <i class="fa fa-angle-right"></i> Leave Application
                    </a>
                </li>
            <?php } ?>

            <?php if ($this->rbac->hasPrivilege('duty_performance', 'can_view')) { ?>
                <li class="<?php echo set_Submenu('admin/newhrcontroller/duty_roster'); ?>">
                    <a href="<?php echo base_url(); ?>admin/newhrcontroller/duty_roster">
                        <i class="fa fa-angle-right"></i> Duty & Performance
                    </a>
                </li>
            <?php } ?>

            <?php if ($this->rbac->hasPrivilege('manage_performance', 'can_view')) { ?>
                <li class="<?php echo set_Submenu('admin/newhrcontroller/view_performance'); ?>">
                    <a href="<?php echo base_url(); ?>admin/newhrcontroller/view_performance">
                        <i class="fa fa-angle-right"></i> Manage Performance
                    </a>
                </li>
            <?php } ?>

            <?php if ($this->rbac->hasPrivilege('manage_roster', 'can_view')) { ?>
                <li class="<?php echo set_Submenu('admin/newhrcontroller/view_duties'); ?>">
                    <a href="<?php echo base_url(); ?>admin/newhrcontroller/view_duties">
                        <i class="fa fa-angle-right"></i> Manage Roster
                    </a>
                </li>
            <?php } ?>

            <?php if ($this->rbac->hasPrivilege('view_duties_roster', 'can_view')) { ?>
                <li class="<?php echo set_Submenu('admin/roster_controller/view_staff_roster'); ?>">
                    <a href="<?php echo base_url(); ?>admin/roster_controller/view_staff_roster">
                        <i class="fa fa-angle-right"></i> Staff Roster
                    </a>
                </li>
            <?php } ?>

            <?php if ($this->rbac->hasPrivilege('hr_activities_log', 'can_view')) { ?>
                <li class="<?php echo set_Submenu('admin/newhrcontroller/view_activities'); ?>">
                    <a href="<?php echo base_url(); ?>admin/newhrcontroller/view_activities">
                        <i class="fa fa-angle-right"></i> Activities Log
                    </a>
                </li>
            <?php } ?>

            <?php if ($this->rbac->hasPrivilege('hr_leave_balance', 'can_view')) { ?>
                <li class="<?php echo set_Submenu('admin/hr/leave_balance'); ?>">
                    <a href="<?php echo base_url(); ?>admin/hr/leave_balance">
                        <i class="fa fa-angle-right"></i> Leave Balance
                    </a>
                </li>
            <?php } ?>

            <?php if ($this->rbac->hasPrivilege('approve_leave_request', 'can_view')) { ?>
                <li class="<?php echo set_Submenu('admin/leaverequest/leaverequest'); ?>">
                    <a href="<?php echo base_url(); ?>admin/leave_taken/index">
                        <i class="fa fa-angle-right"></i> Leave Requests
                    </a>
                </li>
            <?php } ?>

            <?php if ($this->rbac->hasPrivilege('hr_kpi_evaluation', 'can_view')) { ?>
                <li class="<?php echo set_Submenu('admin/hr/kpi'); ?>">
                    <a href="<?php echo base_url(); ?>admin/hr/kpi">
                        <i class="fa fa-angle-right"></i> KPI Evaluation
                    </a>
                </li>
            <?php } ?>

            <?php if ($this->rbac->hasPrivilege('hr_documents_discipline', 'can_view')) { ?>
                <li class="<?php echo set_Submenu('admin/hr/documents'); ?>">
                    <a href="<?php echo base_url(); ?>admin/hr/documents">
                        <i class="fa fa-angle-right"></i> HR Documents & Discipline
                    </a>
                </li>
            <?php } ?>

        </ul>
    </li>
<?php 
    } 
} 
?>

            <?php
                if($this->module_lib->hasModule('qr_code_attendence')){
                if($this->module_lib->hasActive('qr_code_attendence')){
                    if(($this->rbac->hasPrivilege('qr_code_attendance','can_view')) ||
                        ($this->rbac->hasPrivilege('qr_code_setting','can_view'))){ ?>
                        <li class="treeview <?php echo set_Topmenu('qrattendance'); ?>">
                            <a href="<?php echo base_url(); ?>admin/qrattendance/setting/index"><i class="fa fa-qrcode" aria-hidden="true"></i><span><?php echo $this->lang->line('qr_code_attendance'); ?></span><i class="fa fa-angle-left pull-right"></i></a>
                            <ul class="treeview-menu <?php echo set_Topmenu('qr_code_attendance'); ?>">

                                <?php if ($this->rbac->hasPrivilege('qr_code_attendance', 'can_view')) { ?>

                                    <li class="<?php echo set_Submenu('admin/qrattendance/attendance/index'); ?>"><a href="<?php echo base_url(); ?>admin/qrattendance/attendance/index"><i class="fas fa-angle-right"></i> <?php echo $this->lang->line('attendance'); ?> </a></li>

                                <?php } if ($this->rbac->hasPrivilege('qr_code_setting', 'can_view')) { ?>

                                    <li class="<?php echo set_Submenu('admin/qrattendance/setting/index'); ?>"><a href="<?php echo base_url(); ?>admin/qrattendance/setting/index"><i class="fas fa-angle-right"></i> <?php echo $this->lang->line('settings'); ?></a></li>

                                <?php } ?>

                            </ul>
                        </li>
            <?php } } } ?>

            <?php
                if($this->module_lib->hasActive('duty_roster')){
                    if($this->rbac->hasPrivilege('duty_roster','can_view') || $this->rbac->hasPrivilege('roster_shift','can_view') || $this->rbac->hasPrivilege('roster_list','can_view') || $this->rbac->hasPrivilege('roster_assign','can_view') ){
                    ?>
                        <li class="treeview <?php echo set_Topmenu('dutyroster'); ?>">
                            <a  href="<?php echo base_url(); ?>admin/dutyroster/roster_report">
                                <i class="fas fa-clock"></i> <span><?php echo $this->lang->line("duty_roster"); ?></span>
                            </a>
                        </li>
            <?php
                    }
                }
            ?>

            <?php
                if($this->module_lib->hasActive('annual_calendar')){
                    if(($this->rbac->hasPrivilege('annual_calendar','can_view'))){ ?>
                    <li class="treeview <?php echo set_Topmenu('annual_calendar'); ?>">
                            <a  href="<?php echo base_url(); ?>admin/holiday/index">
                                <i class="fas fa-calculator"></i> <span> <?php echo $this->lang->line('annual_calendar'); ?> </span>
                            </a>
                    </li>
                    <?php
                    }
                }
            ?>

            <?php
                if($this->module_lib->hasActive('referral')){
                    if ($this->rbac->hasPrivilege('referral_payment', 'can_view')) {  ?>
                        <li class="treeview <?php echo set_Topmenu('referral_payment'); ?>">
                            <a href="<?php echo base_url(); ?>admin/referral/payment">
                                <i class="fas fa-users"></i> <span><?php echo $this->lang->line('referral'); ?></span>
                            </a>
                        </li>
            <?php
                    }
                }
            ?>
            <?php
                if ($this->module_lib->hasActive('tpa_management')) {
                    if ($this->rbac->hasPrivilege('organisation', 'can_view')) {
                        ?>
                        <li class="treeview <?php echo set_Topmenu('tpa_management'); ?>">
                            <a href="<?php echo base_url() ?>admin/tpamanagement">
                                <i class="fas fa-umbrella"></i> <span><?php echo $this->lang->line('tpa_management'); ?></span>
                            </a>
                        </li>
            <?php
                    }
                }
            ?>
           <!-- <?php
                if (($this->module_lib->hasActive('income')) || ($this->module_lib->hasActive('expense'))) {
                    if (($this->rbac->hasPrivilege('income', 'can_view')) || ($this->rbac->hasPrivilege('expense', 'can_view'))) {
                        ?>
                            <li class="treeview <?php echo set_Topmenu('finance'); ?>">
                                <a href="<?php echo base_url(); ?>admin/patient/search">
                                <i class="fas fa-money-bill-wave"></i> <span><?php echo $this->lang->line('finance'); ?></span> <i class="fa fa-angle-left pull-right"></i>
                                </a>
                                <ul class="treeview-menu">
                                    <?php
                                        if ($this->module_lib->hasActive('income')) {
                                            if ($this->rbac->hasPrivilege('income', 'can_view')) {
                                    ?>
                                                <li class="<?php echo set_Submenu('income/index'); ?>"><a href="<?php echo base_url(); ?>admin/income"><i class="fas fa-angle-right"></i> <?php echo $this->lang->line('income'); ?> </a></li>
                                    <?php
                                            }
                                        }
                                        if ($this->module_lib->hasActive('expense')) {
                                            if ($this->rbac->hasPrivilege('expense', 'can_view')) {
                                    ?>
                                                <li class="<?php echo set_Submenu('expense/index'); ?>"><a href="<?php echo base_url(); ?>admin/expense"><i class="fas fa-angle-right"></i> <?php echo $this->lang->line('expenses'); ?></a></li>
                                    <?php
                                            }
                                        }
                                    ?>
                                </ul>
                            </li>
                <?php
                        }
                    }
                ?>-->
                <?php
                    if ($this->module_lib->hasActive('communicate')) {
                        if (($this->rbac->hasPrivilege('notice_board', 'can_view') ||
                            $this->rbac->hasPrivilege('email_sms', 'can_view') ||
                            $this->rbac->hasPrivilege('email_sms_log', 'can_view'))) {
                            ?>
                            <li class="treeview <?php echo set_Topmenu('Messaging'); ?>">
                                <a href= "<?php echo base_url(); ?>admin/notification">
                                    <i class = "fas fa-bullhorn"></i> <span><?php echo $this->lang->line('messaging'); ?></span>
                                </a>
                            </li>
                <?php
                        }
                    }
                ?>
                <?php
                    if ($this->module_lib->hasActive('inventory')) {
                        if (($this->rbac->hasPrivilege('issue_item', 'can_view') ||
                            $this->rbac->hasPrivilege('item_stock', 'can_view') ||
                            $this->rbac->hasPrivilege('item', 'can_view') ||
                            $this->rbac->hasPrivilege('item_category', 'can_view') ||
                            $this->rbac->hasPrivilege('item_category', 'can_view') ||
                            $this->rbac->hasPrivilege('store', 'can_view') ||
                            $this->rbac->hasPrivilege('supplier', 'can_view'))) {
                            ?>
                            <li class="treeview <?php echo set_Topmenu('Inventory'); ?>">
                                <a href="<?php echo base_url(); ?>admin/itemstock">
                                    <i class="fas fa-luggage-cart"></i> <span><?php echo $this->lang->line('inventory'); ?></span>
                                </a>
                            </li>
                <?php
                        }
                    }
                ?>
                <?php
                    if ($this->module_lib->hasActive('download_center')) {
                        if (($this->rbac->hasPrivilege('upload_share_content', 'can_view')) || ($this->rbac->hasPrivilege('content_share_list', 'can_view')) ||  ($this->rbac->hasPrivilege('content_type', 'can_view'))  ) {
                            ?>
                            <li class="treeview ">

                            </li>

                            <li class="treeview <?php echo set_Topmenu('Download Center'); ?>">
                                <a href="#">
                                <i class="fas fa-download"></i> <span><?php echo $this->lang->line('download_center'); ?></span> <i class="fa fa-angle-left pull-right"></i>
                                </a>
                                <ul class="treeview-menu">

                                    <?php if ($this->rbac->hasPrivilege('upload_share_content', 'can_view')) { ?>

                                        <li class="<?php echo set_Submenu('admin/content/upload'); ?>"><a href="<?php echo base_url(); ?>admin/content/upload"><i class="fas fa-angle-right"></i><span><?php echo $this->lang->line('upload_share_content'); ?></span></a></li>

                                    <?php } if ($this->rbac->hasPrivilege('content_share_list', 'can_view')) { ?>

                                        <li class="<?php echo set_Submenu('admin/content/list'); ?>"><a href="<?php echo base_url('admin/content/list'); ?>"><i class="fas fa-angle-right"></i><?php echo $this->lang->line('content_share_list'); ?></a></li>

                                    <?php } if ($this->rbac->hasPrivilege('content_type', 'can_view')) { ?>

                                        <li class="<?php echo set_Submenu('admin/contenttype'); ?>"><a href="<?php echo base_url('admin/contenttype/'); ?>"><i class="fas fa-angle-right"></i><?php echo $this->lang->line('content_type'); ?></a></li>

                                    <?php } ?>

                                </ul>
                            </li>

                <?php
                        }
                    }
                ?>
                <?php
                    if ($this->module_lib->hasActive('certificate')) {
                        if (($this->rbac->hasPrivilege('patient_id_card',"can_view"))||
                            ($this->rbac->hasPrivilege('generate_patient_id_card', "can_view"))||
                            ($this->rbac->hasPrivilege('staff_id_card',"can_view"))||
                            ($this->rbac->hasPrivilege('generate_staff_id_card',"can_view"))||
                            ($this->rbac->hasPrivilege('certificate',"can_view"))||
                            ($this->rbac->hasPrivilege('generate_certificate',"can_view"))) {
                            ?>
                            <li class="treeview <?php echo set_Topmenu('Certificate'); ?>">
                                <a href="#">
                                <i class="fa fa-newspaper-o ftlayer"></i> <span><?php echo $this->lang->line('certificate'); ?></span> <i class="fa fa-angle-left pull-right"></i>
                                </a>
                                <ul class="treeview-menu">
                                   <?php if ($this->rbac->hasPrivilege('certificate', 'can_view')) { ?>
                                    <li class="<?php echo set_Submenu('admin/generatecertificate'); ?>"><a href="<?php echo base_url(); ?>admin/generatecertificate"><i class="fas fa-angle-right"></i><?php echo $this->lang->line('certificate'); ?> </a></li>
                                <?php } if ($this->rbac->hasPrivilege('generate_patient_id_card', 'can_view')) { ?>
                                     <li class="<?php echo set_Submenu('admin/generatepatientidcard'); ?>"><a href="<?php echo base_url('admin/generatepatientidcard/'); ?>"><i class="fas fa-angle-right"></i><?php echo $this->lang->line('patient_id_card'); ?></a></li>
                                     <?php }  if ($this->rbac->hasPrivilege('generate_staff_id_card', 'can_view')) { ?>
                                    <li class="<?php echo set_Submenu('admin/generatestaffidcard'); ?>"><a href="<?php echo base_url('admin/generatestaffidcard/'); ?>"><i class="fas fa-angle-right"></i><?php echo $this->lang->line('staff_id_card');?></a></li>
                                <?php } ?>
                                </ul>
                            </li>

                <?php
                        }
                    }
                ?>
                <?php
                    if ($this->module_lib->hasActive('front_cms')) {
                        if (($this->rbac->hasPrivilege('event', 'can_view') ||
                            $this->rbac->hasPrivilege('gallery', 'can_view') ||
                            $this->rbac->hasPrivilege('notice', 'can_view') ||
                            $this->rbac->hasPrivilege('media_manager', 'can_view') ||
                            $this->rbac->hasPrivilege('pages', 'can_view') ||
                            $this->rbac->hasPrivilege('menus', 'can_view') ||
                            $this->rbac->hasPrivilege('banner_images', 'can_view'))) {
                            ?>
                            <li class="treeview <?php echo set_Topmenu('Front CMS'); ?>">
                                <a href="<?php echo base_url(); ?>admin/front/page">
                                    <i class="fas fa-solar-panel"></i> <span><?php echo $this->lang->line('front_cms'); ?></span>
                                </a>
                            </li>
                <?php
                        }
                    }
                ?>

                <?php
                if($this->module_lib->hasModule('google_authenticator')){
                if($this->module_lib->hasActive('google_authenticator')){
                    if(($this->rbac->hasPrivilege('google_authenticate_setting','can_view')) ||
                        ($this->rbac->hasPrivilege('google_authenticate_setup_two_fa','can_view'))){?>
                        <li class="treeview <?php echo set_Topmenu('two_factor_authentication'); ?>">
                            <a href="<?php echo base_url(); ?>admin/gauthenticate/admin/setup"><i class="fa fa-lock ftlayer" aria-hidden="true"></i><span><?php echo $this->lang->line('two_factor_authentication'); ?></span><i class="fa fa-angle-left pull-right"></i></a>
                            <ul class="treeview-menu <?php echo set_Topmenu('two_factor_authentication'); ?>">

                                <?php if ($this->rbac->hasPrivilege('google_authenticate_setup_two_fa', 'can_view')) { ?>

                                    <li class="<?php echo set_Submenu('admin/gauthenticate/admin/setup'); ?>"><a href="<?php echo base_url(); ?>admin/gauthenticate/admin/setup"><i class="fas fa-angle-right"></i> <?php echo $this->lang->line('setup_two_fa'); ?></a></li>

                                <?php } if ($this->rbac->hasPrivilege('google_authenticate_setting', 'can_view')) { ?>

                                    <li class="<?php echo set_Submenu('admin/gauthenticate/admin'); ?>"><a href="<?php echo base_url(); ?>admin/gauthenticate/admin"><i class="fas fa-angle-right"></i> <?php echo $this->lang->line('settings'); ?> </a></li>

                                <?php } ?>

                            </ul>
                        </li>
                <?php } } } ?>

                <?php
                    if ($this->module_lib->hasActive('live_consultation')) {
                        if (($this->rbac->hasPrivilege('live_consultation', 'can_view')) || ($this->rbac->hasPrivilege('live_meeting', 'can_view'))) {?>
                            <li class="treeview <?php echo set_Topmenu('conference'); ?>">
                               <a href="#">
                                    <i class="fa fa-video-camera ftlayer"></i> <span><?php echo $this->lang->line('live_consultation'); ?></span> <i class="fa fa-angle-left pull-right"></i>
                                </a>
                                 <ul class="treeview-menu">
                                    <?php if ($this->rbac->hasPrivilege('live_consultation', 'can_view')) {?>
                                        <li class="<?php echo set_Submenu('conference/live_consult'); ?>"><a href="<?php echo base_url('admin/zoom_conference/consult'); ?>"><i class="fas fa-angle-right"></i> <?php echo $this->lang->line('live_consultation'); ?></a></li>
                                    <?php }if ($this->rbac->hasPrivilege('live_meeting', 'can_view')) {?>
                                        <li class="<?php echo set_Submenu('conference/live_meeting'); ?>"><a href="<?php echo base_url('admin/zoom_conference/meeting'); ?>"><i class="fas fa-angle-right"></i> <?php echo $this->lang->line('live_meeting'); ?> </a></li>
                                    <?php }?>
                                </ul>
                            </li>
                <?php
                        }
                    }
                ?>
                <?php
                if ($this->module_lib->hasActive('reports')) {
                    if (($this->rbac->hasPrivilege('opd_report', 'can_view')) ||
                        ($this->rbac->hasPrivilege('staff_attendance_report' , 'can_view')) ||
                        ($this->rbac->hasPrivilege('payroll_report', 'can_view')) ||
                        ($this->rbac->hasPrivilege('ipd_report', 'can_view')) ||
                        ($this->rbac->hasPrivilege('pharmacy_bill_report', 'can_view')) ||
                        ($this->rbac->hasPrivilege('pathology_patient_report', 'can_view')) ||
                        ($this->rbac->hasPrivilege('radiology_patient_report', 'can_view')) ||
                        ($this->rbac->hasPrivilege('ot_report', 'can_view')) ||
                        ($this->rbac->hasPrivilege('blood_donor_report', 'can_view')) ||
                        ($this->rbac->hasPrivilege('payroll_month_report', 'can_view')) ||
                        ($this->rbac->hasPrivilege('staff_attendance_report', 'can_view')) ||
                        ($this->rbac->hasPrivilege('user_log', 'can_view')) ||
                        ($this->rbac->hasPrivilege('patient_login_credential', 'can_view')) ||
                        ($this->rbac->hasPrivilege('email_sms_log', 'can_view')) ||
                        ($this->rbac->hasPrivilege('tpa_report', 'can_view')) ||
                        ($this->rbac->hasPrivilege('ambulance_report', 'can_view')) ||
                        ($this->rbac->hasPrivilege('discharge_patient_report', 'can_view')) ||
                        ($this->rbac->hasPrivilege('appointment_report', 'can_view')) ||
                        ($this->rbac->hasPrivilege('blood_issue_report', 'can_view')) ||
                        ($this->rbac->hasPrivilege('income_report', 'can_view')) ||
                        ($this->rbac->hasPrivilege('expense_report', 'can_view')) ||
                        ($this->rbac->hasPrivilege('income_group_report', 'can_view')) ||
                        ($this->rbac->hasPrivilege('expense_group_report', 'can_view')) ||
                        ($this->rbac->hasPrivilege('inventory_stock_report', 'can_view')) ||
                        ($this->rbac->hasPrivilege('add_item_report', 'can_view')) ||
                        ($this->rbac->hasPrivilege('issue_inventory_report', 'can_view')) ||
                        ($this->rbac->hasPrivilege('expiry_medicine_report', 'can_view')) ||
                        ($this->rbac->hasPrivilege('birth_report', 'can_view')) ||
                        ($this->rbac->hasPrivilege('death_report', 'can_view')) ||
                        ($this->rbac->hasPrivilege('opd_balance_report', 'can_view')) ||
                        ($this->rbac->hasPrivilege('ipd_balance_report', 'can_view')) ||
                        ($this->rbac->hasPrivilege('live_consultation_report', 'can_view')) ||
                        ($this->rbac->hasPrivilege('live_meeting_report', 'can_view')) ||
                        ($this->rbac->hasPrivilege('all_transaction_report', 'can_view')) ||
                        ($this->rbac->hasPrivilege('patient_visit_report', 'can_view')) ||
                        ($this->rbac->hasPrivilege('patient_bill_report', 'can_view')) ||
                        ($this->rbac->hasPrivilege('component_issue_report', 'can_view')) ||
                        ($this->rbac->hasPrivilege('daily_transaction_report', 'can_view')) ||
                        ($this->rbac->hasPrivilege('balance_amount_report', 'can_view')) ||
                        ($this->rbac->hasPrivilege('processing_transaction_report', 'can_view')) ||
                        ($this->rbac->hasPrivilege('referral_report', 'can_view')) ||
                        ($this->rbac->hasPrivilege('staff_day_wise_attendance_report', 'can_view')) ||
                        ($this->rbac->hasPrivilege('audit_trail_report', 'can_view')) ||
                        ($this->rbac->hasPrivilege('stock_report', 'can_view'))  ) {
                        ?>
                        <li class="treeview <?php echo set_Topmenu('Reports'); ?>">
                            <a href="#">
                                <i class="fas fa-line-chart"></i> <span><?php echo $this->lang->line('reports'); ?></span> <i class="fa fa-angle-left pull-right"></i>
                            </a>
                            <ul class="treeview-menu">

                            <?php if (($this->rbac->hasPrivilege('daily_transaction_report', 'can_view')) || ($this->rbac->hasPrivilege('all_transaction_report', 'can_view')) || ($this->rbac->hasPrivilege('income_report', 'can_view')) || ($this->rbac->hasPrivilege('income_group_report', 'can_view')) || ($this->rbac->hasPrivilege('expense_report', 'can_view')) || ($this->rbac->hasPrivilege('expense_group_report', 'can_view')) || ($this->rbac->hasPrivilege('patient_bill_report', 'can_view')) || ($this->rbac->hasPrivilege('referral_report', 'can_view')) || ($this->rbac->hasPrivilege('balance_amount_report', 'can_view')) || ($this->rbac->hasPrivilege('processing_transaction_report', 'can_view'))) {?>

                                <li class="<?php echo set_Submenu('reports/finance'); ?>"><a href="<?php echo base_url(); ?>admin/report/finance"><i class="fas fa-angle-right"></i> <?php echo $this->lang->line("finance"); ?></a></li>

                            <?php } if ($this->module_lib->hasActive('appointment')) {
                            if ($this->rbac->hasPrivilege('appointment_report', 'can_view')) {?>

                                <li class="<?php echo set_Submenu('reports/appointment'); ?>"><a href="<?php echo base_url(); ?>admin/report/appointment"><i class="fas fa-angle-right"></i> <?php echo $this->lang->line("appointment"); ?></a></li>

                            <?php } } if ($this->module_lib->hasActive('opd')) {
                            if (($this->rbac->hasPrivilege('opd_report', 'can_view')) || ($this->rbac->hasPrivilege('opd_balance_report', 'can_view')) || ($this->rbac->hasPrivilege('discharge_patient_report', 'can_view'))) { ?>

                                <li class="<?php echo set_Submenu('reports/opd'); ?>"><a href="<?php echo base_url(); ?>admin/report/opd"><i class="fas fa-angle-right"></i> <?php echo $this->lang->line("opd"); ?></a></li>

                            <?php } }  if ($this->module_lib->hasActive('ipd')) {
                            if (($this->rbac->hasPrivilege('ipd_report', 'can_view')) || ($this->rbac->hasPrivilege('ipd_balance_report', 'can_view')) || ($this->rbac->hasPrivilege('discharge_patient_report', 'can_view'))) { ?>

                                <li class="<?php echo set_Submenu('reports/ipd'); ?>"><a href="<?php echo base_url(); ?>admin/report/ipd"><i class="fas fa-angle-right"></i> <?php echo $this->lang->line("ipd"); ?></a></li>

                            <?php } } if ($this->module_lib->hasActive('pharmacy')) {
                            if (($this->rbac->hasPrivilege('pharmacy_bill_report', 'can_view')) || ($this->rbac->hasPrivilege('expiry_medicine_report', 'can_view')) || ($this->rbac->hasPrivilege('stock_report', 'can_view')) ) {?>

                                <li class="<?php echo set_Submenu('reports/pharmacy'); ?>"><a href="<?php echo base_url(); ?>admin/report/pharmacy"><i class="fas fa-angle-right"></i> <?php echo $this->lang->line("pharmacy"); ?></a></li>

                            <?php } } if ($this->module_lib->hasActive('pathology')) {
                             if ($this->rbac->hasPrivilege('pathology_patient_report', 'can_view')) { ?>

                                <li class="<?php echo set_Submenu('reports/pathology'); ?>"><a href="<?php echo base_url(); ?>admin/report/pathology"><i class="fas fa-angle-right"></i> <?php echo $this->lang->line("pathology"); ?></a></li>

                            <?php } } if ($this->module_lib->hasActive('radiology')) {
                            if ($this->rbac->hasPrivilege('radiology_patient_report', 'can_view')) {?>

                                <li class="<?php echo set_Submenu('reports/radiology'); ?>"><a href="<?php echo base_url(); ?>admin/report/radiology"><i class="fas fa-angle-right"></i> <?php echo $this->lang->line("radiology"); ?></a></li>

                            <?php } } if ($this->module_lib->hasActive('blood_bank')) {
                                if (($this->rbac->hasPrivilege('blood_issue_report', 'can_view')) || ($this->rbac->hasPrivilege('component_issue_report', 'can_view')) || ($this->rbac->hasPrivilege('blood_donor_report', 'can_view'))){ ?>

                                <li class="<?php echo set_Submenu('reports/bloodbank'); ?>"><a href="<?php echo base_url(); ?>admin/report/blood_bank"><i class="fas fa-angle-right"></i> <?php echo $this->lang->line("blood_bank"); ?></a></li>

                            <?php } } if ($this->module_lib->hasActive('ambulance')) {
                            if ($this->rbac->hasPrivilege('ambulance_report', 'can_view')) { ?>

                                <li class="<?php echo set_Submenu('reports/ambulance'); ?>"><a href="<?php echo base_url(); ?>admin/report/ambulance"><i class="fas fa-angle-right"></i> <?php echo $this->lang->line("ambulance"); ?></a></li>

                            <?php } } if (($this->rbac->hasPrivilege('birth_report', 'can_view')) || ($this->rbac->hasPrivilege('death_report', 'can_view'))) {?>

                                <li class="<?php echo set_Submenu('reports/birth_death'); ?>"><a href="<?php echo base_url(); ?>admin/report/birth_death"><i class="fas fa-angle-right"></i> <?php echo $this->lang->line("birth_death"); ?></a></li>

                            <?php } if (($this->rbac->hasPrivilege('payroll_report', 'can_view')) || ($this->rbac->hasPrivilege('payroll_month_report', 'can_view')) || ($this->rbac->hasPrivilege('staff_attendance_report', 'can_view')) || ($this->rbac->hasPrivilege('staff_day_wise_attendance_report', 'can_view'))){ ?>

                                <li class="<?php echo set_Submenu('reports/human_resource'); ?>"><a href="<?php echo base_url(); ?>admin/report/human_resource"><i class="fas fa-angle-right"></i> <?php echo $this->lang->line("human_resource"); ?></a></li>

                            <?php } if ($this->rbac->hasPrivilege('tpa_report', 'can_view')) { ?>

                                <li class="<?php echo set_Submenu('reports/tpa'); ?>"><a href="<?php echo base_url(); ?>admin/report/tpa"><i class="fas fa-angle-right"></i> <?php echo $this->lang->line("tpa"); ?></a></li>

                            <?php } if (($this->rbac->hasPrivilege('inventory_stock_report', 'can_view')) || ($this->rbac->hasPrivilege('add_item_report', 'can_view')) || ($this->rbac->hasPrivilege('issue_inventory_report', 'can_view'))) { ?>

                                <li class="<?php echo set_Submenu('reports/inventory'); ?>"><a href="<?php echo base_url(); ?>admin/report/inventory"><i class="fas fa-angle-right"></i> <?php echo $this->lang->line("inventory"); ?></a></li>

                            <?php } if (($this->rbac->hasPrivilege('live_consultation_report', 'can_view')) || ($this->rbac->hasPrivilege('live_meeting_report', 'can_view')))  { ?>

                                <li class="<?php echo set_Submenu('reports/live_consultation'); ?>"><a href="<?php echo base_url(); ?>admin/report/live_consultation"><i class="fas fa-angle-right"></i> <?php echo $this->lang->line("live_consultation"); ?></a></li>

                            <?php } if (($this->rbac->hasPrivilege('user_log', 'can_view')) || ($this->rbac->hasPrivilege('email_sms_log', 'can_view')) || ($this->rbac->hasPrivilege('audit_trail_report', 'can_view'))) {?>

                                <li class="<?php echo set_Submenu('reports/log'); ?>"><a href="<?php echo base_url(); ?>admin/report/log"><i class="fas fa-angle-right"></i> <?php echo $this->lang->line("log"); ?></a></li>

                            <?php } if ($this->rbac->hasPrivilege('ot_report', 'can_view')) {?>

                                <li class="<?php echo set_Submenu('reports/ot'); ?>"><a href="<?php echo base_url(); ?>admin/report/ot"><i class="fas fa-angle-right"></i> <?php echo $this->lang->line("ot"); ?></a></li>

                            <?php } if (($this->rbac->hasPrivilege('patient_visit_report', 'can_view')) || ($this->rbac->hasPrivilege('patient_login_credential', 'can_view'))) {?>

                                <li class="<?php echo set_Submenu('reports/patient'); ?>"><a href="<?php echo base_url(); ?>admin/report/patient"><i class="fas fa-angle-right"></i> <?php echo $this->lang->line("patient"); ?></a></li>

                            <?php } ?>
                            </ul>
                        </li>
                <?php
                        }
                    }
                ?>

                <?php
                if(
                    ($this->rbac->hasPrivilege('general_setting', 'can_view')) ||
                    ($this->rbac->hasPrivilege('charges', 'can_view')) ||
                    ($this->rbac->hasPrivilege('bed_status', 'can_view')) ||
                    ($this->rbac->hasPrivilege('opd_prescription_print_header_footer', 'can_view')) ||
                    ($this->rbac->hasPrivilege('ipd_prescription_print_header_footer', 'can_view')) ||
                    ($this->rbac->hasPrivilege('pharmacy_bill_print_header_footer', 'can_view')) ||
                    ($this->rbac->hasPrivilege('setup_front_office', 'can_view')) ||
                    ($this->rbac->hasPrivilege('medicine_category', 'can_view')) ||
                    ($this->rbac->hasPrivilege('pathology_category', 'can_view')) ||
                    ($this->rbac->hasPrivilege('radiology_category', 'can_view')) ||
                    ($this->rbac->hasPrivilege('income_head', 'can_view')) ||
                    ($this->rbac->hasPrivilege('leave_types', 'can_view')) ||
                    ($this->rbac->hasPrivilege('item_category', 'can_view')) ||
                    ($this->rbac->hasPrivilege('hospital_charges', 'can_view')) ||
                    ($this->rbac->hasPrivilege('medicine_supplier', 'can_view')) ||
                    ($this->rbac->hasPrivilege('medicine_dosage', 'can_view')) ||
                    ($this->rbac->hasPrivilege('users', 'can_view')) ||
                    ($this->rbac->hasPrivilege('finding', 'can_view')) ||
                    ($this->rbac->hasPrivilege('finding_category', 'can_view')) ||
                    ($this->rbac->hasPrivilege('notification_setting', 'can_view')) ||
                    ($this->rbac->hasPrivilege('system_notification_setting', 'can_view')) ||
                    ($this->rbac->hasPrivilege('sms_setting', 'can_view')) ||
                    ($this->rbac->hasPrivilege('email_setting', 'can_view')) ||
                    ($this->rbac->hasPrivilege('payment_methods', 'can_view')) ||
                    ($this->rbac->hasPrivilege('front_cms_setting', 'can_view')) ||
                    ($this->rbac->hasPrivilege('prefix_setting', 'can_view')) ||
                    ($this->rbac->hasPrivilege('backup', 'can_view')) ||
                    ($this->rbac->hasPrivilege('languages', 'can_view')) ||
                    ($this->rbac->hasPrivilege('captcha_setting', 'can_view'))   ) {
                ?>
                            <li class="treeview <?php echo set_Topmenu('setup'); ?>">
                                <a href="<?php echo base_url(); ?>">
                                    <i class="fas fa-cogs"></i> <span><?php echo $this->lang->line('setup'); ?></span> <i class="fa fa-angle-left pull-right"></i>
                                </a>
                                <ul class="treeview-menu">

                                <?php
                            if ($this->rbac->hasPrivilege('general_setting', 'can_view') || $this->rbac->hasPrivilege('notification_setting', 'can_view') || $this->rbac->hasPrivilege('system_notification_setting', 'can_view') || $this->rbac->hasPrivilege('sms_setting', 'can_view') || $this->rbac->hasPrivilege('email_setting', 'can_view') || $this->rbac->hasPrivilege('payment_methods', 'can_view') || $this->rbac->hasPrivilege('front_cms_setting', 'can_view') || $this->rbac->hasPrivilege('prefix_setting', 'can_view') || $this->rbac->hasPrivilege('backup', 'can_view') || $this->rbac->hasPrivilege('languages', 'can_view') || $this->rbac->hasPrivilege('users', 'can_view') ||$this->rbac->hasPrivilege('captcha_setting', 'can_view')  ) {
                        ?>
                            <li class="<?php echo set_Submenu('schsettings/index'); ?>"><a href="<?php echo base_url(); ?>schsettings"><i class="fas fa-angle-right"></i> <?php echo $this->lang->line('settings'); ?></a></li>

 <li class="<?php echo set_Submenu('ship_settings'); ?>">
    <a href="<?php echo site_url('admin/ship_settings'); ?>" target="_blank">
        <i class="fas fa-angle-right"></i> SHIP Settings
    </a>
</li>



                                            <?php
                }


                    if ($this->rbac->hasPrivilege('hospital_charges', 'can_view') || $this->rbac->hasPrivilege('charge_category', 'can_view') || $this->rbac->hasPrivilege('charge_type', 'can_view') || $this->rbac->hasPrivilege('tax_category', 'can_view') || $this->rbac->hasPrivilege('unit_type', 'can_view') ) {
                        ?>
                            <li class="<?php echo set_Submenu('charges/index'); ?>"><a href="<?php echo base_url(); ?>admin/charges"><i class="fas fa-angle-right"></i> <?php echo $this->lang->line('hospital_charges'); ?></a></li>
                                            <?php
                    }
                    if ($this->module_lib->hasActive('ipd')) {
                        if ($this->rbac->hasPrivilege('bed_status', 'can_view') || $this->rbac->hasPrivilege('bed', 'can_view') || $this->rbac->hasPrivilege('bed_type', 'can_view') || $this->rbac->hasPrivilege('bed_group', 'can_view') || $this->rbac->hasPrivilege('floor', 'can_view')  ) {
                            ?>
                            <li class="<?php echo set_Submenu('bed'); ?>"><a href="<?php echo base_url(); ?>admin/setup/bed/status"><i class="fas fa-angle-right"></i> <?php echo $this->lang->line('bed'); ?></a></li>
                                                <?php
                        }
                    }

                    $printing_setup_url = '';
                    if ($this->rbac->hasPrivilege('print_appointment_header_footer', 'can_view')) {
                        $printing_setup_url = 'admin/printing/index';
                    } elseif ($this->rbac->hasPrivilege('opd_prescription_print_header_footer', 'can_view')) {
                        $printing_setup_url = 'admin/printing/opdpresprinting';
                    } elseif ($this->rbac->hasPrivilege('opd_bill_print_header_footer', 'can_view')) {
                        $printing_setup_url = 'admin/printing/opdprinting';
                    } elseif ($this->rbac->hasPrivilege('ipd_prescription_print_header_footer', 'can_view')) {
                        $printing_setup_url = 'admin/printing/ipdpresprinting';
                    } elseif ($this->rbac->hasPrivilege('ipd_bill_print_header_footer', 'can_view')) {
                        $printing_setup_url = 'admin/printing/ipdprinting';
                    } elseif ($this->rbac->hasPrivilege('pharmacy_bill_print_header_footer', 'can_view')) {
                        $printing_setup_url = 'admin/printing/pharmacyprinting';
                    } elseif ($this->rbac->hasPrivilege('print_payslip_header_footer', 'can_view')) {
                        $printing_setup_url = 'admin/printing/payslipprinting';
                    } elseif ($this->rbac->hasPrivilege('payment_receipt_header_footer', 'can_view')) {
                        $printing_setup_url = 'admin/printing/paymentreceipt';
                    } elseif ($this->rbac->hasPrivilege('birth_print_header_footer', 'can_view')) {
                        $printing_setup_url = 'admin/printing/birthprinting';
                    } elseif ($this->rbac->hasPrivilege('death_print_header_footer', 'can_view')) {
                        $printing_setup_url = 'admin/printing/deathprinting';
                    } elseif ($this->rbac->hasPrivilege('pathology_print_header_footer', 'can_view')) {
                        $printing_setup_url = 'admin/printing/pathologyprinting';
                    } elseif ($this->rbac->hasPrivilege('radiology_print_header_footer', 'can_view')) {
                        $printing_setup_url = 'admin/printing/radiologyprinting';
                    } elseif ($this->rbac->hasPrivilege('ot_print_header_footer', 'can_view')) {
                        $printing_setup_url = 'admin/printing/otprinting';
                    } elseif ($this->rbac->hasPrivilege('bloodbank_print_header_footer', 'can_view')) {
                        $printing_setup_url = 'admin/printing/bloodbankprinting';
                    } elseif ($this->rbac->hasPrivilege('ambulance_print_header_footer', 'can_view')) {
                        $printing_setup_url = 'admin/printing/ambulanceprinting';
                    } elseif ($this->rbac->hasPrivilege('discharge_summary_print_header_footer', 'can_view')) {
                        $printing_setup_url = 'admin/printing/summaryprinting';
                    } elseif ($this->rbac->hasPrivilege('opd_antenatal_finding_print_header_footer', 'can_view')) {
                        $printing_setup_url = 'admin/printing/opdantenatalfindingprinting';
                    } elseif ($this->rbac->hasPrivilege('ipd_obstetric_history_print_header_footer', 'can_view')) {
                        $printing_setup_url = 'admin/printing/obstetrichistoryprinting';
                    } elseif ($this->rbac->hasPrivilege('ipd_antenatal_finding_print_header_footer', 'can_view')) {
                        $printing_setup_url = 'admin/printing/ipdantenatalfindingprinting';
                    }
                    if ($printing_setup_url != '') {
                        ?>
                            <li class="<?php echo set_Submenu('admin/printing'); ?>"><a href="<?php echo base_url($printing_setup_url); ?>"><i class="fas fa-angle-right"></i> <?php echo $this->lang->line('print_header_footer'); ?></a></li>
                                            <?php
                }
                    if ($this->module_lib->hasActive('front_office')) {
                        if ($this->rbac->hasPrivilege('setup_front_office', 'can_view')) {
                            ?>
                            <li class="<?php echo set_Submenu('admin/visitorspurpose'); ?>"><a href="<?php echo base_url(); ?>admin/visitorspurpose"><i class="fas fa-angle-right"></i> <?php echo $this->lang->line('front_office'); ?></a></li>
                                                <?php
                }
                    }
                     if (($this->rbac->hasPrivilege('operation', 'can_view')) || ($this->rbac->hasPrivilege('operation_category', 'can_view'))) {
                            ?>
                            <li class="<?php echo set_Submenu('operation_theatre/index'); ?>"><a href="<?php echo base_url(); ?>admin/operationtheatre/index"><i class="fas fa-angle-right"></i> <?php echo $this->lang->line('operations'); ?></a></li>
                                                <?php

                        }
                    if ($this->module_lib->hasActive('pharmacy')) {
                        if (($this->rbac->hasPrivilege('medicine_category', 'can_view') || ($this->rbac->hasPrivilege('medicine_supplier', 'can_view')) || ($this->rbac->hasPrivilege('medicine_dosage', 'can_view')) || ($this->rbac->hasPrivilege('dosage_interval', 'can_view')) || ($this->rbac->hasPrivilege('dosage_duration', 'can_view'))  || ($this->rbac->hasPrivilege('medicine_unit', 'can_view'))  )) {
                            ?>
                            <li class="<?php echo set_Submenu('medicine/index'); ?>"><a href="<?php echo base_url(); ?>admin/medicinecategory/medicine"><i class="fas fa-angle-right"></i> <?php echo $this->lang->line('pharmacy'); ?></a></li>
                                                <?php
                }
                    }

                    if ($this->module_lib->hasActive('pathology')) {
                        if ($this->rbac->hasPrivilege('pathology_category', 'can_view') || $this->rbac->hasPrivilege('pathology_unit', 'can_view') || $this->rbac->hasPrivilege('pathology_parameter', 'can_view')) {
                            ?>
                            <li class="<?php echo set_Submenu('addCategory/index'); ?>"><a href="<?php echo base_url(); ?>admin/pathologycategory/addcategory"><i class="fas fa-angle-right"></i> <?php echo $this->lang->line('pathology'); ?></a></li>
                                                <?php
                }
                    }
                    if ($this->module_lib->hasActive('radiology')) {
                        if ($this->rbac->hasPrivilege('radiology_category', 'can_view') || $this->rbac->hasPrivilege('radiology_unit', 'can_view') || $this->rbac->hasPrivilege('radiology_parameter', 'can_view')) {
                            ?>
                            <li class="<?php echo set_Submenu('addlab/index'); ?>"><a href="<?php echo base_url(); ?>admin/lab/addlab"><i class="fas fa-angle-right"></i> <?php echo $this->lang->line('radiology'); ?></a></li>
                                                <?php
                }
                    }

                     if ($this->module_lib->hasActive('blood_bank')) {
                        if ($this->rbac->hasPrivilege('blood_bank_product', 'can_view')) {
                            ?>
                            <li class="<?php echo set_Submenu('admin/bloodbank'); ?>"><a href="<?php echo base_url(); ?>admin/bloodbank/products"><i class="fas fa-angle-right"></i> <?php echo $this->lang->line('blood_bank'); ?></a></li>
                            <?php
                        }}
                    if (($this->rbac->hasPrivilege('symptoms_type', 'can_view')) || ($this->rbac->hasPrivilege('symptoms_head', 'can_view'))) {
                        ?>
                            <li class="<?php echo set_Submenu('symptoms/index'); ?>"><a href="<?php echo base_url(); ?>admin/symptoms"><i class="fas fa-angle-right"></i> <?php echo $this->lang->line('symptoms'); ?></a></li>
                        <?php
                }

                if ($this->rbac->hasPrivilege('finding', 'can_view') || $this->rbac->hasPrivilege('finding_category', 'can_view') ) {
                        ?>
                            <li class="<?php echo set_Submenu('finding/index'); ?>"><a href="<?php echo base_url(); ?>admin/finding"><i class="fas fa-angle-right"></i> <?php echo $this->lang->line('findings'); ?></a></li>
                      <?php
                }

                if ($this->rbac->hasPrivilege('vital', 'can_view'))  {
                    ?>
                            <li class="<?php echo set_Submenu('vital/index'); ?>"><a href="<?php echo base_url(); ?>admin/vital"><i class="fas fa-angle-right"></i> <?php echo $this->lang->line('vitals') ?></a></li>
                <?php  }

                if ($this->rbac->hasPrivilege('setting', 'can_view')) {?>
                            <li class="<?php echo set_Submenu('conference/zoom_api_setting'); ?>"><a href="<?php echo base_url('admin/zoom_conference'); ?>"><i class="fas fa-angle-right"></i> <?php echo $this->lang->line('zoom_setting') ?></a></li>
                    <?php }

                    if (($this->module_lib->hasActive('income') || $this->module_lib->hasActive('expense'))
                        && ($this->rbac->hasPrivilege('income_head', 'can_view') || $this->rbac->hasPrivilege('expense_head', 'can_view'))) {

                        if ($this->rbac->hasPrivilege('income_head', 'can_view')) {
                            ?>

                                <li class="<?php echo set_Submenu('finance/index'); ?>"><a href="<?php echo base_url(); ?>admin/incomehead"><i class="fas fa-angle-right"></i> <?php echo $this->lang->line('finance'); ?></a></li>
                            <?php }else{ ?>
                                <li class="<?php echo set_Submenu('finance/index'); ?>"><a href="<?php echo base_url(); ?>admin/expensehead"><i class="fas fa-angle-right"></i> <?php echo $this->lang->line('finance'); ?></a></li>

                            <?php } ?>
                    <?php

                    }

                    if ($this->rbac->hasPrivilege('leave_types', 'can_view') || $this->rbac->hasPrivilege('department', 'can_view') || $this->rbac->hasPrivilege('designation', 'can_view') || $this->rbac->hasPrivilege('specialist', 'can_view') ) {
                        ?>
                                            <li class="<?php echo set_Submenu('hr/index'); ?>"><a href="<?php echo base_url(); ?>admin/leavetypes"><i class="fas fa-angle-right"></i> <?php echo $this->lang->line('human_resource'); ?></a></li>
                                            <?php
                    } ?>

                        <?php if($this->module_lib->hasActive('referral')){
                            if ($this->rbac->hasPrivilege('referral_commission', 'can_view') || $this->rbac->hasPrivilege('referral_category', 'can_view')) {  ?>
                            <li class="<?php echo set_Submenu('admin/referral/commission'); ?>"><a href="<?php echo base_url(); ?>admin/referral/commission"><i class="fas fa-angle-right"></i> <?php echo $this->lang->line('referral'); ?></a></li>
                        <?php } }

                        if ($this->module_lib->hasActive('appointment')) {if(($this->rbac->hasPrivilege('online_appointment_slot','can_view')) || ($this->rbac->hasPrivilege('online_appointment_doctor_shift','can_view')) || ($this->rbac->hasPrivilege('online_appointment_shift','can_view'))){  ?>

                            <li class="<?php echo set_Submenu('admin/onlineappointment'); ?>"><a href="<?php echo base_url(); ?>admin/onlineappointment/"><i class="fas fa-angle-right"></i> <?php echo $this->lang->line('appointment'); ?></a></li>
                <?php  } }

                    if ($this->module_lib->hasActive('inventory')) {
                        if ($this->rbac->hasPrivilege('item_category', 'can_view') || $this->rbac->hasPrivilege('store', 'can_view') || $this->rbac->hasPrivilege('supplier', 'can_view') ) {
                            ?>
                                                        <li class="<?php echo set_Submenu('inventory/index'); ?>"><a href="<?php echo base_url(); ?>admin/itemcategory"><i class="fas fa-angle-right"></i> <?php echo $this->lang->line('inventory'); ?></a></li>
                                            <?php }
                        }
                            if ($this->rbac->hasPrivilege('custom_fields', 'can_view')){
                        ?>

                                            <li class="<?php echo set_Submenu('customfield/index'); ?>"><a href="<?php echo base_url(); ?>admin/customfield"><i class="fas fa-angle-right"></i> <?php echo $this->lang->line('custom_fields'); ?></a>
                                            </li>
                                        <?php } ?>



                                    </ul>

                            </li>
                    <?php

                }
                ?>



        </ul>
    </section>
</aside>
