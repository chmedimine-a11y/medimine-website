<div class="content-wrapper">
    <?php 
        $total_adv_all = 0;
        $total_ret_all = 0;
        $total_voucher_all = 0;
        $grand_cash_in_hand = 0; 

        foreach($staff_balances as $s) {
            $total_adv_all += $s['total_adv'];
            $total_ret_all += $s['total_ret'];
            $total_voucher_all += $s['total_voucher'];
            $grand_cash_in_hand += ($s['total_adv'] - ($s['total_voucher'] + $s['total_ret']));
        }
    ?>

    <section class="content-header" style="padding-bottom: 10px;">
        <h5 style="margin: 0; font-weight: bold;">Staff Cash Balance Summary</h5>
    </section>

    <section class="content">
        <div class="row">
            <div class="col-md-4">
                <div class="info-box" style="min-height: 60px;">
                    <span class="info-box-icon bg-aqua" style="height: 60px; width: 60px; line-height: 60px; font-size: 25px;"><i class="fa fa-money"></i></span>
                    <div class="info-box-content" style="margin-left: 60px; padding: 5px 10px;">
                        <span class="info-box-text" style="font-size: 12px;">Total Given</span>
                        <span class="info-box-number" style="font-size: 16px;"><?php echo number_format($total_adv_all, 2); ?></span>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="info-box" style="min-height: 60px;">
                    <span class="info-box-icon bg-green" style="height: 60px; width: 60px; line-height: 60px; font-size: 25px;"><i class="fa fa-file-text-o"></i></span>
                    <div class="info-box-content" style="margin-left: 60px; padding: 5px 10px;">
                        <span class="info-box-text" style="font-size: 12px;">Total Voucher</span>
                        <span class="info-box-number" style="font-size: 16px;"><?php echo number_format($total_voucher_all, 2); ?></span>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="info-box" style="min-height: 60px;">
                    <span class="info-box-icon bg-red" style="height: 60px; width: 60px; line-height: 60px; font-size: 25px;"><i class="fa fa-bank"></i></span>
                    <div class="info-box-content" style="margin-left: 60px; padding: 5px 10px;">
                        <span class="info-box-text" style="font-size: 12px;">Cash In Hand</span>
                        <span class="info-box-number" style="font-size: 16px;"><?php echo number_format($grand_cash_in_hand, 2); ?></span>
                    </div>
                </div>
            </div>
        </div>

      <div class="box box-primary">
    <div class="box-body table-responsive">
        <table class="table table-striped table-bordered">
            <thead>
                <tr class="bg-gray">
                    <th width="50">SL</th>
                    <th>Staff Name</th>
                    <th>Employee ID</th>
                    <th>Total Given</th>
                    <th>Total Returned</th>
                    <th>Voucher Amount</th>
                    <th class="text-danger">Cash in Hand</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $sl = 1;   // ✅ Serial counter start
                foreach($staff_balances as $s):  
                    $balance = $s['total_adv'] - ($s['total_voucher'] + $s['total_ret']);
                ?>
                <tr>
                    <td><?php echo $sl++; ?></td> <!-- ✅ SL show -->

                    <td><?php echo $s['name']; ?></td>
                    <td><?php echo $s['employee_id']; ?></td>
                    <td><?php echo number_format($s['total_adv'], 2); ?></td>
                    <td><?php echo number_format($s['total_ret'], 2); ?></td>
                    <td><?php echo number_format($s['total_voucher'], 2); ?></td> 
                    <td class="text-danger">
                        <b><?php echo number_format($balance, 2); ?></b>
                    </td>
                    <td>
                        <a href="<?php echo site_url('admin/expense/staff_history/'.$s['id']); ?>" class="btn btn-info btn-xs">
                            <i class="fa fa-reorder"></i> View History
                        </a>
                        <a href="<?php echo site_url('admin/expense/staff_documents/'.$s['id']); ?>" class="btn btn-primary btn-xs">
                            <i class="fa fa-file"></i> Documents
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
    </section>
</div>