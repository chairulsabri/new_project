<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller
{

    public function login()
    {
        if ($this->session->userdata('logged_in')) {
            redirect('dashboard');
        }
        $this->load->view('auth/login');
    }

    public function process_login()
    {
        $username = $this->input->post('username');
        $password = $this->input->post('password');

        $this->form_validation->set_rules('username', 'Username', 'required');
        $this->form_validation->set_rules('password', 'Password', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', 'Username dan Password wajib diisi.');
            redirect('auth/login');
        } else {
            $user = $this->db->get_where('users', ['username' => $username])->row();

            if ($user && password_verify($password, $user->password)) {
                $sess_data = [
                    'user_id' => $user->id,
                    'username' => $user->username,
                    'logged_in' => TRUE
                ];
                $this->session->set_userdata($sess_data);
                redirect('dashboard');
            } else {
                $this->session->set_flashdata('error', 'Username atau Password salah.');
                redirect('auth/login');
            }
        }
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect('auth/login');
    }
}
