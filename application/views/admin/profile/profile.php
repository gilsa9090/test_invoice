<div class="container">
    <div class="page-inner">
        <div class="page-header">
            <h3 class="fw-bold mb-3">Profile</h3>
            <ul class="breadcrumbs mb-3">
                <li class="nav-home">
                    <a href="#">
                        <i class="icon-home"></i>
                    </a>
                </li>
                <li class="separator">
                    <i class="icon-arrow-right"></i>
                </li>
                <li class="nav-item">
                    <a href="#">Profile</a>
                </li>
            </ul>
        </div>
        <div class="card">
            <div class="card-body">
                <h4 class="card-title mt-3 mb-4">User Information</h4>

                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <div class="d-flex align-items-center">
                                    <h4 class="card-title">Profile</h4>
                                    <button
                                        class="btn btn-primary btn-round ms-auto"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editProfileModal"
                                        data-id="<?= $profile->id ?>"
                                        data-nama="<?= $profile->nama ?>"
                                        data-email="<?= $profile->email ?>"
                                        data-phone="<?= $profile->phone ?>"
                                        data-address="<?= $profile->alamat ?>"
                                        data-bio="<?= $profile->bio ?>"
                                        data-level="<?= $profile->level ?>"
                                        data-image="<?= $profile->images ?>">
                                        <i class="fa fa-edit"></i>
                                        Edit Profile
                                    </button>

                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4 text-center">
                                        <img src="<?= base_url('assets/upload/profile') ?>/<?= $profile->images ?>" alt="Profile Picture" class="img-fluid" style="max-width: 200px; height: auto; border-radius: 10px;" />
                                    </div>
                                    <div class="col-md-8">
                                        <p><strong>Name:</strong><?= $profile->nama ?></p>
                                        <p><strong>Email: </strong> <?= $profile->email ?></p>
                                        <p><strong>Phone: </strong> <?= $profile->phone ?></p>
                                        <p><strong>Address: </strong> <?= $profile->alamat ? $profile->alamat : "Alamat Kosong" ?></p>
                                        <p><strong>Bio: </strong> <?= $profile->bio ? $profile->bio : "Bio Kosong" ?></p>
                                        <p><strong>Level: </strong>
                                            <?php
                                            if ($profile->level == 100) {
                                                echo "Admin";
                                            } elseif ($profile->level == 1) {
                                                echo "User";
                                            } elseif ($profile->level == 2) {
                                                echo "Customer";
                                            }
                                            ?>
                                        </p>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit Profile -->
<div class="modal fade" id="editProfileModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title">
                    <span class="fw-mediumbold"> Edit</span>
                    <span class="fw-light"> Profile </span>
                </h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="<?= base_url('admin/updateProfile') ?>" method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <p class="small">
                        Edit your profile information using this form.
                    </p>
                    <input type="hidden" id="editId" name="id" readonly>
                    <input type="hidden" id="editLevel" name="level" readonly>
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="form-group form-group-default">
                                <label>Name</label>
                                <input
                                    id="editName"
                                    type="text"
                                    name="title"
                                    class="form-control"
                                    placeholder="Enter your name" />
                            </div>
                        </div>
                        <div class="col-md-6 pe-0">
                            <div class="form-group form-group-default">
                                <label>Email</label>
                                <input
                                    id="editEmail"
                                    type="email"
                                    name="email"
                                    class="form-control"
                                    readonly
                                    placeholder="Enter your email" />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group form-group-default">
                                <label>Phone</label>
                                <input
                                    id="editPhone"
                                    type="text"
                                    name="phone"
                                    class="form-control"
                                    placeholder="Enter your phone" />
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="form-group form-group-default">
                                <label>Address</label>
                                <textarea
                                    id="editAddress"
                                    name="alamat"
                                    class="form-control"
                                    placeholder="Enter your address"></textarea>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="form-group form-group-default">
                                <label>Bio</label>
                                <textarea
                                    id="editBio"
                                    name="bio"
                                    class="form-control"
                                    placeholder="Enter your bio"></textarea>
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <div class="form-group form-group-default">
                                <label>Profile Picture</label>
                                <input
                                    id="editProfilePicture"
                                    type="file"
                                    name="images"
                                    class="form-control" />
                                <img id="previewImage" src="" alt="Preview Image" class="mt-4" style="max-width: 150px; border-radius: 10px; display:none;">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="submit" class="btn btn-primary">Update</button>
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                </div>
            </form>
        </div>
    </div>
</div>



<!-- jQuery (Wajib untuk DataTables) -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Ambil elemen input file
        const profilePictureInput = document.getElementById('editProfilePicture');
        const previewImage = document.getElementById('previewImage');

        // Menangani perubahan pada input file
        profilePictureInput.addEventListener('change', function(event) {
            const file = event.target.files[0];
            if (file) {
                // Membaca file gambar menggunakan FileReader
                const reader = new FileReader();

                reader.onload = function(e) {
                    // Menampilkan gambar yang dipilih sebagai preview
                    previewImage.style.display = 'block'; // Menampilkan gambar preview
                    previewImage.src = e.target.result;
                };

                reader.readAsDataURL(file);
            } else {
                previewImage.style.display = 'none'; // Sembunyikan preview jika tidak ada gambar
            }
        });
    });
</script>


<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Ketika tombol edit diklik
        document.querySelectorAll('[data-bs-toggle="modal"]').forEach(button => {
            button.addEventListener('click', function() {
                // Ambil data dari atribut data-* tombol edit
                let id = this.getAttribute('data-id');
                let nama = this.getAttribute('data-nama');
                let email = this.getAttribute('data-email');
                let phone = this.getAttribute('data-phone');
                let address = this.getAttribute('data-address');
                let image = this.getAttribute('data-image');
                let bio = this.getAttribute('data-bio');
                let level = this.getAttribute('data-level');

                // Isi data ke dalam form modal
                document.getElementById('editId').value = id;
                document.getElementById('editName').value = nama;
                document.getElementById('editEmail').value = email;
                document.getElementById('editPhone').value = phone;
                document.getElementById('editAddress').value = address;
                document.getElementById('editBio').value = bio;
                document.getElementById('editLevel').value = level;

                // Menampilkan gambar profil saat ini di modal
                document.getElementById('currentImage').src = '<?= base_url('assets/upload/profile/') ?>' + image;
            });
        });
    });
</script>


<!-- SweetAlert2 -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        <?php if ($this->session->flashdata('success')) : ?>
            Swal.fire({
                icon: 'success',
                title: 'Sukses',
                text: '<?= $this->session->flashdata('success'); ?>',
                showConfirmButton: false,
                timer: 2000
            });
        <?php endif; ?>

        <?php if ($this->session->flashdata('error')) : ?>
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: '<?= $this->session->flashdata('error'); ?>',
                showConfirmButton: true
            });
        <?php endif; ?>
    });
</script>