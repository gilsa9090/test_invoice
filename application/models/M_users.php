<?php

class M_users extends CI_Model
{
    public function all()
    {
        $data = $this->db->get('users')->result_array();
        return (count((array) $data) > 0) ? $data : false;
    }

    public function total()
    {
        $data = $this->db->get('users')->result_array();
        $total = count($data);
        return $total;
    }

    public function getOne($id)
    {
        $this->db->where('id', $id);
        $data = $this->db->get('users')->row();
        return (count((array) $data) > 0) ? $data : false;
    }

    public function insert($imageName)
    {
        $data = [
            'nama' => $this->input->post('nama'),
            'email' => $this->input->post('email'),
            'password' => password_hash($this->input->post('password'), PASSWORD_BCRYPT),
            'phone' => $this->input->post('phone'),
            'images' => $imageName,
            'level' => 1
        ];

        $this->db->insert('users', $data);
    }


    public function update($data, $id)
    {
        $this->db->where('id', $id);
        $update = $this->db->update('users', $data);
        return ($update) ? true : false;
    }

    public function delete($id)
    {
        return ($this->db->where('id', $id)->delete('users')) ? true : false;
    }
}
