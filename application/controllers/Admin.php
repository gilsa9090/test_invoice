<?php

class Admin extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if ($this->session->userdata('log_in_admin') == null) {
            redirect('login_admin', 'refresh');
        }

        $this->load->library('form_validation');
        $this->nama = $this->session->userdata('log_in_admin')['nama'];
        $this->image = $this->session->userdata('log_in_admin')['images'];
        $this->email = $this->session->userdata('log_in_admin')['email'];
        $this->iduser = $this->session->userdata('log_in_admin')['id'];
        $this->load->library('upload');
        $this->load->model("M_admin");
        $this->load->model('M_categories');
        $this->load->model('M_product');
        $this->load->model('M_banners');
        $this->load->model('M_users');
    }

    public function index()
    {
        $data['email'] = $this->email;
        $data['images'] = $this->image;
        $data['nama'] = $this->nama;
        $data['totalCat'] = $this->M_categories->total();
        $data['totalSv'] = $this->M_product->total();
        $data['totalUsers'] = $this->M_users->total();
        $data['users'] = $this->M_users->all();
        $data['title'] = "Halaman Admin";
        $this->load->view('templates/admin/header', $data);
        $this->load->view('templates/admin/sidebar', $data);
        $this->load->view('templates/admin/navbar', $data);
        $this->load->view('admin/dashboard', $data);
        $this->load->view('templates/admin/footer', $data);
    }

    public function service()
    {
        $data['email'] = $this->email;
        $data['nama'] = $this->nama;
        $data['images'] = $this->image;
        $data['category'] = $this->M_categories->all();
        $data['product'] = $this->M_product->all();
        $data['title'] = "Halaman Service";
        $this->load->view('templates/admin/header', $data);
        $this->load->view('templates/admin/sidebar', $data);
        $this->load->view('templates/admin/navbar', $data);
        $this->load->view('admin/services/services', $data);
        $this->load->view('templates/admin/footer', $data);
    }

    public function banners()
    {
        $data['email'] = $this->email;
        $data['nama'] = $this->nama;
        $data['images'] = $this->image;
        $data['banners'] = $this->M_banners->all();
        $data['title'] = "Halaman Banners";
        $this->load->view('templates/admin/header', $data);
        $this->load->view('templates/admin/sidebar', $data);
        $this->load->view('templates/admin/navbar', $data);
        $this->load->view('admin/banners/banners', $data);
        $this->load->view('templates/admin/footer', $data);
    }

    public function profile()
    {
        $data['email'] = $this->email;
        $data['nama'] = $this->nama;
        $data['images'] = $this->image;
        $profile = $this->M_admin->getOne($this->iduser);
        $data['profile'] = $profile;
        $data['title'] = "Halaman Banners";
        $this->load->view('templates/admin/header', $data);
        $this->load->view('templates/admin/sidebar', $data);
        $this->load->view('templates/admin/navbar', $data);
        $this->load->view('admin/profile/profile', $data);
        $this->load->view('templates/admin/footer', $data);
    }


    public function categories()
    {
        $data['email'] = $this->email;
        $data['nama'] = $this->nama;
        $data['images'] = $this->image;
        $data['category'] = $this->M_categories->all();
        $data['title'] = "Halaman Categories";
        $this->load->view('templates/admin/header', $data);
        $this->load->view('templates/admin/sidebar', $data);
        $this->load->view('templates/admin/navbar', $data);
        $this->load->view('admin/categories/categories', $data);
        $this->load->view('templates/admin/footer', $data);
    }

    public function deleteCategory($id)
    {
        if ($this->M_categories->delete($id)) {
            $this->session->set_flashdata('success', 'Kategori berhasil dihapus!');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus kategori.');
        }

        redirect('admin/categories');
    }

    public function deleteProduct($id)
    {
        if ($this->M_product->delete($id)) {
            $this->session->set_flashdata('success', 'Product berhasil dihapus!');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus product.');
        }

        redirect('admin/service');
    }

    public function deleteBanner($id)
    {
        if ($this->M_banners->delete($id)) {
            $this->session->set_flashdata('success', 'Banner berhasil dihapus!');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus banner.');
        }

        redirect('admin/banners');
    }


    public function insertCategory()
    {
        $data = [
            'category' => $this->input->post('category', true),
            'status' => $this->input->post('status', true)
        ];

        $config['upload_path'] = './assets/upload/categories';
        $config['allowed_types'] = 'gif|jpg|png|jpeg|webp';
        $this->upload->initialize($config);

        if ($this->upload->do_upload('image')) {
            $upload_data = $this->upload->data();
            $data['image'] = $upload_data['file_name'];
        }

        if ($this->M_categories->insert($data)) {
            $this->session->set_flashdata('success', 'Kategori berhasil ditambahkan!');
        } else {
            $this->session->set_flashdata('error', 'Kategori gagal ditambahkan.');
        }

        redirect('admin/categories');
    }

    public function insertBanner()
    {
        $data = [
            'title_banner' => $this->input->post('title', true),
            'description' => $this->input->post('description', true),
        ];

        $config['upload_path'] = './assets/upload/banner';
        $config['allowed_types'] = 'gif|jpg|png|jpeg|webp';
        $this->upload->initialize($config);

        if ($this->upload->do_upload('image')) {
            $upload_data = $this->upload->data();
            $data['image'] = $upload_data['file_name'];
        }

        if ($this->M_banners->insert($data)) {
            $this->session->set_flashdata('success', 'Banner berhasil ditambahkan!');
        } else {
            $this->session->set_flashdata('error', 'Banner gagal ditambahkan.');
        }

        redirect('admin/banners');
    }

    public function insertProduct()
    {
        $data = [
            'name' => $this->input->post('nama', true),
            'category_id' => $this->input->post('category_id', true),
            'price' => $this->input->post('price', true),
            'complete_estimated' => $this->input->post('complete', true),
            'unit' => $this->input->post('unit', true),
            'type' => $this->input->post('type', true),
            'description' => $this->input->post('desc', true),
        ];

        $config['upload_path'] = './assets/upload/product';
        $config['allowed_types'] = 'gif|jpg|png|jpeg|webp';
        $this->upload->initialize($config);

        if ($this->upload->do_upload('image')) {
            $upload_data = $this->upload->data();
            $data['image'] = $upload_data['file_name'];
        }

        if ($this->M_product->insert($data)) {
            $this->session->set_flashdata('success', 'Product berhasil ditambahkan!');
        } else {
            $this->session->set_flashdata('error', 'Product gagal ditambahkan.');
        }

        redirect('admin/service');
    }

    public function updateBanner()
    {
        $id = $this->input->post('id', true);
        $data = [
            'title_banner' => $this->input->post('title', true),
            'description' => $this->input->post('description', true),
        ];

        $img = $this->M_banners->getOne($id);
        $old_image = $img->image;

        if ($_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
            unlink('./assets/upload/banner/' . $old_image);

            $config['upload_path'] = './assets/upload/banner';
            $config['allowed_types'] = 'gif|jpg|png|jpeg|webp';
            $this->upload->initialize($config);

            if ($this->upload->do_upload('image')) {
                $upload_data = $this->upload->data();
                $data['image'] = $upload_data['file_name'];
            } else {
                $this->session->set_flashdata('error', 'Gagal mengunggah gambar.');
                redirect('admin/banners');
                return;
            }
        }

        if ($this->M_banners->update($data, $id)) {
            $this->session->set_flashdata('success', 'Banner berhasil diperbarui!');
            redirect('admin/banners');
        } else {
            $this->session->set_flashdata('error', 'Banner gagal diperbarui.');
            redirect('admin/banners');
        }
    }

    public function updateCategory()
    {
        $id = $this->input->post('id', true);
        $data = [
            'category' => $this->input->post('category', true),
            'status' => $this->input->post('status', true)
        ];

        $img = $this->M_categories->getOne($id);
        $old_image = $img->image;

        if ($_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
            unlink('./assets/upload/categories/' . $old_image);

            $config['upload_path'] = './assets/upload/categories';
            $config['allowed_types'] = 'gif|jpg|png|jpeg|webp';
            $this->upload->initialize($config);

            if ($this->upload->do_upload('image')) {
                $upload_data = $this->upload->data();
                $data['image'] = $upload_data['file_name'];
            } else {
                $this->session->set_flashdata('error', 'Gagal mengunggah gambar.');
                redirect('admin/service');
                return;
            }
        }

        if ($this->M_categories->update($data, $id)) {
            $this->session->set_flashdata('success', 'Kategori berhasil diperbarui!');
            redirect('admin/categories');
        } else {
            $this->session->set_flashdata('error', 'Kategori gagal diperbarui.');
            redirect('admin/service');
        }
    }

    public function updateProduct()
    {
        $id = $this->input->post('id', true);
        $data = [
            'name' => $this->input->post('nama', true),
            'category_id' => $this->input->post('category_id', true),
            'price' => $this->input->post('price', true),
            'complete_estimated' => $this->input->post('complete', true),
            'unit' => $this->input->post('unit', true),
            'type' => $this->input->post('type', true),
            'description' => $this->input->post('desc', true),
        ];

        $img = $this->M_product->getOne($id);
        $old_image = $img->image;

        if ($_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
            unlink('./assets/upload/product/' . $old_image);

            $config['upload_path'] = './assets/upload/product';
            $config['allowed_types'] = 'gif|jpg|png|jpeg|webp';
            $this->upload->initialize($config);

            if ($this->upload->do_upload('image')) {
                $upload_data = $this->upload->data();
                $data['image'] = $upload_data['file_name'];
            } else {
                $this->session->set_flashdata('error', 'Gagal mengunggah gambar.');
                redirect('admin/service');
                return;
            }
        }

        if ($this->M_product->update($data, $id)) {
            $this->session->set_flashdata('success', 'Product berhasil diperbarui!');
            redirect('admin/service');
        } else {
            $this->session->set_flashdata('error', 'Product gagal diperbarui.');
            redirect('admin/service');
        }
    }

    public function updateProfile()
    {
        $id = $this->input->post('id', true);
        $data = [
            'nama' => $this->input->post('title', true),
            'email' => $this->input->post('email', true),
            'alamat' => $this->input->post('alamat', true),
            'bio' => $this->input->post('bio', true),
            'phone' => $this->input->post('phone', true),
            'level' => $this->input->post('level', true),
        ];


        if ($_FILES['images']['error'] !== UPLOAD_ERR_NO_FILE) {
            $config['upload_path'] = './assets/upload/profile';
            $config['allowed_types'] = 'gif|jpg|png|jpeg|webp';
            $this->upload->initialize($config);

            if ($this->upload->do_upload('images')) {
                $upload_data = $this->upload->data();
                $data['images'] = $upload_data['file_name'];
            } else {
                $this->session->set_flashdata('error', 'Gagal mengunggah profile.');
                redirect('admin/profile');
                return;
            }
        }

        if ($this->M_admin->update($id, $data)) {
            $this->session->set_flashdata('success', 'Data berhasil diperbarui!');
            redirect('admin/profile');
        } else {
            $this->session->set_flashdata('error', 'Data gagal diperbarui.');
            redirect('admin/profile');
        }
    }

    public function detailCategory($id)
    {
        $category = $this->M_categories->getOne($id);

        if (!$category) {
            $this->session->set_flashdata('error', 'Kategori tidak ditemukan');
            redirect('admin/categories');
        }

        $data['category'] = $category;
        $data['email'] = $this->email;
        $data['nama'] = $this->nama;
        $data['images'] = $this->image;
        $data['title'] = "Halaman Detail Categories";
        $this->load->view('templates/admin/header', $data);
        $this->load->view('templates/admin/sidebar', $data);
        $this->load->view('templates/admin/navbar', $data);
        $this->load->view('admin/categories/show', $data);
        $this->load->view('templates/admin/footer', $data);
    }

    public function detailBanner($id)
    {
        $banner = $this->M_banners->getOne($id);

        if (!$banner) {
            $this->session->set_flashdata('error', 'banner tidak ditemukan');
            redirect('admin/banners');
        }

        $data['banners'] = $banner;
        $data['email'] = $this->email;
        $data['nama'] = $this->nama;
        $data['images'] = $this->image;
        $data['title'] = "Halaman Detail Banners";
        $this->load->view('templates/admin/header', $data);
        $this->load->view('templates/admin/sidebar', $data);
        $this->load->view('templates/admin/navbar', $data);
        $this->load->view('admin/banners/show', $data);
        $this->load->view('templates/admin/footer', $data);
    }

    public function detailProduct($id)
    {
        $product = $this->M_product->getOne($id);

        if (!$product) {
            $this->session->set_flashdata('error', 'Product tidak ditemukan');
            redirect('admin/service');
        }

        $namaKategori = $this->M_categories->getOne($product->category_id)->category;

        $data['product'] = $product;
        $data['email'] = $this->email;
        $data['nama'] = $this->nama;
        $data['images'] = $this->image;
        $data['category'] = $namaKategori;
        $data['title'] = "Halaman Detail Product";
        $this->load->view('templates/admin/header', $data);
        $this->load->view('templates/admin/sidebar', $data);
        $this->load->view('templates/admin/navbar', $data);
        $this->load->view('admin/services/show', $data);
        $this->load->view('templates/admin/footer', $data);
    }
}
