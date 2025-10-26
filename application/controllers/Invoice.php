<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Invoice extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_invoice');
        $this->load->model('M_pranota');
        $this->load->library('session');
    }

    // ==============================
    // 1. Halaman utama
    // ==============================
    public function index()
    {
        $data['list_invoice'] = $this->M_invoice->all();
        $data['list_pranota'] = $this->M_pranota->get_ready_for_invoice();

        $this->load->view('invoice/index', $data);
    }

    // ==============================
    // 2. Buat invoice dari 10 pranota
    // ==============================
    public function create_invoice()
    {
        $selected = $this->input->post('selected_pranota'); // array of ID pranota

        if (!$selected || count($selected) != 10) {
            $this->session->set_flashdata('error', 'Silakan pilih tepat 10 pranota untuk membuat 1 invoice.');
            redirect('invoice');
            return;
        }

        // Ambil data pranota
        $pranota_list = $this->M_pranota->get_by_ids($selected);
        if (empty($pranota_list)) {
            $this->session->set_flashdata('error', 'Data pranota tidak ditemukan.');
            redirect('invoice');
            return;
        }

        // Hitung total invoice
        $total_invoice = 0;
        $pranota_numbers = [];
        $debitur = '';
        $company = '';

        foreach ($pranota_list as $p) {
            $total_invoice += $p['grand_total'];
            $pranota_numbers[] = $p['pranota_number'];

            // Gunakan data debitur & company dari pranota pertama
            if ($debitur == '') {
                $debitur = $p['agent_name'];
            }
        }

        // Buat nomor invoice otomatis
        $next_number = $this->M_invoice->count_all() + 1;
        $no_invoice = str_pad($next_number, 4, '0', STR_PAD_LEFT) . '/LLL-WEDA/INV/' . date('m') . '/' . date('Y');

        // Simpan data invoice
        $invoice_data = [
            'invoice_number' => $no_invoice,
            'pranota_number' => implode(', ', $pranota_numbers),
            'debitur' => $debitur,
            'billing_date' => date('Y-m-d'),
            'grand_total' => $total_invoice,
            'status' => 1,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        $invoice_id = $this->M_invoice->insert($invoice_data);

        // Update pranota (set invoice_id)
        $this->M_pranota->mark_as_invoiced($selected, $invoice_id);

        $this->session->set_flashdata('success', 'Invoice berhasil dibuat: ' . $no_invoice);
        redirect('invoice');
    }

    // ==============================
    // 3️⃣ Preview Invoice Detail
    // ==============================
    public function preview($id)
    {
        $invoice = $this->M_invoice->get_one($id);
        if (!$invoice) {
            show_404();
            return;
        }

        // Ambil nomor-nomor pranota yang terkait (dari field pranota_number)
        $pranota_numbers = explode(', ', $invoice['pranota_number']);

        // Ambil data pranota sesuai nomor-nya
        $pranota_list = $this->M_pranota->get_by_pranota_numbers($pranota_numbers);

        $data = [
            'invoice' => $invoice,
            'pranota_list' => $pranota_list
        ];

        $this->load->view('invoice/preview', $data);
    }
}
