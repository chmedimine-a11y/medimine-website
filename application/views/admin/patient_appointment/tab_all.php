<div class="table-responsive">
    <table class="table table-bordered table-striped table-hover">
        <thead>
            <tr class="bg-gray">
                <th>ID</th>
                <th>Patient Name</th>
                <th>Phone</th>
                <th>Appointment Date</th>
                <th>Current Status</th>
                <th>Change Status</th>
            </tr>
        </thead>
        <tbody id="appointmentTableBody">
            <?php if (!empty($appointments)): ?>
                <?php foreach ($appointments as $row): ?>
                    <?php 
                        // Status Badge Color Logic
                        $badge_class = 'label-default';
                        $status_lower = strtolower($row['status']);

                        if ($status_lower == 'pending') {
                            $badge_class = 'label-warning';
                        } elseif ($status_lower == 'approved') {
                            $badge_class = 'label-info';
                        } elseif ($status_lower == 'consulted') {
                            $badge_class = 'label-success';
                        } elseif ($status_lower == 'denied') {
                            $badge_class = 'label-danger';
                        }
                    ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><strong><?php echo html_escape($row['patient_name']); ?></strong></td>
                        <td><?php echo html_escape($row['phone']); ?></td>
                        <td><?php echo date('d-M-Y h:i A', strtotime($row['date_appointment'])); ?></td>
                        <td>
                            <span class="label <?php echo $badge_class; ?>">
                                <?php echo ucfirst($row['status']); ?>
                            </span>
                        </td>
                        <td>
                            <select class="form-control input-sm status-dropdown" data-id="<?php echo $row['id']; ?>">
                                <option value="pending" <?php echo ($status_lower == 'pending') ? 'selected' : ''; ?>>Pending</option>
                                <option value="approved" <?php echo ($status_lower == 'approved') ? 'selected' : ''; ?>>Approved</option>
                                <option value="Consulted" <?php echo ($status_lower == 'consulted') ? 'selected' : ''; ?>>Consulted</option>
                                <option value="denied" <?php echo ($status_lower == 'denied') ? 'selected' : ''; ?>>Denied</option>
                            </select>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" class="text-center text-danger">No appointments found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>