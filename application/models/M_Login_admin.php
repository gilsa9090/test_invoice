<?php
defined('BASEPATH') or exit('No direct script access allowed');
class M_Login_admin extends CI_Model
{
    public function validasi_adm($email, $password)
    {
        $data        = $this->db->get_where('admin', array('email like binary' => $email))->result();

        if (count($data) === 1) {
            if (password_verify($password, $data[0]->password)) {
                return $dt         =    array(
                    'is_logged_in' =>    true,
                    'id'     =>    $data[0]->id,
                    'email'        =>    $email,
                    'nama'   =>    $data[0]->nama,
                    'password'     =>    $password,
                    'bio'          =>    $data[0]->bio,
                    'alamat'          =>    $data[0]->alamat,
                    'images'        =>    $data[0]->images,
                    'level'        =>    $data[0]->level,
                );
            } else {
                return 0;
            }
        }
    }
}
/* End of file M_login.php */
/* Location: ./application/models/M_login.php */