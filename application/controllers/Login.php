<?php

class Login extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->helper(array('string'));
        $this->load->model('M_users');
        $this->load->model('M_Login');
    }

    public function index()
    {
        if ($this->session->userdata('log_in')) {
            redirect('user', 'refresh');
        } else {
            $data = array(
                'email' => set_value('email'),
                'password' => set_value('password')
            );
            $data['title'] = "Login User";
            $this->load->view('auth/user/login', $data);
        }
    }

    public function proses()
    {
        $email     = addslashes(trim($this->input->post('email', true)));
        $password     = addslashes(trim($this->input->post('password', true)));

        $row = $this->M_Login->validasi_adm($email, $password);

        if ($row != null) {
            $this->_daftarkan_session($row);
        } else {
            $this->notifikasi->failLogin();
            redirect('login', 'refresh');
        }
    }


    public function register()
    {
        $this->form_validation->set_rules('nama', 'Nama', 'required');
        $this->form_validation->set_rules('email', 'Email', 'required|trim|is_unique[users.email]');
        $this->form_validation->set_rules('password', 'Password', 'required');
        $this->form_validation->set_rules('phone', 'Phone', 'required');

        // Aturan upload gambar
        $upload_path = './assets/upload/profile/';
        $allowed_types = 'jpg|jpeg|png|gif|webp';
        $max_size = 2048; // 2MB

        if ($this->form_validation->run() == false) {
            $data['title'] = "Register";
            $this->load->view('auth/user/register', $data);
        } else {
            $imageName = 'default.jpg';
            if (isset($_FILES['images']) && $_FILES['images']['error'] == 0) {
                $file_type = pathinfo($_FILES['images']['name'], PATHINFO_EXTENSION);
                if (in_array($file_type, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                    $new_file_name = time() . '.' . $file_type;
                    $target_path = $upload_path . $new_file_name;
                    if (move_uploaded_file($_FILES['images']['tmp_name'], $target_path)) {
                        $imageName = $new_file_name;
                    }
                }
            }

            // Masukkan data ke dalam database
            $this->M_users->insert($imageName);
            redirect('user');
        }
    }




    public function _daftarkan_session($row)
    {
        array_merge($row, array('is_logged_in' => true));
        $this->session->set_userdata('log_in', $row);
        redirect('user',  'refresh');
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect('login');
    }
}
