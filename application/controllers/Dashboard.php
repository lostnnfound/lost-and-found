<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

      
        $this->load->model('Grant_access_model', 'grant_access_model');
        $this->load->library('session');
        $this->load->helper('url');

       
        if (!$this->session->userdata('user_id')) {
            redirect('auth/login');
        }
    }

    public function index()
    {
       
        $data['lost_count'] = $this->grant_access_model->count_by_status('lost');
        $data['found_count'] = $this->grant_access_model->count_by_status('found');
        $data['claimed_count'] = $this->grant_access_model->count_by_status('claimed');
        $data['recent_reports'] = $this->grant_access_model->get_recent_reports(5);

        
        $this->load->view('dashboard/index', $data);
    }
}
