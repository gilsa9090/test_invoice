<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Invoice</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f6f9;
        }

        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
        }

        .table thead {
            background-color: #0d6efd;
            color: #fff;
        }

        .table-hover tbody tr:hover {
            background-color: #f1f5ff;
        }

        .btn-primary {
            border-radius: 8px;
        }

        .badge-status {
            font-size: 0.9rem;
        }
    </style>
</head>

<body>

    <div class="container py-5">

        <h2 class="fw-bold mb-4 text-center text-primary">📑 Manajemen Invoice Pelabuhan</h2>

        <!-- Alert Section -->
        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?= $this->session->flashdata('error') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if ($this->session->flashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= $this->session->flashdata('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>


        <!-- Row untuk 2 tabel -->
        <div class="row">
            <!-- ========================== -->
            <!-- TABEL PRANOTA SIAP INVOICE -->
            <!-- ========================== -->
            <div class="col-lg-6 mb-4">
                <div class="card">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">📋 Pranota Siap Dibuat Invoice</h5>
                        <span class="badge bg-light text-dark"><?= count($list_pranota) ?> data</span>
                    </div>
                    <div class="card-body">
                        <?php if (empty($list_pranota)): ?>
                            <p class="text-center text-muted">Tidak ada pranota siap invoice.</p>
                        <?php else: ?>
                            <form action="<?= base_url('invoice/create_invoice') ?>" method="POST">
                                <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                                    <table class="table table-sm table-hover align-middle">
                                        <thead>
                                            <tr>
                                                <th width="5%">#</th>
                                                <th>No. Pranota</th>
                                                <th>Debitur</th>
                                                <th>Total (Rp)</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($list_pranota as $p): ?>
                                                <tr>
                                                    <td>
                                                        <input type="checkbox" name="selected_pranota[]" value="<?= $p['id'] ?>">
                                                    </td>
                                                    <td><?= htmlspecialchars($p['pranota_number']) ?></td>
                                                    <td><?= htmlspecialchars($p['agent_name']) ?></td>
                                                    <td><?= number_format($p['grand_total'], 2, ',', '.') ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="d-grid mt-3">
                                    <button type="submit" class="btn btn-primary fw-semibold">
                                        <i class="bi bi-plus-circle"></i> Buat Invoice dari 10 Pranota
                                    </button>
                                </div>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- ========================== -->
            <!-- TABEL INVOICE SUDAH DIBUAT -->
            <!-- ========================== -->
            <div class="col-lg-6 mb-4">
                <div class="card">
                    <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">✅ Daftar Invoice Dibuat</h5>
                        <span class="badge bg-light text-dark"><?= count($list_invoice) ?> data</span>
                    </div>
                    <div class="card-body">
                        <?php if (empty($list_invoice)): ?>
                            <p class="text-center text-muted">Belum ada invoice yang dibuat.</p>
                        <?php else: ?>
                            <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                                <table class="table table-sm table-hover align-middle">
                                    <thead>
                                        <tr>
                                            <th>No. Invoice</th>
                                            <th>Tanggal</th>
                                            <th>Debitur</th>
                                            <th>Total (Rp)</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($list_invoice as $inv): ?>
                                            <tr>
                                                <td><strong><?= htmlspecialchars($inv['invoice_number']) ?></strong></td>
                                                <td><?= date('d M Y', strtotime($inv['billing_date'])) ?></td>
                                                <td><?= htmlspecialchars($inv['debitur']) ?></td>
                                                <td><?= number_format($inv['grand_total'], 2, ',', '.') ?></td>
                                                <td>
                                                <td>
                                                    <a href="<?= base_url('invoice/preview/' . $inv['id']) ?>"
                                                        class="btn btn-sm btn-outline-primary">
                                                        Preview
                                                    </a>
                                                </td>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>