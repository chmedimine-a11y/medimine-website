<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hospital Digital Prescription System</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    
    <style>
        :root {
            --bg-blue: #cfe2f3;
            --header-blue: #3d85c6;
            --nav-blue: #ebf1f8;
            --border-gray: #a6a6a6;
            --primary-blue: #007bff;
        }

        body { background-color: var(--bg-blue); font-family: 'Segoe UI', sans-serif; font-size: 11px; height: 100vh; margin: 0; overflow: hidden; }
        .full-page-wrapper { display: flex; height: 100vh; flex-direction: column; }

        /* Navigation */
        .top-nav { background-color: var(--nav-blue); border-bottom: 1px solid var(--border-gray); display: flex; padding: 2px 10px; gap: 10px; }
        .top-nav a { text-decoration: none; color: #333; padding: 5px 8px; border-right: 1px solid #ccc; font-size: 11px; }
        .top-nav a.active { background: #fff; font-weight: bold; }

        /* Patient Info Bar */
        .patient-info-bar { background: #3399ff; padding: 8px 15px; border-bottom: 1px solid var(--border-gray); color: white; }
        .action-btn { background: white; border: 1px solid #aaa; padding: 4px 10px; text-align: center; border-radius: 4px; font-size: 11px; cursor: pointer; min-width: 80px; transition: 0.2s; color: #333; }
        .action-btn:hover { background: #f8f9fa; border-color: var(--header-blue); }
        .action-btn i { font-size: 16px; display: block; color: var(--header-blue); }

        /* Layout Grid */
        .main-grid { display: grid; grid-template-columns: 320px 1fr; height: calc(100vh - 120px); }
        .column { overflow-y: auto; padding: 12px; border-right: 1px solid var(--border-gray); }

        /* Sidebar Styling */
        .sidebar-section { margin-bottom: 12px; background: rgba(255,255,255,0.4); padding: 5px; border-radius: 4px; border: 1px solid rgba(0,0,0,0.05); }
        .section-header { font-size: 10px; font-weight: bold; color: #444; border-bottom: 1px solid var(--header-blue); margin-bottom: 6px; display: flex; justify-content: space-between; align-items: center; text-transform: uppercase; }
        
        .x-small { font-size: 9px; font-weight: bold; color: #666; }
        .info-label { font-size: 9px; font-weight: bold; text-transform: uppercase; display: block; margin-bottom: 2px; }

        /* Rx Panel */
        .rx-panel { background: white; padding: 20px; }
        .rx-symbol { font-size: 3rem; color: var(--header-blue); font-family: Georgia; font-weight: bold; line-height: 1; }
        .dose-input { width: 35px; text-align: center; border: 1px solid #ccc; font-weight: bold; border-radius: 3px; }
        
        .btn-add-item { font-size: 9px; color: #fff; background: var(--header-blue); cursor: pointer; padding: 1px 6px; border-radius: 2px; border: none; }
        .remove-row { color: #dc3545; cursor: pointer; font-weight: bold; font-size: 16px; }

        .select2-container--default .select2-selection--single { height: 31px; font-size: 11px; border: 1px solid #ced4da; }
        
        /* O/E Row Styles */
        .oe-row { display: flex; align-items: center; justify-content: space-between; margin-bottom: 5px; background: #fff; padding: 4px 8px; border: 1px solid #dee2e6; border-radius: 4px; }
        .oe-label { font-weight: 600; color: #444; font-size: 10px; flex: 1; }
        .oe-input-wrap { flex: 1.5; }

        .header-input-box {  padding: 5px 10px; border-radius: 4px; border: 1px solid rgba(255,255,255,0.2); }
        .top-nav a:hover {
    background-color: #0d6efd;
    transform: translateY(-1px);
}
    </style>
</head>
<body>

<form id="prescForm" action="<?= base_url('Prescription_controll/save_prescription') ?>" method="POST" class="full-page-wrapper">
    <div class="top-nav" style="background:#03495e; color: white;">
        <a href="<?= base_url('Prescription_controll/generate_prescription') ?>"style="color: white;">Generate Prescription</a>
        <a href="<?= base_url('Prescription_controll/prescription_list') ?>"style="color: white;">Prescription List</a>
        <a href="<?= base_url('Prescription_controll/manage_medicine') ?>"style="color: white;">Manage Medicine</a>
        <a href="<?= base_url('Prescription_controll/manage_disease') ?>"style="color: white;">Manage Disease</a>
        <a href="<?= base_url('Prescription_controll/patient_report') ?>"style="color: white;">Patient Report</a>
    </div>
