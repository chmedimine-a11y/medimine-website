<?php $uri =  $this->uri->segment(5);
if($uri){
    $uri = $uri ;
}else{
    $uri = 0 ;
}
?>
<div class="content-wrapper">
    <!-- Main content -->
    <section class="content">
		<?php  if ($this->session->flashdata('msg')) { ?> <div>  <?php echo $this->session->flashdata('msg') ?> </div> <?php $this->session->unset_userdata('msg'); }   ?>
        <div class="row">
            <div class="col-md-3">
                <div class="box border0">
                    <div class="permission-search-wrap">
                        <input type="text" id="permissionModuleSearch" class="form-control" placeholder="Search module...">
                    </div>
                    <ul class="tablists">
                    <?php
                        $count_tab=0;
                        foreach ($role_permission as $key => $value) {
                            $category_search_text = '';
                            if (!empty($value->permission_category)) {
                                foreach ($value->permission_category as $category_value) {
                                    $category_search_text .= ' ' . $category_value->name . ' ' . $category_value->short_code;
                                }
                            }
                    ?>
                        <li class="<?php echo ($count_tab == $open_tab) ?"active":""?>" data-module-name="<?php echo strtolower(html_escape($value->name . $category_search_text)); ?>"><a onclick="activeurl(<?php echo $count_tab;?>, this.textContent)" class="tab" id="tab_<?php echo $count_tab;?>" href="#tab<?php echo $count_tab;?>" data-toggle="pill" data-act-tab="<?php echo $count_tab;?>"><?php echo $value->name; ?></a></li>
                    <?php
                        $count_tab++;
                        }
                    ?>
                    </ul>
                    <div id="permissionModuleNoMatch" class="permission-no-match" style="display:none;">No matching module found.</div>
                </div>
            </div>
            <div class="col-md-9"><div class="box box-primary">
                <div class="box-header ptbnull">
                    <h3 class="box-title titlefix"><span id="permissionname">
                    <?php
                        $count_tab=0;
                        foreach ($role_permission as $key => $value) {
                    ?>
                         <?php if($count_tab == $open_tab){ echo $value->name . " Permissions"; } ?>
                    <?php
                        $count_tab++;
                        }
                    ?>

                    </span></h3>
                        <div class="box-tools pull-right">
                        </div><!-- /.box-tools -->
                    </div><!-- /.box-header -->
                    <div class="">
                        <div class="box-body">
							<div class="modal_loader_div" style="display: none;"></div>
                            <div class="tab-content">
                            <?php echo $this->customlib->getCSRF(); ?>
                            <?php
                                $tab_content_counter=0;
                                for ($i = 0; $i < count($role_permission); $i++) {
                                $value=$role_permission[$i];
                            ?>
                                <div class="tab-pane <?php echo ($tab_content_counter == $open_tab) ?"active":""?>" id="tab<?php echo $tab_content_counter?>">
                                    <input type="hidden" name="open_tab" id="open_tab" class="open_tab" value="<?php echo  $uri ; ?>" />
                                    <input type="hidden" name="role_id" value="<?php echo $role['id'] ?>"/>
                                        <table class="table table-stripped">
                                            <thead>
                                                <tr>
                                                    <th><?php echo $this->lang->line('feature'); ?></th>
                                                    <th>
                                                        <label class="permission-bulk-label">
                                                            <input type="checkbox" class="permission-bulk-chk" data-action="can_view" data-tab="<?php echo $tab_content_counter; ?>">
                                                            <?php echo $this->lang->line('view'); ?>
                                                        </label>
                                                    </th>
                                                    <th>
                                                        <label class="permission-bulk-label">
                                                            <input type="checkbox" class="permission-bulk-chk" data-action="can_add" data-tab="<?php echo $tab_content_counter; ?>">
                                                            <?php echo $this->lang->line('add'); ?>
                                                        </label>
                                                    </th>
                                                    <th>
                                                        <label class="permission-bulk-label">
                                                            <input type="checkbox" class="permission-bulk-chk" data-action="can_edit" data-tab="<?php echo $tab_content_counter; ?>">
                                                            <?php echo $this->lang->line('edit'); ?>
                                                        </label>
                                                    </th>
                                                    <th>
                                                        <label class="permission-bulk-label">
                                                            <input type="checkbox" class="permission-bulk-chk" data-action="can_delete" data-tab="<?php echo $tab_content_counter; ?>">
                                                            <?php echo $this->lang->line('delete'); ?>
                                                        </label>
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                            <?php
                                            if (!empty($value->permission_category)) {
                                                ?>
                                                <td width="60%">
                                                    <input type="hidden" name="per_cat[]" value="<?php echo $value->permission_category[0]->id; ?>" />
                                                    <input type="hidden" name="<?php echo "roles_permissions_id_" . $value->permission_category[0]->id; ?>" value="<?php echo $value->permission_category[0]->roles_permissions_id; ?>" />
                                                    <?php echo $value->permission_category[0]->name ?></td>
                                                <td width="10%">
                                                    <?php
                                                    if ($value->permission_category[0]->enable_view == 1) {
                                                        ?>
                                                        <label class="">
                                                            <input class="permission_chk" data-action="can_view" data-role_id="<?php echo $role['id'] ?>" data-per_cat="<?php echo $value->permission_category[0]->id; ?>" data-tab="<?php echo $tab_content_counter; ?>" type="checkbox" name="<?php echo "can_view-perm_" . $value->permission_category[0]->id; ?>" value="<?php echo $value->permission_category[0]->id; ?>" <?php echo set_checkbox("can_view-perm_" . $value->permission_category[0]->id, $value->permission_category[0]->id, ($value->permission_category[0]->can_view == 1) ? TRUE : FALSE); ?>>
                                                        </label>
                                                        <?php
                                                    }
                                                    ?>
                                                </td>
                                               <td width="10%">
                                                    <?php
                                                    if ($value->permission_category[0]->enable_add == 1) {
                                                        ?>
                                                        <label class="">
                                                            <?php
                                                             ?>
                                                            <input class="permission_chk" data-action="can_add" data-role_id="<?php echo $role['id'] ?>" data-per_cat="<?php echo $value->permission_category[0]->id; ?>" data-tab="<?php echo $tab_content_counter; ?>" type="checkbox" name="<?php echo "can_add-perm_" . $value->permission_category[0]->id; ?>" value="<?php echo $value->permission_category[0]->id; ?>" <?php echo set_checkbox("can_view-perm_" . $value->permission_category[0]->id, $value->permission_category[0]->id, ($value->permission_category[0]->can_add == 1) ? TRUE : FALSE); ?>>
                                                        </label>
                                                        <?php
                                                    }
                                                    ?>
                                                </td>
                                                 <td width="10%">
                                                    <?php
                                                    if ($value->permission_category[0]->enable_edit == 1) {
                                                        ?>
                                                        <label class="">
                                                            <input class="permission_chk" data-action="can_edit" data-role_id="<?php echo $role['id'] ?>" data-per_cat="<?php echo $value->permission_category[0]->id; ?>" data-tab="<?php echo $tab_content_counter; ?>" type="checkbox" name="<?php echo "can_edit-perm_" . $value->permission_category[0]->id; ?>" value="<?php echo $value->permission_category[0]->id; ?>" <?php echo set_checkbox("can_view-perm_" . $value->permission_category[0]->id, $value->permission_category[0]->id, ($value->permission_category[0]->can_edit == 1) ? TRUE : FALSE); ?>>
                                                        </label>
                                                        <?php
                                                    }
                                                    ?>
                                                </td>
                                                <td width="10%">
                                                    <?php
                                                    if ($value->permission_category[0]->enable_delete == 1) {
                                                        ?>
                                                        <label class="">
                                                            <input class="permission_chk" data-action="can_delete" data-role_id="<?php echo $role['id'] ?>" data-per_cat="<?php echo $value->permission_category[0]->id; ?>" data-tab="<?php echo $tab_content_counter; ?>" type="checkbox" name="<?php echo "can_delete-perm_" . $value->permission_category[0]->id; ?>" value="<?php echo $value->permission_category[0]->id; ?>" <?php echo set_checkbox("can_view-perm_" . $value->permission_category[0]->id, $value->permission_category[0]->id, ($value->permission_category[0]->can_delete == 1) ? TRUE : FALSE); ?>>
                                                        </label>
                                                        <?php
                                                    }
                                                    ?>
                                                </td>
                                                <?php
                                            } else {
                                                ?>
                                                <td colspan="5"></td>
                                                <?php
                                            }
                                            ?>
                                        </tr>
                                        <?php
                                        if (!empty($value->permission_category) && count($value->permission_category) > 1) {
                                            unset($value->permission_category[0]);
                                            foreach ($value->permission_category as $new_feature_key => $new_feature_value) {
                                                ?>
                                                <tr>
                                                    <td width="60%">
                                                        <input type="hidden" name="per_cat[]" value="<?php echo $new_feature_value->id; ?>" />
                                                        <input type="hidden" name="<?php echo "roles_permissions_id_" . $new_feature_value->id; ?>" value="<?php echo $new_feature_value->roles_permissions_id; ?>" />
                                                        <?php echo $new_feature_value->name ?></td>
                                                   <td width="10%">
                                                        <?php
                                                        if ($new_feature_value->enable_view == 1) {
                                                            ?>
                                                            <label class="">
                                                                <input class="permission_chk" data-action="can_view" data-role_id="<?php echo $role['id'] ?>" data-per_cat="<?php echo $new_feature_value->id; ?>" data-tab="<?php echo $tab_content_counter; ?>" type="checkbox" name="<?php echo "can_view-perm_" . $new_feature_value->id; ?>" value="<?php echo $new_feature_value->id; ?>" <?php echo set_checkbox("can_view-perm_" . $new_feature_value->id, $new_feature_value->id, ( $new_feature_value->can_view == 1) ? TRUE : FALSE); ?>>
                                                            </label>
                                                            <?php
                                                        }
                                                        ?>
                                                    </td>
                                                <td width="10%">
                                                        <?php
                                                        if ($new_feature_value->enable_add == 1) {
                                                            ?>
                                                            <label class="">
                                                                <input class="permission_chk" data-action="can_add" data-role_id="<?php echo $role['id'] ?>" data-per_cat="<?php echo $new_feature_value->id; ?>" data-tab="<?php echo $tab_content_counter; ?>" type="checkbox" name="<?php echo "can_add-perm_" . $new_feature_value->id; ?>" value="<?php echo $new_feature_value->id; ?>" <?php echo set_checkbox("can_view-perm_" . $new_feature_value->id, $new_feature_value->id, ( $new_feature_value->can_add == 1) ? TRUE : FALSE); ?>>
                                                            </label>
                                                            <?php
                                                        }
                                                        ?>
                                                    </td>
                                                <td width="10%">
                                                        <?php
                                                        if ($new_feature_value->enable_edit == 1) {
                                                            ?>
                                                            <label class="">
                                                                <input class="permission_chk" data-action="can_edit" data-role_id="<?php echo $role['id'] ?>" data-per_cat="<?php echo $new_feature_value->id; ?>" data-tab="<?php echo $tab_content_counter; ?>" type="checkbox" name="<?php echo "can_edit-perm_" . $new_feature_value->id; ?>" value="<?php echo $new_feature_value->id; ?>" <?php echo set_checkbox("can_view-perm_" . $new_feature_value->id, $new_feature_value->id, ( $new_feature_value->can_edit == 1) ? TRUE : FALSE); ?>>
                                                            </label>
                                                            <?php
                                                        }
                                                        ?>
                                                    </td>
                                                <td width="10%">
                                                        <?php
                                                        if ($new_feature_value->enable_delete == 1) {
                                                            ?>
                                                            <label class="">
                                                                <input class="permission_chk" data-action="can_delete" data-role_id="<?php echo $role['id'] ?>" data-per_cat="<?php echo $new_feature_value->id; ?>" data-tab="<?php echo $tab_content_counter; ?>" type="checkbox" name="<?php echo "can_delete-perm_" . $new_feature_value->id; ?>" value="<?php echo $new_feature_value->id; ?>" <?php echo set_checkbox("can_view-perm_" . $new_feature_value->id, $new_feature_value->id, ( $new_feature_value->can_delete == 1) ? TRUE : FALSE); ?>>
                                                            </label>
                                                            <?php
                                                        }
                                                        ?>
                                                    </td>
                                                </tr>
                                                <?php
                                            }
                                        }
                                        ?>
                                            </tbody>
                                        </table>
                                </div>
                                <?php
                                    $tab_content_counter++;
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<style>
    .permission-search-wrap {
        padding: 10px;
        border-bottom: 1px solid #e5e5e5;
        background: #fff;
    }
    .permission-no-match {
        padding: 12px;
        color: #777;
        background: #fff;
        border-top: 1px solid #e5e5e5;
    }
    .permission-bulk-label {
        margin: 0;
        cursor: pointer;
        font-weight: 600;
        white-space: nowrap;
    }
    .permission-bulk-label input {
        margin-right: 4px;
    }
</style>
<script type="text/javascript">
(function () {
    $('#tab_'+<?php echo $uri; ?>).addClass('active');
})();
</script>
<script type="text/javascript">
    function activeurl(tab,name){
            $('.open_tab').val(tab);
            $(".tab").removeClass("active");
            $('#tab_'+tab).addClass('active');
            $('#permissionname').html(name+' Permissions');
    }

    $('#permissionModuleSearch').on('keyup', function () {
        var keyword = $(this).val().toLowerCase().trim();
        var visibleCount = 0;

        $('.tablists li').each(function () {
            var moduleName = $(this).data('module-name') || '';
            var matched = moduleName.indexOf(keyword) !== -1;
            $(this).toggle(matched);
            if (matched) {
                visibleCount++;
            }
        });

        $('#permissionModuleNoMatch').toggle(visibleCount === 0);
    });
</script >
<script >
	$(document).ready(function() {
        function syncBulkCheckboxes(tab) {
            var actions = ['can_view', 'can_add', 'can_edit', 'can_delete'];
            $.each(actions, function (_, action) {
                var $items = $('.permission_chk[data-tab="' + tab + '"][data-action="' + action + '"]');
                var checkedCount = $items.filter(':checked').length;
                var $bulk = $('.permission-bulk-chk[data-tab="' + tab + '"][data-action="' + action + '"]');
                $bulk.prop('checked', $items.length > 0 && checkedCount === $items.length);
                $bulk.prop('indeterminate', checkedCount > 0 && checkedCount < $items.length);
            });
        }

        $('.tab-pane').each(function () {
            var tab = $(this).attr('id').replace('tab', '');
            syncBulkCheckboxes(tab);
        });

        $(document).on('change', '.permission-bulk-chk', function() {
            var $bulk = $(this);
            var action = $bulk.data('action');
            var tab = $bulk.data('tab');
            var add_remove = $bulk.is(':checked') ? 1 : 0;
            var role_id = $('input[name="role_id"]').val();
            var per_cat = [];
            var $items = $('.permission_chk[data-tab="' + tab + '"][data-action="' + action + '"]');

            $items.each(function () {
                per_cat.push($(this).data('per_cat'));
            });

            if (per_cat.length === 0) {
                return;
            }

            $.ajax({
                type: "POST",
                url: base_url + "admin/roles/savebulkcheck",
                data: {
                    'action': action,
                    'per_cat': per_cat,
                    'role_id': role_id,
                    'add_remove': add_remove,
                },
                dataType: "json",
                beforeSend: function() {
                    $('.modal_loader_div').css("display", "block");
                    $bulk.prop('disabled', true);
                },
                success: function(data) {
                    if (data.status == 0) {
                        var message = "";
                        $.each(data.error, function (index, value) {
                            message += value;
                        });
                        errorMsg(message);
                    } else {
                        $items.prop('checked', add_remove === 1);
                        syncBulkCheckboxes(tab);
                        successMsg(data.message);
                    }
                    $('.modal_loader_div').fadeOut(400);
                    $bulk.prop('disabled', false);
                },
                error: function() {
                    alert("<?php echo $this->lang->line('error_occured_please_try_again'); ?>");
                    $('.modal_loader_div').fadeOut(400);
                    $bulk.prop('disabled', false);
                    syncBulkCheckboxes(tab);
                }
            });
        });

        $(document).on('change', '.permission_chk', function() {
        var tab = $(this).data('tab');
        let add_remove=0;
            if ($(this).is(':checked')) {
                add_remove=1;
            } else {
                add_remove=0;
            }

            $.ajax({
                type: "POST",
                url: base_url + "admin/roles/savecheck",
                data: {
                    'action': $(this).data('action'),
                    'per_cat': $(this).data('per_cat'),
                    'role_id': $(this).data('role_id'),
                    'add_remove': add_remove,
                },
                dataType: "json",
                beforeSend: function() {
                    $('.modal_loader_div').css("display", "block");
                },
                success: function(data)   {
                        if (data.status == 0) {
                            var message = "";
                            $.each(data.error, function (index, value) {

                                message += value;
                            });
                            errorMsg(message);
                        } else {
                            successMsg(data.message);
                        }
                        $('.modal_loader_div').fadeOut(400);
                        syncBulkCheckboxes(tab);

                    },
                     error: function(xhr) { // if error occured
                       alert("<?php echo $this->lang->line('error_occured_please_try_again'); ?>");
                        $('.modal_loader_div').fadeOut(400);

                     },
                    complete: function() {
                    $('#section_id').removeClass('dropdownloading');
                    $('.modal_loader_div').fadeOut(400);
                }
            });

        });
    });
</script>
