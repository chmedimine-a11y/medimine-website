<?php
if (!function_exists('has_allowed_role')) {
    function has_allowed_role($ci, $allowed_roles = []) {
        if (empty($allowed_roles)) {
            $allowed_roles = ['Super Admin', 'Authority', 'Medical Executive', 'Ship Manager'];
        }
        
        $current_user_id = $ci->session->userdata('admin')['id'];
        
        $ci->db->select('roles.name as role_name');
        $ci->db->from('staff');
        $ci->db->join('staff_roles', 'staff.id = staff_roles.staff_id', 'left');
        $ci->db->join('roles', 'staff_roles.role_id = roles.id', 'left');
        $ci->db->where('staff.id', $current_user_id);
        $ci->db->where_in('roles.name', $allowed_roles);
        $ci->db->where('staff_roles.is_active', 1);
        $ci->db->where('roles.is_active', 1);
        
        $query = $ci->db->get();
        return $query->num_rows() > 0;
    }
}