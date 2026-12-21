<?php
// Standalone range regression checks; no patient data or application bootstrap needed.
define('BASEPATH', __DIR__);
class CI_Model { public $input; public $db; }
function show_error($message, $code) { throw new RuntimeException($message, $code); }
require __DIR__ . '/../application/models/Appointment_report_model.php';
class ReportInput { public $values = array(); public function get($key) { return $this->values[$key] ?? null; } }
$model = new Appointment_report_model(); $model->input = new ReportInput();
function check($condition) { if (!$condition) { throw new RuntimeException('Assertion failed'); } }
$model->input->values = array('report_period'=>'last_week');
list($start,$end)=$model->range();
check(date('N',strtotime($start)) === '1'); check(date('N',strtotime($end)) === '7');
check(strtotime($end) < strtotime('monday this week'));
check((strtotime($end)-strtotime($start))/86400 === 6.0 || (strtotime($end)-strtotime($start))/86400 === 6);
$model->input->values = array('report_period'=>'last_month');
list($start,$end)=$model->range(); check(substr($start,8)==='01'); check($end===date('Y-m-t',strtotime($start)));
$model->input->values = array('report_period'=>'custom','report_from'=>'2024-02-29','report_to'=>'2024-03-01');
check($model->range() === array('2024-02-29','2024-03-01'));
foreach (array(array('2025-02-29','2025-03-01'),array('2026-03-02','2026-03-01'),array('','2026-03-01')) as $range) {
 $model->input->values=array('report_period'=>'custom','report_from'=>$range[0],'report_to'=>$range[1]);
 $failed=false; try {$model->range();} catch(RuntimeException $e) {$failed=$e->getCode()===400;} check($failed);
}
$model->input->values=array(); check($model->range()===array('',''));
echo "Appointment report range checks passed\n";
