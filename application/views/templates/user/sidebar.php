<style>
    .profile-section {
        display: flex;
        gap: 10px;
        justify-content: flex-start;
        align-items: center;
    }

    .img-section {
        flex-shrink: 0;
    }

    .identity-section h3 {
        font-size: 15px;
        margin: 0;
        max-width: 100%;
    }

    .identity-section p {
        margin-top: 5px;
    }
</style>

<!-- Sidebar -->
<aside class="wrap-sidebar js-sidebar">
    <div class="s-full js-hide-sidebar"></div>

    <div class="sidebar flex-col-l p-t-22 p-b-25">
        <div class="flex-r w-full p-b-30 p-r-27">
            <div
                class="fs-35 lh-10 cl2 p-lr-5 pointer hov-cl1 trans-04 js-hide-sidebar">
                <i class="zmdi zmdi-close"></i>
            </div>
        </div>

        <div class="sidebar-content flex-w w-full p-lr-65 js-pscroll">
            <div class="profile-section w-full text-left p-b-30">
                <div class="img-section">
                    <img src="<?= base_url('assets') ?>/upload/profile/<?= $image ?>" alt="Profile Avatar" class="rounded-circle" width="70" height="70">
                </div>
                <div class="identity-section">
                    <h3 class="mtext-102 cl2">
                        Hello, <?= $nama ?>
                    </h3>
                    <p class="stext-108 cl6">
                        <?= $email ?>
                    </p>
                </div>
            </div>

            <!-- Menu Sidebar -->
            <ul class="sidebar-link w-full">
                <li class="p-b-13">
                    <a href="<?= base_url('user') ?>" class="stext-102 cl2 hov-cl1 trans-04">
                        Home
                    </a>
                </li>

                <li class="p-b-13">
                    <a href="<?= base_url('user/profile') ?>" class="stext-102 cl2 hov-cl1 trans-04">
                        Profile
                    </a>
                </li>

                <li class="p-b-13">
                    <a href="<?= base_url('login/logout') ?>" class="stext-102 cl2 hov-cl1 trans-04">
                        Logout
                    </a>
                </li>
            </ul>

            <div class="sidebar-gallery w-full p-tb-30">
                <span class="mtext-101 cl5">
                    <img
                        src="<?= base_url('assets') ?>/landing/images/logo/sinergimuda.png"
                        width="200"
                        height="130"
                        alt="" />
                </span>

                <div class="flex-w flex-sb p-t-36 gallery-lb">
                    <!-- item gallery sidebar -->
                    <div class="wrap-item-gallery m-b-10">
                        <a
                            class="item-gallery bg-img1"
                            href="<?= base_url('assets') ?>/landing/images/gallery-01.jpg"
                            data-lightbox="gallery"
                            style="background-image: url('<?= base_url('assets') ?>/landing/images/gallery-01.jpg')"></a>
                    </div>

                    <!-- item gallery sidebar -->
                    <div class="wrap-item-gallery m-b-10">
                        <a
                            class="item-gallery bg-img1"
                            href="<?= base_url('assets') ?>/landing/images/gallery-02.jpg"
                            data-lightbox="gallery"
                            style="background-image: url('<?= base_url('assets') ?>/landing/images/gallery-02.jpg')"></a>
                    </div>

                    <!-- item gallery sidebar -->
                    <div class="wrap-item-gallery m-b-10">
                        <a
                            class="item-gallery bg-img1"
                            href="<?= base_url('assets') ?>/landing/images/gallery-03.jpg"
                            data-lightbox="gallery"
                            style="background-image: url('<?= base_url('assets') ?>/landing/images/gallery-03.jpg')"></a>
                    </div>
                </div>
            </div>

            <div class="sidebar-gallery w-full">
                <span class="mtext-101 cl5"> About Us </span>

                <p class="stext-108 cl6 p-t-27">
                    PT. Sinergi Muda Teluknaga didirikan dengan visi untuk menyediakan
                    layanan berkualitas tinggi dalam bidang kebersihan dan perawatan
                    rumah. Aplikasi operasisemut.com adalah inovasi yang bertujuan
                    untuk menjembatani kebutuhan pelanggan dengan solusi layanan yang
                    efisien, praktis, dan terpercaya. Kami memahami pentingnya
                    lingkungan yang bersih dan nyaman, baik di rumah maupun di tempat
                    kerja, sehingga kami hadir untuk memenuhi kebutuhan tersebut.
                </p>
            </div>
        </div>
    </div>
</aside>