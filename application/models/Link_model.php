<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Link_model extends CI_Model {
    
    public function __construct() {
        parent::__construct();
    }
    
    /**
     * Get all active links with role permissions
     */
    public function get_links_by_role($role_id) {
        $this->db->select('l.*');
        $this->db->from('link l');
        $this->db->join('link_permission lp', 'l.id = lp.link_id', 'left');
        $this->db->where('l.is_active', 1);
        $this->db->where('(lp.role_id = ' . $role_id . ' OR l.id IS NULL)');
        $this->db->group_by('l.id');
        $this->db->order_by('l.id', 'asc');
        
        $query = $this->db->get();
        return $query->result();
    }
    
    /**
     * Get all active links
     */
    public function get_all_active_links() {
        $this->db->where('is_active', 1);
        $this->db->order_by('id', 'asc');
        $query = $this->db->get('link');
        return $query->result();
    }
    
    /**
     * Check if a link is accessible by a role
     */
    public function has_link_access($link_id, $role_id) {
        $this->db->where('link_id', $link_id);
        $this->db->where('role_id', $role_id);
        $query = $this->db->get('link_permission');
        return $query->num_rows() > 0;
    }
}
?>