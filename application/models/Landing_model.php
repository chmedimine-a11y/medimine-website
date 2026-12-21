<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Landing_model extends CI_Model
{
    // Add database queries here when landing content becomes dynamic.
    public function get_page($slug)
    {
        $pages = array('index', 'solutions', 'services', 'programs', 'projects', 'workflow', 'research');
        if (!in_array($slug, $pages, true)) {
            return null;
        }
        $this->config->load('landing');
        return array(
            'slug' => $slug,
            'landing_links' => $this->config->item('landing_links'),
        );
    }
}
