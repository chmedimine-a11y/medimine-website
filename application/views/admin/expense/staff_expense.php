<div class="content-wrapper">
    <section class="content">
        <div class="box">
            <div class="box-header with-border">
                
            </div>
            
            <div class="box-body table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr >
                            <th style="background-color: #3c8dbc; color: white;">Staff ID</th>
                            <th style="background-color: #3c8dbc; color: white;">Staff Name</th>
                            <th class="text-center" style="background-color: #3c8dbc; color: white;">Total Receive</th>
                            <th class="text-center" style="background-color: #3c8dbc; color: white;">Total Return</th>
                            <th class="text-center" style="background-color: #3c8dbc; color: white;">Net Expense</th>
                            <th class="text-right" style="background-color: #3c8dbc; color: white;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($staff_expenses)) { 
                            foreach($staff_expenses as $row): ?>
                            <tr>
                                <td><?php echo $row['staff_id']; ?></td>
                                <td><?php echo $row['handovered_to']; ?></td>
                                <td class="text-center"><?php echo $currency_symbol . number_format($row['total_received'], 2); ?></td>
                                <td class="text-center text-red"><?php echo $currency_symbol . number_format($row['total_returned'], 2); ?></td>
                                <td class="text-center">
                                    <span class="label label-success" style="font-size: 12px;">
                                        <?php echo $currency_symbol . number_format($row['net_expense'], 2); ?>
                                    </span>
                                </td>
                                <td class="text-right">
                                    <button type="button" class="btn btn-info btn-xs" 
                                            onclick="viewHistory('<?php echo $row['staff_id']; ?>', '<?php echo addslashes($row['handovered_to']); ?>')">
                                        <i class="fa fa-history"></i> View History
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; 
                        } else { ?>
                            <tr><td colspan="6" class="text-center">No data available.</td></tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>

<div class="modal fade" id="historyModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content" style="margin-top:90px;">
            <div class="modal-header" style="background-color: #3c8dbc; color: white;">
                <button type="button" class="close" data-dismiss="modal" style="color:white;">&times;</button>
                <h4 class="modal-title"><i class="fa fa-list"></i> Transaction History: <span id="modal_staff_name"></span></h4>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr class="bg-navy">
                                <th style="background-color: #3c8dbc; color: white;">Date</th>
                                <th style="background-color: #3c8dbc; color: white;">Invoice #</th>
                                <th style="background-color: #3c8dbc; color: white;">Provider</th>
                                <th style="background-color: #3c8dbc; color: white;">Received</th>
                                <th style="background-color: #3c8dbc; color: white;">Returned</th>
                                <th style="background-color: #3c8dbc; color: white;">Net Exp.</th>
                                <th style="background-color: #3c8dbc; color: white;" class="text-center">Doc</th>
                            </tr>
                        </thead>
                        <tbody id="history_data"></tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
function viewHistory(staffId, staffName) {
    $('#modal_staff_name').text(staffName);
    $('#history_data').html('<tr><td colspan="6" class="text-center"><i class="fa fa-spinner fa-spin"></i> Loading...</td></tr>');
    $('#historyModal').modal('show');

    $.ajax({
        url: '<?php echo base_url(); ?>admin/expense/get_staff_history_ajax/' + staffId,
        type: 'GET',
        success: function(response) {
            $('#history_data').html(response);
        },
        error: function() {
            $('#history_data').html('<tr><td colspan="6" class="text-danger text-center">Error fetching data. Please try again.</td></tr>');
        }
    });
}
</script>