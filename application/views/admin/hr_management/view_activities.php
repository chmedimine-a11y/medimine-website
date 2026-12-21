<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<!DOCTYPE html>
<html>
<head>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
    <style>
        .filter-section {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .activity-entry {
            border-left: 3px solid #007bff;
            padding: 8px 15px;
            margin-bottom: 8px;
            background: #f9f9f9;
            border-radius: 4px;
        }
        .activity-entry .time {
            color: #999;
            font-size: 12px;
        }
        .activity-entry .action {
            font-weight: 500;
        }
    </style>
</head>
<body>

<div class="content-wrapper">
  
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <div class="row">
                            <div class="col-md-6">
                                <h3 class="box-title"><i class="fa fa-list"></i> Activity Logs</h3>
                            </div>
                            <div class="col-md-6 text-right">
                                <span class="label label-info">Total: <?php echo isset($total) ? number_format($total) : 0; ?> activities</span>
                            </div>
                        </div>
                    </div>
                    <div class="box-body">
                        <!-- Filter Section -->
                        <div class="filter-section">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>From Date</label>
                                        <input type="date" class="form-control" id="filter_from_date" value="<?php echo $this->input->get('from_date'); ?>">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>To Date</label>
                                        <input type="date" class="form-control" id="filter_to_date" value="<?php echo $this->input->get('to_date'); ?>">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>&nbsp;</label>
                                        <div>
                                            <button class="btn btn-primary btn-flat" onclick="applyFilters()"><i class="fa fa-search"></i> Search</button>
                                            <button class="btn btn-default btn-flat" onclick="resetFilters()"><i class="fa fa-refresh"></i> Reset</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Activities List -->
                        <?php if (!empty($activities)): ?>
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped table-hover">
                                    <thead>
                                        <tr class="bg-gray-light">
                                            <th>#</th>
                                            <th>Action</th>
                                            <th>Timestamp</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $i = (isset($page) && isset($per_page)) ? (($page - 1) * $per_page) + 1 : 1; ?>
                                        <?php foreach ($activities as $act): ?>
                                            <tr>
                                                <td><?php echo $i++; ?></td>
                                                <td><?php echo html_escape($act['action']); ?></td>
                                                <td>
                                                    <small class="text-muted">
                                                        <i class="fa fa-clock-o"></i> 
                                                        <?php echo date('d M, Y h:i A', strtotime($act['created_at'])); ?>
                                                    </small>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-info text-center">
                                <i class="fa fa-info-circle"></i> No activity logs found.
                            </div>
                        <?php endif; ?>

                        <!-- Pagination -->
                        <?php if (isset($total_pages) && $total_pages > 1): ?>
                        <div class="text-center">
                            <ul class="pagination pagination-sm">
                                <li <?php echo ($page <= 1) ? 'class="disabled"' : ''; ?>>
                                    <a href="#" onclick="changePage(<?php echo $page - 1; ?>)">&laquo;</a>
                                </li>
                                <?php for($i = 1; $i <= $total_pages; $i++): ?>
                                    <li <?php echo ($i == $page) ? 'class="active"' : ''; ?>>
                                        <a href="#" onclick="changePage(<?php echo $i; ?>)"><?php echo $i; ?></a>
                                    </li>
                                <?php endfor; ?>
                                <li <?php echo ($page >= $total_pages) ? 'class="disabled"' : ''; ?>>
                                    <a href="#" onclick="changePage(<?php echo $page + 1; ?>)">&raquo;</a>
                                </li>
                            </ul>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
$(document).ready(function() {
    window.applyFilters = function() {
        var from_date = $('#filter_from_date').val();
        var to_date = $('#filter_to_date').val();
        var url = '<?php echo base_url("admin/newhrcontroller/view_activities"); ?>?';
        if (from_date) url += 'from_date=' + from_date + '&';
        if (to_date) url += 'to_date=' + to_date + '&';
        window.location.href = url;
    };

    window.resetFilters = function() {
        window.location.href = '<?php echo base_url("admin/newhrcontroller/view_activities"); ?>';
    };

    window.changePage = function(page) {
        var url = new URL(window.location.href);
        url.searchParams.set('page', page);
        window.location.href = url.toString();
    };
});
</script>

</body>
</html>