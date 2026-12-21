<link rel="stylesheet" href="<?php echo base_url(); ?>backend/dist/css/hr-modern.css">
<style>
    /* Filter control panel styling */
    .hr-filter-controls {
        display: flex;
        gap: 15px;
        margin-bottom: 20px;
        flex-wrap: wrap;
        background: #fdfdfd;
        padding: 15px;
        border-radius: 6px;
        border: 1px solid #e0e0e0;
    }

    .hr-filter-group {
        display: flex;
        flex-direction: column;
        gap: 5px;
        flex: 1;
        min-width: 200px;
    }

    .hr-filter-group label {
        font-size: 12px;
        font-weight: 600;
        color: #555;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .hr-filter-control {
        height: 38px;
        padding: 6px 12px;
        font-size: 14px;
        line-height: 1.42857143;
        color: #555555;
        background-color: #ffffff;
        background-image: none;
        border: 1px solid #ccc;
        border-radius: 4px;
        box-shadow: inset 0 1px 1px rgba(0, 0, 0, 0.075);
        transition: border-color ease-in-out .15s, box-shadow ease-in-out .15s;
    }

    .hr-filter-control:focus {
        border-color: #3c8dbc;
        outline: 0;
        box-shadow: inset 0 1px 1px rgba(0,0,0,.075), 0 0 8px rgba(60, 141, 188, .6);
    }

    /* Pagination controls design */
    .hr-pagination-container {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 20px;
        padding: 10px 0;
        flex-wrap: wrap;
        gap: 10px;
    }

    .hr-pagination-info {
        font-size: 14px;
        color: #666;
    }

    .hr-pagination-buttons {
        display: flex;
        gap: 5px;
    }

    .hr-page-btn {
        padding: 6px 12px;
        border: 1px solid #ddd;
        background: #fff;
        color: #333;
        cursor: pointer;
        border-radius: 4px;
        font-weight: 600;
        transition: all 0.2s;
    }

    .hr-page-btn:hover:not(:disabled) {
        background: #f5f5f5;
        border-color: #ccc;
    }

    .hr-page-btn.active {
        background: #3c8dbc;
        color: #fff;
        border-color: #3c8dbc;
    }

    .hr-page-btn:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }

    .leave-balance-cell {
        min-width: 120px;
        text-align: center;
        padding: 8px !important;
    }
    
    .leave-balance-compact {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        font-family: 'Courier New', monospace;
        font-weight: 700;
        font-size: 15px;
        padding: 5px;
        background: #f5f5f5;
        border-radius: 5px;
        border: 1px solid #e0e0e0;
    }
    
    .leave-balance-compact .num-allotted { color: #1565c0; background: #e3f2fd; padding: 2px 8px; border-radius: 3px; min-width: 30px; }
    .leave-balance-compact .num-taken { color: #e65100; background: #fff3e0; padding: 2px 8px; border-radius: 3px; min-width: 30px; }
    .leave-balance-compact .num-balance { color: #2e7d32; background: #e8f5e9; padding: 2px 8px; border-radius: 3px; min-width: 30px; font-weight: 700; }
    .leave-balance-compact .num-balance.critical { color: #c62828; background: #ffebee; animation: pulse-warning 1.5s ease-in-out infinite; }
    .leave-balance-compact .num-balance.low { color: #f57f17; background: #fff8e1; }
    .leave-balance-compact .separator { color: #999; font-weight: 300; }
    
    @keyframes pulse-warning {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.6; }
    }
    
    .leave-balance-compact:hover { transform: scale(1.02); box-shadow: 0 2px 8px rgba(0,0,0,0.15); transition: all 0.2s ease; position: relative; cursor: help; }
    .leave-balance-compact .tooltip-text { display: none; position: absolute; bottom: 100%; left: 50%; transform: translateX(-50%); background: rgba(0,0,0,0.85); color: white; padding: 5px 12px; border-radius: 4px; font-size: 11px; white-space: nowrap; z-index: 1000; margin-bottom: 5px; font-weight: normal; }
    .leave-balance-compact .tooltip-text::after { content: ''; position: absolute; top: 100%; left: 50%; transform: translateX(-50%); border: 5px solid transparent; border-top-color: rgba(0,0,0,0.85); }
    .leave-balance-compact:hover .tooltip-text { display: block; }
    
    .employee-summary { display: inline-block; padding: 2px 12px; border-radius: 12px; font-size: 12px; font-weight: 700; background: #f5f5f5; color: #333; margin-top: 3px; }
    .employee-summary.healthy { background: #c8e6c9; color: #2e7d32; }
    .employee-summary.warning { background: #ffccbc; color: #bf360c; }
    .employee-summary.critical { background: #ef9a9a; color: #b71c1c; animation: pulse-warning 1s ease-in-out infinite; }
    
    .mini-progress { width: 100%; height: 3px; background: #e0e0e0; border-radius: 2px; margin-top: 4px; overflow: hidden; }
    .mini-progress .bar { height: 100%; border-radius: 2px; transition: width 0.3s ease; }
    .mini-progress .bar.green { background: #4caf50; }
    .mini-progress .bar.orange { background: #ff9800; }
    .mini-progress .bar.red { background: #f44336; }
</style>

<div class="content-wrapper hr-modern">
   
    
    <section class="content">
        <div class="hr-panel">
           
<div class="hr-panel-head" style="display: flex; justify-content: space-between; align-items: center; width: 100%;">
    <h3 class="hr-panel-title">Employee Leave Balance</h3>
    
    <span class="badge" style="background-color: #00a65a; color: #fff; font-size: 14px; padding: 6px 12px; border-radius: 4px; font-weight: 600; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
        Total Active Staff: <?php echo isset($total_active_staff) ? $total_active_staff : 0; ?>
    </span>
</div>
            <div class="hr-filter-controls">
                <div class="hr-filter-group">
                    <label for="tableSearch">Search Employee</label>
                    <input type="text" id="tableSearch" class="hr-filter-control" placeholder="Search by name, ID, department...">
                </div>
                <div class="hr-filter-group">
                    <label for="designationFilter">Filter by Designation</label>
                    <select id="designationFilter" class="hr-filter-control">
                        <option value="">All Designations</option>
                        <?php 
                        // Fallback check to auto-populate fields if database table row arrays are missing
                        if (empty($designations) && isset($balances['rows'])) {
                            $designations = array();
                            foreach ($balances['rows'] as $r) {
                                if (!empty($r['designation'])) {
                                    $designations[] = array('designation' => $r['designation']);
                                }
                            }
                            $designations = array_map("unserialize", array_unique(array_map("serialize", $designations)));
                        }

                        if (!empty($designations)) { 
                            foreach ($designations as $desg) { 
                                if (!empty($desg['designation'])) {
                                    ?>
                                    <option value="<?php echo html_escape(trim($desg['designation'])); ?>">
                                        <?php echo html_escape(trim($desg['designation'])); ?>
                                    </option>
                                    <?php 
                                }
                            } 
                        } 
                        ?>
                    </select>
                </div>
            </div>
            
            <div class="hr-table-wrap" style="overflow-x: auto;">
                <table class="table table-bordered table-striped" id="leaveBalanceTable">
                    <thead>
                        <tr>
                            <th style="min-width: 180px;">Employee</th>
                            <th style="min-width: 100px;">Summary</th>
                            <?php foreach ($balances['leave_types'] as $type) { ?>
                                <th class="leave-balance-cell" style="min-width: 140px;">
                                    <?php echo html_escape($type['type']); ?>
                                    <div style="font-size: 10px; font-weight: normal; opacity: 0.6; margin-top: 2px;">
                                        <span style="color:#1565c0;">A</span> | 
                                        <span style="color:#e65100;">T</span> | 
                                        <span style="color:#2e7d32;">B</span>
                                    </div>
                                </th>
                            <?php } ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($balances['rows'] as $row) { ?>
                            <tr data-designation="<?php echo html_escape(isset($row['designation']) ? trim($row['designation']) : ''); ?>">
                                <td>
                                    <strong><?php echo html_escape(trim($row['name'] . ' ' . $row['surname'])); ?></strong>
                                    <br>
                                    <small class="text-muted"><?php echo html_escape($row['employee_id']); ?> / <!--<?php echo html_escape($row['department_name']); ?>--></small>
                                    <?php if(!empty($row['designation'])) { ?>
                                        <br><span class="label label-info" style="font-size: 10px;"><?php echo html_escape($row['designation']); ?></span>
                                    <?php } ?>
                                </td>
                               
                                <td>
                                    <?php
                                    $totalAllotted = 0; $totalTaken = 0; $totalBalance = 0;
                                    foreach ($row['leave'] as $leave) {
                                        $totalAllotted += $leave['entitlement'];
                                        $totalTaken += $leave['taken'];
                                        $totalBalance += $leave['balance'];
                                    }
                                    
                                    $usedPercentage = $totalAllotted > 0 ? round(($totalTaken / $totalAllotted) * 100) : 0;
                                    $statusClass = 'healthy';
                                    if ($usedPercentage > 80) { $statusClass = 'critical'; } 
                                    elseif ($usedPercentage > 60) { $statusClass = 'warning'; }
                                    ?>
                                    <div class="employee-summary <?php echo $statusClass; ?>">
                                        <?php echo $totalBalance; ?> days left
                                    </div>
                                    <div style="font-size: 11px; color: #666; margin-top: 2px;">
                                        <?php echo $totalTaken; ?>/<?php echo $totalAllotted; ?>
                                    </div>
                                    <div class="mini-progress">
                                        <div class="bar <?php echo $usedPercentage > 80 ? 'red' : ($usedPercentage > 60 ? 'orange' : 'green'); ?>" 
                                             style="width: <?php echo min($usedPercentage, 100); ?>%;"></div>
                                    </div>
                                </td>

                                <?php foreach ($row['leave'] as $leave) { ?>
                                    <td class="leave-balance-cell">
                                        <div class="leave-balance-compact" 
                                             title="Allotted: <?php echo $leave['entitlement']; ?> | Taken: <?php echo $leave['taken']; ?> | Balance: <?php echo $leave['balance']; ?>">
                                            
                                            <span class="num-allotted"><?php echo number_format($leave['entitlement'], 0); ?></span>
                                            <span class="separator">-</span>
                                            <span class="num-taken"><?php echo number_format($leave['taken'], 0); ?></span>
                                            <span class="separator">-</span>
                                            
                                            <?php 
                                            $balance = $leave['balance']; $balanceClass = '';
                                            if ($balance <= 0) { $balanceClass = 'critical'; } 
                                            elseif ($balance <= 2) { $balanceClass = 'low'; }
                                            ?>
                                            <span class="num-balance <?php echo $balanceClass; ?>">
                                                <?php echo number_format($balance, 0); ?>
                                            </span>
                                            
                                            <span class="tooltip-text">
                                                Allotted: <?php echo $leave['entitlement']; ?> | Taken: <?php echo $leave['taken']; ?> | Balance: <?php echo $leave['balance']; ?>
                                            </span>
                                        </div>
                                        <?php 
                                        $usedPercent = $leave['entitlement'] > 0 ? round(($leave['taken'] / $leave['entitlement']) * 100) : 0;
                                        ?>
                                        <div class="mini-progress">
                                            <div class="bar <?php echo $usedPercent > 80 ? 'red' : ($usedPercent > 60 ? 'orange' : 'green'); ?>" 
                                                 style="width: <?php echo min($usedPercent, 100); ?>%;"></div>
                                        </div>
                                    </td>
                                <?php } ?>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>

            <div class="hr-pagination-container">
                <div class="hr-pagination-info" id="paginationInfo">Showing 0 to 0 of 0 entries</div>
                <div class="hr-pagination-buttons" id="paginationButtons"></div>
            </div>
        </div>
    </section>
</div>

<script>
const ROWS_PER_PAGE = 30;
let currentPage = 1;
let filteredRows = [];

document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('#leaveBalanceTable thead th').forEach(function(th, index) {
        th.style.cursor = 'pointer';
        th.addEventListener('click', function() { sortTable(index); });
    });

    const searchInput = document.getElementById('tableSearch');
    const designationFilter = document.getElementById('designationFilter');

    searchInput.addEventListener('input', function() { currentPage = 1; filterTable(); });
    designationFilter.addEventListener('change', function() { currentPage = 1; filterTable(); });

    filterTable();
});

function filterTable() {
    const searchVal = document.getElementById('tableSearch').value.toLowerCase().trim();
    const desgVal = document.getElementById('designationFilter').value.toLowerCase().trim();
    const allRows = Array.from(document.querySelectorAll('#leaveBalanceTable tbody tr'));

    filteredRows = [];

    allRows.forEach(function(row) {
        const textContent = row.children[0].textContent.toLowerCase();
        const rowDesg = row.getAttribute('data-designation') ? row.getAttribute('data-designation').toLowerCase().trim() : '';

        const matchesSearch = textContent.includes(searchVal);
        const matchesDesg = desgVal === "" || rowDesg === desgVal;

        if (matchesSearch && matchesDesg) {
            filteredRows.push(row);
        } else {
            row.style.display = 'none'; 
        }
    });

    renderPagination();
}

function renderPagination() {
    const totalRows = filteredRows.length;
    const totalPages = Math.ceil(totalRows / ROWS_PER_PAGE) || 1;

    if (currentPage > totalPages) currentPage = totalPages;
    if (currentPage < 1) currentPage = 1;

    const startIdx = (currentPage - 1) * ROWS_PER_PAGE;
    const endIdx = Math.min(startIdx + ROWS_PER_PAGE, totalRows);

    filteredRows.forEach((row, idx) => {
        if (idx >= startIdx && idx < endIdx) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });

    const infoText = totalRows > 0 ? `Showing ${startIdx + 1} to ${endIdx} of ${totalRows} entries` : "Showing 0 to 0 of 0 entries";
    document.getElementById('paginationInfo').textContent = infoText;

    const buttonsContainer = document.getElementById('paginationButtons');
    buttonsContainer.innerHTML = '';

    const prevBtn = document.createElement('button');
    prevBtn.className = 'hr-page-btn';
    prevBtn.innerHTML = '&laquo; Prev';
    prevBtn.disabled = currentPage === 1;
    prevBtn.addEventListener('click', () => { currentPage--; renderPagination(); });
    buttonsContainer.appendChild(prevBtn);

    for (let i = 1; i <= totalPages; i++) {
        if (totalPages > 6 && Math.abs(currentPage - i) > 2 && i !== 1 && i !== totalPages) {
            if (i === 2 || i === totalPages - 1) {
                const dots = document.createElement('span'); dots.textContent = '...'; dots.style.padding = '5px';
                buttonsContainer.appendChild(dots);
            }
            continue;
        }
        const pageBtn = document.createElement('button');
        pageBtn.className = `hr-page-btn ${i === currentPage ? 'active' : ''}`;
        pageBtn.textContent = i;
        pageBtn.addEventListener('click', () => { currentPage = i; renderPagination(); });
        buttonsContainer.appendChild(pageBtn);
    }

    const nextBtn = document.createElement('button');
    nextBtn.className = 'hr-page-btn';
    nextBtn.innerHTML = 'Next &raquo;';
    nextBtn.disabled = currentPage === totalPages;
    nextBtn.addEventListener('click', () => { currentPage++; renderPagination(); });
    buttonsContainer.appendChild(nextBtn);
}

function sortTable(columnIndex) {
    const table = document.getElementById('leaveBalanceTable');
    const tbody = table.querySelector('tbody');
    const rows = Array.from(tbody.querySelectorAll('tr'));
    const isAscending = table.dataset.sortAsc === 'true';
    const direction = isAscending ? -1 : 1;
    
    rows.sort(function(rowA, rowB) {
        const cellA = rowA.children[columnIndex].textContent.trim();
        const cellB = rowB.children[columnIndex].textContent.trim();
        const numA = parseFloat(cellA); const numB = parseFloat(cellB);
        if (!isNaN(numA) && !isNaN(numB)) { return (numA - numB) * direction; }
        return cellA.localeCompare(cellB) * direction;
    });
    
    rows.forEach(row => tbody.appendChild(row));
    table.dataset.sortAsc = isAscending ? 'false' : 'true';
    filterTable();
}
</script>