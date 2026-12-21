<div class="table-responsive">
    <table class="table table-bordered table-striped table-hover">
        <thead>
            <tr class="bg-gray">
                <th>SL</th>
               <!-- <th>ID</th>-->
                <th>Patient Name</th>
                <th>Phone</th>
                <th>Doctor</th>
                <th>Department</th>
                <th>Appointment Date</th>
                <th>Service Type</th><th>Method</th>
                <th>Created By</th>
                <th>Created At</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody id="appointmentTableBody">
            <?php if (!empty($appointments)): ?>
                <?php 
                    // আইডি (ID) ধরে সর্ট করা হচ্ছে যাতে নতুন বা লেটেস্ট এন্ট্রিগুলো সবার উপরে আসে
                    usort($appointments, function($a, $b) {
                        return (int)$b['id'] - (int)$a['id'];
                    });
                    
                    $sl = 1; // সিরিয়াল নম্বর চালু করার জন্য ভ্যারিয়েবল
                ?>
                <?php foreach ($appointments as $row): ?>
                    <?php
                        $status_lower = strtolower($row['status']);
                        $badge_class = 'label-default';
                        if ($status_lower === 'pending') {
                            $badge_class = 'label-warning';
                        } elseif ($status_lower === 'approved') {
                            $badge_class = 'label-info';
                        } elseif ($status_lower === 'consulted') {
                            $badge_class = 'label-success';
                        } elseif ($status_lower === 'denied') {
                            $badge_class = 'label-danger';
                        }
                    ?>
                    <tr>
                        <td><?php echo $sl++; ?></td>
                        <!--<td><?php echo (int) $row['id']; ?></td>-->
                        <td><strong><?php echo html_escape($row['patient_name']); ?></strong><br><?php if (!empty($row['patient_id'])): ?><span class="label label-success">Existing patient</span> <?php echo html_escape($row['medimine_id'] ?: ('ID ' . $row['patient_id'])); ?><?php else: ?><span class="label label-default">New / unlinked</span><?php endif; ?></td>
                        <td><?php echo html_escape($row['phone']); ?></td>
                        <td><?php echo html_escape($row['doctor_name'] ?: 'N/A'); ?></td>
                        <td><?php echo html_escape($row['department_name'] ?: 'N/A'); ?></td>
                        <td><?php echo date('d-M-Y h:i A', strtotime($row['date_appointment'])); ?></td>
                        <td><?php echo html_escape($row['service_type'] ?: 'Not specified'); ?></td>
                        <td><?php echo html_escape($row['method_appointment'] ?: 'N/A'); ?></td>
                        <td><?php echo html_escape($row['created_by_name'] ?: ((int) ($row['created_by'] ?? 0) === 0 ? 'System / Online' : 'User #' . (int) $row['created_by'])); ?></td>
                        <td><?php echo !empty($row['created_at']) ? date('d-M-Y h:i A', strtotime($row['created_at'])) : 'N/A'; ?></td>
                        <td><span class="label <?php echo $badge_class; ?>"><?php echo ucfirst($row['status']); ?></span></td>
                        <td>
                            <div class="action-btn-group" style="display: inline-flex; gap: 6px; align-items: center;">
                                <?php if ($this->rbac->hasPrivilege('appointment', 'can_edit')): ?>
                                <button type="button" class="btn btn-primary btn-xs edit-appointment" data-appointment="<?php echo html_escape(json_encode($row)); ?>">Edit</button>
                                <?php endif; ?>
                                <?php if ($this->rbac->hasPrivilege('appointment', 'can_delete')): ?>
                                <?php echo form_open('admin/patient_appointment/delete_appointment', array('style'=>'display:inline', 'onsubmit'=>"return confirm('Delete this appointment? This cannot be undone.');")); ?>
                                <input type="hidden" name="appointment_csrf" value="<?php echo html_escape($this->session->userdata('appointment_csrf')); ?>"><input type="hidden" name="id" value="<?php echo (int) $row['id']; ?>"><button class="btn btn-danger btn-xs" type="submit">Delete</button></form>
                                <?php endif; ?>
                                <!-- View Details Action -->
                                <button type="button" class="btn btn-info btn-xs view-appointment-btn view-appointment-button" style="margin-right: 4px;"
                                    data-id="<?php echo (int) $row['id']; ?>"
                                    data-patient_name="<?php echo html_escape($row['patient_name'] ?? ''); ?>"
                                    data-patient-name="<?php echo html_escape($row['patient_name'] ?? ''); ?>"
                                    data-phone="<?php echo html_escape($row['phone'] ?? ''); ?>"
                                    data-email="<?php echo html_escape($row['email'] ?? ''); ?>"
                                    data-gender="<?php echo html_escape($row['gender'] ?? ''); ?>"
                                    data-age="<?php echo html_escape($row['age'] ?? ''); ?>"
                                    data-doctor="<?php echo html_escape($row['doctor_name'] ?? ''); ?>"
                                    data-doctor-name="<?php echo html_escape($row['doctor_name'] ?? ''); ?>"
                                    data-department-name="<?php echo html_escape($row['department_name'] ?? ''); ?>"
                                    data-service-type="<?php echo html_escape($row['service_type'] ?? ''); ?>"
                                    data-patient-label="<?php echo html_escape(!empty($row['patient_id']) ? 'Existing patient | ' . ($row['medimine_id'] ?: $row['patient_id']) : 'New / unlinked'); ?>"
                                    data-method="<?php echo html_escape($row['method_appointment'] ?? ''); ?>"
                                    data-created-by="<?php echo html_escape($row['created_by_name'] ?: ((int) ($row['created_by'] ?? 0) === 0 ? 'System / Online' : 'User #' . (int) $row['created_by'])); ?>"
                                    data-created-at="<?php echo !empty($row['created_at']) ? html_escape(date('d-M-Y h:i A', strtotime($row['created_at']))) : 'N/A'; ?>"
                                    data-date="<?php echo html_escape(date('d-M-Y h:i A', strtotime($row['date_appointment']))); ?>"
                                    data-date-appointment="<?php echo html_escape(date('d-M-Y h:i A', strtotime($row['date_appointment']))); ?>"
                                    data-status="<?php echo html_escape($row['status'] ?? ''); ?>"
                                    data-description="<?php echo html_escape($row['description'] ?? ''); ?>">
                                    <i class="fa fa-eye"></i> View
                                </button>

                                <!-- Change Status Action -->
                                <button type="button" class="btn btn-warning btn-xs change-status-button" 
                                    data-id="<?php echo (int) $row['id']; ?>" 
                                    data-status="<?php echo html_escape($row['status']); ?>">
                                    <i class="fa fa-pencil"></i> Change status
                                </button>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="12" class="text-center text-danger">No appointments found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>