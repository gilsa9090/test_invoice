<?php
class Main extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if ($this->session->userdata('log_in') != null) {
            redirect('user', 'refresh');
        } elseif ($this->session->userdata('log_in_admin') != null) {
            redirect('admin', 'refresh');
        }

        $this->load->library('form_validation');
        $this->load->model("M_users");
        $this->load->model("M_banners");
        $this->load->model("M_categories");
        $this->load->model("M_product");
    }

    public function index()
    {
        $data['title'] = "Operasi Semut";
        $data['banner'] = $this->M_banners->all();
        $data['cat1'] = $this->M_categories->top2();
        $data['cat2'] = $this->M_categories->top3();
        $data['cat'] = $this->M_categories->all();
        $data['service'] = $this->M_product->all();
        $this->load->view('templates/guest/header', $data);
        $this->load->view('templates/guest/homepagenav/navbar');
        $this->load->view('templates/guest/sidebar');
        $this->load->view('guest/main', $data);
        $this->load->view('templates/guest/footer');
    }


    public function about()
    {
        $data['title'] = "About Page";
        $this->load->view('templates/guest/header', $data);
        $this->load->view('templates/guest/homepagenav/navbar');
        $this->load->view('templates/guest/sidebar');
        $this->load->view('guest/about', $data);
        $this->load->view('templates/guest/footer');
    }
    public function testi()
    {
        $data['title'] = "Testimonials Page";
        $this->load->view('templates/guest/header', $data);
        $this->load->view('templates/guest/homepagenav/navbar');
        $this->load->view('templates/guest/sidebar');
        $this->load->view('guest/testi', $data);
        $this->load->view('templates/guest/footer');
    }

    public function contact()
    {
        $data['title'] = "Contact Page";
        $this->load->view('templates/guest/header', $data);
        $this->load->view('templates/guest/homepagenav/navbar');
        $this->load->view('templates/guest/sidebar');
        $this->load->view('guest/contact', $data);
        $this->load->view('templates/guest/footer');
    }

    public function cart()
    {
        $data['title'] = "Cart Page";
        $this->load->view('templates/guest/header', $data);
        $this->load->view('templates/guest/navbar');
        $this->load->view('guest/cart', $data);
        $this->load->view('templates/guest/footer');
    }

    public function profile()
    {
        $data['title'] = "Profile Page";
        $this->load->view('templates/guest/header', $data);
        $this->load->view('templates/guest/navbar');
        $this->load->view('guest/profile', $data);
        $this->load->view('templates/guest/footer');
    }

    public function shop()
    {
        $data['title'] = "Our Catalouges";
        $data['cat'] = $this->M_categories->all();
        $data['service'] = $this->M_product->all();
        $this->load->view('templates/guest/header', $data);
        $this->load->view('templates/guest/navbar');
        $this->load->view('guest/shop', $data);
        $this->load->view('templates/guest/footer');
    }

    public function detail_testi()
    {
        $data['title'] = "Detail Testi";
        $this->load->view('templates/guest/header', $data);
        $this->load->view('templates/guest/navbar');
        $this->load->view('guest/testi_detail', $data);
        $this->load->view('templates/guest/footer');
    }
}
