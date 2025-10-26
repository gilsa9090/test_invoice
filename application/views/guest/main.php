<!-- Slider -->
<section class="section-slide">
    <div class="wrap-slick1 rs2-slick1">
        <div class="slick1">
            <?php foreach ($banner as $b) : ?>
                <div
                    class="item-slick1 bg-overlay1"
                    style="background-image: url(<?= base_url('assets') ?>/upload/banner/<?= $b['image'] ?>)"
                    data-thumb="<?= base_url('assets') ?>/upload/banner/<?= $b['image'] ?>"
                    data-caption="<?= $b['title_banner'] ?>">
                    <div class="container h-full">
                        <div class="flex-col-c-m h-full p-t-100 p-b-60 respon5">
                            <div
                                class="layer-slick1 animated visible-false"
                                data-appear="fadeInDown"
                                data-delay="0">
                                <span class="ltext-202 txt-center cl0 respon2">
                                    <?= $b['description'] ?>
                                </span>
                            </div>

                            <div
                                class="layer-slick1 animated visible-false"
                                data-appear="fadeInUp"
                                data-delay="800">
                                <h2 class="ltext-104 txt-center cl0 p-t-22 p-b-40 respon1">
                                    <?= $b['title_banner'] ?>
                                </h2>
                            </div>

                            <div
                                class="layer-slick1 animated visible-false"
                                data-appear="zoomIn"
                                data-delay="1600">
                                <a
                                    href="product.html"
                                    class="flex-c-m stext-101 cl0 size-101 bg1 bor1 hov-btn2 p-lr-15 trans-04">
                                    Book Now
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="wrap-slick1-dots p-lr-10"></div>
    </div>
</section>

<!-- Banner -->
<div class="sec-banner bg0 p-t-95 p-b-55">
    <div class="container">
        <div class="row">
            <?php foreach ($cat1 as $c1) : ?>
                <div class="col-md-6 p-b-30 m-lr-auto">
                    <!-- Block1 -->
                    <div class="block1 wrap-pic-w-pop">
                        <img
                            src="<?= base_url('assets') ?>/upload/categories/<?= $c1['image'] ?>"
                            alt="IMG-BANNER" />

                        <a
                            href="product.html"
                            class="block1-txt ab-t-l s-full flex-col-l-sb p-lr-38 p-tb-34 trans-03 respon3">
                            <div class="block1-txt-child1 flex-col-l">
                                <span class="block1-name ltext-102 trans-04 p-b-8">
                                    <?= $c1['category'] ?>
                                </span>

                                <!-- <span class="block1-info stext-102 trans-04">
                                    One Day Service
                                </span> -->
                            </div>

                            <div class="block1-txt-child2 p-b-4 trans-05">
                                <div class="block1-link stext-101 cl0 trans-09">Shop Now</div>
                            </div>
                        </a>
                    </div>
                </div>

            <?php endforeach ?>

            <?php foreach ($cat2 as $c2) : ?>
                <div class="col-md-6 col-lg-4 p-b-30 m-lr-auto">
                    <!-- Block1 -->
                    <div class="block1 wrap-pic-w-unpop">
                        <img src="<?= base_url('assets') ?>/upload/categories/<?= $c2['image'] ?>" alt="IMG-BANNER" />

                        <a
                            href="product.html"
                            class="block1-txt ab-t-l s-full flex-col-l-sb p-lr-38 p-tb-34 trans-03 respon3">
                            <div class="block1-txt-child1 flex-col-l">
                                <span class="block1-name ltext-102 trans-04 p-b-8">
                                    <?= $c2['category'] ?>
                                </span>

                                <!-- <span class="block1-info stext-102 trans-04">
                                    Profesional Installation
                                </span> -->
                            </div>

                            <div class="block1-txt-child2 p-b-4 trans-05">
                                <div class="block1-link stext-101 cl0 trans-09">Shop Now</div>
                            </div>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>

        </div>
    </div>
</div>

<!-- Product -->
<section class="bg0 p-t-23 p-b-130">
    <div class="container">
        <div class="p-b-10">
            <h3 class="ltext-103 cl5">Services Overview</h3>
        </div>

        <div class="flex-w flex-sb-m p-b-52">
            <div class="flex-w flex-l-m filter-tope-group m-tb-10">
                <button
                    class="stext-106 cl6 hov1 bor3 trans-04 m-r-32 m-tb-5 how-active1"
                    data-filter="*">
                    All Service
                </button>
                <?php foreach ($cat as $c) : ?>

                    <button
                        class="stext-106 cl6 hov1 bor3 trans-04 m-r-32 m-tb-5"
                        data-filter=".<?php echo str_replace(' ', '-', $c['category']) ?>">
                        <?php echo $c['category'] ?>
                    </button>
                <?php endforeach; ?>

            </div>
        </div>

        <div class="row isotope-grid">
            <?php
            foreach ($service as $s) {
                $category = str_replace(' ', '-', $this->M_categories->getOne($s['category_id'])->category);
            ?>
                <div class="col-sm-6 col-md-4 col-lg-3 p-b-35 isotope-item <?= $category ?>">
                    <!-- Block2 -->
                    <div class="block2">
                        <div class="block2-pic hov-img0 label-new" data-label="New">
                            <img src="<?= base_url('assets') ?>/upload/product/<?= $s['image'] ?>" alt="IMG-PRODUCT" />

                            <!-- Quick View Button with dynamic data -->
                            <a
                                href="#"
                                class="block2-btn flex-c-m stext-103 cl2 size-102 bg0 bor2 hov-btn1 p-lr-15 trans-04 js-show-modal1"
                                data-id="<?= $s['id'] ?>"
                                data-name="<?= $s['name'] ?>"
                                data-price="<?= $s['price'] ?>"
                                data-image="<?= base_url('assets') ?>/upload/product/<?= $s['image'] ?>"
                                data-description="<?= $s['description'] ?>">Quick View</a>
                        </div>

                        <div class="block2-txt flex-w flex-t p-t-14">
                            <div class="block2-txt-child1 flex-col-l">
                                <a href="product-detail.html" class="stext-104 cl4 hov-cl1 trans-04 js-name-b2 p-b-6">
                                    <?= $s['name'] ?>
                                </a>
                                <span class="stext-105 cl3"> <?= $s['price'] ?> </span>
                            </div>

                            <div class="block2-txt-child2 flex-r p-t-3">
                                <a href="#" class="btn-addwish-b2 dis-block pos-relative js-addwish-b2">
                                    <img class="icon-heart1 dis-block trans-04" src="<?= base_url('assets') ?>/landing/images/icons/icon-heart-01.png" alt="ICON" />
                                    <img class="icon-heart2 dis-block trans-04 ab-t-l" src="<?= base_url('assets') ?>/landing/images/icons/icon-heart-02.png" alt="ICON" />
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>

        </div>

        <!-- Pagination -->
        <div class="flex-c-m flex-w w-full p-t-38">
            <a
                href="#"
                class="flex-c-m how-pagination1 trans-04 m-all-7 active-pagination1">
                1
            </a>

            <a href="#" class="flex-c-m how-pagination1 trans-04 m-all-7"> 2 </a>
        </div>
    </div>
</section>
<!-- Pastikan jQuery dan Isotope sudah terpasang -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/isotope/3.0.6/isotope.pkgd.min.js"></script>

<script>
    $(document).ready(function() {
        // Inisialisasi Isotope
        var $grid = $('.isotope').isotope({
            itemSelector: '.isotope-item',
            layoutMode: 'fitRows'
        });

        // Filter berdasarkan kategori
        $('.filter-tope-group button').on('click', function() {
            var filterValue = $(this).attr('data-filter');
            $grid.isotope({
                filter: filterValue
            });

            // Mengatur kelas aktif untuk tombol
            $('.filter-tope-group button').removeClass('how-active1');
            $(this).addClass('how-active1');
        });
    });
</script>