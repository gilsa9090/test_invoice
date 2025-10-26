<?php
class M_invoice extends CI_Model
{

    public function all()
    {
        return $this->db->order_by('created_at', 'DESC')
            ->get('invoice')
            ->result_array();
    }

    public function insert($data)
    {
        $this->db->insert('invoice', $data);
        return $this->db->insert_id();
    }

    public function count_all()
    {
        return $this->db->count_all('invoice');
    }

    public function get_one($id)
    {
        return $this->db->where('id', $id)->get('invoice')->row_array();
    }
}
