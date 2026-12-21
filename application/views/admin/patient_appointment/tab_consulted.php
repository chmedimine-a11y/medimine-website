<div class="table-responsive">
    <table class="table table-bordered table-striped">
        <thead>
            <tr class="bg-success">
                <th>ID</th>
                <th>Patient Name</th>
                <th>Phone</th>
                <th>Date</th>
                <th>Status Action</th>
            </tr>
        </thead>
        <tbody id="appointmentTableBody">
            <?php if(!empty($appointments)): foreach($appointments as $row): ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo html_escape($row['patient_name']); ?></td>
                <td><?php echo html_escape($row['phone']); ?></td>
                <td><?php echo $row['date_appointment']; ?></td>
                <td>
                    <select class="form-control status-dropdown" data-id="<?php echo $row['id']; ?>">
                        <option value="pending">Pending</option>
                        <option value="approved">Approved</option>
                        <option value="Consulted" selected>Consulted</option>
                        <option value="denied">Deny</option>
                    </select>
                </td>
            </tr>
            <?php endforeach; else: ?>
            <tr><td colspan="5" class="text-center text-danger">No Consulted Appointments</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>