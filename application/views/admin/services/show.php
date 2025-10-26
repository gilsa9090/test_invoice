<div class="container">
    <div class="row my-3 mx-3">
        <div class="col-12">
            <h2>Detail Product</h2>
            <table class="table table-bordered">
                <tr>
                    <th>ID Product</th>
                    <td><?= $product->id ?></td>
                </tr>
                <tr>
                    <th>Nama Product</th>
                    <td><?= $product->name ?></td>
                </tr>
                <tr>
                    <th>Nama Kategori</th>
                    <td><?= $category ?></td>
                </tr>
                <tr>
                    <th>Price</th>
                    <td><?= $product->price ?></td>
                </tr>
                <tr>
                    <th>Estimated</th>
                    <td><?= $product->complete_estimated ?> - <?php if ($product->unit == 1): ?>
                            Hour
                        <?php else: ?>
                            Days
                        <?php endif; ?>
                    </td>
                </tr>
                <tr>
                    <th>Description</th>
                    <td><?= $product->description ?></td>
                </tr>
                <tr>
                    <th>Type</th>
                    <td>
                        <?php if ($product->type == 1): ?>
                            <span class="badge bg-primary">Services</span>
                        <?php else: ?>
                            <span class="badge bg-primary">Supplies</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <tr>
                    <th>Gambar</th>
                    <td>
                        <img src="<?= base_url('assets') ?>/upload/product/<?= $product->image ?>" alt="Category Image" style="width: 60%; height: auto;">
                    </td>
                </tr>
            </table>

            <a href="<?= base_url('admin/service') ?>" class="btn btn-secondary">Kembali ke Daftar Kategori</a>
        </div>
    </div>
</div>