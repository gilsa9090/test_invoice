<!-- Product -->

<div class="bg0 m-t-23 p-b-140">
    <div class="container">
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
</div>