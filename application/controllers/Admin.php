<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Report_model');
        $this->load->model('User_model');
        $this->load->library('session');
        $this->load->helper('url');

        
        if (!$this->session->userdata('role') || $this->session->userdata('role') !== 'admin') {
            redirect('auth/login');
        }
    }

    public function index() {
  
        $data['user_count'] = $this->User_model->count_all_users();
        $data['report_count'] = $this->Report_model->count_all_reports();
        $data['claimed_count'] = $this->Report_model->count_reports_by_status('claimed');
        $data['pending_reports'] = $this->Report_model->get_pending_reports();

        $this->load->view('admin/dashboard', $data);
    }

    public function manage_users() {
        $data['users'] = $this->User_model->get_all_users();
        $this->load->view('admin/manage_users', $data);
    }

    public function manage_reports() {
        $data['reports'] = $this->Report_model->get_all_reports();
        $this->load->view('admin/manage_reports', $data);
    }

    public function update_status($id, $status) {
        if ($this->Report_model->update_status($id, $status)) {
            $this->session->set_flashdata('msg', 'Report status updated to ' . ucfirst($status));
        } else {
            $this->session->set_flashdata('errmsg', 'Failed to update status.');
        }
        redirect('AdminDashboard');
    }
}
