<div class="container">
    <div class="page-inner">
        <div class="page-header">
            <h3 class="fw-bold mb-3">List Of Service</h3>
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
                    <a href="#">Base</a>
                </li>
                <li class="separator">
                    <i class="icon-arrow-right"></i>
                </li>
                <li class="nav-item">
                    <a href="#">Services</a>
                </li>
            </ul>
        </div>
        <div class="card">
            <div class="card-body">
                <h4 class="card-title mt-3 mb-4">All Services Provide</h4>

                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <div class="d-flex align-items-center">
                                    <h4 class="card-title">Add Row</h4>
                                    <button
                                        class="btn btn-primary btn-round ms-auto"
                                        data-bs-toggle="modal"
                                        data-bs-target="#addRowModal">
                                        <i class="fa fa-plus"></i>
                                        Add Row
                                    </button>
                                </div>
                            </div>
                            <div class="card-body">
                                <!-- Modal -->
                                <div
                                    class="modal fade"
                                    id="addRowModal"
                                    tabindex="-1"
                                    role="dialog"
                                    aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header border-0">
                                                <h5 class="modal-title">
                                                    <span class="fw-mediumbold"> Add</span>
                                                    <span class="fw-light"> Categories </span>
                                                </h5>
                                                <button
                                                    type="button"
                                                    class="close"
                                                    data-dismiss="modal"
                                                    aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <?php echo form_open_multipart('admin/insertCategory'); ?>

                                            <div class="modal-body">
                                                <p class="small">
                                                    Create a new categories using this form, make sure you
                                                    fill them all
                                                </p>

                                                <div class="row">
                                                    <div class="col-sm-12">
                                                        <div class="form-group form-group-default">
                                                            <label>Category Name</label>
                                                            <input
                                                                id="addName"
                                                                type="text"
                                                                name="category"
                                                                class="form-control"
                                                                placeholder="fill name" />
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6 pe-0">
                                                        <div class="form-group form-group-default">
                                                            <label>image</label>
                                                            <input
                                                                id="addPosition"
                                                                type="file"
                                                                name="image"
                                                                class="form-control"
                                                                placeholder="fill position" />
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group form-group-default">
                                                            <label>Status</label>
                                                            <select name="status" class="form-control" id="">
                                                                <option value="1">Activated</option>
                                                                <option value="0">Deactivated</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer border-0">
                                                <button
                                                    type="submit"
                                                    id="addRowButton"
                                                    class="btn btn-primary">
                                                    Add
                                                </button>
                                                <button
                                                    type="button"
                                                    class="btn btn-danger"
                                                    data-dismiss="modal">
                                                    Close
                                                </button>
                                            </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                                <div class="table-responsive">
                                    <table
                                        id="basic-datatables"
                                        class="display table table-striped table-hover">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Category</th>
                                                <th>Status</th>
                                                <th style="width: 10%">Action</th>
                                            </tr>
                                        </thead>
                                        <tfoot>
                                            <tr>
                                                <th>No</th>
                                                <th>Category</th>
                                                <th>Status</th>
                                                <th>Action</th>
                                            </tr>
                                        </tfoot>
                                        <tbody>
                                            <?php
                                            if ($category != 0) {
                                                $no = 0;
                                                foreach ($category as $c) {
                                                    $no++;

                                            ?>
                                                    <tr>
                                                        <td><?= $no ?></td>
                                                        <td><?= $c['category'] ?></td>
                                                        <td>
                                                            <?php if ($c['status'] == 1): ?>
                                                                <span class="badge bg-success">Activated</span>
                                                            <?php else: ?>
                                                                <span class="badge bg-danger">Deactivated</span>
                                                            <?php endif; ?>
                                                        </td>


                                                        <td>
                                                            <div class="form-button-action">
                                                                <button type="button" class="btn btn-link btn-primary btn-lg btn-edit"
                                                                    data-id="<?= $c['id'] ?>"
                                                                    data-name="<?= $c['category'] ?>"
                                                                    data-status="<?= $c['status'] ?>"
                                                                    data-bs-toggle="tooltip" title="Edit Category">
                                                                    <i class="fa fa-edit"></i>
                                                                </button>

                                                                <button type="button" class="btn btn-link btn-danger btn-delete" data-id="<?= $c['id'] ?>">
                                                                    <i class="fa fa-times"></i>
                                                                </button>
                                                                <a href="<?= base_url('admin/detailCategory/' . $c['id']) ?>" class="btn btn-link btn-info mt-1" data-bs-toggle="tooltip" title="Detail Category">
                                                                    <i class="fa fa-eye"></i>
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <!-- Modal Edit -->
                                                    <div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-hidden="true">
                                                        <div class="modal-dialog" role="document">
                                                            <div class="modal-content">
                                                                <div class="modal-header border-0">
                                                                    <h5 class="modal-title">
                                                                        <span class="fw-mediumbold"> Edit</span>
                                                                        <span class="fw-light"> Category </span>
                                                                    </h5>
                                                                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                                                                        <span aria-hidden="true">&times;</span>
                                                                    </button>
                                                                </div>
                                                                <?php echo form_open_multipart('admin/updateCategory'); ?>
                                                                <div class="modal-body">
                                                                    <p class="small">
                                                                        Edit the category using this form, make sure you fill them all
                                                                    </p>

                                                                    <div class="row">
                                                                        <div class="col-sm-12">
                                                                            <div class="form-group form-group-default">
                                                                                <label>Category Name</label>
                                                                                <input id="editName" type="text" name="category" class="form-control" placeholder="Category Name" />
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6 pe-0">
                                                                            <div class="form-group form-group-default">
                                                                                <label>Image</label>
                                                                                <input id="editPosition" type="file" name="image" class="form-control" />
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <div class="form-group form-group-default">
                                                                                <label>Status</label>
                                                                                <select name="status" class="form-control" id="editStatus">
                                                                                    <option value="1">Activated</option>
                                                                                    <option value="0">Deactivated</option>
                                                                                </select>
                                                                            </div>
                                                                        </div>
                                                                        <input type="hidden" id="categoryId" name="id" />
                                                                    </div>
                                                                </div>
                                                                <div class="modal-footer border-0">
                                                                    <button type="submit" id="editRowButton" class="btn btn-primary">Update</button>
                                                                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                                                                </div>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>

                                            <?php
                                                }
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap4.min.js"></script>
<script>
    $(document).ready(function() {
        $('#basic-datatables').DataTable({
            "pageLength": 5,
            "lengthChange": false,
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
<script>
    document.addEventListener("DOMContentLoaded", function() {
        document.querySelectorAll('.btn-delete').forEach(button => {
            button.addEventListener('click', function() {
                let categoryId = this.getAttribute('data-id');

                Swal.fire({
                    title: "Apakah Anda yakin?",
                    text: "Data kategori ini akan dihapus!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#d33",
                    cancelButtonColor: "#3085d6",
                    confirmButtonText: "Ya, hapus!",
                    cancelButtonText: "Batal"
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = "<?= base_url('admin/deleteCategory/') ?>" + categoryId;
                    }
                });
            });
        });
    });
</script>
<!-- Update & Edit-->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        document.querySelectorAll('.btn-edit').forEach(button => {
            button.addEventListener('click', function() {
                let categoryId = this.getAttribute('data-id');
                let categoryName = this.getAttribute('data-name');
                let categoryStatus = this.getAttribute('data-status');

                // Isi data ke dalam modal
                document.getElementById('editName').value = categoryName;
                document.getElementById('editStatus').value = categoryStatus;
                document.getElementById('categoryId').value = categoryId;

                // Tampilkan modal
                $('#editModal').modal('show');
            });
        });
    });
</script>