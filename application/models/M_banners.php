<?php

class M_banners extends CI_Model
{
    public function all()
    {
        $data = $this->db->get('banners')->result_array();
        return (count((array) $data) > 0) ? $data : false;
    }

    public function top3()
    {
        $data = $this->db->order_by('id', 'DESC')
            ->limit(3)
            ->get('banners')
            ->result_array();

        return (count($data) > 0) ? $data : false;
    }

    public function total()
    {
        $data = $this->db->get('banners')->result_array();
        $total = count($data);
        return $total;
    }

    public function insert($data)
    {
        return ($this->db->insert('banners', $data)) ? true : false;
    }

    public function update($data, $id)
    {
        $this->db->where('id', $id);
        $update = $this->db->update('banners', $data);
        return ($update) ? true : false;
    }

    public function delete($id)
    {
        return ($this->db->where('id', $id)->delete('banners')) ? true : false;
    }

    public function getOne($id)
    {
        $this->db->where('id', $id);
        $data = $this->db->get('banners')->row();
        return (count((array) $data) > 0) ? $data : false;
    }
}
