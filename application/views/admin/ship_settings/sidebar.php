<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<!-- Left side column. contains the sidebar -->
<aside class="main-sidebar">
    <section class="sidebar">
        <ul class="sidebar-menu" data-widget="tree">
            <li class="header" style="color: white; background-color:#027dbf;">SHIP MANAGEMENT</li>
            
            <!-- School List -->
            <li class="<?php echo ($active_menu == 'school_list') ? 'active' : ''; ?>">
                <a href="<?php echo base_url('admin/ship_settings/school_list'); ?>">
                    <i class="fa fa-list"></i> <span>School List</span>
                </a>
            </li>
            
            <!-- Add School -->
            <li class="<?php echo ($active_menu == 'add_school') ? 'active' : ''; ?>">
                <a href="<?php echo base_url('admin/ship_settings/add_school_view'); ?>">
                    <i class="fa fa-plus-circle"></i> <span>Add School</span>
                </a>
            </li>
            
            <!-- Edit School -->
            <li class="<?php echo ($active_menu == 'edit_school') ? 'active' : ''; ?>">
                <a href="<?php echo base_url('admin/ship_settings/edit_school_view'); ?>">
                    <i class="fa fa-edit"></i> <span>Edit School</span>
                </a>
            </li>
            
            <!-- Update Status -->
            <li class="<?php echo ($active_menu == 'update_status') ? 'active' : ''; ?>">
                <a href="<?php echo base_url('admin/ship_settings/update_status_view'); ?>">
                    <i class="fa fa-refresh"></i> <span>Update Status</span>
                </a>
            </li>
            
            <!-- Remove School -->
            <li class="<?php echo ($active_menu == 'remove_school') ? 'active' : ''; ?>">
                <a href="<?php echo base_url('admin/ship_settings/remove_school_view'); ?>">
                    <i class="fa fa-trash"></i> <span>Remove School</span>
                </a>
            </li>
        </ul>
    </section>
</aside>

<style>
    .main-sidebar {
        background-color: #222d32;
    }
    .sidebar-menu > li > a {
        padding: 12px 5px 12px 15px;
        display: block;
    }
    .sidebar-menu > li.active > a {
        color: #fff;
        background: #1e282c;
        border-left-color: #3c8dbc;
    }
    .sidebar-menu > li > a:hover {
        color: #fff;
        background: #1e282c;
    }
</style>