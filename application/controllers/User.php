<?php
defined('BASEPATH') or exit('No direct script access allowed');

class User extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->helper('url');

        // ✅ Must be logged in (admin OR user)
        if (!$this->session->userdata('logged_in')) {
            redirect('Auth');
        }
    }

    public function dashboard()
    {
        $this->load->view('user/dashboard');
    }
}
