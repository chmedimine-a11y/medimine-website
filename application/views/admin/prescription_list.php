<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prescription Records | Medimine</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        :root {
            --bg-blue: #cfe2f3;
            --header-blue: #3399ff;
            --dark-blue: #03495e;
            --border-gray: #dee2e6;
        }

        body { background-color: var(--bg-blue); font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; font-size: 13px; }
        
        .top-nav { background-color: var(--nav-blue); border-bottom: 1px solid var(--border-gray); display: flex; padding: 2px 10px; gap: 10px; }
        .top-nav a { text-decoration: none; color: #333; padding: 5px 8px; border-right: 1px solid #ccc; font-size: 11px; }
        .top-nav a.active { background: #fff; font-weight: bold; }

        .list-header {
            background: var(--header-blue);
            color: white;
            padding: 15px 25px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .table-container {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            margin-top: -20px;
        }

        .table thead {
            background-color: #f8f9fa;
            border-bottom: 2px solid var(--header-blue);
        }

        .table thead th {
            text-transform: uppercase;
            font-size: 11px;
            letter-spacing: 0.5px;
            color: #555;
            padding: 12px;
        }

        .table tbody tr { transition: 0.2s; border-bottom: 1px solid #eee; }
        .table tbody tr:hover { background-color: #f1f8ff; }

        .patient-id {
            background: #e7f3ff;
            color: #007bff;
            padding: 2px 8px;
            border-radius: 4px;
            font-family: 'Courier New', monospace;
            font-weight: bold;
        }

        .btn-action {
            font-size: 11px;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 4px;
            text-transform: uppercase;
        }
        
        .search-box {
            background: rgba(255,255,255,0.2);
            border: 1px solid rgba(255,255,255,0.3);
            color: white;
            border-radius: 20px;
            padding-left: 15px;
        }
        .search-box::placeholder { color: #eee; }
        .search-box:focus { background: white; color: #333; box-shadow: none; }

        .top-nav a:hover {
            background-color: #0d6efd;
            transform: translateY(-1px);
        }
    </style>
</head>
<body>

    <!-- Top Navigation -->
    <div class="top-nav" style="background:#03495e; color: white;">
        <a href="<?= base_url('Prescription_controll/generate_prescription') ?>" style="color: white;">Generate Prescription</a>
        <a href="<?= base_url('Prescription_controll/prescription_list') ?>" style="color: white;">Prescription List</a>
        <a href="<?= base_url('Prescription_controll/manage_medicine') ?>" style="color: white;">Manage Medicine</a>
        <a href="<?= base_url('Prescription_controll/manage_disease') ?>" style="color: white;">Manage Disease</a>
        <a href="<?= base_url('Prescription_controll/patient_report') ?>"style="color: white;">Patient Report</a>
    </div>

    <!-- Header Section -->
    <div class="list-header">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h4 class="mb-0"><i class="bi bi-journal-medical me-2"></i>Patient Prescription Records</h4>
                    <p class="mb-0 small opacity-75">View and manage patient history and follow-up visits</p>
                </div>
                <div class="col-md-6">
                    <form action="<?= base_url('Prescription_controll/prescription_list') ?>" method="GET" class="d-flex gap-2 justify-content-end">
                        <div class="input-group" style="width: 300px;">
                            <input type="text" name="search" class="form-control form-control-sm search-box" placeholder="Name or Medimine ID..." value="<?= $this->input->get('search') ?>">
                            <button class="btn btn-light btn-sm px-3" style="border-radius: 0 20px 20px 0;"><i class="bi bi-search"></i></button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid py-4">
        <div class="table-container">
            <table class="table table-borderless align-middle mb-0">
                <thead>
                    <tr>
                        <th width="50">SL.</th>
                        <th width="120">Visit Date</th>
                        <th width="150">Medimine ID</th>
                        <th>Patient Name</th>
                        <th>Patient Age</th>
                        <th width="100" class="text-center">Visits</th>
                        <th class="text-end px-4">Management Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($prescriptions)): ?>
                        <?php 
                            // Using offset passed from controller for accurate numbering on page 2, 3 etc.
                            $sl = (isset($offset)) ? $offset + 1 : 1; 
                            foreach($prescriptions as $row): 
                        ?>
                        <tr>
                            <td class="text-muted fw-bold"><?= $sl++ ?></td>
                            <td class="text-muted fw-bold">
                                <?= date('d M, Y', strtotime($row['prescription_date'])) ?>
                            </td>
                            <td><span class="patient-id"><?= $row['medimine_id'] ?></span></td>
                            <td>
                                <div class="fw-bold text-dark" style="font-size: 14px;"><?= $row['patient_name'] ?></div>
                            </td>
                            <td><?= $row['age'] ?>Y <?= $row['month'] ?>M <?= $row['day'] ?>D</td>
                            <td class="text-center">
                                <span class="badge rounded-pill bg-secondary" style="font-size: 10px;">Visit #1</span>
                            </td>
                            <td class="text-end px-4">
                                <div class="btn-group shadow-sm">
                                    <a href="<?= base_url('Prescription_controll/view_prescription/'.$row['id']) ?>" class="btn btn-white btn-sm border btn-action text-info"><i class="bi bi-file-earmark-text"></i> First Visit</a>
                                    <a href="<?= base_url('Prescription_controll/view_followup_prescription/'.$row['id']) ?>" class="btn btn-white btn-sm border btn-action text-dark"><i class="bi bi-file-earmark-text"></i> Follow-up</a>
                                    <a href="<?= base_url('Prescription_controll/follow_up/'.$row['id']) ?>" class="btn btn-primary btn-sm btn-action"><i class="bi bi-plus-circle"></i> Go Follow Up</a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">No records found matching your search.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
            
            <!-- Pagination Footer -->
            <div class="card-footer bg-white border-top p-3">
                <div class="d-flex justify-content-center">
                    <?php if(isset($pagination_links)): ?>
                        <?= $pagination_links ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

</body>
</html>