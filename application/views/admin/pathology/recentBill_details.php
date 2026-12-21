<?php
$currency_symbol = $this->customlib->getHospitalCurrencyFormat();
$amount=0;

$currency_symbol = $this->customlib->getHospitalCurrencyFormat();
$amount = 0;

/* =========================
   FETCH PAYMENT MODE (VIEW)
   ========================= */
$payment_mode = 'N/A';

$payment_row = $this->db
    ->select('payment_mode')
    ->from('transactions')
    ->where('pathology_billing_id', $result->id)
    ->order_by('id', 'DESC')
    ->limit(1)
    ->get()
    ->row();

if (!empty($payment_row)) {
    $payment_mode = ucfirst($payment_row->payment_mode);
}

?>
<style>
    @page {
        size: A5;
        margin: 0.5cm;
    }
    body {
        font-family: 'Helvetica Neue', Arial, sans-serif;
        font-size: 10px;
        line-height: 1.3;
    }
    .invoice-container {
        width: 100%;
        max-width: 14.8cm;
        margin: 0 auto;
        background: white;
    }
    .invoice-header {
        border-bottom: 2px solid #333;
        padding-bottom: 8px;
        margin-bottom: 12px;
    }
    .invoice-title {
        font-size: 16px;
        font-weight: bold;
        color: #2c3e50;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    .invoice-details {
        background: #f8f9fa;
        padding: 10px;
        border-radius: 4px;
        margin-bottom: 12px;
        border-left: 3px solid #3498db;
    }
    .patient-info-card {
        background: #f8f9fa;
        padding: 8px;
        border-radius: 4px;
        margin-bottom: 10px;
        border: 1px solid #dee2e6;
    }
    .invoice-table {
        width: 100%;
        border-collapse: collapse;
        margin: 10px 0;
    }
    .invoice-table th {
        background: #2c3e50;
        color: white;
        padding: 6px 4px;
        font-size: 9px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .invoice-table td {
        padding: 5px 4px;
        border-bottom: 1px solid #dee2e6;
        vertical-align: top;
    }
    .invoice-table tr:last-child td {
        border-bottom: none;
    }
    .amount-section {
        background: #f8f9fa;
        padding: 8px;
        border-radius: 4px;
        margin-top: 10px;
        border-top: 2px solid #2c3e50;
    }
    .total-row {
        font-weight: bold;
        background: #e8f4fc;
        border-top: 2px solid #3498db !important;
    }
    .due-row {
        color: #e74c3c;
        font-weight: bold;
    }
    .label {
        font-weight: 600;
        color: #2c3e50;
        min-width: 80px;
        display: inline-block;
    }
    .value {
        color: #34495e;
    }
    .text-right {
        text-align: right;
    }
    .text-left {
        text-align: left;
    }
    .text-center {
        text-align: center;
    }
    .col-6 {
        width: 50%;
        float: left;
        box-sizing: border-box;
        padding: 0 5px;
    }
    .clearfix::after {
        content: "";
        clear: both;
        display: table;
    }
    .invoice-footer {
        margin-top: 15px;
        padding-top: 8px;
        border-top: 1px solid #ccc;
        font-size: 9px;
        color: #7f8c8d;
    }
    .print-header-img {
        max-height: 60px;
        width: auto;
    }
    .invoice-number {
        background: #3498db;
        color: white;
        padding: 4px 10px;
        border-radius: 3px;
        font-weight: bold;
        display: inline-block;
        margin-bottom: 5px;
    }
    .payment-info {
        background: #f1f8e9;
        padding: 6px;
        border-radius: 4px;
        margin-top: 8px;
        border-left: 3px solid #4caf50;
    }
</style>

<div class="invoice-container">
    <!-- Header Section -->
    <div class="fixed-print-header">
        <?php if (!empty($print_details[0]['print_header'])) { ?>
            <div class="text-center">
                <img src="<?php
                    if (!empty($print_details[0]['print_header'])) {
                    echo $this->media_storage->getImageURL($print_details[0]['print_header']);
                }
                ?>" class="print-header-img">
            </div>
        <?php } ?>
    </div>
    
    <!-- Invoice Title -->
    <div class="invoice-header text-center">
        <div class="invoice-title">Pathology Test Invoice</div>
        <div class="invoice-number"><?php echo $bill_prefix.$result->id; ?></div>
        <div style="color: #7f8c8d; font-size: 9px;">
            Date: <?php echo $this->customlib->YYYYMMDDHisTodateFormat($result->date); ?>
        </div>
    </div>
    
    <!-- Patient Information -->
    <div class="patient-info-card clearfix">
        <div class="col-6">
            <div><span class="label">Patient:</span> <span class="value"><?php echo composePatientName($result->patient_name,$result->patient_id); ?></span></div>
            <div><span class="label">Mobile:</span> <span class="value"><?php echo $result->mobileno ?: $this->lang->line('not_available'); ?></span></div>
            <div><span class="label">Age:</span> <span class="value"><?php echo $this->customlib->get_patient_current_age($result->patient_id); ?></span></div>
        </div>
        <div class="col-6">
            <div><span class="label">Gender:</span> <span class="value"><?php echo $this->lang->line(strtolower($result->gender)); ?></span></div>
            <div><span class="label">Case ID:</span> <span class="value"><?php echo $result->case_reference_id; ?></span></div>
            <div><span class="label">Prescription:</span> <span class="value"><?php echo $prescription; ?></span></div>
        </div>
        <div class="clearfix"></div>
        <?php if ($result->address) : ?>
        <div style="margin-top: 5px;">
            <span class="label">Address:</span> <span class="value"><?php echo $result->address; ?></span>
        </div>
        <?php endif; ?>
    </div>
    
    <!-- Additional Fields -->
    <?php if (!empty($fields)) : ?>
    <div class="invoice-details">
        <?php foreach ($fields as $fields_key => $fields_value) {
            $display_field = $result->{"$fields_value->name"};
            if ($fields_value->type == "link") {
                $display_field = "<a href=\"" . $result->{"$fields_value->name"} . "\" target='_blank'>" . $result->{"$fields_value->name"} . "</a>";
            }
            ?>
            <div style="margin-bottom: 3px;">
                <span class="label"><?php echo $fields_value->name ?>:</span>
                <span class="value"><?php echo $display_field; ?></span>
            </div>
        <?php } ?>
    </div>
    <?php endif; ?>
    
    <!-- Test Details Table -->
    <table class="invoice-table">
        <thead>
            <tr>
                <th width="5%" class="text-center">#</th>
                <th width="45%" class="text-left">Test Name</th>
                <th width="15%" class="text-center">Date</th>
                <th width="15%" class="text-center">Tax</th>
                <th width="20%" class="text-right">Amount</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $row_counter=1;
            $tax_amt=0;
            foreach ($result->pathology_report as $report_key=> $report_value) {
                $amount+=$report_value->apply_charge;
                
                if($report_value->tax_percentage>0){
                    $tax=($report_value->apply_charge*$report_value->tax_percentage/100);
                }else{
                    $tax=0;
                }
                $tax_amt +=$tax;
            ?>
            <tr>
                <td class="text-center"><?php echo $row_counter; ?></td>
                <td><?php echo $report_value->test_name; ?><br>
                    <small style="color: #7f8c8d;">(<?php echo $report_value->short_name; ?>)</small>
                </td>
                <td class="text-center"><?php echo $this->customlib->YYYYMMDDTodateFormat($report_value->reporting_date); ?></td>
                <td class="text-center"><?php echo amountFormat($tax)."<br><small>(".$report_value->tax_percentage."%)</small>"; ?></td>
                <td class="text-right"><?php echo $currency_symbol . amountFormat($report_value->apply_charge); ?></td>
            </tr>
            <?php
                $row_counter++;
            }
            ?>
        </tbody>
    </table>
    
    <!-- Amount Summary -->
    <div class="amount-section">
        <table style="width: 100%;">
            <tr>
                <td width="70%">Subtotal:</td>
                <td width="30%" class="text-right"><?php echo $currency_symbol . amountFormat($amount); ?></td>
            </tr>
            <tr>
                <td>Tax:</td>
                <td class="text-right"><?php 
                    $tax_per = ($amount > 0) ? ($result->tax*100 / $amount) : 0;
                    echo $currency_symbol . amountFormat($result->tax) . ' (' . amountFormat($tax_per) . '%)'; 
                ?></td>
            </tr>
            <tr>
                <td>Discount:</td>
                <td class="text-right"><?php 
                    echo $currency_symbol . amountFormat($result->discount);
                    $discount_per = ($amount > 0) ? ($result->discount * 100) / $amount : 0;
                    echo ' (' . number_format((float)$discount_per, 2, '.', '') . '%)';
                ?></td>
            </tr>
            <tr class="total-row">
                <td><strong>Grand Total:</strong></td>
                <td class="text-right"><strong><?php echo $currency_symbol . amountFormat(($amount + $result->tax - $result->discount)); ?></strong></td>
            </tr>
            <tr>
                <td>Paid Amount:</td>
                <td class="text-right"><?php echo $currency_symbol . amountFormat($result->total_deposit); ?></td>
            </tr>
            <tr class="due-row">
                <td>Balance Due:</td>
                <td class="text-right"><?php echo $currency_symbol . amountFormat(($amount + $result->tax - $result->discount) - $result->total_deposit); ?></td>
            </tr>
        </table>
        
        <!-- Payment Information -->
        <div class="payment-info">
            <div><span class="label">Payment Mode:</span> <span class="value"><?php echo $payment_mode; ?></span></div>
        </div>
    </div>
    
    <!-- Footer -->
    <div class="invoice-footer text-center">
        <?php if (!empty($print_details[0]['print_footer'])) { ?>
            <div class="footer-fixed">
                <?php echo $print_details[0]['print_footer']; ?>
            </div>
        <?php } ?>
    </div>
</div>