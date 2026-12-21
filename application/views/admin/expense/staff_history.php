<div class="content-wrapper">
    <?php 
        // Capture filter inputs
        $filter_type = $this->input->get('type');
        $from_date   = $this->input->get('from_date');
        $to_date     = $this->input->get('to_date');

        // Calculate Stats based on the $history array provided by controller
        $staff_total_given = 0;
        $staff_total_voucher = 0;
        $staff_total_return = 0;
        $running_bal = 0;

        if(!empty($history)) {
            foreach($history as $h) {
                $staff_total_given += $h['dr'];
                if($h['type'] == 'voucher') $staff_total_voucher += $h['cr'];
                if($h['type'] == 'return') $staff_total_return += $h['cr'];
            }
        }
        $current_cash_in_hand = $staff_total_given - ($staff_total_voucher + $staff_total_return);
    ?>

    <section class="content-header" style="padding-bottom: 10px;">
        <h5><b><?php echo $staff['name']; ?></b> - Detailed Transaction History</h5> 
    </section>

    <section class="content">
        
        <div class="row">
            <div class="col-md-4">
                <div class="info-box" style="min-height: 60px;">
                    <span class="info-box-icon bg-aqua" style="height: 60px; width: 60px; line-height: 60px; font-size: 25px;"><i class="fa fa-money"></i></span>
                    <div class="info-box-content" style="margin-left: 60px; padding: 5px 10px;">
                        <span class="info-box-text" style="font-size: 11px;">Total Given</span>
                        <span class="info-box-number" style="font-size: 15px;"><?php echo number_format($staff_total_given, 2); ?></span>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="info-box" style="min-height: 60px;">
                    <span class="info-box-icon bg-blue" style="height: 60px; width: 60px; line-height: 60px; font-size: 25px;"><i class="fa fa-file-text-o"></i></span>
                    <div class="info-box-content" style="margin-left: 60px; padding: 5px 10px;">
                        <span class="info-box-text" style="font-size: 11px;">Total Vouchers</span>
                        <span class="info-box-number" style="font-size: 15px;"><?php echo number_format($staff_total_voucher, 2); ?></span>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="info-box" style="min-height: 60px;">
                    <span class="info-box-icon bg-red" style="height: 60px; width: 60px; line-height: 60px; font-size: 25px;"><i class="fa fa-bank"></i></span>
                    <div class="info-box-content" style="margin-left: 60px; padding: 5px 10px;">
                        <span class="info-box-text" style="font-size: 11px;">Cash in Hand</span>
                        <span class="info-box-number" style="font-size: 15px;"><?php echo number_format($current_cash_in_hand, 2); ?></span>
                    </div>
                </div>
            </div>
        </div>
<div class="box box-default">
            <div class="box-body">
                <form method="GET" action="">
                    <div class="row">
                        <div class="col-md-3">
                            <label>From Date</label>
                            <input type="date" name="from_date" class="form-control input-sm" value="<?php echo $from_date; ?>">
                        </div>
                        <div class="col-md-3">
                            <label>To Date</label>
                            <input type="date" name="to_date" class="form-control input-sm" value="<?php echo $to_date; ?>">
                        </div>
                        <div class="col-md-3">
                            <label>Transaction Type</label>
                            <select name="type" class="form-control input-sm">
                                <option value="">All Types</option>
                                <option value="issue" <?php echo ($filter_type == 'issue') ? 'selected' : ''; ?>>Cash Given</option>
                                <option value="voucher" <?php echo ($filter_type == 'voucher') ? 'selected' : ''; ?>>Vouchers</option>
                                <option value="return" <?php echo ($filter_type == 'return') ? 'selected' : ''; ?>>Returns</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label>&nbsp;</label><br>
                            <button type="submit" class="btn btn-primary btn-sm"><i class="fa fa-search"></i> Filter</button>
                            <a href="<?php echo current_url(); ?>" class="btn btn-default btn-sm">Clear</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="box box-info">
            <div class="box-body table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th style="background-color: #39f; color: #ffffff; width: 40px;">SL</th>
                            <th style="background-color: #39f; color: #ffffff;">Date</th>
                            <th style="background-color: #39f; color: #ffffff;">Handovered to</th>
                            <th class="text-right" style="background-color: #39f; color: #ffffff;">Cash Given</th>
                            <th class="text-right" style="background-color: #39f; color: #ffffff;">Voucher Amount</th>
                            <th class="text-right" style="background-color: #39f; color: #ffffff;">Returned Amount</th>
                            <th class="text-right" style="background-color: #39f; color: #ffffff;">Cash in Hand</th>
                            <th style="background-color: #39f; color: #ffffff;">Purpose</th>
                            <th style="background-color: #39f; color: #ffffff;">Given By</th>
                            <th style="background-color: #39f; color: #ffffff;">Type</th> 
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        if(!empty($history)):
                            $sl = 1;
                            foreach($history as $h): 
                                $running_bal += ($h['dr'] - $h['cr']);
                        ?>
                        <tr>
                            <td><?php echo $sl++; ?></td>
                            <td><?php echo !empty($h['date']) ? date('d-m-Y h:i A', strtotime($h['date'])) : '-'; ?></td>
                            <td><?php echo $h['receiver']; ?></td>
                            <td class="text-right"><?php echo ($h['type'] == 'issue') ? number_format($h['dr'], 2) : '-'; ?></td>
                            <td class="text-right text-primary"><?php echo ($h['type'] == 'voucher') ? number_format($h['cr'], 2) : '-'; ?></td>
                            <td class="text-right text-success"><?php echo ($h['type'] == 'return') ? number_format($h['cr'], 2) : '-'; ?></td>
                            <td class="text-right">
                                <b class="<?php echo ($running_bal < 0) ? 'text-danger' : ''; ?>">
                                    <?php echo number_format($running_bal, 2); ?>
                                </b>
                            </td>
                            <td><?php echo $h['purpose']; ?></td>
                            <td><?php echo $h['provider']; ?></td>
                            <td>
                                <?php 
                                    if($h['type'] == 'issue') echo '<span class="label label-warning">CASH GIVEN</span>';
                                    elseif($h['type'] == 'voucher') echo '<span class="label label-primary">VOUCHER</span>';
                                    else echo '<span class="label label-success">RETURNED</span>';
                                ?>
                            </td>
                        </tr>
                        <?php endforeach; else: ?>
                        <tr><td colspan="10" class="text-center">No transactions found for the selected filter.</td></tr>
                        <?php endif; ?>
                    </tbody>
                    <tfoot>
                        <tr class="bg-gray">
                            <th colspan="6" class="text-right" style="font-size: 14px;">Running Net Balance:</th>
                            <th class="text-right text-red" style="font-size: 14px;">
                                <?php echo number_format($running_bal, 2); ?>
                            </th>
                            <th colspan="3"></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </section>
</div>