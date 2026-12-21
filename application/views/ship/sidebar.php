<!-- Sidebar -->
<aside class="main-sidebar">
    <!-- Brand -->
    <div class="sidebar-header">
        <a href="<?php echo base_url('admin/admin/dashboard'); ?>" class="brand-link">
            <i class="fas fa-heartbeat"></i>
            <span class="brand-text">Medimine SHIP</span>
        </a>
    </div>

    <!-- Menu -->
    <ul class="sidebar-menu">

       
    
        <!-- Dashboard -->
        <li class="<?php echo ($active_menu == 'dashboard') ? 'active' : ''; ?>">
            <a href="<?php echo base_url('ship/dashboard'); ?>">
                <i class="fas fa-tv"></i>
                <span>Dashboard</span>
            </a>
        </li>

          <li class="<?= ($this->uri->segment(2) == 'view_profile') ? 'active' : '' ?>">
        <a href="<?= site_url('ship/view_profile') ?>">
            <i class="fas fa-user-circle mr-2"></i> My Profile
        </a>
    </li>
    
        <!-- Manage Project -->
        <li class="<?php echo ($active_menu == 'projects') ? 'active' : ''; ?>">
        <a href="<?php echo base_url('ship/registration'); ?>">
                <i class="fas fa-user-plus"></i> Registration
            </a>


 <a href="<?php echo base_url('ship/insert_data'); ?>">
        <i class="fas fa-plus-circle"></i>
        <span>Submit Data</span>
    </a>
  
 <a href="<?php echo base_url('ship/patient_list'); ?>">
    <i class="fas fa-user-graduate"></i> Student List
</a>


       <!-- <a href="<?php echo base_url('ship/student_list'); ?>">
                        <i class="fas fa-list"></i> Patient List
     </a>-->
     
     <a href="<?= base_url('ship/Ship_documents') ?>">
    <i class="fas fa-file-medical"></i>Upload Documents
</a>

    <a href="<?= base_url('ship/generate_idcard') ?>">
        <i class="fas fa-id-card"></i>
        <span>Generate ID Cards</span>
    </a>



           <!-- <a href="<?php echo base_url('ship/isnert_data_ship'); ?>">
               <i class="fas fa-plus-circle"></i>
                <span>Insert Data</span>
            </a>-->


            <a href="<?php echo base_url('ship/medical_history'); ?>">
               <i class="fas fa-plus-circle"></i>
                <span>Medical History</span>
            </a>

        <!--    <a href="<?php echo base_url('ship/create_ship_programm'); ?>">
               <i class="fas fa-plus-circle"></i>
                <span>Create Program</span>
            </a>

            <a href="<?php echo base_url('ship/ship_manage_project'); ?>">
                <i class="fas fa-calendar-check"></i>
                <span>Manage Program</span>
            </a>-->
        </li>

        <!-- Students 
       

        
                <li>
                    <a href="<?php echo base_url('ship/patient_list'); ?>">
                        <i class="fas fa-list"></i> Student List
                    </a>
                </li>-->
                <!--<li>
                    <a href="<?php echo base_url('ship/students/add'); ?>">
                        <i class="fas fa-plus-circle"></i> Insert Data
                    </a>
                </li>-->
                <li>
                   <!-- <a href="<?php echo base_url('ship/students/manage'); ?>">
                        <i class="fas fa-edit"></i> Manage Data
                    </a>

                    <a href="<?php echo base_url('ship/health_ecord_ship_chart'); ?>">
               <i class="fas fa-plus-circle"></i>
                <span>Health Record Chart</span>
            </a>-->

                </li>
         
        </li>

        <!-- School List -->
        <li class="<?php echo ($active_menu == 'schools') ? 'active' : ''; ?>">
            <a href="<?php echo base_url('ship/schools'); ?>">
                <i class="fas fa-school"></i>
                <span>School List</span>
            </a>
        </li>

        <!-- Reports 
        <li class="<?php echo ($active_menu == 'reports') ? 'active' : ''; ?>">
            <a href="<?php echo base_url('ship/reports'); ?>">
                <i class="fas fa-chart-bar"></i>
                <span>Reports</span>
            </a>
        </li>-->

        <li class="sidebar-divider"></li>

        <!-- Settings
        <li class="<?php echo ($active_menu == 'settings') ? 'active' : ''; ?>">
            <a href="<?php echo base_url('ship/settings'); ?>">
                <i class="fas fa-cog"></i>
                <span>Settings</span>
            </a>
        </li> -->

        <!-- Help 
        <li>
            <a href="<?php echo base_url('ship/help'); ?>">
                <i class="fas fa-question-circle"></i>
                <span>Help & Support</span>
            </a>
        </li>-->

        <!-- Logout -->
        <li>
            <a href="<?php echo base_url('auth/logout'); ?>">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>
        </li>
    </ul>

    <!-- Footer -->
    <div class="sidebar-footer">
        <small>
            SHIP Dashboard v1.0<br>
            © <?php echo date('Y'); ?> Medimine
        </small>
    </div>
</aside>


<style>
   .main-sidebar {
    width: 240px;
    height: 100vh;
    position: fixed;
    left: 0;
    top: 0;
    background: #ffffff;
    border-right: 1px solid #e6e6e6;
}

.sidebar-header {
    padding: 15px;
    background: #2d9cdb;
    color: #fff;
}

.brand-link {
    color: #fff;
    text-decoration: none;
    font-size: 18px;
    font-weight: 600;
}

.sidebar-menu {
    list-style: none;
    padding: 0;
    margin: 0;
}

.sidebar-menu li a {
    display: flex;
    align-items: center;
    padding: 12px 18px;
    color: #333;
    text-decoration: none;
    font-size: 14px;
}

.sidebar-menu li a i {
    width: 22px;
    margin-right: 10px;
}

.sidebar-menu li.active a,
.sidebar-menu li a:hover {
    background: #f2f6fb;
    color: #2d9cdb;
}

.menu-badge {
    margin-left: auto;
    background: #2d9cdb;
    color: #fff;
    font-size: 11px;
    padding: 2px 6px;
    border-radius: 10px;
}

.sidebar-divider {
    height: 1px;
    background: #eee;
    margin: 10px 0;
}

.sidebar-footer {
    position: absolute;
    bottom: 10px;
    width: 100%;
    text-align: center;
    font-size: 11px;
    color: #888;
}
.treeview-menu {
    display: none;
    list-style: none;
    padding-left: 25px;
}

.treeview.active > .treeview-menu {
    display: block;
}

.treeview-menu li a {
    padding: 10px 18px;
    font-size: 13px;
    color: #555;
}

.treeview-menu li a:hover {
    background: #eef4ff;
    color: #2d9cdb;
}

.pull-right {
    margin-left: auto;
}


</style>

<style>
    .treeview-menu {
    display: none;
    list-style: none;
    padding-left: 25px;
}

.treeview.active > .treeview-menu {
    display: block;
}

.treeview-menu li a {
    padding: 10px 18px;
    font-size: 13px;
    color: #555;
}

.treeview-menu li a:hover {
    background: #eef4ff;
    color: #2d9cdb;
}

.pull-right {
    margin-left: auto;
}

</style> 


