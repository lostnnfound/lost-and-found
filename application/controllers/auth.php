<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Auth extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Auth_model');
        $this->load->library(['form_validation', 'session']);
        $this->load->helper(['url', 'form']);
    }

    public function index()
    {
      
        $this->load->view('auth/login');
    }

    public function login()
    {
        $this->form_validation->set_rules('username', 'Username', 'required|trim');
        $this->form_validation->set_rules('password', 'Password', 'required|trim');

        if ($this->form_validation->run() === FALSE) {
            $this->load->view('auth/login');
        } else {
            $username = $this->input->post('username');
            $password = $this->input->post('password');

            $user = $this->Auth_model->get_user($username);

            if ($user && password_verify($password, $user->password)) {
              
                $this->session->set_userdata([
                    'user_id'  => $user->id,
                    'username' => $user->username,
                    'role'     => $user->role,
                    'logged_in'=> TRUE
                ]);

               
                if ($user->role === 'admin') {
                    redirect('admin');
                } else {
                    redirect('dashboard');
                }
            } else {
             
                $this->session->set_flashdata('errmsg', 'Invalid username or password');
                redirect('auth');
            }
        }
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect('auth');
    }
}
