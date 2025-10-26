<?php

class User extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if ($this->session->userdata('log_in') == null) {
            redirect('login', 'refresh');
        }

        $this->load->library('form_validation');
        $this->nama = $this->session->userdata('log_in')['nama'];
        $this->image = $this->session->userdata('log_in')['images'];
        $this->email = $this->session->userdata('log_in')['email'];
        $this->load->model("M_users");
        $this->load->model("M_banners");
        $this->load->model("M_categories");
        $this->load->model("M_product");
    }


    public function index()
    {
        $data['title'] = "Operasi Semut";
        $data['nama'] = $this->nama;
        $data['image'] = $this->image;
        $data['email'] = $this->email;
        $data['banner'] = $this->M_banners->all();
        $data['cat1'] = $this->M_categories->top2();
        $data['cat2'] = $this->M_categories->top3();
        $data['cat'] = $this->M_categories->all();
        $data['service'] = $this->M_product->all();
        $this->load->view('templates/user/header', $data);
        $this->load->view('templates/user/homepagenav/navbar');
        $this->load->view('templates/user/sidebar');
        $this->load->view('user/main', $data);
        $this->load->view('templates/user/footer');
    }


    public function about()
    {
        $data['title'] = "About Page";
        $data['nama'] = $this->nama;
        $data['image'] = $this->image;
        $data['email'] = $this->email;
        $this->load->view('templates/user/header', $data);
        $this->load->view('templates/user/homepagenav/navbar');
        $this->load->view('templates/user/sidebar');
        $this->load->view('user/about', $data);
        $this->load->view('templates/user/footer');
    }


    public function contact()
    {
        $data['title'] = "Contact Page";
        $data['nama'] = $this->nama;
        $data['image'] = $this->image;
        $data['email'] = $this->email;
        $this->load->view('templates/user/header', $data);
        $this->load->view('templates/user/homepagenav/navbar');
        $this->load->view('templates/user/sidebar');
        $this->load->view('user/contact', $data);
        $this->load->view('templates/user/footer');
    }

    public function cart()
    {
        $data['title'] = "Cart Page";
        $data['nama'] = $this->nama;
        $data['image'] = $this->image;
        $data['email'] = $this->email;
        $this->load->view('templates/user/header', $data);
        $this->load->view('templates/user/navbar');
        $this->load->view('user/cart', $data);
        $this->load->view('templates/user/footer');
    }

    public function order()
    {
        $data['title'] = "Orders Page";
        $data['nama'] = $this->nama;
        $data['image'] = $this->image;
        $data['email'] = $this->email;
        $this->load->view('templates/user/header', $data);
        $this->load->view('templates/user/navbar');
        $this->load->view('user/order', $data);
        $this->load->view('templates/user/footer');
    }

    public function detailOrder()
    {
        $data['title'] = "Orders Detail Page";
        $data['nama'] = $this->nama;
        $data['image'] = $this->image;
        $data['email'] = $this->email;
        $this->load->view('templates/user/header', $data);
        $this->load->view('templates/user/navbar');
        $this->load->view('user/order_detail', $data);
        $this->load->view('templates/user/footer');
    }

    public function profile()
    {
        $data['title'] = "Profile Page";
        $data['nama'] = $this->nama;
        $data['image'] = $this->image;
        $data['email'] = $this->email;
        $this->load->view('templates/user/header', $data);
        $this->load->view('templates/user/navbar');
        $this->load->view('user/profile', $data);
        $this->load->view('templates/user/footer');
    }

    public function shop()
    {
        $data['title'] = "Our Catalouges";
        $data['nama'] = $this->nama;
        $data['image'] = $this->image;
        $data['email'] = $this->email;
        $data['cat'] = $this->M_categories->all();
        $data['service'] = $this->M_product->all();
        $this->load->view('templates/user/header', $data);
        $this->load->view('templates/user/navbar');
        $this->load->view('user/shop', $data);
        $this->load->view('templates/user/footer');
    }

    public function detail_testi()
    {
        $data['title'] = "Detail Testi";
        $data['nama'] = $this->nama;
        $data['image'] = $this->image;
        $data['email'] = $this->email;
        $this->load->view('templates/user/header', $data);
        $this->load->view('templates/user/navbar');
        $this->load->view('user/testi_detail', $data);
        $this->load->view('templates/user/footer');
    }
}
