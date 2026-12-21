<style>
    :root {
        --primary: #2563eb;
        --primary-hover: #1d4ed8;
        --success: #10b981;
        --warning: #f59e0b;
        --danger: #ef4444;
        --slate-800: #1e293b;
        --slate-600: #475569;
        --slate-100: #f1f5f9;
        --border: #e2e8f0;
    }

    .dashboard-wrapper {
        padding: 20px;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        background-color: #f8fafc;
    }

    /* Top Action Bar Layout */
    .dashboard-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }
    .header-left-group {
        display: flex;
        align-items: center;
        gap: 16px;
        flex-wrap: wrap;
        flex: 1;
    }
    .dashboard-title {
        font-size: 18px;
        font-weight: 700;
        color: var(--slate-800);
        margin: 0;
        display: flex;
        align-items: center;
        gap: 8px;
        white-space: nowrap;
    }
    
    /* Toolbar Inline Inputs */
    .header-filter-group {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    .branch-select-group, .search-input-group {
        position: relative;
        display: flex;
        align-items: center;
    }
    .branch-select-group .fa-building,
    .search-input-group .fa-search {
        position: absolute;
        left: 10px;
        color: var(--slate-600);
        font-size: 12px;
        pointer-events: none;
    }
    .select-input, .search-input {
        padding: 6px 10px 6px 30px;
        font-size: 12px;
        border: 1px solid var(--border);
        border-radius: 6px;
        outline: none;
        background-color: #ffffff;
        color: var(--slate-800);
        transition: border-color 0.2s;
    }
    .select-input:focus, .search-input:focus {
        border-color: var(--primary);
    }
    .select-input { width: 160px; cursor: pointer; }
    .search-input { width: 200px; }

    .btn-entry {
        background-color: var(--primary);
        color: #fff !important;
        padding: 8px 14px;
        font-size: 13px;
        font-weight: 600;
        border-radius: 6px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: background-color 0.2s ease;
        white-space: nowrap;
    }
    .btn-entry:hover {
        background-color: var(--primary-hover);
    }

    /* Grid Layouts */
    .section-title {
        font-size: 13px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: var(--slate-600);
        margin-bottom: 12px;
    }
    .grid-container {
        display: grid;
        gap: 12px;
        margin-bottom: 24px;
    }
    .grid-4 { grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); }
    .grid-3 { grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); }
    .grid-2 { grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); }

    /* Modern Cards */
    .inv-card {
        background: #ffffff;
        border: 1px solid var(--border);
        border-radius: 8px;
        padding: 14px 16px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        cursor: pointer;
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }
    .inv-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    }
    .inv-card .card-label {
        font-size: 12px;
        font-weight: 500;
        color: var(--slate-600);
        margin-bottom: 4px;
    }
    .inv-card .card-value {
        font-size: 18px;
        font-weight: 700;
        color: var(--slate-800);
        margin: 0;
    }
    .inv-card .card-subtext {
        font-size: 11px;
        color: var(--slate-600);
        margin-top: 2px;
    }
    .inv-card .card-icon {
        font-size: 20px;
        width: 38px;
        height: 38px;
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    /* Icon Accent Backgrounds */
    .icon-pending { background: #fef3c7; color: #d97706; }
    .icon-approved { background: #d1fae5; color: #059669; }
    .icon-denied { background: #fee2e2; color: #dc2626; }
    .icon-total { background: #e0f2fe; color: #0284c7; }

    /* Tables UI */
    .table-panel {
        background: #ffffff;
        border: 1px solid var(--border);
        border-radius: 8px;
        overflow: hidden;
    }
    .panel-header {
        padding: 12px 16px;
        border-bottom: 1px solid var(--border);
        display: flex;
        justify-content: space-between;
        align-items: center;
        background-color: #fafafa;
    }
    .panel-header h5 {
        margin: 0;
        font-size: 13px;
        font-weight: 700;
        color: var(--slate-800);
    }
    .panel-header a {
        font-size: 11px;
        color: var(--primary);
        text-decoration: none;
        font-weight: 600;
    }
    .custom-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 12px;
    }
    .custom-table th {
        background: #f8fafc;
        color: var(--slate-600);
        font-weight: 600;
        text-align: left;
        padding: 8px 12px;
        border-bottom: 1px solid var(--border);
    }
    .custom-table td {
        padding: 10px 12px;
        border-bottom: 1px solid var(--border);
        color: var(--slate-800);
    }
    .custom-table tr:last-child td {
        border-bottom: none;
    }

    /* Status Badges */
    .badge {
        padding: 3px 8px;
        border-radius: 4px;
        font-size: 10px;
        font-weight: 600;
        text-transform: uppercase;
        display: inline-block;
    }
    .badge-pending { background: #fef3c7; color: #92400e; }
    .badge-approved { background: #d1fae5; color: #065f46; }
    .badge-denied { background: #fee2e2; color: #991b1b; }

    .search-loader {
        font-size: 12px;
        color: var(--slate-600);
        display: none;
    }
.dashboard-wrapper .inv-card{border-radius:12px;min-height:108px;padding:20px;border:1px solid transparent;box-shadow:0 3px 14px #183e3b05}.dashboard-wrapper .card-pending{background:linear-gradient(120deg,#fff4d8,#fff9eb);border-color:#f4dfad}.dashboard-wrapper .card-approved{background:linear-gradient(120deg,#dcf3e9,#eff9f4);border-color:#bce1d0}.dashboard-wrapper .card-denied{background:linear-gradient(120deg,#ffe5e6,#fff3f2);border-color:#f2c6c7}.dashboard-wrapper .card-total{background:linear-gradient(120deg,#dcecfb,#edf5fc);border-color:#bbd5eb}.dashboard-wrapper .card-value{font-size:24px;letter-spacing:-.5px}.dashboard-wrapper .card-label{font-weight:600}.dashboard-wrapper .card-icon{width:45px;height:45px;border-radius:12px}.dashboard-wrapper .custom-table th{background:#153f3c;color:#fff}.dashboard-wrapper .grid-2{grid-template-columns:repeat(2,minmax(0,1fr))}@media(max-width:900px){.dashboard-wrapper .grid-2{grid-template-columns:1fr}.dashboard-wrapper .grid-3{grid-template-columns:1fr}.dashboard-wrapper .grid-4{grid-template-columns:repeat(2,minmax(0,1fr))}}@media(max-width:420px){.dashboard-wrapper .grid-4{grid-template-columns:1fr}}@media(prefers-reduced-motion:reduce){.dashboard-wrapper .inv-card{transition:none;transform:none}}

/* Compact, consistently sized summary cards. */
.dashboard-wrapper .grid-4,.dashboard-wrapper .grid-3{grid-template-columns:repeat(4,minmax(0,1fr));gap:12px;align-items:stretch}
.dashboard-wrapper .inv-card{height:96px;min-height:96px;padding:14px 16px;border-radius:10px;gap:10px;box-shadow:none;overflow:hidden}
.dashboard-wrapper .inv-card>div:first-child{min-width:0;flex:1;display:grid;grid-template-rows:16px 25px 14px;gap:3px;align-content:center}
.dashboard-wrapper .inv-card .card-label{font-size:11px;line-height:16px;font-weight:550;margin:0;white-space:nowrap}
.dashboard-wrapper .inv-card .card-value{font-size:clamp(15px,1.3vw,20px);line-height:25px;font-weight:650;letter-spacing:-.45px;white-space:nowrap}
.dashboard-wrapper .inv-card .card-subtext{font-size:10px;line-height:14px;margin:0;white-space:nowrap}
.dashboard-wrapper .inv-card .card-icon{height:34px;width:34px;min-width:34px;border-radius:9px;font-size:15px}
.dashboard-wrapper .inv-card:hover{transform:translateY(-1px);box-shadow:0 3px 12px #183e3b08}
.dashboard-wrapper .section-title{font-size:10px;letter-spacing:1.1px;margin-bottom:10px}
@media(max-width:1100px){.dashboard-wrapper .grid-4,.dashboard-wrapper .grid-3{grid-template-columns:repeat(2,minmax(0,1fr))}.dashboard-wrapper .inv-card .card-value{font-size:19px}}
@media(max-width:500px){.dashboard-wrapper .grid-4,.dashboard-wrapper .grid-3{grid-template-columns:1fr}.dashboard-wrapper .inv-card{height:88px;min-height:88px}.dashboard-wrapper .inv-card .card-value{font-size:20px}}
@media(prefers-reduced-motion:reduce){.dashboard-wrapper .inv-card:hover{transform:none}}
</style>

<div class="content-wrapper" id="ajax-dashboard-container">
    <div class="dashboard-wrapper">
        
        <!-- Header with Filter Controls Beside Title -->
        <div class="dashboard-header">
            <div class="header-left-group">
                <h1 class="dashboard-title">
                    <i class="fa fa-line-chart" style="color: var(--primary);"></i> Investment Overview
                </h1>

                <div class="header-filter-group">
                    <!-- Branch Filter Dropdown -->
                    <div class="branch-select-group">
                        <i class="fa fa-building"></i>
                        <select id="branch-select-filter" class="select-input">
                            <option value="">All Branches</option>
                            <?php if (!empty($branches)): ?>
                                <?php foreach ($branches as $branch): ?>
                                    <option value="<?php echo $branch['id']; ?>" <?php echo (isset($selected_branch) && $selected_branch == $branch['id']) ? 'selected' : ''; ?>>
                                        <?php echo html_escape($branch['branch_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>

                    <!-- Search Input -->
                    <div class="search-input-group">
                        <i class="fa fa-search"></i>
                        <input type="text" id="live-search-input" class="search-input" placeholder="Search investor, phone..." value="<?php echo html_escape($search_query ?? ''); ?>" autocomplete="off">
                    </div>

                    <div class="search-loader" id="dashboard-search-loader">
                        <i class="fa fa-spinner fa-spin"></i>
                    </div>
                </div>
            </div>

            <a href="<?php echo site_url('admin/manage_investment/add_investment'); ?>" class="btn-entry">
                <i class="fa fa-plus-circle"></i> New Entry
            </a>
        </div>

        <!-- Accounts Grid -->
        <div class="section-title">Investor Accounts</div>
        <div class="grid-container grid-4" id="accounts-cards-grid">
            <div class="inv-card card-pending" onclick="location.href='<?php echo site_url('admin/manage_investment/staff_list/pending'); ?>'">
                <div>
                    <div class="card-label">Pending Accounts</div>
                    <div class="card-value"><?php echo html_escape($pending_account ?? 0); ?></div>
                </div>
                <div class="card-icon icon-pending"><i class="fa fa-user-clock"></i></div>
            </div>

            <div class="inv-card card-approved" onclick="location.href='<?php echo site_url('admin/manage_investment/staff_list/approved'); ?>'">
                <div>
                    <div class="card-label">Approved Accounts</div>
                    <div class="card-value"><?php echo html_escape($approved_account ?? 0); ?></div>
                </div>
                <div class="card-icon icon-approved"><i class="fa fa-user-check"></i></div>
            </div>

            <div class="inv-card card-denied" onclick="location.href='<?php echo site_url('admin/manage_investment/staff_list/denied'); ?>'">
                <div>
                    <div class="card-label">Denied Accounts</div>
                    <div class="card-value"><?php echo html_escape($denied_account ?? 0); ?></div>
                </div>
                <div class="card-icon icon-denied"><i class="fa fa-user-times"></i></div>
            </div>

            <div class="inv-card card-total">
                <div>
                    <div class="card-label">Total Investors</div>
                    <div class="card-value"><?php echo html_escape($total_investors ?? 0); ?></div>
                </div>
                <div class="card-icon icon-total"><i class="fa fa-users"></i></div>
            </div>
        </div>

        <!-- Financial Summary Grid -->
        <div class="section-title">Financial Summary</div>
        <div class="grid-container grid-3" id="financial-cards-grid">
            <div class="inv-card card-pending" onclick="location.href='<?php echo site_url('admin/manage_investment/investments/pending'); ?>'">
                <div>
                    <div class="card-label">Pending Investments</div>
                    <div class="card-value">৳ <?php echo number_format($pending_investment->total_amount ?? 0, 2); ?></div>
                    <div class="card-subtext"><?php echo html_escape($pending_investment->total_count ?? 0); ?> Records Waiting</div>
                </div>
                <div class="card-icon icon-pending"><i class="fa fa-hourglass-half"></i></div>
            </div>

            <div class="inv-card card-approved" onclick="location.href='<?php echo site_url('admin/manage_investment/investments/approved'); ?>'">
                <div>
                    <div class="card-label">Successful Investments</div>
                    <div class="card-value">৳ <?php echo number_format($successful_investment->total_amount ?? 0, 2); ?></div>
                    <div class="card-subtext"><?php echo html_escape($successful_investment->total_count ?? 0); ?> Approved Entries</div>
                </div>
                <div class="card-icon icon-approved"><i class="fa fa-check-circle"></i></div>
            </div>

            <div class="inv-card card-denied" onclick="location.href='<?php echo site_url('admin/manage_investment/investments/denied'); ?>'">
                <div>
                    <div class="card-label">Denied Investments</div>
                    <div class="card-value">৳ <?php echo number_format($denied_investment->total_amount ?? 0, 2); ?></div>
                    <div class="card-subtext"><?php echo html_escape($denied_investment->total_count ?? 0); ?> Rejected Entries</div>
                </div>
                <div class="card-icon icon-denied"><i class="fa fa-times-circle"></i></div>
            </div>
        </div>

        <!-- Recent Tables Section -->
        <div class="grid-container grid-2" id="dashboard-tables-container">
            
            <!-- Recent Pending Applications -->
            <div class="table-panel">
                <div class="panel-header">
                    <h5>Recent Investor Applications (Pending)</h5>
                    <a href="<?php echo site_url('admin/manage_investment/staff_list/pending'); ?>">View All</a>
                </div>
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Contact</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody id="pending-investors-tbody">
                        <?php if (!empty($recent_pending_investors)): ?>
                            <?php foreach ($recent_pending_investors as $investor): ?>
                                <tr>
                                    <td><strong><?php echo html_escape($investor['name']); ?></strong></td>
                                    <td><?php echo html_escape($investor['contact_no']); ?></td>
                                    <td><span class="badge badge-pending">Pending</span></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="3" style="text-align: center; color: var(--slate-600);">No pending applications</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Recent Investments -->
            <div class="table-panel">
                <div class="panel-header">
                    <h5>Recent Investments</h5>
                    <a href="<?php echo site_url('admin/manage_investment/investments/pending'); ?>">View All</a>
                </div>
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>Investor</th>
                            <th>Amount</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody id="recent-investments-tbody">
                        <?php if (!empty($recent_investments)): ?>
                            <?php foreach ($recent_investments as $inv): ?>
                                <tr>
                                    <td><strong><?php echo html_escape($inv['staff_name']); ?></strong></td>
                                    <td>৳ <?php echo number_format($inv['investment_amount'], 2); ?></td>
                                    <td>
                                        <span class="badge badge-<?php echo strtolower($inv['status']); ?>">
                                            <?php echo html_escape($inv['status']); ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="3" style="text-align: center; color: var(--slate-600);">No recent records found</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </div>

    </div>
</div>

<script>
$(document).ready(function() {
    var searchTimer;

    function fetchFilteredData() {
        var searchQuery = $('#live-search-input').val();
        var branchId = $('#branch-select-filter').val();

        $('#dashboard-search-loader').show();

        $.ajax({
            url: '<?php echo current_url(); ?>',
            type: 'GET',
            data: { 
                search: searchQuery,
                branch_id: branchId 
            },
            dataType: 'html',
            success: function(response) {
                var $parsed = $(response);
                
                // Update summary cards based on selected branch/search filters
                $('#accounts-cards-grid').html($parsed.find('#accounts-cards-grid').html());
                $('#financial-cards-grid').html($parsed.find('#financial-cards-grid').html());

                // Update table bodies
                $('#pending-investors-tbody').html($parsed.find('#pending-investors-tbody').html());
                $('#recent-investments-tbody').html($parsed.find('#recent-investments-tbody').html());
            },
            error: function() {
                console.error('Filter request failed.');
            },
            complete: function() {
                $('#dashboard-search-loader').hide();
            }
        });
    }

    // Event handlers for filtering
    $(document).on('keyup input', '#live-search-input', function() {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(fetchFilteredData, 300);
    });

    $(document).on('change', '#branch-select-filter', function() {
        clearTimeout(searchTimer);
        fetchFilteredData();
    });
});
</script>