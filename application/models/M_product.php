<?php

class M_product extends CI_Model
{
    public function all()
    {
        $data = $this->db->get('product')->result_array();
        return (count((array) $data) > 0) ? $data : false;
    }

    public function total()
    {
        $data = $this->db->get('product')->result_array();
        $total = count($data);
        return $total;
    }

    public function insert($data)
    {
        return ($this->db->insert('product', $data)) ? true : false;
    }

    public function update($data, $id)
    {
        $this->db->where('id', $id);
        $update = $this->db->update('product', $data);
        return ($update) ? true : false;
    }

    public function delete($id)
    {
        return ($this->db->where('id', $id)->delete('product')) ? true : false;
    }

    public function getOne($id)
    {
        $this->db->where('id', $id);
        $data = $this->db->get('product')->row();
        return (count((array) $data) > 0) ? $data : false;
    }
}
