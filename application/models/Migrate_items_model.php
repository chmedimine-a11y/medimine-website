<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migrate_items_model extends CI_Model
{
    public function get_charges($search = '', $copied_filter = '')
    {
        $this->db->select("
            c.id,
            c.charge_category_id,
            c.name,
            (SELECT COUNT(*) FROM pathology p WHERE p.charge_id = c.id) AS copied
        ");
        $this->db->from('charges c');

        if (!empty($search)) {
            $this->db->like('c.name', $search);
        }

        if ($copied_filter === '1') { // Only copied
            $this->db->having('copied >', 0);
        } elseif ($copied_filter === '0') { // Only not copied
            $this->db->having('copied', 0);
        }

        $this->db->order_by('c.id', 'DESC');
        return $this->db->get()->result_array();
    }

    public function copy_single($charge_id)
    {
        $charge = $this->db
            ->select('id,name')
            ->from('charges')
            ->where('id', $charge_id)
            ->get()
            ->row_array();

        if (!$charge) {
            return false;
        }

        $data = array(
            'test_name' => $charge['name'],
            'charge_id' => $charge['id'],
            'created_at'=> date('Y-m-d H:i:s')
        );

        $this->db->insert('pathology', $data);
        return true;
    }
}
