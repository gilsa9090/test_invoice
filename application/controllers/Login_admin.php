<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Login_admin extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->helper(array('string'));
        $this->load->model('M_admin');
        $this->load->model('M_Login_admin');
    }

    public function index()
    {
        if ($this->session->userdata('log_in_admin')) {
            redirect('admin', 'refresh');
        } else {
            $data = array(
                'email' => set_value('email'),
                'password' => set_value('password'),
            );
            $data['title'] = "Login Admin";
            $this->load->view('auth/admin/login', $data);
        }
    }

    public function proses()
    {
        $email     = addslashes(trim($this->input->post('email', true)));
        $password     = addslashes(trim($this->input->post('password', true)));

        $row = $this->M_Login_admin->validasi_adm($email, $password);

        if ($row != null) {
            $this->_daftarkan_session($row);
        } else {
            $this->notifikasi->failLogin();
            redirect('login_admin', 'refresh');
        }
    }

    // public function register()
    // {
    //     $this->form_validation->set_rules('nama', 'Nama', 'required');
    //     $this->form_validation->set_rules('email', 'Email', 'required|trim|is_unique[users.email]');
    //     $this->form_validation->set_rules('password', 'Password', 'required');
    //     $this->form_validation->set_rules('phone', 'Phone', 'required');


    //     if ($this->form_validation->run() == false) {
    //         $data['title'] = "Register Admin";
    //         $this->load->view('auth/admin/register', $data);
    //     } else {
    //         $this->M_admin->insert();
    //         redirect('login_admin');
    //     }
    // }


    public function _daftarkan_session($row)
    {
        array_merge($row, array('is_logged_in' => true));
        $this->session->set_userdata('log_in_admin', $row);
        redirect('admin',  'refresh');
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect('login_admin');
    }
}
