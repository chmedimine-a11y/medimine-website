<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Partner_access extends CI_Controller {
 public function index($intent='login') {
  $this->load->helper('url');
  $lang=$this->input->get('lang') === 'bn' ? 'bn' : 'en';
  $target=$intent === 'register' ? 'register' : 'login';
  $category=(string)$this->input->get('category');
  $query='?lang='.$lang;
  if(in_array($category,array('company-advisor','company-shareholder','branch-advisor','branch-shareholder'),true)) $query.='&category='.rawurlencode($category);
  redirect('hao-portal/'.$target.$query, 'location', 303);
 }
}
