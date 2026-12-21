<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Prescription_controll extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->database();
        $this->load->library('session');
        $this->load->helper('url');
    }



    /**
     * View: Renders the Digital Prescription UI
     */
    public function generate_prescription() {
        // Fetch patients for Select2
          $data['staff'] = $this->session->userdata('hospitaladmin');
        $data['patients'] = $this->db->select('id, patient_name, mobileno, medimine_id')
                                     ->from('patients')
                                     ->order_by('id', 'DESC')
                                     ->get()
                                     ->result_array();

        // Fetch diseases for the Template dropdown
        $data['diseases'] = $this->db->get('diseases')->result_array();
        
        // Fetch medicines for the manual "Add Row" dropdown
        $data['medicines'] = $this->db->get('medicines')->result_array();

        $this->load->view('admin/generate_prescription', $data);

    }

    /**
     * AJAX: Fetches template medicines based on disease selection
     */
    public function fetch_template() {
    $disease_id = $this->input->post('disease_id');

    $this->db->select('
        m.id as medicine_id, 
        m.medicine_name, 
        m.medicine_strength, 
        dd.morning, 
        dd.afternoon, 
        dd.evening, 
        dd.night,
        dd.duration,
        dd.remarks
    ');
    $this->db->from('drug_doses dd');
    $this->db->join('medicines m', 'm.id = dd.medicine_id');
    $this->db->where('dd.disease_id', $disease_id);
    
    $query = $this->db->get();
    $template_medicines = $query->result_array();

    $html = "";
    if (!empty($template_medicines)) {
        foreach ($template_medicines as $row) {
            $m = !empty($row['morning']) ? $row['morning'] : '0';
            $a = !empty($row['afternoon']) ? $row['afternoon'] : '0';
            $e = !empty($row['evening']) ? $row['evening'] : '0';
            $n = !empty($row['night']) ? $row['night'] : '0';
            $duration = !empty($row['duration']) ? $row['duration'] : '7 days';
            $remarks = !empty($row['remarks']) ? $row['remarks'] : '';

            $html .= "<tr>
                <td>
                    <input type='hidden' name='med_id[]' value='{$row['medicine_id']}'>
                    <div class='fw-bold text-dark'>
                        {$row['medicine_name']} <small class='text-muted'>{$row['medicine_strength']}</small>
                    </div>
                </td>
                <td>
                    <div class='d-flex gap-1 justify-content-center'>
                        <input type='text' name='m[]' class='dose-input' value='{$m}'>
                        <input type='text' name='a[]' class='dose-input' value='{$a}'>
                        <input type='text' name='e[]' class='dose-input' value='{$e}'>
                        <input type='text' name='n[]' class='dose-input' value='{$n}'>
                    </div>
                </td>
                <td>
                    <input type='text' name='duration[]' class='form-control form-control-sm' value='{$duration}'>
                </td>
                <td>
                    <input type='text' name='remark[]' class='form-control form-control-sm' value='{$remarks}'>
                </td>
                <td class='text-center'>
                    <span class='remove-row text-danger' style='cursor:pointer; font-weight:bold; font-size:18px;'>&times;</span>
                </td>
            </tr>";
        }
    }
    echo $html;
}

public function get_medicine_details() {
    $medicine_id = $this->input->post('medicine_id');
    
    // This assumes you store 'default' doses in your medicines table 
    // OR it pulls the most common dose from drug_doses
    $this->db->where('medicine_id', $medicine_id);
    $this->db->limit(1);
    $query = $this->db->get('drug_doses'); 
    
    echo json_encode($query->row());
}

/**
 * View: Fetches all data for a specific prescription and displays it in the print layout
 * @param int $id The Prescription ID
 */
public function view_prescription($id) {

    // 1. Fetch Main Prescription and Join with Patient table for demographics
    $this->db->select('p.*, pt.patient_name, pt.mobileno, pt.medimine_id, pt.gender, pt.age, pt.address');
    $this->db->from('prescriptions p');
    $this->db->join('patients pt', 'pt.id = p.patient_id');
    $this->db->where('p.id', $id);
    $data['presc'] = $this->db->get()->row_array();

    // Safety check: If prescription doesn't exist
    if (!$data['presc']) {
        $this->session->set_flashdata('error', 'Prescription not found.');
        redirect('Prescription_controll/generate_prescription');
    }

    // --- নতুন অংশ: ডাক্তার (Staff) এবং ডিপার্টমেন্টের তথ্য সংগ্রহ ---
    $doctor_id = $data['presc']['doctor_id'];
    
    $this->db->select('s.*, d.department_name');
    $this->db->from('staff s');
    $this->db->join('department d', 'd.id = s.department_id', 'left'); // ডিপার্টমেন্টের সাথে জয়েন
    $this->db->where('s.id', $doctor_id);
    $data['staff'] = $this->db->get()->row_array();
    // ------------------------------------------------------

    // 2. Fetch Health Info (Weight, Height, BMI)
    $data['health'] = $this->db->get_where('health_info', ['prescripton_id' => $id])->row_array();

    // 3. Fetch O/E Findings (BP, Pulse, etc.)
    $data['oe'] = $this->db->get_where('on_examinations', ['prescription_id' => $id])->row_array();

    // 4. Fetch Prescribed Medicines (Rx Details) joined with Medicines table for names
    $this->db->select('pd.*, m.medicine_name, m.medicine_type, m.medicine_strength');
    $this->db->from('prescription_details pd');
    $this->db->join('medicines m', 'm.id = pd.medicine_id');
    $this->db->where('pd.prescription_id', $id);
    $data['medicines'] = $this->db->get()->result_array();

    // 5. Fetch Symptoms (Chief Complaints)
    $data['symptoms'] = $this->db->get_where('clinical_conditions', ['prescription_id' => $id])->result_array();

    // 6. Fetch Advice / Tests
    $data['tests'] = $this->db->get_where('prescription_advice', ['prescription_id' => $id])->result_array();

    // 7. Fetch Current/Previous Medications
    $data['curr_meds'] = $this->db->get_where('current_medicines', ['prescription_id' => $id])->result_array();

    // Load the view file
    $this->load->view('admin/view_prescription', $data);
}



    /**
     * Action: Save and Redirect
     */
   /**
     * Action: Save and Redirect
     */
    public function save_prescription() {
        $patient_id = $this->input->post('patient_id');
        $patient_info = $this->db->select('medimine_id')
                             ->get_where('patients', ['id' => $patient_id])
                             ->row_array();
    $medimine_id = isset($patient_info['medimine_id']) ? $patient_info['medimine_id'] : NULL;
        
        // 1. Create Main Prescription Entry
        $prescription_data = [
            'patient_id'        => $patient_id,
            'disease_id'        => $this->input->post('disease_id') ?: NULL,
            'prescription_date' => $this->input->post('prescription_date'),
            'medimine_id'       => $medimine_id,
            'notes'             => $this->input->post('notes'),
            'doctor_id'         => $this->input->post('doctor_id'),
            'created_at'        => date('Y-m-d H:i:s')
        ];

        $this->db->insert('prescriptions', $prescription_data);
        $prescription_id = $this->db->insert_id();

        if ($prescription_id) {
            
            // 2. Save Health/BMI Info
            $weight = $this->input->post('weight');
            if(!empty($weight)){
                $this->db->insert('health_info', [
                    'patient_id'     => $patient_id,
                    'prescripton_id' => $prescription_id,
                    'weight'         => $weight,
                    'height'         => $this->input->post('height'),
                    'bmi'            => $this->input->post('bmi'),
                    'create_at'      => time()
                ]);
            }

            // 3. Save Examination (O/E) Findings - UPDATED with specific fields
            $extra_findings = $this->input->post('examination');
$oe_data = [
    'patient_id'      => $patient_id,
    'prescription_id' => $prescription_id,
    'bp'              => $this->input->post('oe_bp') ?? '',
    'puls'            => $this->input->post('oe_pulse') ?? '',
    'temperature'     => $this->input->post('oe_temp') ?? '',
    'heart'           => $this->input->post('oe_heart') ?? '',
    'anemia'          => $this->input->post('oe_anemia') ?? '',
    'jaundice'        => $this->input->post('oe_jaundice') ?? '',
    'sugar'           => $this->input->post('oe_sugar') ?? '',
    'other'           => $this->input->post('oe_other') ?? '',
    'examination'     => !empty($extra_findings) ? implode(", ", array_filter($extra_findings)) : NULL,
    'created_at'      => date('Y-m-d H:i:s')
];

$this->db->insert('on_examinations', $oe_data);

            // 4. Save Medicine List (Rx)
            $med_ids = $this->input->post('med_id');
            if (!empty($med_ids)) {
                foreach ($med_ids as $key => $val) {
                    if (!empty($val)) {
                        $this->db->insert('prescription_details', [
                            'prescription_id' => $prescription_id,
                            'medicine_id'     => $val,
                            'morning'         => $_POST['m'][$key] ?? 0,
                            'afternoon'       => $_POST['a'][$key] ?? 0,
                            'evening'         => $_POST['e'][$key] ?? 0,
                            'night'           => $_POST['n'][$key] ?? 0,
                            'duration'        => $_POST['duration'][$key],
                            'remark'          => $_POST['remark'][$key]
                        ]);
                    }
                }
            }

            // 5. Save Clinical Conditions (Symptoms)
            $symptoms = $this->input->post('symptoms');
            if (!empty($symptoms)) {
                foreach ($symptoms as $s) {
                    if (!empty(trim($s))) {
                        $this->db->insert('clinical_conditions', [
                            'patient_id'      => $patient_id,
                            'prescription_id' => $prescription_id,
                            'symptoms'        => $s
                        ]);
                    }
                }
            }

            // 6. Save Advice / Tests
            $tests = $this->input->post('test_name');
            if (!empty($tests)) {
                foreach ($tests as $t) {
                    if (!empty(trim($t))) {
                        $this->db->insert('prescription_advice', [
                            'patient_id'      => $patient_id,
                            'prescription_id' => $prescription_id,
                            'test_name'       => $t
                        ]);
                    }
                }
            }

            // 7. Save History (Current Medicines)
            $prev_meds = $this->input->post('prev_meds');
            if (!empty($prev_meds)) {
                foreach ($prev_meds as $pm) {
                    if (!empty(trim($pm))) {
                        $this->db->insert('current_medicines', [
                            'patient_id'      => $patient_id,
                            'prescription_id' => $prescription_id,
                            'name'            => $pm
                        ]);
                    }
                }
            }

            $this->session->set_flashdata('success', 'Prescription saved successfully!');
            redirect('Prescription_controll/view_prescription/' . $prescription_id);
        } else {
            $this->session->set_flashdata('error', 'Failed to save prescription.');
            redirect('Prescription_controll/generate_prescription');
        }
    }
public function follow_up($id) {
    $this->db->select('p.*, pt.patient_name, pt.medimine_id, pt.mobileno, pt.age, pt.gender');
    $this->db->from('prescriptions p');
    $this->db->join('patients pt', 'pt.id = p.patient_id');
    $this->db->where('p.id', $id);
    $data['presc'] = $this->db->get()->row_array();

    if (!$data['presc']) show_404();

    // Get health info
    $health = $this->db->get_where('health_info', ['prescripton_id' => $id])->row_array();
    $data['presc']['weight'] = $health['weight'] ?? '';
    $data['presc']['height'] = $health['height'] ?? '';
    $data['presc']['bmi'] = $health['bmi'] ?? '';

    // Get O/E findings
    $oe = $this->db->get_where('on_examinations', ['prescription_id' => $id])->row_array();
    $data['presc']['bp'] = $oe['bp'] ?? '';
    $data['presc']['pulse'] = $oe['puls'] ?? '';
    $data['presc']['temperature'] = $oe['temperature'] ?? '';
    $data['presc']['anemia'] = $oe['anemia'] ?? '';
    $data['presc']['jaundice'] = $oe['jaundice'] ?? '';
    $data['presc']['heart'] = $oe['heart'] ?? '';
    $data['presc']['sugar'] = $oe['sugar'] ?? '';
    $data['presc']['other'] = $oe['other'] ?? '';
    $data['presc']['examination'] = $oe['examination'] ?? '';
    $data['presc']['notes'] = $data['presc']['notes'] ?? '';

    // Get Current Medicines from current_medicines table (THIS IS THE KEY PART)
    $data['current_medicines'] = $this->db->select('name')
                                          ->from('current_medicines')
                                          ->where('prescription_id', $id)
                                          ->get()
                                          ->result_array();

    // Get previous symptoms
    $data['prev_symptoms'] = $this->db->get_where('clinical_conditions', ['prescription_id' => $id])->result_array();
    
    // Get previous medicines (Rx)
    $this->db->select('pd.*, m.medicine_name, m.medicine_type, m.medicine_strength');
    $this->db->from('prescription_details pd');
    $this->db->join('medicines m', 'm.id = pd.medicine_id');
    $this->db->where('pd.prescription_id', $id);
    $data['prev_meds'] = $this->db->get()->result_array();

    // Get previous tests/advice
    $data['prev_tests'] = $this->db->get_where('prescription_advice', ['prescription_id' => $id])->result_array();
    
    // Get diseases and medicines for dropdowns
    $data['diseases'] = $this->db->get('diseases')->result_array();
    $data['medicines'] = $this->db->get('medicines')->result_array();

    $this->load->view('admin/follow_up', $data);
}


/**
 * Save Follow-up Prescription
 */
/**
 * Save Follow-up Prescription
 */
/**
 * Save Follow-up Prescription (with date update)
 */
public function save_follow_up() {
    // 1. Capture the ID of the existing prescription
    $prescription_id = $this->input->post('parent_prescription_id');
    $action = $this->input->post('action');

    // Safety Check
    if (empty($prescription_id)) {
        $this->session->set_flashdata('error', 'Error: Prescription ID missing. Data could not be updated.');
        redirect('Prescription_controll/prescription_list');
        return;
    }

    // 2. Update the main prescription table (Notes and Follow-up Date)
    $update_main = [
        'notes'             => $this->input->post('notes'),
        'prescription_date' => $this->input->post('prescription_date'), 
        'date_update'       => date('Y-m-d H:i:s') 
    ];
    
    $this->db->where('id', $prescription_id);
    $this->db->update('prescriptions', $update_main);

    // 3. INTEGRATED DIAGNOSIS LOGIC
    // Using columns: id, prescription_id, diagnosis_disease, created_at
    $diagnosis_text = $this->input->post('diagnosis_disease');
    
    if (!empty($diagnosis_text)) {
        // Check if a record already exists for this prescription in the diagnosis table
        $diag_exists = $this->db->get_where('diagnosis', ['prescription_id' => $prescription_id])->row();
        
        if ($diag_exists) {
            // Update existing diagnosis
            $this->db->where('prescription_id', $prescription_id);
            $this->db->update('diagnosis', [
                'diagnosis_disease' => $diagnosis_text
                // Note: created_at usually stays same, you could use an updated_at if you have it
            ]);
        } else {
            // Insert brand new diagnosis entry
            $diag_data = [
                'prescription_id'   => $prescription_id,
                'diagnosis_disease' => $diagnosis_text,
                'created_at'        => date('Y-m-d H:i:s')
            ];
            $this->db->insert('diagnosis', $diag_data);
        }
    }

    // 4. Insert NEW follow-up medicines
    $med_ids = $this->input->post('med_id');

    if (!empty($med_ids) && is_array($med_ids)) {
        $m_doses   = $this->input->post('m');
        $a_doses   = $this->input->post('a');
        $e_doses   = $this->input->post('e');
        $n_doses   = $this->input->post('n');
        $durations = $this->input->post('duration');
        $remarks   = $this->input->post('remark');

        foreach ($med_ids as $key => $val) {
            if (!empty($val)) {
                $detail_data = [
                    'prescription_id' => $prescription_id,
                    'medicine_id'     => $val,
                    'morning'         => $m_doses[$key] ?? 0,
                    'afternoon'       => $a_doses[$key] ?? 0,
                    'evening'         => $e_doses[$key] ?? 0,
                    'night'           => $n_doses[$key] ?? 0,
                    'duration'        => $durations[$key] ?? '',
                    'remark'          => $remarks[$key] ?? '',
                    'type'            => 'follow_up',
                    'created_at'      => date('Y-m-d H:i:s')
                ];
                $this->db->insert('prescription_details', $detail_data);
            }
        }
    }

    // 5. Success Message and Final Redirect
    $this->session->set_flashdata('success', 'Follow-up prescription updated successfully!');
    
    if ($action === 'print') {
        redirect('Prescription_controll/view_followup_prescription/' . $prescription_id . '/print');
    } else {
        redirect('Prescription_controll/view_followup_prescription/' . $prescription_id);
    }
}
/**parent_prescription_id
 * View Follow-up Prescription
 */
/**
 * View Follow-up Prescription
 */
public function view_followup_prescription($id) {
    // 1. Fetch Main Prescription
    $this->db->select('p.*, pt.patient_name, pt.mobileno, pt.medimine_id, pt.gender, pt.age, pt.month, pt.day, pt.address');
    $this->db->from('prescriptions p');
    $this->db->join('patients pt', 'pt.id = p.patient_id');
    $this->db->where('p.id', $id);
    $data['presc'] = $this->db->get()->row_array();

    if (!$data['presc']) {
        $this->session->set_flashdata('error', 'Prescription not found.');
        redirect('Prescription_controll/prescription_list');
    }

    // Get doctor info
    $doctor_id = $data['presc']['doctor_id'];
    $this->db->select('s.*, d.department_name');
    $this->db->from('staff s');
    $this->db->join('department d', 'd.id = s.department_id', 'left');
    $this->db->where('s.id', $doctor_id);
    $data['staff'] = $this->db->get()->row_array();

    // Get health info
    $data['health'] = $this->db->get_where('health_info', ['prescripton_id' => $id])->row_array();

    // Get Diagnosis from diagnosis table
    $data['diagnosis'] = $this->db->get_where('diagnosis', ['prescription_id' => $id])->row_array();

    // Get O/E Findings
    $data['oe'] = $this->db->get_where('on_examinations', ['prescription_id' => $id])->row_array();

    // Get Prescribed Medicines (only follow-up ones or all for this prescription)
    $this->db->select('pd.*, m.medicine_name, m.medicine_type, m.medicine_strength');
    $this->db->from('prescription_details pd');
    $this->db->join('medicines m', 'm.id = pd.medicine_id');
    $this->db->where('pd.prescription_id', $id);
    $data['medicines'] = $this->db->get()->result_array();

    // Get Symptoms (Clinical Conditions)
    $data['symptoms'] = $this->db->get_where('clinical_conditions', ['prescription_id' => $id])->result_array();

    // Get Advice / Tests
    $data['tests'] = $this->db->get_where('prescription_advice', ['prescription_id' => $id])->result_array();

    // Get Current/Previous Medications
    $data['curr_meds'] = $this->db->get_where('current_medicines', ['prescription_id' => $id])->result_array();

    // Get parent prescription info (original prescription this is a follow-up of)
   

    $this->load->view('admin/view_followup_prescription', $data);
}

public function prescription_list($offset = 0) {
    $this->load->library('pagination');
    $limit = 35;
    $search = $this->input->get('search');

    // --- Query for Data ---
    $this->db->select('prescriptions.*, patients.patient_name, patients.medimine_id, patients.age, patients.month, patients.day, patients.gender');
    $this->db->from('prescriptions');
    $this->db->join('patients', 'patients.id = prescriptions.patient_id', 'left');

    if (!empty($search)) {
        $this->db->group_start();
        $this->db->like('patients.patient_name', $search);
        $this->db->or_like('patients.medimine_id', $search);
        $this->db->group_end();
    }

    // Count total rows for pagination before applying limit
    $total_rows = $this->db->count_all_results('', FALSE);

    $this->db->limit($limit, $offset);
    $this->db->order_by('prescriptions.prescription_date', 'DESC');
    $this->db->order_by('prescriptions.id', 'DESC');
    
    $query = $this->db->get();
    $data['prescriptions'] = ($query) ? $query->result_array() : array();

    // --- Pagination Config ---
    $config['base_url'] = base_url('Prescription_controll/prescription_list');
    $config['total_rows'] = $total_rows;
    $config['per_page'] = $limit;
    $config['uri_segment'] = 3;
    $config['reuse_query_string'] = TRUE;

    // Bootstrap 5 Styling
    $config['full_tag_open'] = '<ul class="pagination pagination-sm m-0">';
    $config['full_tag_close'] = '</ul>';
    $config['num_tag_open'] = '<li class="page-item">';
    $config['num_tag_close'] = '</li>';
    $config['cur_tag_open'] = '<li class="page-item active"><a class="page-link" href="#">';
    $config['cur_tag_close'] = '</a></li>';
    $config['next_tag_open'] = '<li class="page-item">';
    $config['next_tag_close'] = '</li>';
    $config['prev_tag_open'] = '<li class="page-item">';
    $config['prev_tag_close'] = '</li>';
    $config['attributes'] = array('class' => 'page-link');

    $this->pagination->initialize($config);
    
    // IMPORTANT: This name must match the variable in your view
    $data['pagination_links'] = $this->pagination->create_links();
    $data['offset'] = $offset; 

    $this->load->view('admin/prescription_list', $data);
}





/**
     * View: Manage Medicines List
     */
  public function manage_medicine() {
    // 1. Handle Deletion
    if ($this->input->get('delete_id')) {
        $this->db->where('id', $this->input->get('delete_id'))->delete('medicines');
        redirect('Prescription_controll/manage_medicine');
    }

    // 2. Handle Add/Edit
    if ($this->input->post('save_medicine')) {
        $med_id = $this->input->post('medicine_id');
        $medicine_data = [
            'medicine_name' => $this->input->post('medicine_name'),
            'generic_name' => $this->input->post('generic_name'),
            'medicine_type' => $this->input->post('medicine_type'),
            'medicine_strength' => $this->input->post('medicine_strength'),
            // Storing multiple disease IDs as a comma-separated string for simplicity
            'disease_id' => !empty($this->input->post('diseases')) ? implode(',', $this->input->post('diseases')) : NULL
        ];

        if ($med_id) {
            $this->db->where('id', $med_id)->update('medicines', $medicine_data);
        } else {
            $this->db->insert('medicines', $medicine_data);
            $med_id = $this->db->insert_id();
        }

        // Save/Update Dose
        $dose_data = [
            'medicine_id' => $med_id,
            'morning' => $this->input->post('morning'),
            'afternoon' => $this->input->post('afternoon'),
            'evening' => $this->input->post('evening'),
            'night' => $this->input->post('night'),
            'duration' => $this->input->post('duration'),
            'remarks' => $this->input->post('remarks')
        ];
        
        $exists = $this->db->get_where('drug_doses', ['medicine_id' => $med_id])->row();
        if ($exists) {
            $this->db->where('medicine_id', $med_id)->update('drug_doses', $dose_data);
        } else {
            $this->db->insert('drug_doses', $dose_data);
        }
        redirect('Prescription_controll/manage_medicine');
    }

    $data['diseases'] = $this->db->get('diseases')->result_array();
    $this->db->select('m.*, d.morning, d.afternoon, d.evening, d.night, d.duration, d.remarks');
    $this->db->from('medicines m');
    $this->db->join('drug_doses d', 'd.medicine_id = m.id', 'left');
    $data['medicines'] = $this->db->get()->result_array();

    $this->load->view('admin/manage_medicine', $data);
}

/**
 * Action: Save or Update Medicine Data
 */
public function save_medicine_data() {
    // 1. Collect Medicine Basic Info
    $id = $this->input->post('id'); // Will be empty for new additions
    
    // Convert multiple selected disease IDs into a comma-separated string
    $selected_diseases = $this->input->post('diseases');
    $disease_ids_string = !empty($selected_diseases) ? implode(',', $selected_diseases) : NULL;

    $medicine_data = [
        'medicine_name'     => $this->input->post('medicine_name'),
        'generic_name'      => $this->input->post('generic_name'),
        'medicine_type'     => $this->input->post('medicine_type'),
        'medicine_strength' => $this->input->post('medicine_strength'),
        'disease_id'        => $disease_ids_string, // Stores "1,2,5" etc.
    ];

    if (!empty($id)) {
        // UPDATE EXISTING MEDICINE
        $this->db->where('id', $id);
        $this->db->update('medicines', $medicine_data);
        $medicine_id = $id;
        $this->session->set_flashdata('success', 'Medicine updated successfully.');
    } else {
        // INSERT NEW MEDICINE
        $this->db->insert('medicines', $medicine_data);
        $medicine_id = $this->db->insert_id();
        $this->session->set_flashdata('success', 'New medicine added successfully.');
    }

    // 2. Handle Drug Doses (Dosage settings)
    $dose_data = [
        'medicine_id' => $medicine_id,
        'morning'     => $this->input->post('morning'),
        'afternoon'   => $this->input->post('afternoon'),
        'evening'     => $this->input->post('evening'),
        'night'       => $this->input->post('night'),
        'duration'    => $this->input->post('duration'),
        'remarks'     => $this->input->post('remarks'),
        // We set the first selected disease as the primary context for the dose table
        'disease_id'  => !empty($selected_diseases) ? $selected_diseases[0] : 0 
    ];

    // Check if a dose record already exists for this medicine
    $check_dose = $this->db->get_where('drug_doses', ['medicine_id' => $medicine_id])->row();

    if ($check_dose) {
        $this->db->where('medicine_id', $medicine_id);
        $this->db->update('drug_doses', $dose_data);
    } else {
        $this->db->insert('drug_doses', $dose_data);
    }

    // Redirect back to the management page
    redirect('Prescription_controll/manage_medicine');
}

/**
 * Action: Delete Medicine
 */
public function delete_medicine($id) {
    if ($id) {
        // Delete from medicines table
        $this->db->where('id', $id)->delete('medicines');
        // Delete related doses
        $this->db->where('medicine_id', $id)->delete('drug_doses');
        
        $this->session->set_flashdata('success', 'Medicine removed.');
    }
    redirect('Prescription_controll/manage_medicine');
}

    /**
     * View: Manage Diseases/Templates
     */
    public function manage_disease() {
        $data['title'] = "Disease Templates";
        $data['welcome_msg'] = "Manage Medical Condition Templates";
        $data['msg_color'] = "#007bff"; // Blue
        
        $data['diseases'] = $this->db->get('diseases')->result_array();
        
        $this->load->view('admin/manage_disease', $data);
    }

    /**
     * View: Patient Report / History
     */
    public function patient_report() {
        $data['title'] = "Patient Reports";
        $data['welcome_msg'] = "Comprehensive Patient Records & History";
        $data['msg_color'] = "#6f42c1"; // Purple

        $this->db->select('p.*, pt.patient_name, pt.medimine_id, pt.mobileno');
        $this->db->from('prescriptions p');
        $this->db->join('patients pt', 'pt.id = p.patient_id');
        $this->db->order_by('p.id', 'DESC');
        $data['reports'] = $this->db->get()->result_array();

        $this->load->view('admin/patient_report', $data);
    }
} // End of Class

