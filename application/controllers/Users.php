<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Users extends CI_Controller {

    public function index() {
        $this->load->view('user_form');
    }

    public function insert() {

        $data = array(
            'name'   => $this->input->post('name'),
            'email'  => $this->input->post('email'),
            'phone'  => $this->input->post('phone'),
            'status' => $this->input->post('status')
        );

        $this->load->model('User_model');

        if ($this->User_model->insert_user($data)) {
            $this->session->set_flashdata('success', 'User inserted successfully');
        } else {
            $this->session->set_flashdata('error', 'Insert failed');
        }

        redirect('users');
    }
}