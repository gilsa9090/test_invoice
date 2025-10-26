<div class="container">
    <div class="row my-3 mx-3">
        <div class="col-12">
            <h2>Detail Banner</h2>
            <table class="table table-bordered">
                <tr>
                    <th>ID Banner</th>
                    <td><?= $banners->id ?></td>
                </tr>
                <tr>
                    <th>Nama Banner</th>
                    <td><?= $banners->title_banner ?></td>
                </tr>
                <tr>
                    <th>Description</th>
                    <td><?= $banners->description ?></td>
                </tr>
                <tr>
                    <th>Gambar</th>
                    <td>
                        <img src="<?= base_url('assets') ?>/upload/banner/<?= $banners->image ?>" alt="Category Image" style="width: 60%; height: auto;">
                    </td>
                </tr>
            </table>

            <a href="<?= base_url('admin/banners') ?>" class="btn btn-secondary">Kembali ke Daftar Banner</a>
        </div>
    </div>
</div>