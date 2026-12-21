<style>
    /* Professional Tiny UI Overrides */
    .content-wrapper { background: #f8f9fc; font-size: 0.85rem; }
    .nav-tabs-custom { border-bottom: 2px solid #eaecf4; gap: 5px; }
    .nav-tabs-custom .nav-link { 
        border: none; color: #a3a6b1; font-weight: 600; padding: 8px 16px; 
        font-size: 0.8rem; text-transform: uppercase; transition: 0.2s;
    }
    .nav-tabs-custom .nav-link.active { 
        color: #4e73df; background: none; border-bottom: 2px solid #4e73df; 
    }
    
    .table-tiny { margin-bottom: 0; }
    .table-tiny thead th { 
        background: #f1f3f9; border: none; font-size: 0.7rem; 
        text-transform: uppercase; color: #5a5c69; padding: 8px; 
    }
    .table-tiny td { padding: 8px; vertical-align: middle; border-bottom: 1px solid #f2f2f2; }
    
    .badge-soft { padding: 4px 8px; border-radius: 4px; font-weight: 600; font-size: 0.7rem; }
    .badge-soft-success { background: #e6fffa; color: #059669; }
    .badge-soft-danger { background: #fff5f5; color: #e53e3e; }
    
    .btn-tiny { padding: 2px 8px; font-size: 0.75rem; border-radius: 4px; }
</style>

<div class="container-fluid py-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="m-0 font-weight-bold text-gray-800"><i class="fas fa-notes-medical mr-2 text-primary"></i>Health Records</h5>
        <span class="text-muted small">ID: #<?= $this->session->userdata('user_id'); ?></span>
    </div>

    <ul class="nav nav-tabs nav-tabs-custom mb-3" id="healthTab" role="tablist">
        <li class="nav-item">
            <a class="nav-link active" data-toggle="tab" href="#tab-vitals">Clinical Logs</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-toggle="tab" href="#tab-billing">Invoices</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-toggle="tab" href="#tab-docs">Documents</a>
        </li>
    </ul>

    <div class="tab-content bg-white shadow-sm rounded">
        
        <div class="tab-pane fade show active" id="tab-vitals">
            <div class="table-responsive">
                <table class="table table-tiny">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Medical Staff</th>
                            <th>Metrics</th>
                            <th>Observation & Treatment</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($vitals as $v): ?>
                        <tr>
                            <td class="text-nowrap"><?= date('d M, y', strtotime($v->create_at)); ?></td>
                            <td class="font-weight-bold text-dark"><?= $v->doctor_name; ?></td>
                            <td>
                                <span class="text-primary"><?= $v->height; ?>cm</span> / 
                                <span class="text-success"><?= $v->weight; ?>kg</span>
                            </td>
                            <td>
                                <div class="text-truncate" style="max-width: 300px;" title="<?= $v->treatment; ?>">
                                    <strong><?= $v->cc; ?>:</strong> <?= $v->treatment; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="tab-pane fade" id="tab-billing">
            <div class="table-responsive">
                <table class="table table-tiny">
                    <thead>
                        <tr>
                            <th>Inv #</th>
                            <th>Date</th>
                            <th>Provider</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($bills as $b): ?>
                        <tr>
                            <td class="font-weight-bold">#<?= $b->bill_no; ?></td>
                            <td><?= date('d/m/y', strtotime($b->date)); ?></td>
                            <td><?= $b->doctor_name; ?></td>
                            <td class="font-weight-bold">$<?= number_format($b->grand_total, 2); ?></td>
                            <td>
                                <span class="badge-soft <?= $b->status == 'paid' ? 'badge-soft-success' : 'badge-soft-danger'; ?>">
                                    <?= strtoupper($b->status); ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="tab-pane fade" id="tab-docs">
            <div class="table-responsive">
                <table class="table table-tiny">
                    <thead>
                        <tr>
                            <th>Document Type</th>
                            <th>Description</th>
                            <th>Upload Date</th>
                            <th class="text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($docs as $d): ?>
                        <tr>
                            <td class="font-weight-bold text-primary">
                                <i class="far fa-file-alt mr-2"></i><?= $d->document_type; ?>
                            </td>
                            <td class="text-muted small"><?= $d->description; ?></td>
                            <td><?= date('d M, Y', strtotime($d->date_upload)); ?></td>
                            <td class="text-right">
                                <a href="<?= base_url($d->file_path); ?>" class="btn btn-outline-primary btn-tiny" target="_blank">
                                    <i class="fas fa-external-link-alt"></i> View
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>