<?php

class M_pranota extends CI_Model
{

    public function get_ready_for_invoice()
    {
        return $this->db->where('invoice_id IS NULL', null, false)
            ->where('status', 5)
            ->get('pranota')
            ->result_array();
    }

    public function get_by_ids($ids)
    {
        return $this->db->where_in('id', $ids)
            ->get('pranota')
            ->result_array();
    }

    public function mark_as_invoiced($ids, $invoice_id)
    {
        $this->db->where_in('id', $ids)
            ->update('pranota', ['invoice_id' => $invoice_id]);
    }

    public function get_by_pranota_numbers($numbers)
    {
        return $this->db->where_in('pranota_number', $numbers)
            ->get('pranota')
            ->result_array();
    }
}
