<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migrate_items extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Migrate_items_model');
    }

    public function index()
    {
        $search = $this->input->get('search');
        $copied_filter = $this->input->get('copied_filter'); // Get filter from dropdown

        // Copy single
        if ($this->input->get('copy_id')) {
            $this->Migrate_items_model->copy_single(
                (int)$this->input->get('copy_id')
            );
            redirect('admin/migrate_items');
        }

        $data['search'] = $search;
        $data['copied_filter'] = $copied_filter;
        $data['charges'] = $this->Migrate_items_model->get_charges($search, $copied_filter);

        $this->load->view('layout/header');
        $this->load->view('admin/migrate_items', $data);
        $this->load->view('layout/footer');
    }
}
