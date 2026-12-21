<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Patient_portal_model extends CI_Model
{
    public function find_patient($medimine_id, $phone, $password = '')
    {
        if (trim($medimine_id) === '' || trim($phone) === '') {
            return null;
        }
        $this->load->model('Patient_registration_model', 'registration');
        $phones = array(trim($phone));
        $normalized = Patient_registration_model::normalize_phone(trim($phone));
        if ($normalized) {
            $phones[] = $normalized;
        }
        $patient = $this->db->where('medimine_id', trim($medimine_id))
            ->where_in('mobileno', array_unique($phones))
            ->where('is_active', 'yes')->get('patients')->row_array();
        if (!$patient) {
            return null;
        }
        $this->load->model('Patient_password_reset_model', 'recovery');
        $account = $this->recovery->credentials($patient['id']);
        if ($account && ($password === '' || !password_verify($password, $account['password_hash']))) {
            return null;
        }
        $patient['_portal_auth_version'] = $account ? (int)$account['auth_version'] : 0;
        return $patient;
    }

    public function get_patient($id)
    {
        return $this->db->where('id', (int) $id)->get('patients')->row_array();
    }

    public function get_doctors()
    {
        return $this->db->select('staff.id, staff.name, staff.surname, staff.image, staff.department_id, staff.specialist, staff.specialization, staff.qualification, staff_designation.designation, department.department_name')
            ->from('staff')
            ->join('staff_roles', 'staff_roles.staff_id = staff.id', 'inner')
            ->join('department', 'department.id = staff.department_id', 'left')
            ->join('staff_designation', 'staff_designation.id = staff.staff_designation_id', 'left')
            ->where('staff_roles.role_id', 3)
            ->where('staff.is_active', 1)
            ->group_by('staff.id')
            ->order_by('staff.name', 'asc')->get()->result_array();
    }

    public function get_appointments($patient)
    {
        $this->db->select('patient_appointment.*, staff.name as doctor_name, staff.surname as doctor_surname, department.department_name')
            ->from('patient_appointment')
            ->join('staff', 'staff.id = patient_appointment.doctor_id', 'left')
            ->join('department', 'department.id = patient_appointment.department_id', 'left');
        if ($this->db->field_exists('patient_id', 'patient_appointment')) {
            $this->db->group_start()->where('patient_appointment.patient_id', (int) $patient['id'])
                ->or_group_start()->where('patient_appointment.phone', $patient['mobileno'])
                ->where('patient_appointment.email', $patient['email'])->group_end()->group_end();
        } else {
            $this->db->where('patient_appointment.phone', $patient['mobileno'])
                ->where('patient_appointment.email', $patient['email']);
        }
        return $this->db->order_by('patient_appointment.date_appointment', 'desc')->get()->result_array();
    }

    public function get_visits($patient_id)
    {
        return $this->db->select('visit_details.appointment_date, visit_details.symptoms, opd_details.id as opd_id, staff.name as doctor_name, staff.surname as doctor_surname, department.department_name')
            ->from('visit_details')
            ->join('opd_details', 'opd_details.id = visit_details.opd_details_id')
            ->join('staff', 'staff.id = visit_details.cons_doctor', 'left')
            ->join('department', 'department.id = staff.department_id', 'left')
            ->where('opd_details.patient_id', (int) $patient_id)
            ->order_by('visit_details.appointment_date', 'desc')->get()->result_array();
    }

    public function get_bills($patient_id)
    {
        return $this->db->where('patient_id', (int) $patient_id)->order_by('date', 'desc')->get('bills')->result_array();
    }

    public function get_prescriptions($patient_id)
    {
        $rows = $this->db->select('prescriptions.*, staff.name as doctor_name, staff.surname as doctor_surname')
            ->from('prescriptions')->join('staff', 'staff.id = prescriptions.doctor_id', 'left')
            ->where('prescriptions.patient_id', (int) $patient_id)
            ->order_by('prescriptions.prescription_date', 'desc')->get()->result_array();

        foreach ($rows as &$row) {
            $row['medicines'] = $this->db->select('prescription_details.*, medicines.medicine_name, medicines.medicine_strength')
                ->from('prescription_details')->join('medicines', 'medicines.id = prescription_details.medicine_id', 'left')
                ->where('prescription_details.prescription_id', $row['id'])->get()->result_array();
        }
        return $rows;
    }

    public function get_reports($patient_id)
    {
        $pathology = $this->db->select("pathology_report.id as report_id, pathology_report.reporting_date, pathology.test_name, 'pathology' as report_type")
            ->from('pathology_report')->join('pathology_billing', 'pathology_billing.id = pathology_report.pathology_bill_id')
            ->join('pathology', 'pathology.id = pathology_report.pathology_id')->where('pathology_billing.patient_id', (int) $patient_id)->get()->result_array();
        $radiology = $this->db->select("radiology_report.id as report_id, radiology_report.reporting_date, radio.test_name, 'radiology' as report_type")
            ->from('radiology_report')->join('radiology_billing', 'radiology_billing.id = radiology_report.radiology_bill_id')
            ->join('radio', 'radio.id = radiology_report.radiology_id')->where('radiology_billing.patient_id', (int) $patient_id)->get()->result_array();
        return array_merge($pathology, $radiology);
    }

    public function create_appointment($patient, $doctor, $date, $description)
    {
        $appointment = array(
            'doctor_id' => (int) $doctor['id'],
            'department_id' => (int) $doctor['department_id'],
            'patient_name' => $patient['patient_name'],
            'age' => (int) $patient['age'],
            'year' => (int) $patient['age'],
            'month' => (int) $patient['month'],
            'day' => (int) $patient['day'],
            'gender' => strtolower($patient['gender']),
            'phone' => $patient['mobileno'],
            'email' => $patient['email'],
            'description' => trim($description),
            'date_appointment' => date('Y-m-d H:i:s', strtotime($date)),
            'status' => 'pending',
            'method_appointment' => 'Online',
            'created_at' => date('Y-m-d H:i:s'),
            'created_by' => 0,
            'updated_at' => date('Y-m-d H:i:s'),
            'updated_by' => 0
        );
        if ($this->db->field_exists('patient_id', 'patient_appointment')) {
            $appointment['patient_id'] = (int) $patient['id'];
        }
        return $this->db->insert('patient_appointment', $appointment);
    }
}
