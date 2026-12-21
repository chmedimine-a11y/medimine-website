<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Branch Expense Report</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            font-size: 13px;
        }
        .content-wrapper {
            padding: 15px;
        }
        .container-fluid {
            max-width: 100%;
            margin: 0 auto;
        }
        .expense-card {
            background: #fff;
            border-radius: 5px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            padding: 15px;
            margin-bottom: 15px;
        }
        .filter-section {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 15px;
            overflow: hidden;
        }
        .table-responsive {
            overflow-x: auto;
            overflow-y: visible;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }
        .table th {
            background: #2c3e50;
            color: #ffffff;
            padding: 8px 10px;
            text-align: left;
            font-weight: 600;
            border: 1px solid #34495e;
        }
        .table td {
            padding: 6px 10px;
            border: 1px solid #dee2e6;
            vertical-align: middle;
        }
        .table tbody tr:nth-child(even) {
            background: #f8f9fa;
        }
        .table tbody tr:hover {
            background: #e8f0fe;
        }
        .table tfoot {
            background: #f8f9fa;
            font-weight: bold;
        }
        .table tfoot td {
            padding: 8px 10px;
            border: 1px solid #dee2e6;
        }
        .badge-category {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 11px;
            background: #3498db;
            color: #fff;
        }
        .badge-category-info {
            background: #3498db;
        }
        .badge-custom {
            background: #e67e22;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        .text-muted {
            color: #6c757d;
        }
        .text-left {
            text-align: left;
        }
        .btn {
            display: inline-block;
            padding: 5px 12px;
            font-size: 12px;
            font-weight: normal;
            line-height: 1.5;
            text-align: center;
            text-decoration: none;
            border: 1px solid transparent;
            border-radius: 3px;
            cursor: pointer;
            vertical-align: middle;
        }
        .btn-sm {
            padding: 3px 8px;
            font-size: 11px;
        }
        .btn-primary {
            background: #007bff;
            color: #fff;
            border-color: #007bff;
        }
        .btn-primary:hover {
            background: #0069d9;
        }
        .btn-info {
            background: #17a2b8;
            color: #fff;
            border-color: #17a2b8;
        }
        .btn-info:hover {
            background: #138496;
        }
        .btn-warning {
            background: #ffc107;
            color: #212529;
            border-color: #ffc107;
        }
        .btn-warning:hover {
            background: #e0a800;
        }
        .btn-danger {
            background: #dc3545;
            color: #fff;
            border-color: #dc3545;
        }
        .btn-danger:hover {
            background: #c82333;
        }
        .btn-success {
            background: #28a745;
            color: #fff;
            border-color: #28a745;
        }
        .btn-success:hover {
            background: #218838;
        }
        .btn-secondary {
            background: #6c757d;
            color: #fff;
            border-color: #6c757d;
        }
        .btn-secondary:hover {
            background: #5a6268;
        }
        .btn-block {
            display: block;
            width: 100%;
        }
        .form-control {
            display: block;
            width: 100%;
            padding: 5px 10px;
            font-size: 13px;
            line-height: 1.5;
            color: #495057;
            background: #fff;
            border: 1px solid #ced4da;
            border-radius: 3px;
        }
        .form-group {
            margin-bottom: 10px;
        }
        .filter-label {
            display: block;
            font-weight: 600;
            font-size: 12px;
            color: #495057;
            margin-bottom: 3px;
        }
        .row {
            margin: 0 -10px;
            overflow: hidden;
        }
        .col-md-3 {
            float: left;
            width: 25%;
            padding: 0 10px;
            box-sizing: border-box;
        }
        .col-md-4 {
            float: left;
            width: 33.333%;
            padding: 0 10px;
            box-sizing: border-box;
        }
        .col-md-6 {
            float: left;
            width: 50%;
            padding: 0 10px;
            box-sizing: border-box;
        }
        .col-md-12 {
            float: left;
            width: 100%;
            padding: 0 10px;
            box-sizing: border-box;
        }
        .summary-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
            padding: 12px 15px;
            border-radius: 5px;
            margin-bottom: 10px;
            overflow: hidden;
        }
        .summary-card h3 {
            font-size: 13px;
            font-weight: normal;
            opacity: 0.9;
            margin: 0 0 3px 0;
        }
        .summary-card .amount {
            font-size: 22px;
            font-weight: bold;
        }
        .summary-card-purple {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }
        .summary-card-blue {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }
        .pagination-container {
            margin-top: 15px;
            overflow: hidden;
        }
        .pagination {
            display: inline-block;
            padding: 0;
            margin: 0;
            list-style: none;
            float: right;
        }
        .pagination li {
            display: inline;
        }
        .pagination li a {
            float: left;
            padding: 5px 12px;
            text-decoration: none;
            color: #007bff;
            border: 1px solid #dee2e6;
            margin-left: -1px;
            font-size: 13px;
        }
        .pagination li a:hover {
            background: #e9ecef;
        }
        .pagination li.active a {
            background: #007bff;
            color: #fff;
            border-color: #007bff;
        }
        .pagination li.disabled a {
            color: #6c757d;
            pointer-events: none;
            cursor: default;
        }
        .pagination-info {
            float: left;
            padding: 5px 0;
            font-size: 13px;
            color: #6c757d;
        }
        .expand-icon {
            cursor: pointer;
            display: inline-block;
            margin-left: 3px;
            color: #007bff;
        }
        .sub-items-container {
            display: none;
        }
        .sub-items-container.show {
            display: table-row-group;
        }
        .sub-items-container table {
            background: #f8f9fa;
            margin: 0;
        }
        .sub-items-container table th {
            background: #e9ecef;
            color: #333;
            font-size: 11px;
            padding: 4px 8px;
        }
        .sub-items-container table td {
            padding: 4px 8px;
            font-size: 11px;
        }
        .attachment-link {
            color: #007bff;
            text-decoration: none;
            font-size: 11px;
        }
        .attachment-link:hover {
            text-decoration: underline;
        }
        .no-data {
            text-align: center;
            padding: 30px 0;
            color: #6c757d;
        }
        .no-data i {
            font-size: 30px;
            display: block;
            margin-bottom: 10px;
        }
        .header-title {
            overflow: hidden;
            padding: 0 0 15px 0;
        }
        .header-title h2 {
            float: left;
            font-size: 18px;
            color: #2c3e50;
        }
        .header-title .total-box {
            background: #e8f5e9;
            border: 1px solid #c8e6c9;
            padding: 5px 15px;
            border-radius: 5px;
            display: inline-block;
            margin-left: 10px;
        }
        .header-title .total-box .label {
            font-size: 11px;
            color: #2e7d32;
            font-weight: bold;
            text-transform: uppercase;
        }
        .header-title .total-box .amount {
            font-size: 20px;
            color: #2e7d32;
            font-weight: bold;
            margin-left: 5px;
        }
        .header-buttons {
            float: right;
        }
        .header-buttons .btn {
            margin-left: 5px;
        }
        .mt-2 {
            margin-top: 10px;
        }
        .mb-3 {
            margin-bottom: 15px;
        }
        .mb-4 {
            margin-bottom: 20px;
        }
        .mr-2 {
            margin-right: 10px;
        }
        .mt-3 {
            margin-top: 15px;
        }
        .clearfix {
            clear: both;
        }
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
           
            z-index: 1000;
            margin-top: 30px;
        }
        .modal.show {
            display: block;
        }
        .modal-dialog {
            position: relative;
            width: 90%;
            max-width: 700px;
            margin: 50px auto;
        }
        .modal-content {
            background: #fff;
            border-radius: 5px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
        }
        .modal-header {
            padding: 12px 20px;
            border-bottom: 1px solid #dee2e6;
            overflow: hidden;

        }
        .modal-header h5 {
            float: left;
            font-size: 16px;
            margin: 0;
        }
        .modal-header .close {
            float: right;
            font-size: 24px;
            background: none;
            border: none;
            cursor: pointer;
            color: #000;
            opacity: 0.5;
        }
        .modal-header .close:hover {
            opacity: 1;
        }
        .modal-body {
            padding: 20px;
            max-height: 500px;
            overflow-y: auto;
        }
        .modal-footer {
            padding: 12px 20px;
            border-top: 1px solid #dee2e6;
            text-align: right;
        }
        .alert {
            padding: 10px 15px;
            border-radius: 3px;
            margin-bottom: 10px;
        }
        .alert-danger {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .filter-badge {
            display: inline-block;
            background: #28a745;
            color: #fff;
            padding: 2px 10px;
            border-radius: 12px;
            font-size: 11px;
            margin-left: 10px;
        }
        @media print {
            .filter-section, .header-buttons, .pagination-container {
                display: none !important;
            }
        }
        @media (max-width: 768px) {
            .col-md-3, .col-md-4, .col-md-6 {
                float: none;
                width: 100%;
                padding: 0 10px;
            }
            .header-title h2 {
                float: none;
                text-align: center;
            }
            .header-title .total-box {
                display: block;
                margin: 5px auto;
                text-align: center;
            }
            .header-buttons {
                float: none;
                text-align: center;
                margin-top: 10px;
            }
            .pagination {
                float: none;
                text-align: center;
            }
            .pagination-info {
                float: none;
                text-align: center;
            }
            .table {
                font-size: 11px;
            }
            .table th, .table td {
                padding: 4px 6px;
            }
        }
    </style>
</head>
<body>
    <div class="content-wrapper">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="expense-card">

                        <!-- Header -->
                        <div class="header-title">
                            
                            <div class="header-buttons">
                               <!-- <button onclick="window.print()" class="btn btn-info">🖨 Print</button>-->
                                <button onclick="exportToExcel()" class="btn btn-success">📊 Export Excel</button>
                            </div>
                        </div>

                        <!-- Filter Section -->
                        <div class="filter-section">
                            <form id="filterForm" method="GET" action="<?php echo base_url('admin/branch_expense/report'); ?>">
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="filter-label">From Date</label>
                                            <input type="date" name="from_date" class="form-control" 
                                                   value="<?php echo isset($_GET['from_date']) ? $_GET['from_date'] : ''; ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="filter-label">To Date Expense: <span style="color: green;">BDT <?php echo number_format($filtered_total_with_subitems ?? $total_expenses_with_subitems ?? $total_expenses ?? 0, 2); ?></span></label>
                                            <input type="date" name="to_date" class="form-control" 
                                                   value="<?php echo isset($_GET['to_date']) ? $_GET['to_date'] : ''; ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="filter-label">Category</label>
                                            <select name="category_filter" class="form-control">
                                                <option value="">All Categories</option>
                                                <?php if(!empty($categories)): ?>
                                                    <?php foreach($categories as $category): ?>
                                                        <option value="<?php echo $category['id']; ?>" 
                                                            <?php echo (isset($_GET['category_filter']) && $_GET['category_filter'] == $category['id']) ? 'selected' : ''; ?>>
                                                            <?php echo $category['category_name']; ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                <?php endif; ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="filter-label">&nbsp;</label>
                                            <button type="submit" class="btn btn-primary btn-block">Apply Filters</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-12">
                                        <a href="<?php echo base_url('admin/branch_expense/report'); ?>" class="btn btn-secondary">Reset Filters</a>
                                    </div>
                                </div>
                            </form>
                        </div>

                    

                        <!-- Expense Table -->
                      <div class="table-responsive">
    <style>
        /* Modern Compact Table Styles */
        #expenseTable {
            font-size: 13px;
            color: #334155;
            border-collapse: separate;
            border-spacing: 0;
            width: 100%;
            background-color: #ffffff;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1);
            border-radius: 6px;
            overflow: hidden;
        }

        #expenseTable thead th {
            background-color: #1e293b !important;
            color: #f8fafc !important;
            font-weight: 600;
            font-size: 13px;
            letter-spacing: 0.3px;
            padding: 8px 12px; /* Reduced vertical header padding */
            border: none;
            vertical-align: middle;
        }

        #expenseTable tbody tr.parent-row {
            transition: background-color 0.15s ease;
        }

        #expenseTable tbody tr.parent-row:hover {
            background-color: #f1f5f9;
        }

        #expenseTable td {
            padding: 6px 12px; /* Compact cell padding */
            vertical-align: middle;
            border-top: 1px solid #e2e8f0;
        }

        /* Reduced Width Category Badge */
        .category-badge {
            display: inline-block;
            max-width: 110px;
            padding: 2px 6px;
            background-color: #e0f2fe;
            color: #0369a1;
            font-size: 12px;
            font-weight: 600;
            border-radius: 4px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            vertical-align: middle;
        }

        .doc-indicator {
            display: inline-flex;
            align-items: center;
            padding: 1px 5px;
            background-color: #dcfce7;
            color: #15803d;
            font-size: 11px;
            font-weight: 600;
            border-radius: 4px;
            margin-top: 2px;
        }

        .sub-count-tag {
            display: inline-block;
            font-size: 11px;
            color: #64748b;
            background-color: #f1f5f9;
            padding: 1px 6px;
            border-radius: 10px;
            margin-top: 2px;
        }

        /* Compact Nested Table */
        .sub-items-wrapper {
            background-color: #f8fafc;
            padding: 8px 16px;
            border-bottom: 1px solid #e2e8f0;
        }

        .sub-table {
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 4px;
            overflow: hidden;
            font-size: 12px;
        }

        .sub-table thead th {
            background-color: #e2e8f0 !important;
            color: #334155 !important;
            font-weight: 600;
            font-size: 12px;
            padding: 5px 10px;
        }

        .sub-table td {
            padding: 4px 10px; /* Reduced sub-item row height */
            border-top: 1px solid #f1f5f9;
        }

        /* Compact Action Buttons */
        .btn-action-icon {
            border: none;
            background: #f1f5f9;
            color: #475569;
            width: 26px;
            height: 26px;
            padding: 0;
            font-size: 12px;
            border-radius: 4px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
            cursor: pointer;
        }

        .btn-action-icon:hover {
            background: #e2e8f0;
            color: #0f172a;
        }

        .btn-action-danger:hover {
            background: #fee2e2;
            color: #dc2626;
        }

        .attachment-link {
            color: #2563eb;
            font-weight: 500;
            text-decoration: none;
        }

        .attachment-link:hover {
            text-decoration: underline;
        }

        .no-data-box {
            padding: 24px 16px;
            text-align: center;
            color: #64748b;
        }

        .no-data-box p {
            margin: 4px 0 0;
            font-size: 14px;
        }
    </style>

    <table class="table" id="expenseTable">
        <thead>
            <tr>
                <th style="width:40px;" class="text-center">#</th>
                <th style="width:120px;" class="text-left">Category</th>
                <th style="width:120px;" class="text-left">Title</th>
               
                <th style="width:120px;" class="text-center">Date</th>
                <th style="width:160px;" class="text-left">Submitted By</th>
                <th style="width: 120px; " class="text-left">Documents</th>
                 <th style="width:160px;" class="text-right">Amount</th>
                <th style="width:90px;" class="text-center">Actions</th>

                 
            </tr>
        </thead>
        <tbody>
            <?php if(!empty($expense_list)): ?>
                <?php 
                $counter = ($pagination['current_page'] - 1) * $pagination['per_page'] + 1;
                $grand_total_with_subitems = 0;
                ?>
                <?php foreach($expense_list as $expense): ?>
                    <?php 
                    // Fetch sub-items
                    $this->db->select('*');
                    $this->db->where('branch_expense_id', $expense['id']);
                    $sub_items = $this->db->get('additional_branch_expense')->result_array();
                    $has_sub_items = !empty($sub_items);
                    
                    // Check if any sub-item has document attached
                    $has_documents = false;
                    if($has_sub_items) {
                        foreach($sub_items as $sub_item) {
                            if(!empty($sub_item['documents'])) {
                                $has_documents = true;
                                break;
                            }
                        }
                    }
                    
                    // Calculations
                    $parent_amount = floatval($expense['expense_amount'] ?? 0);
                    $sub_total = array_sum(array_column($sub_items, 'expense_amount'));
                    
                    // Combined Total Amount
                    $calculated_row_amount = $parent_amount + $sub_total;
                    $grand_total_with_subitems += $calculated_row_amount;
                    ?>
                    
                    <!-- Parent Row -->
                    <tr class="parent-row" data-expense-id="<?php echo $expense['id']; ?>">
                        <td class="text-center font-weight-bold" style="color:#64748b;">
                            <?php echo $counter++; ?>
                        </td>
                        <td>
                            <div class="category-badge" title="<?php echo htmlspecialchars($expense['category_name']); ?>">
                                <?php echo htmlspecialchars($expense['category_name']); ?>
                            </div>
                            <div>
                               
                                <?php if($has_sub_items): ?>
                                    <span class="sub-count-tag">
                                         <?php echo count($sub_items); ?> sub
                                    </span>
                                <?php endif; ?>
                            </div>
                        </td>

                        <td class="text-left"><strong><?php echo htmlspecialchars($expense['title'] ?? 'Untitled'); ?></strong></td>
                       
                        <td class="text-center" style="color:#475569; font-weight: 500; text-align: left;">
                            <?php echo date('d M, Y', strtotime($expense['expense_date'] ?? date('Y-m-d'))); ?>
                        </td>
                        <td class="text-left">
                            <?php if(!empty($expense['staff_name'])): ?>
                                <strong style="color:#334155;"><?php echo htmlspecialchars($expense['staff_name']); ?></strong>
                            <?php else: ?>
                                <span class="text-muted" style="font-style:italic;">System</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-left"> <?php if(!empty($expense['documents'])): ?>
                                                        <a href="<?php echo base_url('uploads/expense_documents/' . $expense['documents']); ?>" 
                                                           target="_blank" class="attachment-link">📎 View</a>
                                                    <?php else: ?>
                                                        <span class="text-muted" style="font-size:11px;">No document</span>
                                                    <?php endif; ?></td>

                                                     <td class="text-left">
                            <strong style="font-size:14px; color:#0f172a;">BDT <?php echo number_format($calculated_row_amount, 2); ?></strong>
                            <?php if($parent_amount == 0 && $sub_total > 0): ?>
                                <div style="font-size:10px; color:#64748b;">(Sub-items only)</div>
                            <?php endif; ?>
                        </td>

                        <td class="text-center">
                            <button class="btn btn-info btn-sm btn-action-icon" title="View Details" onclick="viewExpense(<?php echo $expense['id']; ?>)">👁</button>
                        </td>
                    </tr>
                    
                    <!-- Sub Items Rows -->
                    <?php if($has_sub_items): ?>
                        <tr class="sub-items-container" id="sub-items-<?php echo $expense['id']; ?>">
                            <td colspan="6" style="padding:0; border-top:none;">
                                <div class="sub-items-wrapper">
                                    <table class="table sub-table m-0">
                                        <thead>
                                            <tr>
                                                <th style="width:35px;" class="text-center">#</th>
                                                <th class="text-left">Item Name</th>
                                                <th style="width:140px;" class="text-right">Amount</th>
                                                <th style="width:140px;" class="text-left">Attachment</th>
                                                <th style="width:80px;" class="text-center">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php 
                                            $sub_counter = 1;
                                            foreach($sub_items as $sub_item): 
                                            ?>
                                                <tr>
                                                    <td class="text-center text-muted"><?php echo $sub_counter++; ?></td>
                                                    <td style="font-weight: 500; color:#1e293b;"><?php echo htmlspecialchars($sub_item['item_name']); ?></td>
                                                    <td class="text-right font-weight-bold" style="color:#0f172a;">BDT <?php echo number_format($sub_item['expense_amount'] ?? 0, 2); ?></td>
                                                    <td>
                                                        <?php if(!empty($sub_item['documents'])): ?>
                                                            <a href="<?php echo base_url('uploads/expense_documents/' . $sub_item['documents']); ?>" 
                                                               target="_blank" class="attachment-link">📎 View File</a>
                                                        <?php else: ?>
                                                            <span class="text-muted" style="font-size:11px;">No attachment</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td class="text-center">
                                                        <button class="btn btn-info btn-sm btn-action-icon" title="Edit Item" onclick="editSubItem(<?php echo $sub_item['id']; ?>)">✎</button>
                                                        <button class="btn btn-danger btn-sm btn-action-icon btn-action-danger" title="Delete Item" onclick="deleteSubItem(<?php echo $sub_item['id']; ?>)">✕</button>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                        <tfoot>
                                            <tr style="background:#f1f5f9; font-weight:bold; color:#334155;">
                                                <td colspan="2" class="text-right">Sub-Total:</td>
                                                <td class="text-right" style="color:#0f172a; font-size:13px;">BDT <?php echo number_format($sub_total, 2); ?></td>
                                                <td colspan="2"></td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6">
                        <div class="no-data-box">
                            <span style="font-size:28px; display:block; margin-bottom:4px;">📭</span>
                            <p style="font-weight: 600; color:#334155;">No expense records found.</p>
                            <span style="font-size:12px; color:#94a3b8;">Try adjusting your filters or add new expenses.</span>
                        </div>
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
        <tfoot>
            <tr style="background:#0f172a; color:#ffffff; font-weight:bold;">
                <td colspan="2" class="text-right" style="color:#ffffff; font-size:14px; padding:10px 12px;">GRAND TOTAL:</td>
                <td class="text-right" style="color:#38bdf8; font-size:15px; padding:10px 12px;">
                    BDT <?php echo number_format($grand_total_with_subitems ?? 0, 2); ?>
                </td>
                <td colspan="3" style="color:#ffffff;"></td>
            </tr>
        </tfoot>
    </table>
</div>

                        <!-- Pagination -->
                        <?php if(!empty($pagination) && $pagination['total_pages'] > 1): ?>
                            <div class="pagination-container">
                                <div class="pagination-info">
                                    Showing <?php echo (($pagination['current_page'] - 1) * $pagination['per_page'] + 1); ?> 
                                    to <?php echo min($pagination['current_page'] * $pagination['per_page'], $pagination['total_rows']); ?> 
                                    of <?php echo $pagination['total_rows']; ?> entries
                                </div>
                                <ul class="pagination">
                                    <?php if($pagination['current_page'] > 1): ?>
                                        <li><a href="<?php echo $pagination['base_url'] . '?page=1' . $pagination['query_string']; ?>">«</a></li>
                                        <li><a href="<?php echo $pagination['base_url'] . '?page=' . ($pagination['current_page'] - 1) . $pagination['query_string']; ?>">‹</a></li>
                                    <?php endif; ?>
                                    
                                    <?php 
                                    $start_page = max(1, $pagination['current_page'] - 2);
                                    $end_page = min($pagination['total_pages'], $pagination['current_page'] + 2);
                                    
                                    if($start_page > 1): ?>
                                        <li class="disabled"><a>…</a></li>
                                    <?php endif; ?>
                                    
                                    <?php for($i = $start_page; $i <= $end_page; $i++): ?>
                                        <li class="<?php echo ($i == $pagination['current_page']) ? 'active' : ''; ?>">
                                            <a href="<?php echo $pagination['base_url'] . '?page=' . $i . $pagination['query_string']; ?>">
                                                <?php echo $i; ?>
                                            </a>
                                        </li>
                                    <?php endfor; ?>
                                    
                                    <?php if($end_page < $pagination['total_pages']): ?>
                                        <li class="disabled"><a>…</a></li>
                                    <?php endif; ?>
                                    
                                    <?php if($pagination['current_page'] < $pagination['total_pages']): ?>
                                        <li><a href="<?php echo $pagination['base_url'] . '?page=' . ($pagination['current_page'] + 1) . $pagination['query_string']; ?>">›</a></li>
                                        <li><a href="<?php echo $pagination['base_url'] . '?page=' . $pagination['total_pages'] . $pagination['query_string']; ?>">»</a></li>
                                    <?php endif; ?>
                                </ul>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- View Expense Modal -->
    <div class="modal" id="viewExpenseModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5>Expense Details</h5>
                    <button class="close" onclick="closeModal()">&times;</button>
                </div>
                <div class="modal-body" id="expenseDetailsBody">
                    <div class="text-center">Loading...</div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" onclick="closeModal()">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // ============================================
        // PURE JAVASCRIPT - NO JQUERY REQUIRED
        // ============================================

        // Toggle sub-items visibility
        function toggleSubItems(expenseId) {
            var container = document.getElementById('sub-items-' + expenseId);
            var icon = container.previousElementSibling.querySelector('.expand-icon');
            
            if (container.classList.contains('show')) {
                container.classList.remove('show');
                if (icon) icon.innerHTML = '▶';
            } else {
                container.classList.add('show');
                if (icon) icon.innerHTML = '▼';
            }
        }

        // Open modal
        function openModal() {
            document.getElementById('viewExpenseModal').classList.add('show');
            document.body.style.overflow = 'hidden';
        }

        // Close modal
        function closeModal() {
            document.getElementById('viewExpenseModal').classList.remove('show');
            document.body.style.overflow = 'auto';
        }

        // Close modal on background click
        document.addEventListener('click', function(e) {
            var modal = document.getElementById('viewExpenseModal');
            if (e.target === modal) {
                closeModal();
            }
        });

        // View expense details
        function viewExpense(id) {
            openModal();
            var body = document.getElementById('expenseDetailsBody');
            body.innerHTML = '<div class="text-center" style="padding: 20px;">Loading expense details...</div>';
            
            var xhr = new XMLHttpRequest();
            xhr.open('GET', '<?php echo base_url("admin/branch_expense/get_expense_details"); ?>/' + id, true);
            xhr.onload = function() {
                if (xhr.status === 200) {
                    try {
                        var response = JSON.parse(xhr.responseText);
                        if (response.status === 'success') {
                            var exp = response.expense;
                            var items = response.sub_items || [];
                            var parentAmt = parseFloat(exp.expense_amount || 0);
                            var subTotal = parseFloat(response.sub_total || 0);
                            var grandTotal = parentAmt + subTotal;

                            var html = '';
                            html += '<div style="font-family: Arial, sans-serif; padding: 5px;">';
                            
                            // Header with Total
                            html += '<div style="border-bottom: 2px solid #2c3e50; padding-bottom: 10px; margin-bottom: 15px; overflow:hidden;">';
                            html += '  <div style="float:left;">';
                            html += '    <h3 style="margin:0; color:#2c3e50;">EXPENSE DETAILS</h3>';
                            html += '    <p style="margin:3px 0 0; color:#777; font-size:12px;">Invoice #: EXP-' + exp.id + '</p>';
                            html += '  </div>';
                            html += '  <div style="float:right; text-align:right; background:#e8f5e9; padding:8px 15px; border-radius:5px;">';
                            html += '    <small style="display:block; color:#2e7d32; font-weight:bold; text-transform:uppercase; font-size:10px;">Total Amount</small>';
                            html += '    <strong style="font-size:20px; color:#2e7d32;">BDT ' + grandTotal.toFixed(2) + '</strong>';
                            html += '  </div>';
                            html += '</div>';

                            // Info Row
                            html += '<div style="margin-bottom:15px; overflow:hidden;">';
                            html += '  <div style="float:left; width:50%;">';
                            html += '    <p style="margin:3px 0;"><strong>Date:</strong> ' + formatDate(exp.expense_date) + '</p>';
                            html += '    <p style="margin:3px 0;"><strong>Category:</strong> ' + (exp.category_name || 'Custom Item') + '</p>';
                            html += '  </div>';
                            html += '  <div style="float:right; width:50%; text-align:right;">';
                            html += '    <p style="margin:3px 0;"><strong>Created By:</strong> ' + (exp.staff_name || 'System') + '</p>';
                            if (exp.staff_employee_id) {
                                html += '    <p style="margin:3px 0;"><strong>Staff ID:</strong> ' + exp.staff_employee_id + '</p>';
                            }
                            html += '  </div>';
                            html += '</div>';

                            // Description
                            if (exp.description) {
                                html += '<div style="background:#f8f9fa; border-left: 4px solid deepskyblue; padding: 10px 15px; margin-bottom:15px;">';
                                html += '  <strong>Description:</strong><br>';
                                html += '  <span style="color:#555;">' + htmlspecialchars(exp.description) + '</span>';
                                html += '</div>';
                            }

                            // Document
                            if (exp.documents) {
                                html += '<div style="margin-bottom:15px;">';
                                html += '  <strong>Main Document:</strong> <a href="<?php echo base_url("uploads/expense_documents/"); ?>' + exp.documents + '" target="_blank" style="color:#007bff;text-decoration:none;">📎 View File</a>';
                                html += '</div>';
                            }

                            // Items Table
                            if (parentAmt > 0 || items.length > 0) {
                                html += '<table style="width:100%; border-collapse:collapse; font-size:12px; margin-top:10px;">';
                                html += '  <thead>';
                                html += '    <tr style="background:#2c3e50; color:#fff;">';
                                html += '      <th style="padding:6px 10px; border:1px solid #34495e; text-align:center; width:40px;">#</th>';
                                html += '      <th style="padding:6px 10px; border:1px solid #34495e; text-align:left;">Item Details</th>';
                                html += '      <th style="padding:6px 10px; border:1px solid #34495e; text-align:right; width:130px;">Amount</th>';
                                html += '    </tr>';
                                html += '  </thead>';
                                html += '  <tbody>';

                                var rowCounter = 1;

                                // Parent Item
                                if (parentAmt > 0) {
                                    html += '  <tr>';
                                    html += '    <td style="padding:5px 8px; border:1px solid #ddd; text-align:center;">' + (rowCounter++) + '</td>';
                                    html += '    <td style="padding:5px 8px; border:1px solid #ddd;"><strong>' + htmlspecialchars(exp.title || 'Main Expense') + '</strong> (Base Expense)</td>';
                                    html += '    <td style="padding:5px 8px; border:1px solid #ddd; text-align:right;">BDT ' + parentAmt.toFixed(2) + '</td>';
                                    html += '  </tr>';
                                }

                                // Sub Items
                                items.forEach(function(sub) {
                                    var subDoc = sub.documents ? ' <a href="<?php echo base_url("uploads/expense_documents/"); ?>' + sub.documents + '" target="_blank" style="font-size:10px;color:#007bff;">[📎]</a>' : '';
                                    html += '  <tr>';
                                    html += '    <td style="padding:5px 8px; border:1px solid #ddd; text-align:center;">' + (rowCounter++) + '</td>';
                                    html += '    <td style="padding:5px 8px; border:1px solid #ddd;">' + htmlspecialchars(sub.item_name || 'N/A') + subDoc + '</td>';
                                    html += '    <td style="padding:5px 8px; border:1px solid #ddd; text-align:right;">BDT ' + (parseFloat(sub.expense_amount) || 0).toFixed(2) + '</td>';
                                    html += '  </tr>';
                                });

                                html += '  </tbody>';
                                html += '  <tfoot>';
                                html += '    <tr style="background:#e8f5e9; font-weight:bold;">';
                                html += '      <td colspan="2" style="padding:6px 10px; border:1px solid #c8e6c9; text-align:right;">GRAND TOTAL:</td>';
                                html += '      <td style="padding:6px 10px; border:1px solid #c8e6c9; text-align:right; color:#2e7d32; font-size:14px;">BDT ' + grandTotal.toFixed(2) + '</td>';
                                html += '    </tr>';
                                html += '  </tfoot>';
                                html += '</table>';
                            } else {
                                html += '<div style="text-align:center; padding:20px; color:#999;">No itemized amounts found.</div>';
                            }

                            html += '</div>';
                            body.innerHTML = html;
                        } else {
                            body.innerHTML = '<div class="alert alert-danger">' + (response.message || 'Error loading expense details') + '</div>';
                        }
                    } catch(e) {
                        body.innerHTML = '<div class="alert alert-danger">Error loading expense details. Please try again.</div>';
                    }
                } else {
                    body.innerHTML = '<div class="alert alert-danger">Error loading expense details. Please try again.</div>';
                }
            };
            xhr.onerror = function() {
                body.innerHTML = '<div class="alert alert-danger">Network error. Please try again.</div>';
            };
            xhr.send();
        }

        // Helper function to escape HTML
        function htmlspecialchars(str) {
            if (!str) return '';
            var map = {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            };
            return str.replace(/[&<>"']/g, function(m) { return map[m]; });
        }

        // Delete expense
        function deleteExpense(id) {
            if (confirm('Are you sure you want to delete this expense? This action cannot be undone.')) {
                window.location.href = '<?php echo base_url("admin/branch_expense/delete/"); ?>' + id;
            }
        }

        // Delete sub-item
        function deleteSubItem(id) {
            if (confirm('Are you sure you want to delete this sub-item?')) {
                var xhr = new XMLHttpRequest();
                xhr.open('POST', '<?php echo base_url("admin/branch_expense/delete_sub_item/"); ?>' + id, true);
                xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
                xhr.onload = function() {
                    if (xhr.status === 200) {
                        try {
                            var response = JSON.parse(xhr.responseText);
                            if (response.status === 'success') {
                                location.reload();
                            } else {
                                alert('Error: ' + response.message);
                            }
                        } catch(e) {
                            alert('Error processing request');
                        }
                    } else {
                        alert('Error deleting sub-item. Please try again.');
                    }
                };
                xhr.onerror = function() {
                    alert('Network error. Please try again.');
                };
                xhr.send();
            }
        }

        // Edit sub-item
        function editSubItem(id) {
            alert('Edit sub-item functionality coming soon. ID: ' + id);
        }

        // Format date
        function formatDate(dateString) {
            if (!dateString) return 'N/A';
            var date = new Date(dateString);
            var months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
            return date.getDate() + '-' + months[date.getMonth()] + '-' + date.getFullYear();
        }

        // Export to Excel
        function exportToExcel() {
            var fromDate = document.querySelector('input[name="from_date"]').value;
            var toDate = document.querySelector('input[name="to_date"]').value;
            var category = document.querySelector('select[name="category_filter"]').value;
            
            var url = '<?php echo base_url("admin/branch_expense/export_excel"); ?>?';
            if (fromDate) url += 'from_date=' + fromDate + '&';
            if (toDate) url += 'to_date=' + toDate + '&';
            if (category) url += 'category_filter=' + category + '&';
            
            window.location.href = url;
        }
    </script>
</body>
</html>