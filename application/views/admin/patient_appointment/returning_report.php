<div class="box box-info">
 <div class="box-header"><h3 class="box-title">Existing Patient Appointments</h3></div>
 <div class="box-body">
  <form method="get" class="form-inline">
   <label>Appointment dates
    <select name="report_period" class="form-control">
     <?php foreach (array('all'=>'All time', 'today'=>'Today', 'last_week'=>'Last Week', 'last_month'=>'Last Month', 'custom'=>'Custom date range') as $value=>$label): ?>
      <option value="<?php echo $value; ?>" <?php echo $this->input->get('report_period') === $value ? 'selected' : ''; ?>><?php echo $label; ?></option>
     <?php endforeach; ?>
    </select>
   </label>
   <label>From <input type="date" name="report_from" class="form-control" value="<?php echo html_escape($this->input->get('report_from')); ?>"></label>
   <label>To <input type="date" name="report_to" class="form-control" value="<?php echo html_escape($this->input->get('report_to')); ?>"></label>
   <button class="btn btn-primary" type="submit">Apply</button>
  </form>
  <p style="margin-top:15px"><strong><?php echo (int) $returning_report['appointments']; ?></strong> appointments · <strong><?php echo (int) $returning_report['patients']; ?></strong> existing patients</p>
  <a href="<?php echo site_url('admin/patient_appointment/index') . '?' . html_escape(http_build_query(array('patient_type'=>'existing','report_period'=>$this->input->get('report_period'),'report_from'=>$this->input->get('report_from'),'report_to'=>$this->input->get('report_to')))); ?>">View existing patient appointments</a>
 </div>
</div>
