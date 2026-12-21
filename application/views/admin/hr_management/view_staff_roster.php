<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<style>
    /* Simple container styling */
    .sdr-wrapper {
        font-family: Arial, sans-serif;
        color: #333;
        margin: 15px 0;
    }
    
    .sdr-card {
        background: #fff;
        border: 1px solid #ddd;
        border-radius: 4px;
    }

    .sdr-card-header {
        background-color: #f5f5f5;
        padding: 10px 15px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid #ddd;
        flex-wrap: wrap;
        gap: 10px;
    }

    .sdr-card-header h4 {
        margin: 0;
        font-size: 16px;
        font-weight: bold;
    }

    .sdr-nav-buttons {
        display: flex;
        gap: 8px;
        align-items: center;
    }

    .sdr-btn-nav {
        background: #fff;
        color: #333;
        border: 1px solid #ccc;
        padding: 5px 14px;
        font-size: 14px;
        border-radius: 3px;
        text-decoration: none;
        display: inline-block;
        cursor: pointer;
        transition: background 0.2s;
    }

    .sdr-btn-nav:hover {
        background: #e9e9e9;
    }

    .sdr-table-container {
        max-height: 75vh;
        overflow: auto;
    }

    .sdr-table-roster {
        width: 100%;
        font-size: 13px;
        border-collapse: collapse;
    }

    .sdr-table-roster thead th {
        background-color: #2c3e50;
        color: #ffffff;
        text-align: center;
        border: 1px solid #34495e;
        position: sticky;
        top: 0;
        z-index: 10;
        padding: 6px 4px;
    }

    .sdr-table-roster .sdr-staff-col-header {
        position: sticky;
        left: 0;
        z-index: 20;
        background-color: #1a252f;
        min-width: 180px;
        text-align: left;
        padding-left: 8px;
    }

    .sdr-table-roster td {
        vertical-align: middle;
        text-align: center;
        border: 1px solid #dee2e6;
        padding: 3px;
        min-width: 90px;
        height: 44px;
    }

    .sdr-table-roster .sdr-staff-col {
        position: sticky;
        left: 0;
        z-index: 5;
        background-color: #f8f9fa;
        text-align: left;
        border-right: 2px solid #ced4da;
        padding-left: 8px;
        padding-right: 8px;
        font-weight: bold;
    }

    .sdr-staff-name {
        color: #111827;
        font-size: 14px;
        font-weight: bold;
    }

    /* Duty Boxes */
    .sdr-duty-box {
        border-radius: 3px;
        padding: 4px 3px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        min-height: 40px;
        cursor: pointer;
        transition: all 0.2s ease;
        font-size: 13px;
        position: relative;
    }

    .sdr-duty-box:hover {
        transform: scale(1.03);
        box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        z-index: 50;
    }

    .sdr-duty-regular { background-color: #e8f5e9; border: 1px solid #c8e6c9; color: #2e7d32; }
    .sdr-duty-shift   { background-color: #e3f2fd; border: 1px solid #bbdefb; color: #1565c0; }
    .sdr-duty-off     { background-color: #ffebee; border: 1px solid #ffcdd2; color: #c62828; }
    .sdr-duty-wfh     { background-color: #d1ecf1; border: 1px solid #bee5eb; color: #0c5460; }
    .sdr-duty-empty   { color: #999; background-color: #fafafa; border: 1px dashed #ddd; }
    .sdr-duty-clickable { cursor: pointer; }

    /* Note indicator on duty boxes */
    .sdr-duty-box .note-indicator {
        font-size: 9px;
        background-color: #28a745;
        color: #fff;
        padding: 1px 6px;
        border-radius: 10px;
        margin-top: 2px;
        display: inline-block;
    }

    .sdr-duty-box .note-btn-small {
        font-size: 9px;
        background: none;
        border: none;
        color: #0066cc;
        cursor: pointer;
        text-decoration: underline;
        margin-top: 2px;
        padding: 0;
    }

    .sdr-duty-box .note-btn-small:hover {
        color: #004499;
    }

    .sdr-type-badge {
        font-size: 10px;
        padding: 1px 6px;
        border-radius: 2px;
        margin-top: 2px;
        font-weight: bold;
        text-transform: uppercase;
    }

    .sdr-badge-reg-type { background-color: #a5d6a7; color: #1b5e20; }
    .sdr-badge-shift-type { background-color: #90caf9; color: #0d47a1; }
    
    .sdr-weekend-header { background-color: #34495e !important; color: #ffc107 !important; }
    
    .sdr-time-text { 
        font-size: 13px; 
        font-weight: bold; 
    }
    
    .sdr-time-label { font-size: 10px; color: #495057; font-weight: bold; }
    .sdr-time-divider { border-top: 1px dashed #b0bec5; width: 100%; margin: 2px 0; }

    .sdr-card-footer {
        background-color: #f5f5f5;
        padding: 8px 15px;
        border-top: 1px solid #ddd;
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 14px;
        flex-wrap: wrap;
        gap: 10px;
    }

    .sdr-legend-badge {
        display: inline-block;
        padding: 2px 10px;
        border-radius: 3px;
        color: #fff;
        font-size: 12px;
        font-weight: 600;
        margin-left: 4px;
    }

    .sdr-alert-warning {
        background-color: #fff3cd;
        color: #856404;
        border: 1px solid #ffeeba;
        padding: 20px;
        text-align: center;
        margin: 15px;
        border-radius: 4px;
        font-size: 14px;
    }

    /* ============================================
       SIMPLE MODAL STYLES
       ============================================ */
    .duty-modal {
        display: none;
        position: fixed;
        z-index: 1000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0,0,0,0.5);
    }

    .duty-modal-content {
        background-color: #ffffff;
        margin: 8% auto;
        padding: 0;
        width: 92%;
        max-width: 480px;
        border-radius: 6px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.3);
        overflow: hidden;
    }

    .duty-modal-header {
        background-color: #2c3e50;
        color: white;
        padding: 14px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .duty-modal-header h3 {
        margin: 0;
        font-size: 17px;
        font-weight: bold;
    }

    .duty-modal-close {
        color: #fff;
        font-size: 26px;
        font-weight: bold;
        cursor: pointer;
        background: none;
        border: none;
        padding: 0 5px;
        opacity: 0.8;
    }

    .duty-modal-close:hover {
        opacity: 1;
    }

    .duty-modal-body {
        padding: 20px;
    }

    .duty-modal-footer {
        padding: 14px 20px;
        background-color: #f5f5f5;
        border-top: 1px solid #ddd;
        text-align: right;
    }

    /* Form Styles */
    .duty-form-group {
        margin-bottom: 15px;
    }

    .duty-form-group label {
        display: block;
        margin-bottom: 5px;
        font-weight: 600;
        font-size: 14px;
        color: #333;
    }

    .duty-form-group input,
    .duty-form-group select {
        width: 100%;
        padding: 8px 12px;
        border: 1px solid #ccc;
        border-radius: 4px;
        font-size: 14px;
        background-color: #fff;
        color: #333;
    }

    .duty-form-group input:focus,
    .duty-form-group select:focus {
        border-color: #2c3e50;
        outline: none;
    }

    .duty-form-group textarea {
        width: 100%;
        padding: 8px 12px;
        border: 1px solid #ccc;
        border-radius: 4px;
        font-size: 14px;
        background-color: #fff;
        color: #333;
        resize: vertical;
        min-height: 80px;
    }

    .duty-form-group textarea:focus {
        border-color: #2c3e50;
        outline: none;
    }

    /* Info Rows */
    .duty-info-row {
        display: flex;
        justify-content: space-between;
        padding: 8px 0;
        border-bottom: 1px solid #eee;
    }

    .duty-info-row:last-child {
        border-bottom: 2px solid #ddd;
        margin-bottom: 15px;
    }

    .duty-info-label {
        font-weight: 600;
        color: #555;
        font-size: 14px;
    }

    .duty-info-value {
        color: #333;
        font-weight: 500;
        font-size: 14px;
        text-align: right;
    }

    /* Status Badges */
    .duty-status-badge {
        display: inline-block;
        padding: 3px 12px;
        border-radius: 12px;
        font-size: 13px;
        font-weight: 600;
    }

    .duty-status-on {
        background-color: #d4edda;
        color: #155724;
    }

    .duty-status-off {
        background-color: #f8d7da;
        color: #721c24;
    }

    .duty-status-wfh {
        background-color: #d1ecf1;
        color: #0c5460;
    }

    .duty-status-leave {
        background-color: #fff3cd;
        color: #856404;
    }

    /* Alert Styles */
    .duty-alert {
        padding: 10px 14px;
        border-radius: 4px;
        margin-bottom: 15px;
        display: none;
        font-size: 14px;
        font-weight: 500;
    }

    .duty-alert-success {
        display: block;
        background-color: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }

    .duty-alert-danger {
        display: block;
        background-color: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }

    /* Buttons */
    .duty-btn {
        padding: 8px 20px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-size: 14px;
        font-weight: 600;
        transition: background 0.2s;
        margin-left: 8px;
    }

    .duty-btn-primary {
        background-color: #2c3e50;
        color: white;
    }

    .duty-btn-primary:hover {
        background-color: #1a252f;
    }

    .duty-btn-primary:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }

    .duty-btn-secondary {
        background-color: #6c757d;
        color: white;
    }

    .duty-btn-secondary:hover {
        background-color: #5a6268;
    }

    /* Time fields wrapper */
    .duty-time-fields {
        background-color: #f8f9fa;
        border-radius: 4px;
        padding: 12px 14px;
        margin-top: 10px;
        border: 1px dashed #ddd;
    }

    .duty-time-fields .duty-form-group {
        margin-bottom: 10px;
    }

    .duty-time-fields .duty-form-group:last-child {
        margin-bottom: 0;
    }

    .duty-time-fields label {
        font-size: 13px;
        color: #555;
    }

    .duty-time-fields input {
        background-color: #fff;
        padding: 6px 10px;
        font-size: 13px;
    }

    .duty-time-note {
        font-size: 13px;
        color: #666;
        margin-bottom: 8px;
        font-style: italic;
    }

    /* Responsive */
    @media (max-width: 576px) {
        .duty-modal-content {
            margin: 10% auto;
            width: 95%;
        }
        .duty-modal-body {
            padding: 14px;
        }
        .duty-modal-footer {
            text-align: center;
        }
        .duty-btn {
            width: 100%;
            margin: 4px 0;
        }
        .sdr-card-footer {
            flex-direction: column;
            align-items: flex-start;
        }
        .sdr-card-footer div {
            display: flex;
            flex-wrap: wrap;
            gap: 5px;
        }
        .sdr-card-header {
            flex-direction: column;
            align-items: flex-start;
        }
        .sdr-nav-buttons {
            width: 100%;
            justify-content: flex-start;
        }
    }
</style>

<div class="content-wrapper">
    <div class="sdr-card" style="margin-top: 20px;">
        <div class="sdr-card-header">
            <h4>Staff Duty Roster - <?= $month_year; ?></h4>
            <div class="sdr-nav-buttons">
                <a href="<?= current_url() . '?month=' . date('Y-m', strtotime('-1 month', strtotime($current_month . '-01'))); ?>" class="sdr-btn-nav">
                    &#10094; Prev Month
                </a>
                <a href="<?= current_url() . '?month=' . date('Y-m', strtotime('+1 month', strtotime($current_month . '-01'))); ?>" class="sdr-btn-nav">
                    Next Month &#10095;
                </a>
            </div>
        </div>
        
        <div style="padding: 0;">
            <?php if (!empty($roster_data)): ?>
                <div class="sdr-table-container">
                    <table class="sdr-table-roster">
                        <thead>
                            <tr>
                                <th class="sdr-staff-col-header">Staff Name / ID</th>
                                <?php foreach ($dates as $d): 
                                    $isWeekend = ($d['day_name'] === 'Sat' || $d['day_name'] === 'Sun');
                                ?>
                                    <th class="<?= $isWeekend ? 'sdr-weekend-header' : ''; ?>">
                                        <div style="font-weight: bold; font-size: 14px;"><?= $d['day_num']; ?></div>
                                        <div style="font-size: 12px; text-transform: uppercase;"><?= $d['day_name']; ?></div>
                                    </th>
                                <?php endforeach; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($roster_data as $staff_id => $item): ?>
                                <tr>
                                    <td class="sdr-staff-col">
                                        <div class="sdr-staff-name">
                                            <?= html_escape($item['staff']['name'] . ' ' . $item['staff']['surname']); ?> / ID: <?= html_escape($item['staff']['employee_id']); ?>
                                        </div>
                                    </td>

                                    <?php foreach ($dates as $d): 
                                        $date_key = $d['date_key'];
                                        $duty = isset($item['duties'][$date_key]) ? $item['duties'][$date_key] : null;
                                        $staff_name = html_escape($item['staff']['name'] . ' ' . $item['staff']['surname']);
                                    ?>
                                        <td>
                                            <?php if (!empty($duty)): ?>
                                                <?php if ($duty['duty_status'] === 'off_day'): ?>
                                                    <div class="sdr-duty-box sdr-duty-off sdr-duty-clickable" 
                                                         onclick="openDutyModal(<?= $staff_id; ?>, '<?= $date_key; ?>', '<?= $duty['type']; ?>', '<?= $duty['duty_status']; ?>', <?= $duty['id'] ?: 'null'; ?>, <?= htmlspecialchars(json_encode($duty['entry_time'] ?? null), ENT_QUOTES, 'UTF-8'); ?>, <?= htmlspecialchars(json_encode($duty['exit_time'] ?? null), ENT_QUOTES, 'UTF-8'); ?>)"
                                                         data-staff-id="<?= $staff_id; ?>"
                                                         data-date="<?= $date_key; ?>"
                                                         data-type="<?= $duty['type']; ?>"
                                                         data-status="<?= $duty['duty_status']; ?>"
                                                         data-id="<?= $duty['id'] ?: ''; ?>"
                                                         data-note="<?= html_escape($duty['note'] ?? ''); ?>">
                                                        <span style="font-weight: bold; font-size: 14px;">OFF DAY</span>
                                                        <?php if (!empty($duty['note'])): ?>
                                                            <span class="note-indicator">📝 Note</span>
                                                        <?php endif; ?>
                                                        <button class="note-btn-small" onclick="event.stopPropagation(); openNoteModal(<?= $staff_id; ?>, '<?= $date_key; ?>', '<?= $duty['type']; ?>', <?= $duty['id'] ?: 'null'; ?>, '<?= html_escape($duty['note'] ?? ''); ?>', '<?= $staff_name; ?>')">
                                                            <?= !empty($duty['note']) ? 'Edit Note' : 'Add Note'; ?>
                                                        </button>
                                                    </div>
                                                <?php elseif ($duty['duty_status'] === 'Work From Home'): ?>
                                                    <div class="sdr-duty-box sdr-duty-wfh sdr-duty-clickable" 
                                                         onclick="openDutyModal(<?= $staff_id; ?>, '<?= $date_key; ?>', '<?= $duty['type']; ?>', '<?= $duty['duty_status']; ?>', <?= $duty['id'] ?: 'null'; ?>, <?= htmlspecialchars(json_encode($duty['entry_time'] ?? null), ENT_QUOTES, 'UTF-8'); ?>, <?= htmlspecialchars(json_encode($duty['exit_time'] ?? null), ENT_QUOTES, 'UTF-8'); ?>)"
                                                         data-staff-id="<?= $staff_id; ?>"
                                                         data-date="<?= $date_key; ?>"
                                                         data-type="<?= $duty['type']; ?>"
                                                         data-status="<?= $duty['duty_status']; ?>"
                                                         data-id="<?= $duty['id'] ?: ''; ?>"
                                                         data-note="<?= html_escape($duty['note'] ?? ''); ?>">
                                                        <span style="font-weight: bold; font-size: 14px;">Work From Home</span>
                                                        <?php if (!empty($duty['note'])): ?>
                                                            <span class="note-indicator">📝 Note</span>
                                                        <?php endif; ?>
                                                        <button class="note-btn-small" onclick="event.stopPropagation(); openNoteModal(<?= $staff_id; ?>, '<?= $date_key; ?>', '<?= $duty['type']; ?>', <?= $duty['id'] ?: 'null'; ?>, '<?= html_escape($duty['note'] ?? ''); ?>', '<?= $staff_name; ?>')">
                                                            <?= !empty($duty['note']) ? 'Edit Note' : 'Add Note'; ?>
                                                        </button>
                                                    </div>
                                                <?php else: ?>
                                                    <?php if ($duty['type'] === 'shift'): ?>
                                                        <div class="sdr-duty-box sdr-duty-shift sdr-duty-clickable" 
                                                             onclick="openDutyModal(<?= $staff_id; ?>, '<?= $date_key; ?>', '<?= $duty['type']; ?>', '<?= $duty['duty_status']; ?>', <?= $duty['id'] ?: 'null'; ?>, <?= htmlspecialchars(json_encode($duty['entry_time'] ?? null), ENT_QUOTES, 'UTF-8'); ?>, <?= htmlspecialchars(json_encode($duty['exit_time'] ?? null), ENT_QUOTES, 'UTF-8'); ?>)"
                                                             data-staff-id="<?= $staff_id; ?>"
                                                             data-date="<?= $date_key; ?>"
                                                             data-type="<?= $duty['type']; ?>"
                                                             data-status="<?= $duty['duty_status']; ?>"
                                                             data-id="<?= $duty['id'] ?: ''; ?>"
                                                             data-note="<?= html_escape($duty['note'] ?? ''); ?>">
                                                            <div class="sdr-time-label">E/Ex:</div>
                                                            <div class="sdr-time-text">
                                                                <?= !empty($duty['entry_time']) ? date('h:i A', strtotime($duty['entry_time'])) : '-'; ?> - <?= !empty($duty['exit_time']) ? date('h:i A', strtotime($duty['exit_time'])) : '-'; ?>
                                                            </div>
                                                            <div class="sdr-time-divider"></div>
                                                            <div class="sdr-time-label">Shft:</div>
                                                            <div class="sdr-time-text">
                                                                <?= !empty($duty['shift_entry_time']) ? date('h:i A', strtotime($duty['shift_entry_time'])) : '-'; ?> - <?= !empty($duty['shift_exit_time']) ? date('h:i A', strtotime($duty['shift_exit_time'])) : '-'; ?>
                                                            </div>
                                                            <span class="sdr-type-badge sdr-badge-shift-type">Shift</span>
                                                            <?php if (!empty($duty['note'])): ?>
                                                                <span class="note-indicator">📝 Note</span>
                                                            <?php endif; ?>
                                                            <button class="note-btn-small" onclick="event.stopPropagation(); openNoteModal(<?= $staff_id; ?>, '<?= $date_key; ?>', '<?= $duty['type']; ?>', <?= $duty['id'] ?: 'null'; ?>, '<?= html_escape($duty['note'] ?? ''); ?>', '<?= $staff_name; ?>')">
                                                                <?= !empty($duty['note']) ? 'Edit Note' : 'Add Note'; ?>
                                                            </button>
                                                        </div>
                                                    <?php else: ?>
                                                        <div class="sdr-duty-box sdr-duty-regular sdr-duty-clickable" 
                                                             onclick="openDutyModal(<?= $staff_id; ?>, '<?= $date_key; ?>', '<?= $duty['type']; ?>', '<?= $duty['duty_status']; ?>', <?= $duty['id'] ?: 'null'; ?>, <?= htmlspecialchars(json_encode($duty['entry_time'] ?? null), ENT_QUOTES, 'UTF-8'); ?>, <?= htmlspecialchars(json_encode($duty['exit_time'] ?? null), ENT_QUOTES, 'UTF-8'); ?>)"
                                                             data-staff-id="<?= $staff_id; ?>"
                                                             data-date="<?= $date_key; ?>"
                                                             data-type="<?= $duty['type']; ?>"
                                                             data-status="<?= $duty['duty_status']; ?>"
                                                             data-id="<?= $duty['id'] ?: ''; ?>"
                                                             data-note="<?= html_escape($duty['note'] ?? ''); ?>">
                                                            <div class="sdr-time-text"><?= !empty($duty['entry_time']) ? date('h:i A', strtotime($duty['entry_time'])) : '-'; ?></div>
                                                            <div class="sdr-time-text"><?= !empty($duty['exit_time']) ? date('h:i A', strtotime($duty['exit_time'])) : '-'; ?></div>
                                                            <span class="sdr-type-badge sdr-badge-reg-type">Regular</span>
                                                            <?php if (!empty($duty['note'])): ?>
                                                                <span class="note-indicator">📝 Note</span>
                                                            <?php endif; ?>
                                                            <button class="note-btn-small" onclick="event.stopPropagation(); openNoteModal(<?= $staff_id; ?>, '<?= $date_key; ?>', '<?= $duty['type']; ?>', <?= $duty['id'] ?: 'null'; ?>, '<?= html_escape($duty['note'] ?? ''); ?>', '<?= $staff_name; ?>')">
                                                                <?= !empty($duty['note']) ? 'Edit Note' : 'Add Note'; ?>
                                                            </button>
                                                        </div>
                                                    <?php endif; ?>
                                                <?php endif; ?>
                                            <?php else: ?>
                                                <div class="sdr-duty-box sdr-duty-empty sdr-duty-clickable" 
                                                     onclick="openDutyModal(<?= $staff_id; ?>, '<?= $date_key; ?>', 'regular', 'on_duty', null)"
                                                     data-staff-id="<?= $staff_id; ?>"
                                                     data-date="<?= $date_key; ?>"
                                                     data-type="regular"
                                                     data-status="on_duty"
                                                     data-id="">
                                                    <span style="font-size: 13px;">+ Add Duty</span>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                    <?php endforeach; ?>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="sdr-alert-warning">
                    <strong>No Duty Records Found</strong><br>
                    No duty records exist for <?= $month_year; ?>.
                </div>
            <?php endif; ?>
        </div>

        <div class="sdr-card-footer">
            <span>Staff with Duties: <strong><?= $total_staff; ?></strong></span>
            <div>
                <span class="sdr-legend-badge" style="background-color: #2e7d32;">Regular</span>
                <span class="sdr-legend-badge" style="background-color: #1565c0;">Shift</span>
                <span class="sdr-legend-badge" style="background-color: #c62828;">Off Day</span>
                <span class="sdr-legend-badge" style="background-color: #17a2b8;">WFH</span>
                <span class="sdr-legend-badge" style="background-color: #6c757d;">Click to Edit</span>
            </div>
        </div>
    </div>
</div>

<?php if ($this->rbac->hasPrivilege('view_duties_roster', 'can_edit')) { ?>
                       
<!-- ============================================
     SIMPLE DUTY UPDATE MODAL
     ============================================ -->
<div id="dutyModal" class="duty-modal">
    <div class="duty-modal-content">
        <!-- Header -->
        <div class="duty-modal-header">
            <h3 id="modalTitle">Update Duty Status</h3>
            <button class="duty-modal-close" onclick="closeDutyModal()">&times;</button>
        </div>
        
        <!-- Body -->
        <div class="duty-modal-body">
            <div id="dutyAlert" class="duty-alert"></div>
            
            <!-- Staff & Date Info -->
            <div class="duty-info-row">
                <span class="duty-info-label">Staff:</span>
                <span class="duty-info-value" id="modalStaffName">Loading...</span>
            </div>
            <div class="duty-info-row">
                <span class="duty-info-label">Date:</span>
                <span class="duty-info-value" id="modalDate">Loading...</span>
            </div>
            <div class="duty-info-row" style="border-bottom: 2px solid #ddd; margin-bottom: 15px; padding-bottom: 12px;">
                <span class="duty-info-label">Current Status:</span>
                <span class="duty-info-value" id="modalCurrentStatus">Loading...</span>
            </div>
            
            <!-- Form -->
            <form id="dutyUpdateForm">
                <input type="hidden" id="modalStaffId" name="staff_id">
                <input type="hidden" id="modalDutyDate" name="duty_date">
                <input type="hidden" id="modalTableType" name="table_type">
                <input type="hidden" id="modalRecordId" name="record_id">
                
                <div class="duty-form-group">
                    <label for="modalDutyStatus">Update Status</label>
                    <select id="modalDutyStatus" name="duty_status" class="form-control" onchange="toggleTimeFields(this.value)" style="height: 40px;">
                        <option value="on_duty">On Duty</option>
                        <option value="off_day">Off Day</option>
                        <option value="Work From Home">Work From Home</option>
                        <option value="on_leave">On Leave</option>
                    </select>
                </div>
                
                <!-- Time Fields (shown for on_duty and Work From Home) -->
                <div id="modalTimeFields" class="duty-time-fields" style="display: none;">
                    <p class="duty-time-note">Optional: Update entry/exit times (leave blank to keep current)</p>
                    <div class="duty-form-group">
                        <label for="modalEntryTime">Entry Time</label>
                        <input type="time" id="modalEntryTime" name="entry_time" class="form-control" step="60">
                    </div>
                    <div class="duty-form-group">
                        <label for="modalExitTime">Exit Time</label>
                        <input type="time" id="modalExitTime" name="exit_time" class="form-control" step="60">
                    </div>
                </div>
            </form>
        </div>
        
        <!-- Footer -->
        <div class="duty-modal-footer">
            <button type="button" class="duty-btn duty-btn-secondary" onclick="closeDutyModal()">Cancel</button>
            <button type="button" class="duty-btn duty-btn-primary" onclick="updateDuty()" id="updateDutyBtn">Update Status</button>
        </div>
    </div>
</div>

<!-- ============================================
     NOTE MODAL - Add/Edit Note Only
     ============================================ -->
<div id="noteModal" class="duty-modal">
    <div class="duty-modal-content">
        <div class="duty-modal-header">
            <h3 id="noteModalTitle">Add Note</h3>
            <button class="duty-modal-close" onclick="closeNoteModal()">&times;</button>
        </div>
        <div class="duty-modal-body">
            <div id="noteAlert" class="duty-alert"></div>
            
            <div class="duty-info-row">
                <span class="duty-info-label">Staff:</span>
                <span class="duty-info-value" id="noteStaffName">Loading...</span>
            </div>
            <div class="duty-info-row">
                <span class="duty-info-label">Date:</span>
                <span class="duty-info-value" id="noteDate">Loading...</span>
            </div>
            <div class="duty-info-row" style="border-bottom: 2px solid #ddd; margin-bottom: 15px; padding-bottom: 12px;">
                <span class="duty-info-label">Current Note:</span>
                <span class="duty-info-value" id="noteCurrentNote" style="font-style: italic; color: #666;">No note</span>
            </div>
            
            <form id="noteForm">
                <input type="hidden" id="noteStaffId" name="staff_id">
                <input type="hidden" id="noteDutyDate" name="attendance_date">
                <input type="hidden" id="noteTableType" name="source">
                <input type="hidden" id="noteRecordId" name="record_id">
                
                <div class="duty-form-group">
                    <label for="noteContent">Note</label>
                    <textarea id="noteContent" name="note" class="form-control" rows="4" placeholder="Enter your note here..."></textarea>
                </div>
            </form>
        </div>
        <div class="duty-modal-footer">
            <button type="button" class="duty-btn duty-btn-secondary" onclick="closeNoteModal()">Cancel</button>
            <button type="button" class="duty-btn duty-btn-primary" onclick="updateNote()" id="updateNoteBtn">Save Note</button>
        </div>
    </div>
</div>
<?php } ?>

<script>
// ============================================
// DUTY ROSTER - JavaScript Functions
// ============================================

function openDutyModal(staffId, date, type, status, recordId, entryTime, exitTime) {
    // Reset alerts
    const alertEl = document.getElementById('dutyAlert');
    alertEl.className = 'duty-alert';
    alertEl.style.display = 'none';
    
    // Set form values
    document.getElementById('modalStaffId').value = staffId;
    document.getElementById('modalDutyDate').value = date;
    document.getElementById('modalTableType').value = type || 'regular';
    document.getElementById('modalRecordId').value = recordId || '';
    document.getElementById('modalEntryTime').value = entryTime ? entryTime.substring(0, 5) : '';
    document.getElementById('modalExitTime').value = exitTime ? exitTime.substring(0, 5) : '';
    
    // Set staff name
    const staffName = getStaffName(staffId);
    document.getElementById('modalStaffName').textContent = staffName || 'Staff ID: ' + staffId;
    
    // Set formatted date
    const dateObj = new Date(date + 'T00:00:00');
    document.getElementById('modalDate').textContent = dateObj.toLocaleDateString('en-US', { 
        weekday: 'long', 
        year: 'numeric', 
        month: 'long', 
        day: 'numeric' 
    });
    
    // Set current status badge
    const statusMap = {
        'off_day': '<span class="duty-status-badge duty-status-off">Off Day</span>',
        'Work From Home': '<span class="duty-status-badge duty-status-wfh">Work From Home</span>',
        'on_leave': '<span class="duty-status-badge duty-status-leave">On Leave</span>',
        'on_duty': '<span class="duty-status-badge duty-status-on">On Duty</span>'
    };
    document.getElementById('modalCurrentStatus').innerHTML = statusMap[status] || statusMap['on_duty'];
    
    // Set selected status in dropdown
    document.getElementById('modalDutyStatus').value = status || 'on_duty';
    
    // Toggle time fields based on status
    toggleTimeFields(status || 'on_duty');
    
    // Update modal title
    const dateDisplay = dateObj.toLocaleDateString('en-US', { month: 'short', day: 'numeric' });
    document.getElementById('modalTitle').textContent = 'Update Duty - ' + dateDisplay;
    
    // Show modal
    document.getElementById('dutyModal').style.display = 'block';
    document.body.style.overflow = 'hidden';
}

function closeDutyModal() {
    document.getElementById('dutyModal').style.display = 'none';
    document.body.style.overflow = 'auto';
}

function toggleTimeFields(status) {
    const timeFields = document.getElementById('modalTimeFields');
    if (status === 'on_duty' || status === 'Work From Home') {
        timeFields.style.display = 'block';
    } else {
        timeFields.style.display = 'none';
        document.getElementById('modalEntryTime').value = '';
        document.getElementById('modalExitTime').value = '';
    }
}

function getStaffName(staffId) {
    const staffCells = document.querySelectorAll('td.sdr-staff-col');
    for (let cell of staffCells) {
        const row = cell.closest('tr');
        if (row) {
            const dutyCells = row.querySelectorAll('td .sdr-duty-clickable');
            for (let dutyCell of dutyCells) {
                if (dutyCell.dataset.staffId == staffId) {
                    const nameDiv = cell.querySelector('.sdr-staff-name');
                    if (nameDiv) {
                        return nameDiv.textContent.trim();
                    }
                }
            }
        }
    }
    return null;
}

function updateDuty() {
    const staffId = document.getElementById('modalStaffId').value;
    const dutyDate = document.getElementById('modalDutyDate').value;
    const dutyStatus = document.getElementById('modalDutyStatus').value;
    const tableType = document.getElementById('modalTableType').value;
    const recordId = document.getElementById('modalRecordId').value;
    const entryTime = document.getElementById('modalEntryTime').value;
    const exitTime = document.getElementById('modalExitTime').value;
    
    if (!staffId || !dutyDate || !dutyStatus || !tableType) {
        showAlert('Please fill in all required fields.', 'danger');
        return;
    }
    
    const btn = document.getElementById('updateDutyBtn');
    btn.disabled = true;
    btn.textContent = 'Updating...';
    
    const formData = new FormData();
    formData.append('staff_id', staffId);
    formData.append('duty_date', dutyDate);
    formData.append('duty_status', dutyStatus);
    formData.append('table_type', tableType);
    if (recordId) {
        formData.append('record_id', recordId);
    }
    if (entryTime) {
        formData.append('entry_time', entryTime);
    }
    if (exitTime) {
        formData.append('exit_time', exitTime);
    }
    
    fetch('<?= base_url("admin/Roster_controller/update_duty_status"); ?>', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert('Success: ' + data.message, 'success');
            setTimeout(() => {
                closeDutyModal();
                location.reload();
            }, 1200);
        } else {
            showAlert('Error: ' + data.message, 'danger');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showAlert('An error occurred while updating the duty status.', 'danger');
    })
    .finally(() => {
        btn.disabled = false;
        btn.textContent = 'Update Status';
    });
}

function showAlert(message, type) {
    const alertDiv = document.getElementById('dutyAlert');
    alertDiv.textContent = message;
    alertDiv.className = 'duty-alert duty-alert-' + type;
    alertDiv.style.display = 'block';
}

// ============================================
// NOTE FUNCTIONS
// ============================================

function openNoteModal(staffId, date, type, recordId, note, staffName) {
    // Reset alerts
    const alertEl = document.getElementById('noteAlert');
    alertEl.className = 'duty-alert';
    alertEl.style.display = 'none';
    
    // Set form values
    document.getElementById('noteStaffId').value = staffId;
    document.getElementById('noteDutyDate').value = date;
    document.getElementById('noteTableType').value = type || 'regular';
    document.getElementById('noteRecordId').value = recordId || '';
    
    // Set staff name
    document.getElementById('noteStaffName').textContent = staffName || 'Staff ID: ' + staffId;
    
    // Set formatted date
    const dateObj = new Date(date + 'T00:00:00');
    document.getElementById('noteDate').textContent = dateObj.toLocaleDateString('en-US', { 
        weekday: 'long', 
        year: 'numeric', 
        month: 'long', 
        day: 'numeric' 
    });
    
    // Set current note
    const currentNote = note || '';
    document.getElementById('noteCurrentNote').textContent = currentNote || 'No note';
    document.getElementById('noteContent').value = currentNote;
    
    // Update modal title
    const dateDisplay = dateObj.toLocaleDateString('en-US', { month: 'short', day: 'numeric' });
    document.getElementById('noteModalTitle').textContent = (currentNote ? 'Edit Note - ' : 'Add Note - ') + dateDisplay;
    
    // Show modal
    document.getElementById('noteModal').style.display = 'block';
    document.body.style.overflow = 'hidden';
}

function closeNoteModal() {
    document.getElementById('noteModal').style.display = 'none';
    document.body.style.overflow = 'auto';
}

function updateNote() {
    const staffId = document.getElementById('noteStaffId').value;
    const dutyDate = document.getElementById('noteDutyDate').value;
    const tableType = document.getElementById('noteTableType').value;
    const recordId = document.getElementById('noteRecordId').value;
    const note = document.getElementById('noteContent').value;
    
    if (!staffId || !dutyDate || !tableType) {
        showNoteAlert('Please fill in all required fields.', 'danger');
        return;
    }
    
    const btn = document.getElementById('updateNoteBtn');
    btn.disabled = true;
    btn.textContent = 'Saving...';
    
    const formData = new FormData();
    formData.append('staff_id', staffId);
    formData.append('attendance_date', dutyDate);
    formData.append('source', tableType);
    if (recordId) {
        formData.append('record_id', recordId);
    }
    formData.append('note', note);
    
    fetch('<?= base_url("admin/Roster_controller/update_note"); ?>', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNoteAlert('Success: ' + data.message, 'success');
            setTimeout(() => {
                closeNoteModal();
                location.reload();
            }, 1200);
        } else {
            showNoteAlert('Error: ' + data.message, 'danger');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNoteAlert('An error occurred while saving the note.', 'danger');
    })
    .finally(() => {
        btn.disabled = false;
        btn.textContent = 'Save Note';
    });
}

function showNoteAlert(message, type) {
    const alertDiv = document.getElementById('noteAlert');
    alertDiv.textContent = message;
    alertDiv.className = 'duty-alert duty-alert-' + type;
    alertDiv.style.display = 'block';
}

// ============================================
// EVENT LISTENERS
// ============================================

// Close modals when clicking outside
window.onclick = function(event) {
    const dutyModal = document.getElementById('dutyModal');
    const noteModal = document.getElementById('noteModal');
    if (event.target == dutyModal) {
        closeDutyModal();
    }
    if (event.target == noteModal) {
        closeNoteModal();
    }
}

// Keyboard shortcut - Escape to close
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeDutyModal();
        closeNoteModal();
    }
});

document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.sdr-duty-clickable').forEach(box => {
        box.title = 'Click to edit duty status';
    });
});

document.getElementById('modalDutyStatus').addEventListener('change', function() {
    toggleTimeFields(this.value);
});
</script>