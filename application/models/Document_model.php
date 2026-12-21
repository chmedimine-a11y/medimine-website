<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Document_model extends CI_Model {
    
    private $upload_path = 'uploads/task_documents/';
    private $allowed_types = '*';
    private $max_size = 10240; // 10MB in KB
    
    public function __construct() {
        parent::__construct();
        $this->load->library('upload');
        $this->load->library('session');
    }
    
    /**
     * Get current staff ID from session
     */
    private function getCurrentStaffId() {
        $admin_session = $this->session->userdata('hospitaladmin');
        $staff_id = 0;
        
        if ($admin_session && isset($admin_session['id'])) {
            $staff_id = $admin_session['id'];
        } else {
            $user_session = $this->session->userdata('user');
            if ($user_session && isset($user_session['staff_id'])) {
                $staff_id = $user_session['staff_id'];
            }
        }
        
        if ($staff_id == 0 && $admin_session && isset($admin_session['user_id'])) {
            $this->db->where('user_id', $admin_session['user_id']);
            $query = $this->db->get('staff');
            $staff_data = $query->row_array();
            if ($staff_data) {
                $staff_id = $staff_data['id'];
            }
        }
        
        return $staff_id;
    }
    
    /**
     * Upload multiple documents
     */
    public function upload_documents($files, $task_id = 0, $uploaded_by = 0, $note = '', $table = 'task_documents') {
        $result = array(
            'success' => false,
            'uploaded' => array(),
            'errors' => array(),
            'message' => ''
        );
        
        if (empty($uploaded_by) || $uploaded_by == 0) {
            $uploaded_by = $this->getCurrentStaffId();
        }
        
        if (empty($files) || empty($files['name'][0])) {
            $result['errors'][] = 'No files selected for upload.';
            $result['message'] = 'No files selected for upload.';
            return $result;
        }
        
        $upload_path = FCPATH . $this->upload_path;
        if (!is_dir($upload_path)) {
            if (!mkdir($upload_path, 0777, true)) {
                $result['errors'][] = 'Failed to create upload directory.';
                $result['message'] = 'Failed to create upload directory.';
                return $result;
            }
        }
        
        $uploaded_count = 0;
        $error_count = 0;
        
        foreach ($files['name'] as $key => $file_name) {
            if (empty($file_name)) continue;
            
            if ($files['error'][$key] != UPLOAD_ERR_OK) {
                $error_msg = $this->get_upload_error_message($files['error'][$key]);
                $result['errors'][] = "File '{$file_name}': {$error_msg}";
                $error_count++;
                continue;
            }
            
            if ($files['size'][$key] > ($this->max_size * 1024)) {
                $result['errors'][] = "File '{$file_name}': File size exceeds " . ($this->max_size / 1024) . "MB limit.";
                $error_count++;
                continue;
            }
            
            $_FILES['document_file'] = array(
                'name' => $files['name'][$key],
                'type' => $files['type'][$key],
                'tmp_name' => $files['tmp_name'][$key],
                'error' => $files['error'][$key],
                'size' => $files['size'][$key]
            );
            
            $file_extension = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            $new_filename = $this->generate_filename($task_id, $file_extension);
            
            $config['upload_path'] = $upload_path;
            $config['allowed_types'] = '*';
            $config['max_size'] = $this->max_size;
            $config['file_name'] = $new_filename;
            $config['remove_spaces'] = TRUE;
            $config['encrypt_name'] = FALSE;
            $config['overwrite'] = FALSE;
            
            $this->upload->initialize($config);
            
            if ($this->upload->do_upload('document_file')) {
                $upload_data = $this->upload->data();
                $file_path = $this->upload_path . $upload_data['file_name'];
                
                $document_data = array(
                    'task_id' => $task_id,
                    'uploaded_by' => $uploaded_by,
                    'documents' => $file_path,
                    'note' => $note,
                    'created_at' => date('Y-m-d H:i:s')
                );
                
                if ($this->db->insert($table, $document_data)) {
                    $result['uploaded'][] = array(
                        'id' => $this->db->insert_id(),
                        'file_name' => $file_name,
                        'file_path' => $file_path,
                        'file_size' => $upload_data['file_size'],
                        'file_type' => $upload_data['file_type']
                    );
                    $uploaded_count++;
                } else {
                    $result['errors'][] = "Failed to save document '{$file_name}' to database.";
                    $error_count++;
                }
            } else {
                $upload_error = $this->upload->display_errors('', '');
                $result['errors'][] = "Failed to upload '{$file_name}': " . strip_tags($upload_error);
                $error_count++;
                log_message('error', 'Document upload failed: ' . $upload_error);
            }
        }
        
        if ($uploaded_count > 0) {
            $result['success'] = true;
            $result['message'] = $uploaded_count . ' document(s) uploaded successfully.';
            if ($error_count > 0) {
                $result['message'] .= ' ' . $error_count . ' file(s) failed to upload.';
            }
        } else {
            $result['message'] = 'No documents were uploaded.';
            if (!empty($result['errors'])) {
                $result['message'] .= ' Errors: ' . implode(', ', $result['errors']);
            }
        }
        
        return $result;
    }
    
    /**
     * Upload a single document
     */
    public function upload_document($file, $task_id = 0, $uploaded_by = 0, $note = '', $table = 'task_documents') {
        $result = array(
            'success' => false,
            'data' => array(),
            'error' => ''
        );
        
        if (empty($uploaded_by) || $uploaded_by == 0) {
            $uploaded_by = $this->getCurrentStaffId();
        }
        
        if (empty($file) || empty($file['name'])) {
            $result['error'] = 'No file selected for upload.';
            return $result;
        }
        
        $upload_path = FCPATH . $this->upload_path;
        if (!is_dir($upload_path)) {
            if (!mkdir($upload_path, 0777, true)) {
                $result['error'] = 'Failed to create upload directory.';
                return $result;
            }
        }
        
        if ($file['error'] != UPLOAD_ERR_OK) {
            $result['error'] = $this->get_upload_error_message($file['error']);
            return $result;
        }
        
        if ($file['size'] > ($this->max_size * 1024)) {
            $result['error'] = 'File size exceeds ' . ($this->max_size / 1024) . 'MB limit.';
            return $result;
        }
        
        $_FILES['document_file'] = $file;
        $file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $new_filename = $this->generate_filename($task_id, $file_extension);
        
        $config['upload_path'] = $upload_path;
        $config['allowed_types'] = '*';
        $config['max_size'] = $this->max_size;
        $config['file_name'] = $new_filename;
        $config['remove_spaces'] = TRUE;
        $config['encrypt_name'] = FALSE;
        $config['overwrite'] = FALSE;
        
        $this->upload->initialize($config);
        
        if ($this->upload->do_upload('document_file')) {
            $upload_data = $this->upload->data();
            $file_path = $this->upload_path . $upload_data['file_name'];
            
            $document_data = array(
                'task_id' => $task_id,
                'uploaded_by' => $uploaded_by,
                'documents' => $file_path,
                'note' => $note,
                'created_at' => date('Y-m-d H:i:s')
            );
            
            if ($this->db->insert($table, $document_data)) {
                $result['success'] = true;
                $result['data'] = array(
                    'id' => $this->db->insert_id(),
                    'file_name' => $file['name'],
                    'file_path' => $file_path,
                    'file_size' => $upload_data['file_size'],
                    'file_type' => $upload_data['file_type']
                );
            } else {
                $result['error'] = 'Failed to save document to database.';
            }
        } else {
            $result['error'] = strip_tags($this->upload->display_errors('', ''));
        }
        
        return $result;
    }
    
    /**
     * Get documents for a task
     */
    public function get_task_documents($task_id, $table = 'task_documents') {
        $query = $this->db
            ->select($table . '.*, staff.name, staff.surname, staff.image')
            ->join('staff', 'staff.id = ' . $table . '.uploaded_by', 'left')
            ->where($table . '.task_id', $task_id)
            ->order_by($table . '.created_at', 'DESC')
            ->get($table);
        
        return ($query) ? $query->result_array() : array();
    }
    
    /**
     * Get a single document by ID
     */
    public function get_document($doc_id, $table = 'task_documents') {
        $query = $this->db
            ->select($table . '.*, staff.name, staff.surname')
            ->join('staff', 'staff.id = ' . $table . '.uploaded_by', 'left')
            ->where($table . '.id', $doc_id)
            ->get($table);
        
        return ($query) ? $query->row_array() : array();
    }
    
    /**
     * Delete a document
     */
    public function delete_document($doc_id, $table = 'task_documents') {
        $doc = $this->get_document($doc_id, $table);
        if (empty($doc)) {
            return false;
        }
        
        $file_path = FCPATH . $doc['documents'];
        if (file_exists($file_path)) {
            unlink($file_path);
        }
        
        $this->db->where('id', $doc_id)->delete($table);
        return $this->db->affected_rows() > 0;
    }
    
    /**
     * Delete all documents for a task
     */
    public function delete_task_documents($task_id, $table = 'task_documents') {
        $documents = $this->get_task_documents($task_id, $table);
        $deleted_count = 0;
        
        foreach ($documents as $doc) {
            $file_path = FCPATH . $doc['documents'];
            if (file_exists($file_path)) {
                unlink($file_path);
            }
            $deleted_count++;
        }
        
        $this->db->where('task_id', $task_id)->delete($table);
        return $deleted_count;
    }
    
    /**
     * Count documents for a task
     */
    public function count_task_documents($task_id, $table = 'task_documents') {
        return $this->db
            ->where('task_id', $task_id)
            ->count_all_results($table);
    }
    
    /**
     * Get document file info
     */
    public function get_file_info($file_path) {
        $full_path = FCPATH . $file_path;
        if (!file_exists($full_path)) {
            return array('exists' => false);
        }
        
        $file_info = pathinfo($full_path);
        $file_size = filesize($full_path);
        $file_type = mime_content_type($full_path);
        
        return array(
            'exists' => true,
            'name' => $file_info['basename'],
            'extension' => $file_info['extension'] ?? '',
            'size' => $file_size,
            'size_formatted' => $this->format_file_size($file_size),
            'type' => $file_type,
            'path' => $file_path,
            'full_path' => $full_path
        );
    }
    
    /**
     * Generate unique filename
     */
    private function generate_filename($task_id, $extension) {
        $timestamp = time();
        $random = rand(1000, 9999);
        $date = date('Y_m_d');
        return 'task_' . $task_id . '_' . $date . '_' . $timestamp . '_' . $random . '.' . $extension;
    }
    
    /**
     * Format file size
     */
    private function format_file_size($bytes) {
        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2) . ' GB';
        } elseif ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        } else {
            return $bytes . ' B';
        }
    }
    
    /**
     * Get upload error message
     */
    private function get_upload_error_message($error_code) {
        switch ($error_code) {
            case UPLOAD_ERR_INI_SIZE:
                return 'The uploaded file exceeds the upload_max_filesize directive in php.ini.';
            case UPLOAD_ERR_FORM_SIZE:
                return 'The uploaded file exceeds the MAX_FILE_SIZE directive that was specified in the HTML form.';
            case UPLOAD_ERR_PARTIAL:
                return 'The uploaded file was only partially uploaded.';
            case UPLOAD_ERR_NO_FILE:
                return 'No file was uploaded.';
            case UPLOAD_ERR_NO_TMP_DIR:
                return 'Missing a temporary folder.';
            case UPLOAD_ERR_CANT_WRITE:
                return 'Failed to write file to disk.';
            case UPLOAD_ERR_EXTENSION:
                return 'A PHP extension stopped the file upload.';
            default:
                return 'Unknown upload error.';
        }
    }
}