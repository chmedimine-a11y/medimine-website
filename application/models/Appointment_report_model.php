<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Appointment_report_model extends CI_Model {
    public function range() {
        $period = $this->input->get('report_period');
        $start = $end = '';
        if ($period === 'today') { $start = $end = date('Y-m-d'); }
        elseif ($period === 'last_week') {
            $start = date('Y-m-d', strtotime('monday last week'));
            $end = date('Y-m-d', strtotime('sunday last week'));
        } elseif ($period === 'last_month') {
            $start = date('Y-m-d', strtotime('first day of last month'));
            $end = date('Y-m-d', strtotime('last day of last month'));
        } elseif ($period === 'custom') {
            $start = (string) $this->input->get('report_from');
            $end = (string) $this->input->get('report_to');
            foreach (array($start, $end) as $value) {
                $date = DateTime::createFromFormat('!Y-m-d', $value);
                if (!$date || $date->format('Y-m-d') !== $value) { show_error('Please enter valid From and To dates.', 400); }
            }
            if ($start > $end) { show_error('From date must be before To date.', 400); }
        }
        return array($start, $end);
    }
    public function apply_range() {
        list($start, $end) = $this->range();
        if ($start) {
            $this->db->where('patient_appointment.date_appointment >=', $start . ' 00:00:00');
            $this->db->where('patient_appointment.date_appointment <', date('Y-m-d', strtotime($end . ' +1 day')) . ' 00:00:00');
        }
    }
    public function summary() {
        $this->apply_range();
        return $this->db->select('COUNT(*) AS appointments, COUNT(DISTINCT patient_id) AS patients', false)
            ->where('patient_id IS NOT NULL', null, false)->get('patient_appointment')->row_array();
    }
}
