<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ship_documents extends CI_Controller {

    public function __construct() {
        parent::__construct();

        $this->load->model('Ship_documents_model');
        $this->load->library(['upload', 'session']);
        $this->load->helper(['url', 'form']);
    }

    /**
     * AJAX → Check Medimine ID (SHIP + Active only)
     */
    public function check_medimine() {

        if (!$this->input->is_ajax_request()) {
            exit('No direct access allowed');
        }

        $medimine_id = trim($this->input->post('medimine_id', true));

        if (empty($medimine_id)) {
            echo json_encode(['status' => 'error']);
            return;
        }

        $patient = $this->db
            ->where('medimine_id', $medimine_id)
            ->where('patient_type', 'SHIP')
            ->where('is_active', 'yes')
            ->limit(1)
            ->get('patients')
            ->row();

        if ($patient) {
            echo json_encode([
                'status' => 'success',
                'data' => [
                    'name'       => $patient->patient_name,
                    'age'        => $patient->age,
                    'gender'     => $patient->gender,
                    'institute'  => $patient->institute_name
                ]
            ]);
        } else {
            echo json_encode([
                'status'  => 'error',
                'message' => 'Invalid or inactive SHIP student'
            ]);
        }
    }

    /**
     * SHIP → Medical History page
     */
    public function index() {

        $data['active_menu'] = 'medical_history';

        $this->load->view('ship/header', $data);
        $this->load->view('ship/sidebar', $data);
        $this->load->view('ship/health_history', $data);
    }

    /**
     * Upload Medical Document (SECURE)
     */
    public function upload_document() {

        $data['active_menu'] = 'medical_history';

        $medimine_id     = $this->input->post('medimine_id', true);
        $document_type   = $this->input->post('document_type', true);
        $description     = $this->input->post('description', true);
        $comment         = $this->input->post('comment', true);
        $date_completion = $this->input->post('date_completion', true);

        if (empty($medimine_id)) {
            $this->session->set_flashdata('error', 'Medimine ID is required');
            redirect('ship/Ship_documents');
        }

        /** ✅ STRICT PATIENT VALIDATION */
        $patient = $this->db
            ->where('medimine_id', $medimine_id)
            ->where('patient_type', 'SHIP')
            ->where('is_active', 'yes')
            ->limit(1)
            ->get('patients')
            ->row();

        if (!$patient) {
            $this->session->set_flashdata(
                'error',
                'Invalid or inactive SHIP student'
            );
            redirect('ship/Ship_documents');
        }

        /** Upload Config */
        $config = [
            'upload_path'   => FCPATH . 'uploads/ship_document/',
            'allowed_types' => 'jpg|jpeg|png|pdf|doc|docx',
            'max_size'      => 5120,
            'encrypt_name'  => true
        ];

        $this->upload->initialize($config);

        if (!$this->upload->do_upload('document_file')) {
            $this->session->set_flashdata(
                'error',
                strip_tags($this->upload->display_errors())
            );
            redirect('ship/Ship_documents');
        }

        $file = $this->upload->data();

        $insertData = [
            'document_type'   => $document_type,
            'file_path'       => 'uploads/ship_document/' . $file['file_name'],
            'description'     => $description,
            'comment'         => $comment,
            'date_upload'     => date('Y-m-d'),
            'date_completion' => $date_completion,
            'patient_id'      => $patient->id,
            'medimine_id'     => $medimine_id
        ];

        $this->Ship_documents_model->insert_document($insertData);

        $this->session->set_flashdata(
            'success',
            'Document uploaded successfully'
        );

        redirect('ship/Ship_documents');
    }
}
