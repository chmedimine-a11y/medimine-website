<div class="content-wrapper">
    <section class="content">
        <div class="row">
            <div class="col-md-4">
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">Add Doctor Chamber Time</h3>
                    </div>
                    <form action="<?php echo base_url(); ?>admin/appointment/add_slot" method="post" id="slot_form">
                        <div class="box-body">
                            <?php echo $this->session->flashdata('msg'); ?>
                            
                            <div class="form-group">
                                <label>Doctor</label> <small class="req"> *</small>
                                <select name="doctor_id" class="form-control">
                                    <option value="">Select Doctor</option>
                                    <?php foreach ($doctors as $doctor) { ?>
                                        <option value="<?php echo $doctor['id']; ?>"><?php echo $doctor['name'] . " " . $doctor['surname']; ?></option>
                                    <?php } ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Day</label> <small class="req"> *</small>
                                <select name="day" class="form-control">
                                    <option value="">Select Day</option>
                                    <?php 
                                    $days = array('Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday');
                                    foreach ($days as $day) {
                                        echo "<option value='$day'>$day</option>";
                                    }
                                    ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Start Time</label> <small class="req"> *</small>
                                <input type="time" name="start_time" class="form-control" step="60">
                            </div>

                            <div class="form-group">
                                <label>End Time</label> <small class="req"> *</small>
                                <input type="time" name="end_time" class="form-control">
                            </div>
                        </div>
                        <div class="box-footer">
                            <button type="submit" class="btn btn-primary pull-right">Save Chamber Time</button>
                        </div>
                    </form>
                </div>
            </div>

           <div class="col-md-8">
    <div class="box box-primary">
        <div class="box-header with-border">
            <h3 class="box-title">Doctor Chamber Time</h3>
            
            <div class="box-tools pull-right" style="width: 300px;">
                <form action="<?php echo base_url(); ?>admin/appointment/slots" method="get">
                    <div class="input-group input-group-sm">
                        <select name="doctor_filter" class="form-control select2">
                            <option value="">All Doctors</option>
                            <?php foreach ($doctors as $doctor) { ?>
                                <option value="<?php echo $doctor['id']; ?>" <?php echo ($selected_doctor == $doctor['id']) ? 'selected' : ''; ?>>
                                    <?php echo $doctor['name'] . " " . $doctor['surname']; ?>
                                </option>
                            <?php } ?>
                        </select>
                        <span class="input-group-btn">
                            <button type="submit" class="btn btn-primary btn-flat">Filter</button>
                            <?php if(!empty($selected_doctor)) { ?>
                                <a href="<?php echo base_url(); ?>admin/appointment/slots" class="btn btn-default btn-flat"><i class="fa fa-refresh"></i></a>
                            <?php } ?>
                        </span>
                    </div>
                </form>
            </div>
        </div>
                    <div class="box-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered table-hover example">
                                <thead>
                                    <tr>
                                        <th>Doctor</th>
                                        <th>Day</th>
                                        <th>Time</th>
                                        <th class="text-right">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($slot_list as $slot) { ?>
                                    <tr>
                                        <td><?php echo $slot['name'] . " " . $slot['surname']; ?></td>
                                        <td><?php echo $slot['day']; ?></td>
                                        <td>
                                            <?php echo date("h:i A", strtotime($slot['start_time'])) . " - " . date("h:i A", strtotime($slot['end_time'])); ?>
                                        </td>
                                        <td class="text-right">
                                            <a href="<?php echo base_url(); ?>admin/appointment/delete_slot/<?php echo $slot['id']; ?>" 
                                               class="btn btn-default btn-xs" onclick="return confirm('Delete this slot?')">
                                                <i class="fa fa-remove text-danger"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>