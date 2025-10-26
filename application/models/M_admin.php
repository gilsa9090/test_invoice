<?php

class M_admin extends CI_Model
{
    public function all()
    {
        $data = $this->db->get('admin')->result_array();
        return (count((array) $data) > 0) ? $data : false;
    }

    public function insert()
    {
        $data = [
            'nama' => $this->input->post('nama'),
            'email' => $this->input->post('email'),
            'password' => password_hash($this->input->post('password'), PASSWORD_BCRYPT),
            'phone' => $this->input->post('phone'),
            'images' => 'default.jpg',
            'level' => 100,
        ];

        $this->db->insert('admin', $data);
    }

    public function update($id, $data)
    {
        $this->db->where('id', $id);
        $update = $this->db->update('admin', $data);
        return ($update) ? true : false;
    }

    public function delete($id)
    {
        return ($this->db->where('id', $id)->delete('admin')) ? true : false;
    }

    public function getOne($id)
    {
        $this->db->where('id', $id);
        $data = $this->db->get('admin')->row();
        return (count((array) $data) > 0) ? $data : false;
    }
}
