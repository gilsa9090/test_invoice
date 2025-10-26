<div class="sidebar sidebar-style-2" data-background-color="dark">
    <div class="sidebar-logo">
        <!-- Logo Header -->
        <div class="logo-header" data-background-color="dark">
            <a href="<?= base_url('admin') ?>" class="logo">
                <img
                    src="<?= base_url('assets') ?>/logo/operasisemut2.png"
                    alt="navbar brand"
                    class="navbar-brand"
                    height="120"
                    width="180" />
            </a>
            <div class="nav-toggle">
                <button class="btn btn-toggle toggle-sidebar">
                    <i class="gg-menu-right"></i>
                </button>
                <button class="btn btn-toggle sidenav-toggler">
                    <i class="gg-menu-left"></i>
                </button>
            </div>
            <button class="topbar-toggler more">
                <i class="gg-more-vertical-alt"></i>
            </button>
        </div>
        <!-- End Logo Header -->
    </div>

    <div class="sidebar-wrapper scrollbar scrollbar-inner">
        <div class="sidebar-content">
            <ul class="nav nav-secondary">
                <li class="nav-item active">
                    <a
                        href="<?php echo base_url('admin') ?>"
                        class="collapsed"
                        <i class="fas fa-home"></i>
                        <p>Dashboard</p>
                    </a>
                </li>
                <li class="nav-section">
                    <span class="sidebar-mini-icon">
                        <i class="fa fa-ellipsis-h"></i>
                    </span>
                    <h4 class="text-section">Components</h4>
                </li>
                <li class="nav-item submenu">
                    <a data-bs-toggle="collapse" href="<?php echo base_url('admin/service') ?>">
                        <i class="fas fa-layer-group"></i>
                        <p>Services</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse show" id="base">
                        <ul class="nav nav-collapse">
                            <li>
                                <a href="<?= base_url('admin/service') ?>">
                                    <span class="sub-item">List Of Services</span>
                                </a>
                            </li>

                        </ul>
                    </div>
                </li>
                <li class="nav-item">
                    <a data-bs-toggle="collapse" href="#sidebarLayouts">
                        <i class="fas fa-th-list"></i>
                        <p>Categories</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse" id="sidebarLayouts">
                        <ul class="nav nav-collapse">
                            <li>
                                <a href="<?= base_url('admin/categories') ?>">
                                    <span class="sub-item">List of Categories</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item">
                    <a data-bs-toggle="collapse" href="#forms">
                        <i class="fas fa-pen-square"></i>
                        <p>Banners</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse" id="forms">
                        <ul class="nav nav-collapse">
                            <li>
                                <a href="<?= base_url('admin/banners') ?>">
                                    <span class="sub-item">List of Banners</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</div>
<div class="main-panel">
    <div class="main-header">
        <div class="main-header-logo">
            <!-- Logo Header -->
            <div class="logo-header" data-background-color="dark">
                <a href="index.html" class="logo">
                    <img
                        src="assets/img/kaiadmin/logo_light.svg"
                        alt="navbar brand"
                        class="navbar-brand"
                        height="20" />
                </a>
                <div class="nav-toggle">
                    <button class="btn btn-toggle toggle-sidebar">
                        <i class="gg-menu-right"></i>
                    </button>
                    <button class="btn btn-toggle sidenav-toggler">
                        <i class="gg-menu-left"></i>
                    </button>
                </div>
                <button class="topbar-toggler more">
                    <i class="gg-more-vertical-alt"></i>
                </button>
            </div>
            <!-- End Logo Header -->
        </div>
        <!-- <script>
            document.addEventListener("DOMContentLoaded", function() {
                const menuItems = document.querySelectorAll(".nav-item a");
                const currentUrl = window.location.pathname;

                // Hapus semua class active saat pertama kali dijalankan
                menuItems.forEach(item => item.parentElement.classList.remove("active"));

                menuItems.forEach(item => {
                    const itemUrl = new URL(item.href, window.location.origin).pathname;

                    // Tetapkan class active hanya pada halaman yang sedang dibuka
                    if (itemUrl === currentUrl) {
                        item.parentElement.classList.add("active");
                    }

                    item.addEventListener("click", function(event) {
                        // Hanya mencegah reload jika href bernilai "#" atau kosong
                        if (this.getAttribute("href") === "#" || this.getAttribute("href") === "") {
                            event.preventDefault();
                        }

                        // Hapus class active dari semua menu
                        menuItems.forEach(menu => menu.parentElement.classList.remove("active"));

                        // Tambahkan class active ke menu yang diklik
                        this.parentElement.classList.add("active");
                    });
                });
            });
        </script> -->