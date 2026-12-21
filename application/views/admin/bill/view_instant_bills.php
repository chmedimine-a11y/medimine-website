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
<div class="fixed-print-header">
    <?php if (!empty($print_details[0]['print_header'])) { ?>
        <div>
            <img src="<?php
                if (!empty($print_details[0]['print_header'])) {
                echo $this->media_storage->getImageURL($print_details[0]['print_header']);
            }
            ?>" class="img-responsive">
        </div>
    <?php } ?>
</div>    
<table class="table-print-full" width="100%">
    <thead>
        <tr>
            <td><div class="header-space">&nbsp;</div></td>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>
      <div class="content-body">
<div class="print-area p-1">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">  
                    <div class="row">
                        <div class="col-md-6">
                            <table class="noborder_table mb-0"> 
                                <tr>
                                    <th><?php echo $this->lang->line('bill_no'); ?></th>
                                    <td><?php echo $bill_prefix.$result->id; ?></td>
                                </tr>
                                <tr>
                                    <th><?php echo $this->lang->line('patient'); ?></th>
                                    <td><?php echo composePatientName($result->patient_name,$result->patient_id); ?></td>
                                </tr>                               
                                <tr>
                                    <th><?php echo $this->lang->line('mobile_no'); ?></th>
                                    <td><?php echo $result->mobileno ?: $this->lang->line('not_available'); ?></td>
                                </tr>
                                <tr>
                                    <th><?php echo $this->lang->line('prescription_no'); ?></th>
                                    <td><?php echo $prescription; ?></td>
                                </tr>
                                <tr>
                                    <th><?php echo $this->lang->line('age'); ?></th>
                                    <td><?php  echo $this->customlib->get_patient_current_age($result->patient_id); ?></td>
                                </tr>                               
                            </table>            
                        </div>
                        <div class="col-md-6 text-right">
                            <table class="noborder_table mb-0"> 
                                <tr>
                                    <th><?php echo $this->lang->line('date'); ?></th>
                                    <td><?php echo $this->customlib->YYYYMMDDHisTodateFormat($result->date); ?></td>
                                </tr>
                                <tr>
                                    <th><?php echo $this->lang->line('case_id'); ?></th>
                                    <td><?php echo $result->case_reference_id; ?></td>
                                </tr>
                                <tr>
                                    <th><?php echo $this->lang->line('gender'); ?></th>
                                    <td><?php echo $this->lang->line(strtolower($result->gender)); ?></td>
                                </tr>
                                <tr>
                                    <th><?php echo $this->lang->line('address'); ?></th>
                                    <td><?php echo $result->address ?: $this->lang->line('not_available'); ?></td>
                                </tr>
                            </table>                                               
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <table class="noborder_table">              
                            <?php if (!empty($fields)) {
                                foreach ($fields as $fields_key => $fields_value) {
                                    $display_field = $result->{"$fields_value->name"};
                                    if ($fields_value->type == "link") {
                                        $display_field = "<a href=" . $result->{"$fields_value->name"} . " target='_blank'>" . $result->{"$fields_value->name"} . "</a>";
                                    }
                                    ?>
                                    <tr>
                                        <th width="20%"><?php echo $fields_value->name ?></th>
                                        <td><?php echo $display_field ;?></td>
                                    </tr>
                                <?php }
                            }?>
                            </table>
                        </div>                  
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <table class="print-table">
                             <thead>
                                <tr class="line">
                                   <td>#</td>
                                   <td class="text-left"><?php echo $this->lang->line('test_name'); ?></td>
                                   <td><?php echo $this->lang->line('date'); ?></td>
                                   <td><?php echo $this->lang->line('tax'); ?> (%)</td>
                                   <td class="text-right"><?php echo $this->lang->line('net_amount').' ('. $currency_symbol .')'; ?></td>
                                </tr>
                             </thead>
                             <tbody>
                                <?php 
                      $row_counter=1;
                      $tax_amt=0;
                        foreach ($result->pathology_report as $report_key=> $report_value) {
                            // Add actual test price to subtotal
                            $amount+=$report_value->apply_charge;
                            
                            // Calculate tax on actual price (not discounted price)
                            if($report_value->tax_percentage>0){
                                $tax=($report_value->apply_charge*$report_value->tax_percentage/100);
                            }else{
                                $tax=0;
                            }
                            $tax_amt +=$tax;

                            ?>
                            <tr>
                                <td><?php echo $row_counter; ?></td>
                                <td><?php echo $report_value->test_name; ?>
                                  <br/>
                                  <?php echo "(".$report_value->short_name.")"; ?>
                                </td>                               
                                <td><?php echo  $this->customlib->YYYYMMDDTodateFormat($report_value->reporting_date); ?></td>
                                <td><?php echo amountFormat($tax)." (".$report_value->tax_percentage."%)"; ?></td>
                                <td class="text-right"><?php echo amountFormat($report_value->apply_charge); ?></td>                             
                            </tr>
                        <?php
                    $row_counter++;
                        }
                        ?>                                
                                <tr>
                                   <td colspan="3"></td>
                                   <td class="text-right"><?php echo $this->lang->line('subtotal'); ?></td>
                                   <td class="text-right"><?php echo $currency_symbol . "" . amountFormat($amount); ?></td>
                                </tr>
                                <tr>
                                   <td colspan="3" class="no-line"></td>
                                   <td class="text-right no-line"><?php echo $this->lang->line('tax'); ?></td>
                                   <td class="text-right no-line"><?php 
                                    $tax_per = ($amount > 0) ? ($result->tax*100 / $amount) : 0;
                                    echo $currency_symbol . "" . amountFormat($result->tax).' ('.amountFormat($tax_per).'%)'; ?>
                                   </td>
                                </tr>
                                <tr>
                                   <td colspan="3" class="no-line"></td>
                                   <td class="text-right no-line"><?php echo $this->lang->line('discount'); ?></td>
                                   <td class="text-right no-line"><?php echo $currency_symbol . "" . amountFormat($result->discount); ?>
                                   (<?php
                                            $discount_per =  ($amount > 0) ? ($result->discount * 100) / $amount : 0;                                       
                                            echo number_format((float)$discount_per, 2, '.', ''); echo "%";
                                   ?>)                             
                                   </td>
                                </tr>
                                <tr>
                                   <td colspan="3" class="no-line"></td>
                                   <td class="text-right no-line"><strong><?php echo $this->lang->line('grand_total'); ?></strong></td>
                                   <td class="text-right no-line"><strong><?php echo $currency_symbol . "" . amountFormat(($amount + $result->tax - $result->discount)); ?></strong></td>
                                </tr>
                                <tr>
                                   <td colspan="3" class="no-line"></td>
                                   <td class="text-right no-line"><?php echo $this->lang->line('paid'); ?></td>
                                   <td class="text-right no-line"><?php echo $currency_symbol . "" . amountFormat($result->total_deposit); ?></td>
                                </tr>
                                  <tr>
                                   <td colspan="3" class="no-line"></td>
                                   <td class="text-right no-line"><?php echo $this->lang->line('total_due'); ?></td>
                                   <td class="text-right no-line"><?php echo $currency_symbol . "" . amountFormat(($amount + $result->tax - $result->discount) - $result->total_deposit); ?></td>
                                </tr>
                                <tr>
    <td colspan="4" class="text-right"><?php echo $this->lang->line('payment_mode'); ?></td>
    <td class="text-right"><?php echo $payment_mode; ?></td>
</tr>
                             </tbody>
                          </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>   
</div>
</div>
</td></tr></tbody>
<tfoot><tr><td>

<?php
    if (!empty($print_details[0]['print_footer'])) {  ?>
       <div class="footer-space">&nbsp;</div>
  <?php
}
?>

</td></tr></tfoot>
  </table>
  <?php
    if (!empty($print_details[0]['print_footer'])) { ?>
  <div class="footer-fixed">
  <?php   echo $print_details[0]['print_footer'];?>
                
  </div>
  <?php
}
?>