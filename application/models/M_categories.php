<?php

class M_categories extends CI_Model
{
    public function all()
    {
        $data = $this->db->get('categories')->result_array();
        return (count((array) $data) > 0) ? $data : false;
    }

    public function top2()
    {
        $data = $this->db->order_by('id', 'DESC')
            ->limit(2)
            ->get('categories')
            ->result_array();

        return (count((array) $data) > 0) ? $data : false;
    }

    public function top3()
    {
        $data = $this->db->order_by('id', 'DESC')
            ->limit(3, 2)
            ->get('categories')
            ->result_array();

        return (count((array) $data) > 0) ? $data : false;
    }



    public function total()
    {
        $data = $this->db->get('categories')->result_array();
        $total = count($data);
        return $total;
    }

    public function insert($data)
    {
        return ($this->db->insert('categories', $data)) ? true : false;
    }

    public function update($data, $id)
    {
        $this->db->where('id', $id);
        $update = $this->db->update('categories', $data);
        return ($update) ? true : false;
    }

    public function delete($id)
    {
        return ($this->db->where('id', $id)->delete('categories')) ? true : false;
    }

    public function getOne($id)
    {
        $this->db->where('id', $id);
        $data = $this->db->get('categories')->row();
        return (count((array) $data) > 0) ? $data : false;
    }
}
