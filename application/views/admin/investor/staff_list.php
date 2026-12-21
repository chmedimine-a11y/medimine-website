<style>.investment-staff-list table thead th{background:#153f3c!important;color:#fff!important;border-color:#153f3c!important;padding-top:14px;padding-bottom:14px}.investment-staff-list .box{border-radius:10px;overflow:hidden}.investment-staff-list table tbody tr:nth-child(even){background:#f8fbf9}</style>
<div class="content-wrapper investment-staff-list">
   

    <section class="content">
        <div class="row">
            <div class="col-md-12">

                <!-- Alert Message -->
                <?php if ($this->session->flashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible">
                        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                        <h4><i class="icon fa fa-check"></i> Success!</h4>
                        <?php echo html_escape($this->session->flashdata('success')); ?>
                    </div>
                <?php endif; ?>

                <!-- Filter Box -->
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-search"></i> Filter Investors</h3>
                        <div class="box-tools pull-right">
                            <a href="<?php echo site_url('admin/manage_investment'); ?>" class="btn btn-primary btn-sm">
                                <i class="fa fa-arrow-left"></i> Back to Dashboard
                            </a>
                        </div>
                    </div>
                    <form id="filter-form" method="get" action="<?php echo current_url(); ?>">
                        <div class="box-body">
                            <div class="row">
                                <div class="col-md-7">
                                    <div class="form-group">
                                        <label>Search Keyword</label>
                                        <div class="input-group">
                                            <span class="input-group-addon"><i class="fa fa-search"></i></span>
                                            <input type="text" id="search-input" name="search" class="form-control" placeholder="Search by name, email, phone..." value="<?php echo html_escape($search); ?>" autocomplete="off">
                                            <span class="input-group-btn" id="clear-search-btn" style="<?php echo empty($search) ? 'display:none;' : ''; ?>">
                                                <button type="button" class="btn btn-default"><i class="fa fa-times"></i></button>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-5">
                                    <div class="form-group">
                                        <label>Hospital Branch</label>
                                        <select id="branch-select" name="branch_id" class="form-control">
                                            <option value="">All Branches</option>
                                            <?php if (!empty($branches)): ?>
                                                <?php foreach ($branches as $b): ?>
                                                    <option value="<?php echo $b['id']; ?>" <?php echo ($selected_branch == $b['id']) ? 'selected' : ''; ?>>
                                                        <?php echo html_escape($b['branch_name']); ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Table Box -->
                <div class="box box-info" id="investor-table-box">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-list"></i> Investor Accounts Listing</h3>
                        <div class="box-tools pull-right">
                            <span id="search-loader" style="display: none;" class="text-muted">
                                <i class="fa fa-spinner fa-spin"></i> Searching...
                            </span>
                        </div>
                    </div>
                    <div class="box-body table-responsive">
                        <table class="table table-striped table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Investor Name</th>
                                    <th>Email</th>
                                    <th>Contact No</th>
                                    <th>Branch</th>
                                    <th>Investment Preferences</th>
                                    <th class="text-right">Investable Amount</th>
                                    <th class="text-center">Account Active</th>
                                    <th class="text-center">Approval Status</th>
                                    <th class="text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody id="investor-list-body">
                                <?php if (!empty($staff_members)): ?>
                                    <?php foreach ($staff_members as $s): ?>
                                        <tr>
                                            <td>#<?php echo $s['id']; ?></td>
                                            <td><strong><?php echo html_escape($s['name']); ?></strong></td>
                                            <td><?php echo html_escape($s['email']); ?></td>
                                            <td><?php echo html_escape($s['contact_no']); ?></td>
                                            <td>
                                                <?php echo !empty($s['branch_name']) ? html_escape($s['branch_name']) : '<span class="text-muted">N/A</span>'; ?>
                                            </td>
                                            <td>
                                                <?php echo html_escape($s['application_type'] ?? ''); ?><br>
                                                <small><?php echo html_escape($s['application_period'] ?? ''); ?></small>
                                                <?php if (!empty($s['scheme_name'])): ?><br><small>Scheme: <?php echo html_escape($s['scheme_name']); ?></small><?php endif; ?>
                                                <?php if ($s['risk_percent'] !== null): ?><br><small>Risk taken: <?php echo (int) $s['risk_percent']; ?>%</small><?php endif; ?>
                                            </td>
                                            <td class="text-right">
                                                <?php echo number_format((float) ($s['application_amount'] ?? $s['interested_amount'] ?? 0), 2); ?><?php echo ($s['amount_unit'] ?? '') === 'BDT' ? ' BDT' : 'L'; ?>
                                                <?php if (!empty($s['deposit_frequency'])): ?><br><small><?php echo html_escape($s['deposit_frequency']); ?></small><?php endif; ?>
                                            </td>
                                            <td class="text-center">
                                                <?php if ($s['is_active'] == 1): ?>
                                                    <span class="label label-success">Active</span>
                                                <?php else: ?>
                                                    <span class="label label-default">Inactive</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-center">
                                                <?php 
                                                    $statusLabel = 'label-warning';
                                                    if ($s['status'] == 'Approved') {
                                                        $statusLabel = 'label-success';
                                                    } else if ($s['status'] == 'Denied') {
                                                        $statusLabel = 'label-danger';
                                                    }
                                                ?>
                                                <span class="label <?php echo $statusLabel; ?>">
                                                    <?php echo html_escape($s['status']); ?>
                                                </span>
                                            </td>
                                            <td class="text-right">
                                                <?php if ($s['status'] !== 'Approved'): ?>
                                                    <a href="<?php echo site_url('admin/manage_investment/change_staff_status/' . $s['id'] . '/Approved'); ?>" 
                                                       class="btn btn-xs btn-success js-confirm-action" 
                                                       data-message="Approve account and activate user?"
                                                       data-toggle="tooltip" 
                                                       title="Approve">
                                                        <i class="fa fa-check"></i> Approve
                                                    </a>
                                                <?php endif; ?>

                                                <?php if ($s['status'] !== 'Denied'): ?>
                                                    <a href="<?php echo site_url('admin/manage_investment/change_staff_status/' . $s['id'] . '/Denied'); ?>" 
                                                       class="btn btn-xs btn-danger js-confirm-action" 
                                                       data-message="Deny this account?"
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
                                        <td colspan="10" class="text-center text-muted">No investor records found matching your query.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="box-footer clearfix" id="pagination-container">
                        <?php if (!empty($pagination)): ?>
                            <?php echo $pagination; ?>
                        <?php endif; ?>
                    </div>
                </div>

            </div>
        </div>
    </section>
</div>

<script>
$(document).ready(function() {
    var searchTimer;

    function fetchFilteredInvestors(pageUrl) {
        var targetUrl = pageUrl || '<?php echo current_url(); ?>';
        var formData = $('#filter-form').serialize();

        $('#search-loader').show();

        $.ajax({
            url: targetUrl,
            type: 'GET',
            data: formData,
            dataType: 'html',
            success: function(response) {
                var $parsedHtml = $(response);
                
                // Update Table Body and Pagination Container dynamically
                $('#investor-list-body').html($parsedHtml.find('#investor-list-body').html());
                $('#pagination-container').html($parsedHtml.find('#pagination-container').html());

                // Re-initialize tooltips for dynamically injected action buttons
                if ($.fn.tooltip) {
                    $('[data-toggle="tooltip"]').tooltip();
                }
            },
            error: function() {
                console.error('An error occurred while fetching real-time records.');
            },
            complete: function() {
                $('#search-loader').hide();
            }
        });
    }

    // Trigger Realtime Search on Input (Debounced by 300ms)
    $('#search-input').on('keyup input', function() {
        var query = $(this).val();
        
        if (query.length > 0) {
            $('#clear-search-btn').show();
        } else {
            $('#clear-search-btn').hide();
        }

        clearTimeout(searchTimer);
        searchTimer = setTimeout(function() {
            fetchFilteredInvestors();
        }, 300);
    });

    // Clear Search Input Button
    $('#clear-search-btn').on('click', function() {
        $('#search-input').val('');
        $(this).hide();
        fetchFilteredInvestors();
    });

    // Trigger Filter on Branch Selection Change
    $('#branch-select').on('change', function() {
        fetchFilteredInvestors();
    });

    // Handle AJAX Pagination clicks dynamically
    $(document).on('click', '#pagination-container a', function(e) {
        e.preventDefault();
        var pageUrl = $(this).attr('href');
        if (pageUrl && pageUrl !== '#') {
            fetchFilteredInvestors(pageUrl);
        }
    });

    // Action Confirmation Listener using Event Delegation
    $(document).on('click', '.js-confirm-action', function(e) {
        var message = $(this).data('message') || 'Are you sure?';
        if (!confirm(message)) {
            e.preventDefault();
        }
    });
});
</script>