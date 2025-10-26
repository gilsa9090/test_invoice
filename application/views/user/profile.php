<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow-lg p-4">
                <div class="row">
                    <!-- Kolom Kiri -->
                    <div class="col-md-4 text-center border-end">
                        <img src="<?= base_url('assets') ?>/upload/profile/<?= $image ?>" alt="Profile Picture" class="rounded-circle mb-3" width="150" height="150">
                        <h4 class="card-title"><?= $nama ?></h4>
                        <p class="text-muted"><?= $email ?></p>
                        <p>Web Developer | Tech Enthusiast</p>

                        <h5 class="mt-4 mb-2">Media Sosial</h5>
                        <div class="flex-w flex-m p-l-100 p-t-40 respon7">
                            <div class="flex-m bor9 p-r-10 m-r-11">
                                <a
                                    href="#"
                                    class="fs-14 cl3 hov-cl1 trans-04 lh-10 p-lr-5 p-tb-2 js-addwish-detail tooltip100"
                                    data-tooltip="Add to Wishlist">
                                    <i class="zmdi zmdi-favorite"></i>
                                </a>
                            </div>

                            <a
                                href="#"
                                class="fs-14 cl3 hov-cl1 trans-04 lh-10 p-lr-5 p-tb-2 m-r-8 tooltip100"
                                data-tooltip="Facebook">
                                <i class="fa fa-facebook"></i>
                            </a>

                            <a
                                href="#"
                                class="fs-14 cl3 hov-cl1 trans-04 lh-10 p-lr-5 p-tb-2 m-r-8 tooltip100"
                                data-tooltip="Twitter">
                                <i class="fa fa-twitter"></i>
                            </a>

                            <a
                                href="#"
                                class="fs-14 cl3 hov-cl1 trans-04 lh-10 p-lr-5 p-tb-2 m-r-8 tooltip100"
                                data-tooltip="Google Plus">
                                <i class="fa fa-google-plus"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Kolom Kanan -->
                    <div class="col-md-8">
                        <h5>User Profile</h5>
                        <table class="table table-borderless mt-3">
                            <tr>
                                <th width="30%">Nama</th>
                                <td>: <?= $nama ?></td>
                            </tr>
                            <tr>
                                <th>Email</th>
                                <td>: <?= $email ?></td>
                            </tr>
                            <tr>
                                <th>Telepon</th>
                                <td>: +62 812-3456-7890</td>
                            </tr>
                            <tr>
                                <th>Alamat</th>
                                <td>: Jakarta, Indonesia</td>
                            </tr>
                        </table>

                        <hr>

                        <div class="text-end">
                            <a href="<?= base_url('guest/edit_profile') ?>" class="btn btn-success">Edit Profile</a>
                        </div>
                    </div>
                </div> <!-- End Row -->
            </div> <!-- End Card -->
        </div> <!-- End Col -->
    </div> <!-- End Row -->
</div> <!-- End Container -->