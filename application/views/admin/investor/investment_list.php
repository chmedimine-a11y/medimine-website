<div class="content-wrapper">
    <!-- Main Content -->
    <section class="content">

        <!-- Flash Alert Notification -->
        <?php if ($this->session->flashdata('success')): ?>
            <div class="alert alert-success alert-dismissible" id="successAlert">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="icon fa fa-check"></i> Success!</h4>
                <?php echo html_escape($this->session->flashdata('success')); ?>
            </div>
        <?php endif; ?>

        <!-- Enhanced Filter Card -->
        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title"><i class="fa fa-search"></i> Filter & Search Investments</h3>
                <div class="box-tools pull-right">
                    <a href="<?php echo site_url('admin/manage_investment/add_investment'); ?>" class="btn btn-success btn-sm">
                        <i class="fa fa-plus"></i> New Investment Entry
                    </a>
                    <a href="<?php echo site_url('admin/manage_investment'); ?>" class="btn btn-default btn-sm">
                        <i class="fa fa-dashboard"></i> Dashboard
                    </a>
                </div>
            </div>
            
            <form id="investmentFilterForm" method="get" action="<?php echo current_url(); ?>">
                <div class="box-body">
                    <div class="row">
                        <!-- Search Field -->
                        <div class="col-md-5 col-sm-6">
                            <div class="form-group">
                                <label for="search">Keyword Search</label>
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-search"></i></span>
                                    <input type="text" name="search" id="search" class="form-control" placeholder="Search investor name or ID..." value="<?php echo html_escape($search ?? ''); ?>" autocomplete="off">
                                </div>
                            </div>
                        </div>

                        <!-- Branch Select -->
                        <div class="col-md-4 col-sm-6">
                            <div class="form-group">
                                <label for="branch_id">Hospital Branch</label>
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-hospital-o"></i></span>
                                    <select name="branch_id" id="branch_id" class="form-control select2">
                                        <option value="">All Hospital Branches</option>
                                        <?php if (!empty($branches)): ?>
                                            <?php foreach ($branches as $b): ?>
                                                <option value="<?php echo $b['id']; ?>" <?php echo (isset($selected_branch) && $selected_branch == $b['id']) ? 'selected' : ''; ?>>
                                                    <?php echo html_escape($b['branch_name']); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="col-md-3 col-sm-12">
                            <div class="form-group">
                                <label class="hidden-xs">&nbsp;</label>
                                <div class="row">
                                    <div class="col-xs-6">
                                        <button type="submit" class="btn btn-primary btn-block">
                                            <i class="fa fa-filter"></i> Filter
                                        </button>
                                    </div>
                                    <div class="col-xs-6">
                                        <a href="<?php echo current_url(); ?>" id="resetFilterBtn" class="btn btn-default btn-block" data-toggle="tooltip" title="Clear Filters">
                                            <i class="fa fa-undo"></i> Reset
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <!-- Data Table Card -->
        <div class="box box-info" id="tableContainer">
            <div class="box-header with-border">
                <h3 class="box-title"><i class="fa fa-list"></i> Investment Records List</h3>
                <span id="searchSpinner" style="display: none;" class="pull-right text-muted">
                    <i class="fa fa-spinner fa-spin"></i> Searching...
                </span>
            </div>

            <div class="box-body table-responsive no-padding">
                <table class="table table-hover table-striped table-bordered" id="investmentTable">
    <thead>
        <tr>
            <th style="width: 50px;" class="text-center">SL</th>
            <th style="width: 80px;" class="text-center">ID</th>
            <th>Investor Name</th>
            <th>Email</th>
            <th>Branch</th>
            <th>Amount</th>
            <th>Method</th>
            <th>Payment Date</th>
            <th>Submitted By</th>
            <th class="text-center">Status</th>
            <th class="text-right" style="width: 220px;">Actions</th>
        </tr>
    </thead>
    <tbody id="investmentTableBody">
        <?php if (!empty($investments)): ?>
            <?php $sl = 1; ?>
            <?php foreach ($investments as $inv): ?>
                <tr>
                    <td class="text-center"><?php echo $sl++; ?></td>
                    <td class="text-center">
                        <strong>#<?php echo $inv['id']; ?></strong>
                    </td>
                    <td>
                        <strong><?php echo html_escape($inv['staff_name']); ?></strong>
                    </td>
                    <td>
                        <small class="text-muted"><?php echo html_escape($inv['staff_email']); ?></small>
                    </td>
                    <td><?php echo html_escape($inv['branch_name']); ?></td>
                    <td>
                        <strong class="text-green">৳ <?php echo number_format($inv['investment_amount'], 2); ?></strong>
                    </td>
                    <td><?php echo html_escape($inv['payment_method']); ?></td>
                    <td><?php echo date('d-M-Y', strtotime($inv['payment_date'])); ?></td>
                    <td><?php echo html_escape($inv['created_by_name'] ?? 'N/A'); ?></td>
                    <td class="text-center">
                        <?php 
                            $badgeClass = 'label-warning';
                            if ($inv['status'] == 'Approved') {
                                $badgeClass = 'label-success';
                            } else if ($inv['status'] == 'Denied') {
                                $badgeClass = 'label-danger';
                            }
                        ?>
                        <span class="label <?php echo $badgeClass; ?>">
                            <?php echo html_escape($inv['status']); ?>
                        </span>
                    </td>
                    <td class="text-right">
                        <a href="<?php echo site_url('admin/manage_investment/view_invoice/' . $inv['id']); ?>" 
                           class="btn btn-xs btn-info" 
                           style="margin-right: 3px;"
                           data-toggle="tooltip" 
                           title="View Invoice">
                            <i class="fa fa-file-text-o"></i> Invoice
                        </a>
                        
                        <?php if ($inv['status'] !== 'Approved'): ?>
                            <a href="<?php echo site_url('admin/manage_investment/change_investment_status/' . $inv['id'] . '/Approved'); ?>" 
                               class="btn btn-xs btn-success js-confirm-action" 
                               style="margin-right: 3px;"
                               data-message="Approve investment payment?"
                               data-toggle="tooltip" 
                               title="Approve">
                                <i class="fa fa-check"></i> Approve
                            </a>
                        <?php endif; ?>

                        <?php if ($inv['status'] !== 'Denied'): ?>
                            <a href="<?php echo site_url('admin/manage_investment/change_investment_status/' . $inv['id'] . '/Denied'); ?>" 
                               class="btn btn-xs btn-danger js-confirm-action" 
                               data-message="Reject investment payment?"
                               data-toggle="tooltip" 
                               title="Deny">
                                <i class="fa fa-times"></i> Deny
                            </a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="11" class="text-center text-muted" style="padding: 30px;">
                    <i class="fa fa-folder-open-o fa-2x"></i><br>
                    <span>No investments found matching your query.</span>
                </td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>
            </div>

            <div class="box-footer clearfix" id="paginationContainer">
                <?php if (!empty($pagination)): ?>
                    <?php echo $pagination; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>
</div>

<script>
$(document).ready(function() {
    var searchTimer;

    function initTooltips() {
        if ($.fn.tooltip) {
            $('[data-toggle="tooltip"]').tooltip();
        }
    }
    initTooltips();

    // Confirmation modal check for actions
    $(document).on('click', '.js-confirm-action', function(e) {
        var message = $(this).data('message') || 'Are you sure?';
        if (!confirm(message)) {
            e.preventDefault();
        }
    });

    // Main AJAX function to perform real-time fetch
    function fetchLiveResults(url) {
        var targetUrl = url || $('#investmentFilterForm').attr('action');
        var formData = $('#investmentFilterForm').serialize();

        $('#searchSpinner').show();

        $.ajax({
            url: targetUrl,
            type: 'GET',
            data: formData,
            dataType: 'html',
            success: function(response) {
                // Extract updated table body and pagination DOM elements from the incoming HTML
                var newTbody = $(response).find('#investmentTableBody').html();
                var newPagination = $(response).find('#paginationContainer').html();

                if (newTbody) {
                    $('#investmentTableBody').html(newTbody);
                }
                if (typeof newPagination !== 'undefined') {
                    $('#paginationContainer').html(newPagination);
                }

                initTooltips();
            },
            error: function() {
                console.error('An error occurred during real-time search.');
            },
            complete: function() {
                $('#searchSpinner').hide();
            }
        });
    }

    // Trigger search on typing (with 300ms debounce to prevent excessive server requests)
    $('#search').on('keyup input', function() {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(function() {
            fetchLiveResults();
        }, 300);
    });

    // Trigger instant search on select change
    $('#branch_id').on('change', function() {
        fetchLiveResults();
    });

    // Prevent standard form submission refresh when clicking "Filter"
    $('#investmentFilterForm').on('submit', function(e) {
        e.preventDefault();
        fetchLiveResults();
    });

    // Handle AJAX pagination links seamlessly
    $(document).on('click', '#paginationContainer a', function(e) {
        e.preventDefault();
        var pageUrl = $(this).attr('href');
        if (pageUrl && pageUrl !== '#') {
            fetchLiveResults(pageUrl);
        }
    });
});
</script>