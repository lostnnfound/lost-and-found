<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Grant_access extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library(['form_validation', 'session', 'upload']);
        $this->load->helper(['url', 'form']);
        $this->load->model('Grant_access_model', 'grant_access_model');

        if (!$this->session->userdata('user_id')) {
            redirect('auth/login');
        }
    }

    public function index()
    {
        $category = $this->input->get('category');
        $search   = $this->input->get('search');

        if (!empty($search) && !empty($category)) {
            $data['reports'] = $this->grant_access_model->get_reports_by_category_and_search($category, $search);
        } elseif (!empty($search)) {
            $data['reports'] = $this->grant_access_model->search_reports($search);
        } elseif (!empty($category)) {
            $data['reports'] = $this->grant_access_model->get_reports_by_category($category);
        } else {
            $data['reports'] = $this->grant_access_model->rows();
        }

        $data['selected_category'] = $category ?? '';
        $this->load->view('grant_access/index', $data);
    }

    public function add()
    {
        $this->form_validation->set_rules('item_name', 'Item Name', 'trim|required');
        $this->form_validation->set_rules('type', 'Type', 'trim|required');
        $this->form_validation->set_rules('date', 'Date', 'trim|required');
        $this->form_validation->set_rules('description', 'Description', 'trim|required');
        $this->form_validation->set_rules('location', 'Location', 'trim|required');

        if ($this->form_validation->run()) {
            $image_name = null;

            if (!empty($_FILES['image']['name'])) {
                $config['upload_path']   = './uploads/';
                $config['allowed_types'] = 'jpg|jpeg|png|gif';
                $config['max_size']      = 2048;
                $config['encrypt_name']  = TRUE;

                $this->upload->initialize($config);

                if ($this->upload->do_upload('image')) {
                    $uploadData = $this->upload->data();
                    $image_name = $uploadData['file_name'];
                } else {
                    $this->session->set_flashdata('errmsg', $this->upload->display_errors());
                    redirect('grant_access/add');
                }
            }

            $data = [
                'user_id'      => $this->session->userdata('user_id'),
                'title'        => $this->input->post('item_name'),
                'description'  => $this->input->post('description'),
                'location'     => $this->input->post('location'),
                'date_happened' => $this->input->post('date'),
                'status'       => strtolower($this->input->post('type')),
                'image'        => $image_name ?? null,
                'is_deleted'   => 0,
                'created_at'   => date('Y-m-d H:i:s'),
            ];

            if ($this->grant_access_model->add($data)) {
                $this->session->set_flashdata('msg', 'Report added successfully.');
                redirect('grant_access');
            } else {
                $this->session->set_flashdata('errmsg', 'Failed to add report.');
            }
        }

        $this->load->view('grant_access/add');
    }

    public function update($id)
    {
        $data['report'] = $this->grant_access_model->row($id);

        if (empty($data['report'])) {
            show_404();
        }

        $this->form_validation->set_rules('item_name', 'Item Name', 'trim|required');
        $this->form_validation->set_rules('type', 'Type', 'trim|required');
        $this->form_validation->set_rules('date', 'Date', 'trim|required');
        $this->form_validation->set_rules('description', 'Description', 'trim|required');
        $this->form_validation->set_rules('location', 'Location', 'trim|required');

        if ($this->form_validation->run()) {
            $image_name = $data['report']->image;

            if (!empty($_FILES['image']['name'])) {
                $config['upload_path']   = './uploads/';
                $config['allowed_types'] = 'jpg|jpeg|png|gif';
                $config['max_size']      = 2048;
                $config['encrypt_name']  = TRUE;

                $this->upload->initialize($config);

                if ($this->upload->do_upload('image')) {
                    $uploadData = $this->upload->data();
                    $image_name = $uploadData['file_name'];
                } else {
                    $this->session->set_flashdata('errmsg', $this->upload->display_errors());
                    redirect('grant_access/update/' . $id);
                }
            }

            $updateData = [
                'title'         => $this->input->post('item_name'),
                'description'   => $this->input->post('description'),
                'location'      => $this->input->post('location'),
                'date_happened' => $this->input->post('date'),
                'status'        => strtolower($this->input->post('type')),
                'image'         => $image_name,
                'created_at'    => date('Y-m-d H:i:s'),
            ];

            if ($this->grant_access_model->update($id, $updateData)) {
                $this->session->set_flashdata('msg', 'Report updated successfully.');
                redirect('grant_access');
            } else {
                $this->session->set_flashdata('errmsg', 'Failed to update report.');
            }
        }

        $this->load->view('grant_access/edit', $data);
    }

    public function delete($id)
    {
        if ($this->grant_access_model->delete($id)) {
            $this->session->set_flashdata('msg', 'Report deleted successfully.');
        } else {
            $this->session->set_flashdata('errmsg', 'Failed to delete report.');
        }
        redirect('grant_access');
    }
}
