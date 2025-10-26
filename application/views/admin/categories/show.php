<div class="container">
    <div class="row my-3 mx-3">
        <div class="col-12">
            <h2>Detail Kategori</h2>
            <table class="table table-bordered">
                <tr>
                    <th>ID Kategori</th>
                    <td><?= $category->id ?></td>
                </tr>
                <tr>
                    <th>Nama Kategori</th>
                    <td><?= $category->category ?></td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td>
                        <?php if ($category->status == 1): ?>
                            <span class="badge bg-success">Activated</span>
                        <?php else: ?>
                            <span class="badge bg-danger">Deactivated</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <tr>
                    <th>Gambar</th>
                    <td>
                        <img src="<?= base_url('assets') ?>/upload/categories/<?= $category->image ?>" alt="Category Image" style="width: 60%; height: auto;">
                    </td>
                </tr>
            </table>

            <a href="<?= base_url('admin/categories') ?>" class="btn btn-secondary">Kembali ke Daftar Kategori</a>
        </div>
    </div>
</div>