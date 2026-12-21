<div class="content-wrapper" style="margin-top:10px;">
    <h5>Documents for Staff: <b><?php echo $staff['name']; ?></b> (Employee ID: <?php echo $staff['employee_id']; ?>)</h5>

    <table class="table table-bordered table-striped" style="margin-top:20px;">
        <thead>
            <tr class="bg-gray">
                <th>Purpose</th>
                <th>Amount</th>
                <th>Date</th>
                <th>Invoice No</th>
                <th>Document</th>
                <th>Note</th>
            </tr>
        </thead>
        <tbody>
            <?php if(!empty($documents)) {
                foreach($documents as $doc) { ?>
                    <tr>
                        <td><?php echo $doc['name']; ?></td>
                        <td><?php echo $currency_symbol . number_format($doc['amount'], 2); ?></td>
                        <td><?php echo date('d-m-Y', strtotime($doc['date_expanse'])); ?></td>
                        <td><?php echo $doc['invoice_no']; ?></td>
                        <td>
                            <?php if($doc['documents']): ?>
                                <a href="<?php echo base_url('uploads/hospital_expense/'.$doc['documents']); ?>" target="_blank">
                                    <?php echo $doc['documents']; ?>
                                </a>
                            <?php endif; ?>
                        </td>
                        <td><?php echo $doc['note']; ?></td>
                    </tr>
            <?php } } else { ?>
                <tr><td colspan="6" class="text-center">No documents found</td></tr>
            <?php } ?>
        </tbody>
    </table>
</div>