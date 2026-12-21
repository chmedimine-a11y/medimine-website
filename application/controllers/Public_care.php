<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Public_care extends Front_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library('captchalib');
        $this->config->load('medimine_care', true);
    }
    public function emergency() { $this->render('emergency','Emergency information','Contact Medimine in Arshinagar for emergency service information. Service hours are 7:00 AM–11:00 PM.'); }
    public function services() { $this->render('services','Services & tests','Find Medimine doctor consultations, health packages, online reports and patient support in Arshinagar.'); }
    public function locations() { $this->render('locations','Visit Medimine in Arshinagar','Contact Medimine in Arshinagar for directions, appointments and service availability. Hours: 7:00 AM–11:00 PM.'); }
    public function packages() { $this->render('packages','Health packages','Explore Medimine health packages, published inclusions and prices, and request a consultation.'); }
    private function render($kind,$title,$description)
    {
        $this->data['care_kind']=$kind;
        $this->data['care_packages']=$this->config->item('packages','medimine_care');
        $this->data['pageTitle']=$title;
        $this->data['partnershipPage']=true;
        $this->data['page']=array('title'=>$title.' | Medimine Healthcare Ltd','meta_title'=>$title.' | Medimine Healthcare Ltd','meta_keyword'=>'Medimine, Arshinagar, healthcare','meta_description'=>$description);
        $this->load_theme('@themes/medimine_care/service');
    }
}
