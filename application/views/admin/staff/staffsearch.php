<?php
$currency_symbol = $this->customlib->getHospitalCurrencyFormat();
$userdata = $this->customlib->getUserData();
$logged_in_User = $this->customlib->getLoggedInUserData();
$logged_in_User_Role = json_decode($this->customlib->getStaffRole());
$superadmin_rest = $this->session->userdata['hospitaladmin']['superadmin_restriction'];
$hr_profile_rows = $this->db->select('staff_id, employment_category, is_hr_employee')->get('hr_staff_profiles')->result_array();
$hr_profile_map = array();
foreach ($hr_profile_rows as $hr_row) {
    $hr_profile_map[$hr_row['staff_id']] = $hr_row;
}
?>
<div class="content-wrapper"> 
    <!-- Main content -->
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title titlefix">User Directory</h3><?php if($this->rbac->hasPrivilege('staff','can_add')): ?><a class="btn btn-default btn-sm" style="margin-left:12px" href="<?=site_url('admin/mediminer_requests')?>">Registration requests</a><?php endif; ?> 
                        <div class="box-tools pull-right">
                            <?php if ($this->rbac->hasPrivilege('staff', 'can_add')) { ?>
                                <div class="btn-group">
                                    <a href="<?php echo site_url('admin/staff/create'); ?>" style="border-radius:2px 0px 0px 2px" class="btn btn-primary btn-sm btnMDb2">Add User</a>
                                    <?php if ($this->rbac->hasPrivilege('disable_staff', 'can_view')) { ?>
                                        <button type="button" style="border-left: 1px solid #2e6da4;" class="btn btn-primary dropdown-toggle btn-sm" data-toggle="dropdown">
                                            <span class="caret"></span>
                                        </button>
                                        <ul class="dropdown-menu" role="menu">
                                            <li><a href="<?php echo base_url('admin/staff/disablestafflist'); ?>" >
                                                    <?php echo $this->lang->line('staff_disabled_staff'); ?>
                                                </a>
                                            </li>
                                        </ul>
                                    <?php } ?>
                                </div>
                            <?php } ?>                            

                        </div> 
                    </div>
                    <div class="box-body">
                        <?php  if ($this->session->flashdata('msg')) { ?> <div>  <?php echo $this->session->flashdata('msg') ?> </div> <?php $this->session->unset_userdata('msg'); }   ?>
                        <div class="row">
                            <div class="col-md-8">
                                <div class="row">
                                    <form role="form" action="<?php echo site_url('admin/staff') ?>" method="post" class="">
                                        <?php echo $this->customlib->getCSRF(); ?>
                                        <div class="col-sm-4">
                                            <div class="form-group"> 
                                                <label><?php echo $this->lang->line("staff_role"); ?></label>
                                                <select name="role" class="form-control">
                                                    <option value=""><?php echo $this->lang->line("select"); ?></option>
                                                    <?php foreach ($role as $key => $role_value) {
                                                        ?>
                                                        <option <?php
                                                        if ($role_id == $role_value["id"]) {
                                                            echo "selected";
                                                        }
                                                        ?> value="<?php echo $role_value['id'] ?>"><?php echo $role_value['type'] ?></option>
                                                        <?php }
                                                        ?>
                                                </select>
                                                <span class="text-danger"><?php echo form_error('role'); ?></span>
                                            </div>  
                                        </div>
                                        <div class="col-sm-4">
                                            <div class="form-group">
                                                <label>HR Category</label>
                                                <select name="hr_category" class="form-control">
                                                    <option value="">All HR Categories</option>
                                                    <?php foreach ($hr_categories as $category) { ?>
                                                        <option value="<?php echo html_escape($category); ?>" <?php echo (isset($hr_category) && $hr_category == $category) ? 'selected' : ''; ?>><?php echo html_escape($category); ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-sm-4">
                                            <div class="form-group">
                                                <label>Status</label>
                                                <select name="status_filter" class="form-control">
                                                    <option value="1" <?php echo (!isset($status_filter) || $status_filter === '1') ? 'selected' : ''; ?>>Active</option>
                                                    <option value="0" <?php echo (isset($status_filter) && $status_filter === '0') ? 'selected' : ''; ?>>Inactive</option>
                                                    <option value="" <?php echo (isset($status_filter) && $status_filter === '') ? 'selected' : ''; ?>>All Statuses</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-sm-12">
                                            <div class="form-group">
                                                <button type="submit" name="search" value="search_filter" class="btn btn-primary btn-sm pull-right checkbox-toggle"><i class="fa fa-search"></i> <?php echo $this->lang->line('search'); ?></button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="row">
                                    <form role="form" action="<?php echo site_url('admin/staff') ?>" method="post" class="">
                                        <?php echo $this->customlib->getCSRF(); ?>
                                        <div class="col-sm-12">
                                            <div class="form-group">
                                                <label><?php echo $this->lang->line('search_by_keyword'); ?></label>
                                                <input type="text" name="search_text" class="form-control" value="<?php echo set_value('search_text'); ?>" placeholder="<?php echo $this->lang->line('search_by_staff'); ?>">
                                            </div>
                                        </div>
                                        <div class="col-sm-12">
                                            <div class="form-group">
                                                <button type="submit" name="search" value="search_full" class="btn btn-primary pull-right btn-sm checkbox-toggle"><i class="fa fa-search"></i> <?php echo $this->lang->line('search'); ?></button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php
                    if (isset($resultlist)) {
                        ?>
                        <div class="box border0">  
                            <div class="box-header ptbnull"></div> 
                            <div class="nav-tabs-custom border0">
                                <ul class="nav nav-tabs">
                                    <li class="active"><a href="#tab_2" data-toggle="tab" aria-expanded="true"><i class="fa fa-list"></i> User List</a></li>
                                    <li class=""><a href="#tab_1" data-toggle="tab" aria-expanded="false"><i class="fa fa-newspaper-o"></i> <?php echo $this->lang->line('card_view'); ?></a></li>
                                </ul>
                                <div class="tab-content">
                                    <div class="download_label"><?php echo $this->lang->line('staff_list'); ?></div>
                                    <div class="tab-pane active table-responsive no-padding" id="tab_2">
                                        <table class="table table-striped table-bordered table-hover example" id="" cellspacing="0" width="100%">
                                            <thead>
                                                <tr>
                                                    <th><?php echo $this->lang->line('staff_id'); ?></th>
                                                    <th><?php echo $this->lang->line('staff_name'); ?></th>
                                                    <th><?php echo $this->lang->line('staff_role'); ?></th>
                                                    <th>HR Category</th>
                                                    <th>Email / Login</th>
                                                    <th>Status</th>
                                                     <?php 
                                                        if (!empty($fields)) {
                                                            foreach ($fields as $fields_key => $fields_value) {
                                                                ?>
                                                                <th><?php echo $fields_value->name; ?></th>
                                                                <?php
                                                            } 
                                                        }
                                                    ?> 
                                                    <th class="text-right noExport"><?php echo $this->lang->line('action'); ?></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                              <?php foreach ($resultlist as $key => $staff) {
                                                    if($staff["user_type"]!='Super Admin' || $superadmin_rest != 'disabled' ){ ?>
                                                     <tr>
                                                        <td><?php echo $staff["employee_id"] ?></td>
                                                        <td><?php echo $staff["name"] . " " . $staff["surname"] ?></td>
                                                        <td><?php echo $staff["user_type"] ?></td>
                                                        <td><?php echo isset($hr_profile_map[$staff['id']]['employment_category']) ? html_escape($hr_profile_map[$staff['id']]['employment_category']) : 'System User'; ?></td>
                                                        <td><?php echo html_escape($staff["email"]); ?></td>
                                                        <td><?php echo ((int) $staff["is_active"] === 1) ? '<span class="label label-success">Active</span>' : '<span class="label label-default">Inactive</span>'; ?></td>
                                                      <?php
                                                           foreach ($fields as $fields_key => $fields_value) {
                                                                $custom_name   = $fields_value->name;
                                                                $display_field = $staff["$fields_value->name"] ;
                                                                if ($fields_value->type == "link") {
                                                                    $display_field = "<a href=" . $staff["$fields_value->name"] . " target='_blank'>" . $staff["$fields_value->name"] . "</a>";
                                                                }
                                                               ?>
                                                               <td><?php echo $display_field ;?></td>
                                                            <?php }
                                                        ?>                                                           
                                                        <td class="pull-right noExport">                                                        
                                                    <?php if (($this->rbac->hasPrivilege('can_see_other_users_profile', 'can_view')) || ($userdata["id"] == $staff["id"])) { ?>
                                                            <a href="<?php echo base_url() . "admin/staff/profile/" . $staff['id'] ?>"  class="btn btn-default btn-xs"  data-toggle="tooltip" title="<?php echo $this->lang->line('show'); ?>">
                                                                <i class="fa fa-reorder"></i>
                                                            </a>
                                                        <?php } ?> 
                                                            <?php 
                                                            $a = 0 ;
                                                $staff["user_type"];
                                                if(($staff["user_type"] == "Super Admin") && $userdata["id"] == $staff["id"]){                                                   
                                                     $a = 1 ;  
                                                }elseif(($this->rbac->hasPrivilege('staff', 'can_edit')) && ($this->rbac->hasPrivilege('can_see_other_users_profile', 'can_view') && $staff["user_type"] != "Super Admin")){
                                                     $a = 1;                                                   
                                                }
                                                if($a == 1){
                                                ?>                                           <a href="<?php echo base_url() . "admin/staff/edit/" . $staff['id'] ?>"  class="btn btn-default btn-xs"  data-toggle="tooltip" title="<?php echo $this->lang->line('edit'); ?>">
                                                                        <i class="fa fa-pencil"></i>
                                                                    </a> 
                                                                    <button type="button" class="btn btn-default btn-xs change-password-directory" data-staff-id="<?php echo $staff['id']; ?>" data-staff-name="<?php echo html_escape($staff["name"] . " " . $staff["surname"]); ?>" data-toggle="tooltip" title="<?php echo $this->lang->line('staff_change_password'); ?>">
                                                                        <i class="fa fa-key"></i>
                                                                    </button>
                                                                    <?php } ?>
                                                                    <?php if ($this->rbac->hasPrivilege('disable_staff', 'can_view') && $userdata["id"] != $staff["id"] && $staff["user_type"] != "Super Admin") { ?>
                                                                        <?php if ((int) $staff["is_active"] === 1) { ?>
                                                                            <a href="<?php echo base_url('admin/staff/disablestaff/' . $staff['id'] . '?return=directory'); ?>" class="btn btn-warning btn-xs" data-toggle="tooltip" title="<?php echo $this->lang->line('staff_disable'); ?>" onclick="return confirm('<?php echo $this->lang->line("staff_are_you_sure_you_want_to_disable_this_record"); ?>');">
                                                                                <i class="fa fa-ban"></i> Deactivate
                                                                            </a>
                                                                        <?php } else { ?>
                                                                            <a href="<?php echo base_url('admin/staff/enablestaff/' . $staff['id'] . '?return=directory'); ?>" class="btn btn-success btn-xs" data-toggle="tooltip" title="<?php echo $this->lang->line('staff_enable'); ?>" onclick="return confirm('<?php echo $this->lang->line("staff_are_you_sure_you_want_to_enable_this_record"); ?>');">
                                                                                <i class="fa fa-check"></i> Activate
                                                                            </a>
                                                                        <?php } ?>
                                                                    <?php } ?>
                                                        </td>
                                                    </tr>
                                                <?php } ?>

                                                   <?php  }
                                                    ?>                                                   
                                            </tbody>
                                        </table>
                                    </div>                           
                                    <div class="tab-pane" id="tab_1">
                                        <div class="mediarow">   
                                            <div class="row row-flex align-content-center">  
                                                <?php if (empty($resultlist)) {
                                                    ?>                                                
                                                <div class="col-md-12">
                                                    <div class="alert alert-info"><?php echo $this->lang->line('no_record_found'); ?></div>
                                                </div>
                                                    <?php
                                                } else {
                                                    $count = 1;
                                                    foreach ($resultlist as $staff) {
                                                         if($staff["user_type"]!='Super Admin' || $superadmin_rest != 'disabled' ){ ?>                                                      
                                                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12 img_div_modal">
                                                            <div class="staffinfo-box">
                                                                <div class="staffleft-box">
                                                                    <?php
                                                                    if (!empty($staff["image"])) {
                                                                        $image = $staff["image"];
                                                                    } else {
                                                                        $image = "no_image.png";
                                                                    }
                                                                    ?>
                                                                    <img  src="<?php echo $this->media_storage->getImageURL("uploads/staff_images/" . $image) ; ?>" />
                                                                </div>
                                                                <div class="staffleft-content">
                                                                    <h5><span data-toggle="tooltip" title="<?php echo $this->lang->line('name'); ?>" data-loading-text="<i class='fa fa-circle-o-notch fa-spin'></i> Processing"><?php echo $staff["name"] . " " . $staff["surname"]; ?></span></h5>
                                                                    <p><font data-toggle="tooltip" title="<?php echo "Employee Id"; ?>" data-loading-text="<i class='fa fa-circle-o-notch fa-spin'></i> Processing"><?php echo $staff["employee_id"] ?></font></p>
                                                                    <p><font data-toggle="tooltip" title="<?php echo "Contact Number"; ?>" data-loading-text="<i class='fa fa-circle-o-notch fa-spin'></i> Processing"><?php echo $staff["contact_no"] ?></font></p>
                                                                    <p><font data-toggle="tooltip" title="<?php echo 'Location'; ?>" data-loading-text="<i class='fa fa-circle-o-notch fa-spin'></i> Processing"><?php
                                                                        if (!empty($staff["location"])) {
                                                                            echo $staff["location"] . ",";
                                                                        }
                                                                        ?></font><font data-toggle="tooltip" title="<?php echo 'Department'; ?>" data-loading-text="<i class='fa fa-circle-o-notch fa-spin'></i> Processing"> <?php echo $staff["department"]; ?></font></p>
                                                                    <p class="staffsub" >
                                                                        <?php if (!empty($staff["user_type"])) { ?>
                                                                            <span data-toggle="tooltip" title="<?php echo $this->lang->line('role'); ?>" data-loading-text="<i class='fa fa-circle-o-notch fa-spin'></i> Processing"><?php echo $staff["user_type"] ?></span>
                                                                        <?php } ?>
                                                                        <?php if (!empty($staff["designation"])) { ?>          
                                                                            <span data-toggle="tooltip" title="<?php echo 'Designation'; ?>" data-loading-text="<i class='fa fa-circle-o-notch fa-spin'></i> Processing"><?php echo $staff["designation"] ?></span>
																		<?php } ?>
                                                                    </p>
                                                                </div>
                                                                <div class="overlay3">
                                                                    <div class="stafficons">
                                                                          <?php              
             if (($this->rbac->hasPrivilege('can_see_other_users_profile', 'can_view')) || ($userdata["id"] == $staff["id"])) { ?>
                                    <a title="<?php echo $this->lang->line('show') ?>"  href="<?php echo base_url() . "admin/staff/profile/" . $staff["id"] ?>"><i class="fa fa-navicon"></i></a>
                                                                       <?php } 
                                                            $a = 0 ;
                                                $staff["user_type"];
                                                if(($staff["user_type"] == "Super Admin") && $userdata["id"] == $staff["id"]){
                                                $a = 1 ;  
                                                }elseif( ($this->rbac->hasPrivilege('staff', 'can_edit')) && ($this->rbac->hasPrivilege('can_see_other_users_profile', 'can_view')) && $staff["user_type"] != "Super Admin"  ){
                                                $a = 1;
                                                }
                                                if($a == 1){

                                                ?> 
                                                                            <a title="<?php echo $this->lang->line('edit') ?>"  href="<?php echo base_url() . "admin/staff/edit/" . $staff["id"] ?>"><i class=" fa fa-pencil"></i></a>
                                                                        <?php } ?>                                                                        
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div><!--./col-md-3-->
                                                        <?php
                                                         }
                                                    }
                                                }
                                                ?>
                                            </div><!--./col-md-3-->
                                        </div><!--./row-->  
                                    </div><!--./mediarow-->
                                </div>                                                          
                            </div>  
                        </div>
                        <?php
                    }
                    ?>
                </div>
            </div>
        </div>  
</section>
</div>
<div id="directoryChangePasswordModal" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content mx-2">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title"><?php echo $this->lang->line('staff_change_password'); ?>: <span id="directoryPasswordStaffName"></span></h4>
            </div>
            <form method="post" id="directoryChangePasswordForm" action="">
                <div class="modal-body">
                    <input type="hidden" id="directoryPasswordStaffId" value="">
                    <input type="hidden" name="admin_reset" value="1">
                    <div class="form-group">
                        <label><?php echo $this->lang->line('staff_password'); ?></label><small class="req"> *</small>
                        <input type="password" class="form-control" name="new_pass" autocomplete="new-password">
                    </div>
                    <div class="form-group">
                        <label><?php echo $this->lang->line('staff_confirm_password'); ?></label><small class="req"> *</small>
                        <input type="password" class="form-control" name="confirm_pass" autocomplete="new-password">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" id="directoryChangePasswordBtn" data-loading-text="<?php echo $this->lang->line('processing'); ?>" class="btn btn-primary"><i class="fa fa-check-circle"></i> <?php echo $this->lang->line('save'); ?></button>
                </div>
            </form>
        </div>
    </div>
</div>
<script type="text/javascript">
    $(document).on('click', '.change-password-directory', function () {
        $('#directoryPasswordStaffId').val($(this).data('staff-id'));
        $('#directoryPasswordStaffName').text($(this).data('staff-name'));
        $('#directoryChangePasswordForm')[0].reset();
        $('#directoryChangePasswordModal').modal('show');
    });

    $('#directoryChangePasswordForm').on('submit', function (e) {
        e.preventDefault();
        var staff_id = $('#directoryPasswordStaffId').val();
        $('#directoryChangePasswordBtn').button('loading');
        $.ajax({
            url: "<?php echo site_url('admin/staff/change_password/'); ?>" + staff_id,
            type: "POST",
            data: new FormData(this),
            dataType: 'json',
            contentType: false,
            cache: false,
            processData: false,
            success: function (data) {
                if (data.status == "fail") {
                    var message = "";
                    $.each(data.error, function (index, value) {
                        message += value;
                    });
                    errorMsg(message);
                } else {
                    successMsg(data.message);
                    window.location.reload(true);
                }
                $('#directoryChangePasswordBtn').button('reset');
            },
            error: function () {
                $('#directoryChangePasswordBtn').button('reset');
                errorMsg('Password was not changed.');
            }
        });
    });
</script>
