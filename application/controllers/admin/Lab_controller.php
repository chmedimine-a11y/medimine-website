<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Lab_controller extends Admin_Controller
{
	private $report_directory;

	public function __construct()
	{
		parent::__construct();
		$this->load->helper(array('form', 'url', 'file'));
		$this->load->library(array('form_validation', 'upload', 'pagination'));
		$this->report_directory = FCPATH . 'uploads/patient_report/';
	}

	public function index()
	{
		redirect('admin/Lab_controller/dashboard');
	}

	public function dashboard()
	{
		$this->require_privilege('can_view');
		$this->set_lab_menu();
		$data['title'] = 'Lab Incharge Dashboard';
		$data['report_total'] = $this->db->count_all('patient_report');
		$data['report_pending'] = $this->count_status('pending');
		$data['report_ready'] = $this->count_status('ready for delivery');
		$data['report_delivered'] = $this->count_status('delivered');
		$data['recent_reports'] = $this->report_query()->limit(8)->get()->result_array();

		$this->load->view('layout/header', $data);
		$this->load->view('admin/Lab_incharge/dashboard', $data);
		$this->load->view('layout/footer', $data);
	}

	public function upload_report()
	{
		$this->require_privilege('can_add');
		$this->report_form();
	}

	public function edit_report($id)
	{
		$this->require_privilege('can_edit');
		$this->report_form((int) $id);
	}

	private function report_form($id = 0)
	{
		$report = $id
			? $this->db->select('id, case_id, medimine_id, report_name, status, uploaded_by, created_at')->where('id', $id)->get('patient_report')->row_array()
			: array();
		if ($id && !$report) {
			show_404();
		}

		$data = array(
			'title' => $id ? 'Edit Patient Report' : 'Upload Patient Report',
			'report' => $report,
			'editing' => (bool) $id,
			'charge_id' => '',
			'charge_search_url' => site_url('admin/Lab_controller/search_charges'),
			'error_message' => ''
		);

		if ($report) {
			$charge = $this->db->select('id')->where('name', $report['report_name'])->order_by('id', 'asc')->limit(1)->get('charges')->row_array();
			$data['charge_id'] = $charge ? $charge['id'] : '';
		}

		if ($this->input->method(true) === 'POST') {
			$case_id = trim((string) $this->input->post('case_id', true));
			$charge_id = (int) $this->input->post('charge_id', true);
			$status = trim((string) $this->input->post('status', true));
			$allowed_statuses = array('pending', 'ready for delivery', 'delivered');
			$data['charge_id'] = $charge_id;
			$data['report'] = array_merge($report ? $report : array(), array(
				'case_id' => $case_id,
				'status' => $id ? $status : 'ready for delivery'
			));

			if (!ctype_digit($case_id) || (int) $case_id < 1) {
				$data['error_message'] = 'Enter a valid numeric case ID.';
			} elseif (!$patient = $this->get_patient_by_case_id((int) $case_id)) {
				$data['error_message'] = 'No patient was found for that OPD/IPD case ID.';
			} elseif (!$charge_id || !$this->db->where('id', $charge_id)->count_all_results('charges')) {
				$data['error_message'] = 'Choose a report name from the charge list.';
			} elseif ($id && !in_array($status, $allowed_statuses, true)) {
				$data['error_message'] = 'Choose a valid report status.';
			} elseif (!$id && (empty($_FILES['document']) || $_FILES['document']['error'] === UPLOAD_ERR_NO_FILE)) {
				$data['error_message'] = 'Choose a report document to upload.';
			} else {
				$charge = $this->db->select('name')->where('id', $charge_id)->get('charges')->row_array();
				$upload = null;
				if (!empty($_FILES['document']) && $_FILES['document']['error'] !== UPLOAD_ERR_NO_FILE) {
					$upload = $this->stage_document();
					if (isset($upload['error'])) {
						$data['error_message'] = $upload['error'];
					}
				}

				if (!$data['error_message']) {
					$record = array(
						'case_id' => (int) $case_id,
						'medimine_id' => (int) $patient['medimine_id'],
						'report_name' => $charge['name'],
						'status' => $id ? $status : 'ready for delivery'
					);
					if ($id) {
						if ($upload) {
							$record['document'] = file_get_contents($upload['path']);
						}
						$this->db->where('id', $id)->update('patient_report', $record);
						$report_id = $id;
					} else {
						$record['uploaded_by'] = (int) $this->customlib->getStaffID();
						$record['document'] = file_get_contents($upload['path']);
						$this->db->insert('patient_report', $record);
						$report_id = (int) $this->db->insert_id();
					}

					if (!$this->db->affected_rows() && !$id) {
						@unlink($upload['path']);
						$data['error_message'] = 'The report could not be saved. Please try again.';
					} else {
						$message = $id ? 'Patient report updated successfully.' : 'Patient report uploaded and marked ready for delivery.';
						if ($upload && !$this->store_document_copy($upload, $report_id)) {
							$message .= ' Its database copy is available, but the uploads folder copy could not be saved.';
						}
						$this->session->set_flashdata('msg', $message);
						redirect('admin/Lab_controller/manage_reports');
					}
				}
				if ($upload && is_file($upload['path'])) {
					@unlink($upload['path']);
				}
			}
		}

		$this->set_lab_menu();
		$this->load->view('layout/header', $data);
		$this->load->view('admin/Lab_incharge/report_form', $data);
		$this->load->view('layout/footer', $data);
	}

	public function manage_reports()
	{
		$this->require_privilege('can_view');
		$this->set_lab_menu();
		$case_id = trim((string) $this->input->get('case_id', true));
		$per_page = 30;
		$page = max(1, (int) $this->input->get('page'));

		$this->db->from('patient_report');
		if ($case_id !== '') {
			$this->db->where(ctype_digit($case_id) ? 'case_id' : 'id', ctype_digit($case_id) ? (int) $case_id : 0);
		}
		$total_rows = $this->db->count_all_results();

		$this->pagination->initialize(array(
			'base_url' => site_url('admin/Lab_controller/manage_reports'),
			'total_rows' => $total_rows,
			'per_page' => $per_page,
			'page_query_string' => true,
			'query_string_segment' => 'page',
			'use_page_numbers' => true,
			'reuse_query_string' => true,
			'full_tag_open' => '<ul class="pagination">',
			'full_tag_close' => '</ul>',
			'num_tag_open' => '<li>',
			'num_tag_close' => '</li>',
			'cur_tag_open' => '<li class="active"><a href="#">',
			'cur_tag_close' => '</a></li>',
			'prev_tag_open' => '<li>',
			'prev_tag_close' => '</li>',
			'next_tag_open' => '<li>',
			'next_tag_close' => '</li>',
			'first_tag_open' => '<li>',
			'first_tag_close' => '</li>',
			'last_tag_open' => '<li>',
			'last_tag_close' => '</li>'
		));

		$data = array(
			'title' => 'Manage Patient Reports',
			'reports' => $this->report_query($case_id)->limit($per_page, ($page - 1) * $per_page)->get()->result_array(),
			'case_id' => $case_id,
			'total_rows' => $total_rows,
			'per_page' => $per_page,
			'page' => $page,
			'pagination' => $this->pagination->create_links()
		);
		$this->load->view('layout/header', $data);
		$this->load->view('admin/Lab_incharge/manage_reports', $data);
		$this->load->view('layout/footer', $data);
	}

	public function search_charges()
	{
		if (!$this->rbac->hasPrivilege('pathology_test', 'can_add') && !$this->rbac->hasPrivilege('pathology_test', 'can_edit')) {
			access_denied();
		}
		$query = trim((string) $this->input->get('q', true));
		$results = array();
		if (strlen($query) >= 2) {
			$results = $this->db->select('id, name')->from('charges')->like('name', $query)->order_by('name', 'asc')->limit(12)->get()->result_array();
		}
		$this->output->set_content_type('application/json')->set_output(json_encode($results));
	}

	public function download_report($id)
	{
		$this->require_privilege('can_view');
		$report = $this->db->select('report_name, document')->where('id', (int) $id)->get('patient_report')->row_array();
		if (!$report) {
			show_404();
		}
		$filename = $this->download_filename($report['report_name'], $report['document']);
		$mime_type = $this->document_mime($report['document']);
		$this->output->set_content_type($mime_type)
			->set_header('Content-Disposition: attachment; filename="' . $filename . '"')
			->set_header('Content-Length: ' . strlen($report['document']))
			->set_header('X-Content-Type-Options: nosniff')
			->set_output($report['document']);
	}

	public function delete_report($id)
	{
		$this->require_privilege('can_delete');
		if ($this->input->method(true) !== 'POST') {
			show_404();
		}
		$id = (int) $id;
		$this->db->where('id', $id)->delete('patient_report');
		if ($this->db->affected_rows()) {
			foreach (glob($this->report_directory . $id . '.*') as $file) {
				@unlink($file);
			}
			$this->session->set_flashdata('msg', 'Patient report deleted.');
		}
		redirect('admin/Lab_controller/manage_reports');
	}

	private function report_query($case_id = '')
	{
		$this->db->select('patient_report.id, patient_report.case_id, patient_report.medimine_id, patient_report.report_name, patient_report.created_at, patient_report.status, patient_report.uploaded_by, staff.name as staff_name, staff.surname as staff_surname')
			->from('patient_report')
			->join('staff', 'staff.id = patient_report.uploaded_by', 'left');
		if ($case_id !== '') {
			$this->db->where(ctype_digit($case_id) ? 'patient_report.case_id' : 'patient_report.id', ctype_digit($case_id) ? (int) $case_id : 0);
		}
		return $this->db->order_by('patient_report.created_at', 'desc');
	}

	private function count_status($status)
	{
		return $this->db->where('status', $status)->count_all_results('patient_report');
	}

	private function get_patient_by_case_id($case_id)
	{
		$patients = $this->db->select('patients.id, patients.medimine_id')
			->from('patients')
			->join('opd_details', 'opd_details.patient_id = patients.id', 'left')
			->join('ipd_details', 'ipd_details.patient_id = patients.id', 'left')
			->group_start()
				->where('opd_details.case_reference_id', $case_id)
				->or_where('ipd_details.case_reference_id', $case_id)
			->group_end()
			->group_by('patients.id')
			->get()->result_array();

		return count($patients) === 1 && !empty($patients[0]['medimine_id']) ? $patients[0] : false;
	}

	private function stage_document()
	{
		if (!is_dir($this->report_directory) && !@mkdir($this->report_directory, 0755, true)) {
			return array('error' => 'The patient report upload folder is not writable.');
		}
		$config = array(
			'upload_path' => $this->report_directory,
			'allowed_types' => 'pdf|jpg|jpeg|png|doc|docx',
			'max_size' => 20480,
			'encrypt_name' => true,
			'remove_spaces' => true,
			'detect_mime' => true
		);
		$this->upload->initialize($config, true);
		if (!$this->upload->do_upload('document')) {
			return array('error' => strip_tags($this->upload->display_errors('', '')));
		}
		$upload = $this->upload->data();
		$upload['path'] = $this->report_directory . $upload['file_name'];
		$upload['extension'] = strtolower(pathinfo($upload['file_name'], PATHINFO_EXTENSION));
		return $upload;
	}

	private function store_document_copy($upload, $report_id)
	{
		if (!$upload || !is_file($upload['path'])) {
			return false;
		}
		$destination = $this->report_directory . (int) $report_id . '.' . $upload['extension'];
		if (!@rename($upload['path'], $destination)) {
			return false;
		}
		foreach (glob($this->report_directory . (int) $report_id . '.*') as $old_file) {
			if ($old_file !== $destination) {
				@unlink($old_file);
			}
		}
		return true;
	}

	private function document_mime($document)
	{
		if (function_exists('finfo_open')) {
			$finfo = finfo_open(FILEINFO_MIME_TYPE);
			if ($finfo) {
				$mime_type = finfo_buffer($finfo, $document);
				finfo_close($finfo);
				if ($mime_type) {
					return $mime_type;
				}
			}
		}
		return 'application/octet-stream';
	}

	private function download_filename($report_name, $document)
	{
		$filename = preg_replace('/[^A-Za-z0-9._-]/', '_', basename((string) $report_name));
		if (pathinfo($filename, PATHINFO_EXTENSION) === '') {
			$mime_type = $this->document_mime($document);
			$extensions = array(
				'application/pdf' => 'pdf',
				'image/jpeg' => 'jpg',
				'image/png' => 'png',
				'application/msword' => 'doc',
				'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'docx'
			);
			$filename .= '.' . (isset($extensions[$mime_type]) ? $extensions[$mime_type] : 'bin');
		}
		return $filename !== '' ? $filename : 'patient-report.bin';
	}

	private function require_privilege($action)
	{
		if (!$this->rbac->hasPrivilege('pathology_test', $action)) {
			access_denied();
		}
		if (!$this->customlib->getStaffID()) {
			access_denied();
		}
	}

	private function set_lab_menu()
	{
		$this->session->set_userdata('top_menu', 'lab_incharge');
		$this->session->set_userdata('sub_menu', $this->uri->segment(3));
	}
}
