<div class="container-fluid p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="mb-0" style="color: #0076a3; font-weight: 700;">
                <i class="fas fa-calendar-check mr-2"></i> বার্ষিক স্বাস্থ্য প্রতিবেদন (Jan - Dec)
            </h5>
        </div>
        <div class="text-right">
            <span class="badge badge-pill p-2 px-3 shadow-sm" style="background: #0076a3; color: white;">
                Total Records: <?= !empty($reports) ? count($reports) : 0; ?>
            </span>
        </div>
    </div>

    <div class="card border-0 shadow-sm" style="border-radius: 12px; overflow: hidden;">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead style="background-color: #0076a3; color: white;">
                   <tr>
    <th class="py-3 pl-4">SL</th>
    <th class="py-3">মাস-তারিখ</th>
    <th class="py-3">শারীরিক পরিমাপ</th>
    <th class="py-3">সমস্যাসমূহ (C/C) ও পরীক্ষা (O/E)</th>
    <th class="py-3">চিকিৎসা ও পরামর্শ (Rx)</th>
    <th class="py-3">চিকিৎসক</th>
</tr>

                </thead>

                <tbody>
                <?php if (!empty($reports)): ?>
                    <?php 
                        $sl = 1;
                        foreach ($reports as $row): 

                        // BMI Calculation
                        $bmi = "—";
                        if (!empty($row['height']) && !empty($row['weight']) && $row['height'] > 0) {
                            $heightM = $row['height'] / 100;
                            $bmi = round($row['weight'] / ($heightM * $heightM), 1);
                        }
                    ?>
                    <tr>
                        <td class="pl-4 align-middle font-weight-bold text-muted">
                           # <?= $sl++; ?>
                        </td>

                        <td class="align-middle">
                            <div class="font-weight-bold text-uppercase" style="color: #0076a3; letter-spacing: 0.5px;">
                                <?= $row['month']; ?>
                            </div>
                            <small class="text-muted">
                                <?= date('d-M-Y', strtotime($row['create_at'])); ?>
                            </small>
                        </td>

                        <td class="align-middle">
                            <small class="d-block text-secondary">
                                উচ্চতা: <strong><?= $row['height']; ?></strong> cm
                            </small>
                            <small class="d-block text-secondary">
                                ওজন: <strong><?= $row['weight']; ?></strong> kg
                            </small>
                            <small class="d-block font-weight-bold" style="color: #0076a3;">
                                বিএমআই: <?= $bmi; ?>
                            </small>
                        </td>

                        <td class="align-middle">
                            <div class="small">
                                <span class="d-block"><strong>C/C:</strong> <?= $row['cc']; ?></span>
                                <span class="d-block text-muted"><strong>O/E:</strong> <?= $row['investigation']; ?></span>
                            </div>
                        </td>

                        <td class="align-middle">
                            <div class="p-2 rounded shadow-sm" style="font-size: 0.85rem; background-color: #f0faff; border-left: 4px solid #0076a3; color: #333;">
                                <?= nl2br($row['treatment']); ?>
                            </div>
                        </td>
                        
                        
                         <td class="align-middle">
                            <div class="p-2 rounded shadow-sm" style="font-size: 0.85rem; background-color: #f0faff; border-left: 4px solid #0076a3; color: #333;">
                                <?= nl2br($row['doctor_name']); ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            কোন রিপোর্ট পাওয়া যায়নি।
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    .table thead th { border: none; font-weight: 600; font-size: 13px; text-transform: uppercase; }
    .table tbody td { border-top: 1px solid #f0f0f0; vertical-align: middle; font-size: 14px; }
    tr:nth-child(even) { background-color: #f8fcff; }
    .font-weight-bold { font-weight: 700 !important; }
</style>

