<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Link extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('link_model');
        $this->load->library('rbac');
    }
    
    public function index() {
        if (!$this->rbac->hasPrivilege('manage_links', 'can_view')) {
            access_denied();
        }
        
        $data['links'] = $this->link_model->get_all_active_links();
        $this->load->view('layout/header');
        $this->load->view('admin/link/index', $data);
        $this->load->view('layout/footer');
    }
    
    public function create() {
        if (!$this->rbac->hasPrivilege('manage_links', 'can_add')) {
            access_denied();
        }
        
        if ($this->input->post()) {
            $data = array(
                'title' => $this->input->post('title'),
                'slug' => $this->input->post('slug'),
                'link' => $this->input->post('link'),
                'icon' => $this->input->post('icon'),
                'is_active' => $this->input->post('is_active') ? 1 : 0
            );
            
            $this->db->insert('link', $data);
            $link_id = $this->db->insert_id();
            
            // Add permissions for roles
            $roles = $this->input->post('roles');
            if (!empty($roles)) {
                foreach ($roles as $role_id) {
                    $permission_data = array(
                        'link_id' => $link_id,
                        'role_id' => $role_id
                    );
                    $this->db->insert('link_permission', $permission_data);
                }
            }
            
            redirect('admin/link');
        }
        
        $data['roles'] = $this->db->get('roles')->result();
        $this->load->view('layout/header');
        $this->load->view('admin/link/create', $data);
        $this->load->view('layout/footer');
    }
    
    public function edit($id) {
        if (!$this->rbac->hasPrivilege('manage_links', 'can_edit')) {
            access_denied();
        }
        
        if ($this->input->post()) {
            $data = array(
                'title' => $this->input->post('title'),
                'slug' => $this->input->post('slug'),
                'link' => $this->input->post('link'),
                'icon' => $this->input->post('icon'),
                'is_active' => $this->input->post('is_active') ? 1 : 0
            );
            
            $this->db->where('id', $id);
            $this->db->update('link', $data);
            
            // Update permissions
            $this->db->where('link_id', $id);
            $this->db->delete('link_permission');
            
            $roles = $this->input->post('roles');
            if (!empty($roles)) {
                foreach ($roles as $role_id) {
                    $permission_data = array(
                        'link_id' => $id,
                        'role_id' => $role_id
                    );
                    $this->db->insert('link_permission', $permission_data);
                }
            }
            
            redirect('admin/link');
        }
        
        $data['link'] = $this->db->get_where('link', array('id' => $id))->row();
        $data['permissions'] = $this->db->get_where('link_permission', array('link_id' => $id))->result();
        $data['roles'] = $this->db->get('roles')->result();
        
        $this->load->view('layout/header');
        $this->load->view('admin/link/edit', $data);
        $this->load->view('layout/footer');
    }
}
?>