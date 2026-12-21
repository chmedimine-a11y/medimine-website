<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

class Appointment extends Admin_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->library('form_validation');
        $this->load->library('mailsmsconf');
        $this->load->model('conference_model');
        $this->session->set_userdata('top_menu', 'appointment');
    }

    public function index() {
    // 1. RBAC Check
    if (!$this->rbac->hasPrivilege('appointment', 'can_view')) {
        access_denied();
    }

    // 2. Fetch Logged-in User Data
    $userdata = $this->customlib->getUserData();
    $data['userdata'] = $userdata;
    $data['staff'] = $this->staff_model->get($userdata['id']);

    // 3. Catch Filter Parameters
    $search_text = $this->input->get('search_text');
    $doctor_id   = $this->input->get('doctor_id');
    $date_from   = $this->input->get('date_from');
    $date_to     = $this->input->get('date_to');

    // Helper function to apply filters to the active query
    $applyFilters = function() use ($search_text, $doctor_id, $date_from, $date_to) {
        if (!empty($search_text)) {
            $this->db->group_start();
            $this->db->like('appointment.patient_name', $search_text);
            $this->db->or_like('appointment.mobileno', $search_text);
            $this->db->group_end();
        }
        if (!empty($doctor_id)) {
            $this->db->where('appointment.doctor', $doctor_id);
        }
        if (!empty($date_from) && !empty($date_to)) {
            $this->db->where('appointment.date >=', $date_from);
            $this->db->where('appointment.date <=', $date_to);
        }
    };

    $today = date('Y-m-d');

    // Today List
    $applyFilters();
    if (empty($date_from)) $this->db->where('DATE(appointment.date)', $today);
    $data['today_list'] = $this->get_list_by_status('pending');

    // Upcoming List
    $applyFilters();
    $this->db->where('DATE(appointment.date) >', $today);
    $data['upcoming_list'] = $this->get_list_by_status('pending');

    // Old List
    $applyFilters();
    $this->db->where('DATE(appointment.date) <', $today);
    $data['old_list'] = $this->get_list_by_status('pending');

    // Confirmed List
    $applyFilters();
    $data['confirmed_list'] = $this->get_list_by_status('approved');

    // Consulted List
    $applyFilters();
    $data['consulted_list'] = $this->get_list_by_status('Consulted');

    // 4. Dropdown Data
    $data['doctors'] = $this->staff_model->getStaffbyrole(3);
    $data['appoint_priority_list'] = $this->db->get('appoint_priority')->result_array();
    
    // 5. Load Views
    $this->load->view('layout/header');
    $this->load->view('admin/appointment/index', $data);
    $this->load->view('layout/footer');
}

    private function get_list_by_status($status) {
        return $this->db->select('appointment.*, staff.name as doctor_name, staff.surname as doctor_surname, staff.employee_id as doctor_employee_id')
            ->from('appointment')
            ->join('staff', 'staff.id = appointment.doctor', 'left') 
            ->where('appointment.appointment_status', $status)
            ->order_by('appointment.date', 'ASC')
            ->get()->result_array();
    }

    private function create_patient_login_if_missing($patient_id, $contact_no = '', $email = '')
    {
        if (empty($patient_id)) {
            return;
        }

        $existing = $this->db
            ->where('user_id', $patient_id)
            ->where('role', 'patient')
            ->get('users')
            ->row_array();

        if (!empty($existing)) {
            return;
        }

        $password = $this->role->get_random_password(
            $chars_min = 6,
            $chars_max = 6,
            $use_upper_case = false,
            $include_numbers = true,
            $include_special_chars = false
        );

        $username = 'pat' . $patient_id;
        $this->user_model->add(array(
            'username' => $username,
            'password' => $password,
            'user_id'  => $patient_id,
            'role'     => 'patient',
        ));

        $sender_details = array(
            'id'             => $patient_id,
            'credential_for' => 'patient',
            'username'       => $username,
            'password'       => $password,
            'contact_no'     => $contact_no,
            'email'          => $email,
        );

        $this->mailsmsconf->mailsms('login_credential', $sender_details);
    }

    private function create_live_consultation_if_ready($appointment_id, $patient_id, $doctor_id, $contact_no = '', $email = '')
    {
        if (empty($appointment_id) || empty($patient_id) || empty($doctor_id)) {
            return false;
        }

        $appointment = $this->db->get_where('appointment', array('id' => $appointment_id))->row_array();
        if (empty($appointment) || $appointment['live_consult'] != 'yes') {
            return false;
        }

        $existing = $this->db
            ->where('patient_id', $patient_id)
            ->where('staff_id', $doctor_id)
            ->where('date', $appointment['date'])
            ->where('purpose', 'consult')
            ->get('conferences')
            ->row_array();

        if (!empty($existing)) {
            return true;
        }

        if (!$this->session->has_userdata('zoom_access_token')) {
            return false;
        }

        $setting_result = $this->setting_model->getzoomsetting();
        $duration = !empty($setting_result->opd_duration) ? $setting_result->opd_duration : 15;

        $params = array(
            'zoom_api_key'    => '',
            'zoom_api_secret' => '',
        );
        $this->load->library('zoom_api', $params);

        $insert_array = array(
            'staff_id'           => $doctor_id,
            'patient_id'         => $patient_id,
            'title'              => 'Online consultation for Appointment #' . $appointment_id,
            'date'               => $appointment['date'],
            'duration'           => $duration,
            'created_id'         => $this->customlib->getStaffID(),
            'password'           => '',
            'api_type'           => 'global',
            'host_video'         => 1,
            'client_video'       => 1,
            'purpose'            => 'consult',
            'timezone'           => $this->customlib->getTimeZone(),
            'live_consult_link'  => 1,
        );

        $response = $this->zoom_api->createAMeeting($insert_array);
        if (empty($response['status']) || empty($response['data'])) {
            return false;
        }

        $insert_array['return_response'] = json_encode($response['data']);
        $conference_id = $this->conference_model->add($insert_array);
        if (!empty($conference_id)) {
            $sender_details = array(
                'patient_id'    => $patient_id,
                'conference_id' => $conference_id,
                'contact_no'    => $contact_no,
                'email'         => $email,
            );
            $this->mailsmsconf->mailsms('live_consult', $sender_details);
            return true;
        }

        return false;
    }

    public function search_patient_ajax() {
        $term = $this->input->post('search_term');

        $this->db->group_start();
        $this->db->where('medimine_id', $term);
        $this->db->or_where('mobileno', $term);
        $this->db->group_end();
        
        $query = $this->db->get('patients');
        $patients = $query->result_array();

        if (!empty($patients)) {
            echo json_encode(['status' => 'success', 'data' => $patients]);
        } else {
            echo json_encode(['status' => 'fail']);
        }
    }

    

    // 🔥 NEW: AUTO SLOT GENERATOR AJAX
    public function get_slots_ajax() {

    $doctor_id = $this->input->post('doctor_id');
    $date = $this->input->post('date');

    $day = date('l', strtotime($date));

    // get doctor shift
    $this->db->where('staff_id', $doctor_id);
    $this->db->where('day', $day);
    $shift = $this->db->get('doctor_shift_time')->row();

    if (!$shift) {
        echo json_encode([]);
        return;
    }

    $slots = [];

    $start = strtotime($shift->start_time);
    $end = strtotime($shift->end_time);

    $duration = 15 * 60; // 15 min slot (change if needed)

    while ($start < $end) {

        $slot = date("H:i", $start) . "-" . date("H:i", $start + $duration);

        // 🔥 CHECK if slot already booked
        $this->db->where('doctor', $doctor_id);
        $this->db->where('DATE(date)', $date);
        $this->db->where('slot', $slot);
        $count = $this->db->count_all_results('appointment');

        // ❌ if not booked only then add
        if ($count == 0) {
            $slots[] = $slot;
        }

        $start += $duration;
    }

    echo json_encode($slots);
}

public function get_doctors_by_day()
{
    $day = $this->input->post('day');

    $this->db->select('doctor_shift_time.*, staff.name, staff.surname');
    $this->db->from('doctor_shift_time');
    $this->db->join('staff', 'staff.id = doctor_shift_time.staff_id', 'left');
    $this->db->where('doctor_shift_time.day', $day);

    $result = $this->db->get()->result_array();

    // 🔥 convert to AM/PM format
    foreach ($result as &$row) {

        $row['start_time'] = date("h:i A", strtotime($row['start_time']));
        $row['end_time']   = date("h:i A", strtotime($row['end_time']));
    }

    echo json_encode($result);
}

    private function generate_serial($doctor_id, $date)
{
    $this->db->select('MAX(serial_number) as last_serial');
    $this->db->where('staff_id', $doctor_id);
    $this->db->where('serial_date', $date); // IMPORTANT: no DATE() issue
    $last = $this->db->get('doctor_serial')->row();

    if ($last && $last->last_serial) {
        return $last->last_serial + 1;
    }

    return 1;
}

   public function get_serial_ajax() {

    $doctor_id = $this->input->post('doctor_id');
    $date = $this->input->post('date');

    $this->db->select('MAX(serial_number) as last_serial');
    $this->db->where('staff_id', $doctor_id);
    $this->db->where('DATE(serial_date)', $date);
    $last = $this->db->get('doctor_serial')->row();

    $serial = ($last && $last->last_serial) ? $last->last_serial + 1 : 1;

    echo json_encode(['serial' => $serial]);
}


// Add this to your Appointment controller

public function slots() {
    if (!$this->rbac->hasPrivilege('appointment', 'can_view')) {
        access_denied();
    }

    $this->session->set_userdata('top_menu', 'appointment');
    
    // Get doctor_id from filter form
    $doctor_filter = $this->input->get('doctor_filter');

    $this->db->select('doctor_shift_time.*, staff.name, staff.surname');
    $this->db->from('doctor_shift_time');
    $this->db->join('staff', 'staff.id = doctor_shift_time.staff_id', 'left');
    
    // 🔥 NEW: Apply filter if a doctor is selected
    if (!empty($doctor_filter)) {
        $this->db->where('doctor_shift_time.staff_id', $doctor_filter);
    }

    $data['slot_list'] = $this->db->get()->result_array();
    $data['doctors'] = $this->staff_model->getStaffbyrole(3);
    $data['selected_doctor'] = $doctor_filter; // To keep the dropdown selected

    $this->load->view('layout/header');
    $this->load->view('admin/appointment/slots', $data);
    $this->load->view('layout/footer');
}

public function delete_slot($id) {
    if (!$this->rbac->hasPrivilege('appointment', 'can_delete')) {
        access_denied();
    }
    $this->db->where('id', $id);
    $this->db->delete('doctor_shift_time');
    
    $this->session->set_flashdata('msg', '<div class="alert alert-success">Slot deleted successfully</div>');
    redirect('admin/appointment/slots');
}
public function add_slot() {
    // 1. Privilege Check
    if (!$this->rbac->hasPrivilege('appointment', 'can_add')) {
        access_denied();
    }

    // 2. Validation Rules
    $this->form_validation->set_rules('doctor_id', 'Doctor', 'required');
    $this->form_validation->set_rules('day', 'Day', 'required');
    $this->form_validation->set_rules('start_time', 'Start Time', 'required');
    $this->form_validation->set_rules('end_time', 'End Time', 'required');

    if ($this->form_validation->run() == FALSE) {
        // If validation fails, reload the slots page
        $this->slots();
    } else {
        // 3. Prepare Data (Matching your DB table: doctor_shift_time)
        $insert_data = array(
            'staff_id'   => $this->input->post('doctor_id'),
            'day'        => $this->input->post('day'),
            // Convert to 24-hour format for SQL TIME column
            'start_time' => date("H:i:s", strtotime($this->input->post('start_time'))),
            'end_time'   => date("H:i:s", strtotime($this->input->post('end_time'))),
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        );

        // 4. Insert into Database
        if ($this->db->insert('doctor_shift_time', $insert_data)) {
            $this->session->set_flashdata('msg', '<div class="alert alert-success">Slot added successfully!</div>');
        } else {
            $this->session->set_flashdata('msg', '<div class="alert alert-danger">Database Error: Could not insert.</div>');
        }
        
        redirect('admin/appointment/slots');
    }
}

    public function add() {
        if ($this->input->server('REQUEST_METHOD') == 'POST') {
            
            $patient_id = $this->input->post('patient_id');

            // 🔹 NEW PATIENT
            $medimine_id = $this->input->post('medimine_id') ? $this->input->post('medimine_id') : 0;
            if (empty($patient_id) || $patient_id == 0) {
                $last_p = $this->db->select('medimine_id')->order_by('id', 'DESC')->limit(1)->get('patients')->row();
                $new_med_id = ($last_p && is_numeric($last_p->medimine_id)) ? ($last_p->medimine_id + 1) : 10001;
                $medimine_id = $new_med_id;

                $patient_data = array(
                    'medimine_id'  => $new_med_id,
                    'patient_name' => $this->input->post('patient_name'),
                    'mobileno'     => $this->input->post('phone'),
                    'email'        => $this->input->post('email'),
                    'address'      => $this->input->post('address'),
                    'gender'       => $this->input->post('gender'),
                    'age'          => $this->input->post('age'),
                    'is_active'    => 'yes',
                    'created_at'   => date('Y-m-d H:i:s')
                );

                $this->db->insert('patients', $patient_data);
                $patient_id = $this->db->insert_id();
                $this->create_patient_login_if_missing($patient_id, $this->input->post('phone'), $this->input->post('email'));
            } else {
                $patient = $this->db->get_where('patients', array('id' => $patient_id))->row_array();
                $medimine_id = !empty($patient['medimine_id']) ? $patient['medimine_id'] : $medimine_id;
                $this->create_patient_login_if_missing($patient_id, isset($patient['mobileno']) ? $patient['mobileno'] : '', isset($patient['email']) ? $patient['email'] : '');
            }

            // 🔥 SERIAL GENERATE
            $doctor_id = $this->input->post('doctorid');
            $date_only = date('Y-m-d', strtotime($this->input->post('date')));
            $serial = $this->generate_serial($doctor_id, $date_only);

            // 🔹 APPOINTMENT INSERT
            $insert_data = array(
                'patient_id'         => $patient_id,
                'medimine_id'        => $medimine_id,
                'patient_name'       => $this->input->post('patient_name'),
                'gender'             => $this->input->post('gender'),
                'age'                => $this->input->post('age'),
                'mobileno'           => $this->input->post('phone'),
                'doctor'             => $doctor_id,
                'date'               => date('Y-m-d H:i:s', strtotime($this->input->post('date'))),

                 'address'               => $this->input->post('address'),
               
                'slot'               => $this->input->post('slot'),
                'serial_number'      => $this->input->post('serial_number'), 
                'priority'           => $this->input->post('priority'),
                'message'            => $this->input->post('message'),
                'purpose'            => $this->input->post('purpose'),
                'live_consult'       => $this->input->post('live_consult'),
                'appointment_status' => 'pending',
                'source'             => 'Offline',
                'created_by'         => $this->customlib->getAdminSessionUserName(),
                'created_at'         => date('Y-m-d H:i:s')
            );

            $this->db->insert('appointment', $insert_data);
            $appointment_id = $this->db->insert_id();

            // 🔥 INSERT INTO doctor_serial TABLE
            $this->db->insert('doctor_serial', [
                'staff_id' => $doctor_id,
                'serial_number' => $serial,
                'serial_date' => $date_only,
                'doctor_name' => '',
                'appointment_id' => $appointment_id,
                'created_at' => date('Y-m-d H:i:s')
            ]);

            $this->session->set_flashdata('msg', '<div class="alert alert-success">Appointment created successfully</div>');
            redirect('admin/appointment');
        }
    }



    public function consult($id) {
        if (!$this->rbac->hasPrivilege('appointment', 'can_edit')) {
            access_denied();
        }
        
        $this->db->where('id', $id);
        $this->db->update('appointment', array('appointment_status' => 'Consulted'));
        
        $this->session->set_flashdata('msg', '<div class="alert alert-success">Appointment marked as Consulted</div>');
        redirect('admin/appointment');
    }

    public function confirm_approval() {
    if ($this->input->server('REQUEST_METHOD') == 'POST') {

        $app_id = $this->input->post('appointment_id');
        $patient_id = $this->input->post('patient_id');
        $doctor_id = $this->input->post('doctor_id');
        $amount = $this->input->post('amount');
        $user = $this->customlib->getAdminSessionUserName();

        // 1. Handle Patient Registration/Retrieval
        if ($patient_id == 0) {
            $last_p = $this->db->select('medimine_id')->order_by('id', 'DESC')->limit(1)->get('patients')->row();
            $new_med_id = ($last_p) ? ($last_p->medimine_id + 1) : 10001;

            $p_data = [
                'medimine_id' => $new_med_id,
                'patient_name' => $this->input->post('patient_name'),
                'mobileno' => $this->input->post('mobileno'),
                'address' => $this->input->post('address'),
                'age' => $this->input->post('age'),
                'gender' => $this->input->post('gender'),
                'is_active' => 'yes',
                'created_at' => date('Y-m-d H:i:s')
            ];
            $this->db->insert('patients', $p_data);
            $patient_id = $this->db->insert_id();
            $med_id = $new_med_id;
            $this->create_patient_login_if_missing($patient_id, $this->input->post('mobileno'), $this->input->post('email'));
        } else {
            $p = $this->db->get_where('patients', ['id' => $patient_id])->row();
            $med_id = $p->medimine_id;
            $this->create_patient_login_if_missing($patient_id, $p->mobileno, $p->email);
        }

        // 2. Insert Payment & Update Appointment
        $this->db->insert('appointment_payment', [
            'appointment_id' => $app_id,
            'patient_id' => $patient_id,
            'standard_amount' => $amount,
            'paid_amount' => $amount,
            'payment_mode' => $this->input->post('payment_mode'),
            'date' => date('Y-m-d'),
            'status' => 'paid',
            'created_by' => $user
        ]);

        $this->db->where('id', $app_id)->update('appointment', [
            'appointment_status' => 'approved',
            'patient_id' => $patient_id,
            'medimine_id' => $med_id
        ]);

        $this->create_live_consultation_if_ready(
            $app_id,
            $patient_id,
            $doctor_id,
            $this->input->post('mobileno'),
            $this->input->post('email')
        );

        // 3. FETCH FULL DATA FOR PRINTING
        // Get Patient Info
        $data['patient'] = $this->db->get_where('patients', ['id' => $patient_id])->row_array();
        
        // Get Appointment Details (to show Appointment ID, Date, etc.)
        $data['appointment'] = $this->db->get_where('appointment', ['id' => $app_id])->row_array();

        // Get Doctor Info with Department
        $this->db->select('staff.*, department.department_name');
        $this->db->from('staff');
        $this->db->join('department', 'department.id = staff.department_id', 'left');
        $this->db->where('staff.id', $doctor_id);
        $data['doctor'] = $this->db->get()->row_array();

        $data['amount'] = $amount;
        $data['payment_mode'] = $this->input->post('payment_mode');

        // 4. Load the Print View
        $this->load->view('admin/appointment/print_invoice', $data);
    }
}
}
