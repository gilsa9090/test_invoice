<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Preview Invoice <?= htmlspecialchars($invoice['invoice_number']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f9fafb;
        }

        .invoice-box {
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.05);
            margin-top: 30px;
        }

        .table thead {
            background-color: #0d6efd;
            color: #fff;
        }

        .fw-semibold {
            font-weight: 600;
        }
    </style>
</head>

<body>
    <div class="container py-4">
        <div class="invoice-box">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="text-primary fw-bold mb-1">Invoice</h4>
                    <p class="mb-0"><strong>No. Invoice:</strong> <?= htmlspecialchars($invoice['invoice_number']) ?></p>
                    <p class="mb-0"><strong>Tanggal:</strong> <?= date('d M Y', strtotime($invoice['billing_date'])) ?></p>
                </div>
                <div class="text-end">
                    <h5 class="fw-semibold mb-0"><?= htmlspecialchars($invoice['debitur']) ?></h5>
                    <p class="text-muted small mb-0">Debitur</p>
                </div>
            </div>

            <hr>

            <h6 class="fw-semibold mb-3">Daftar Pranota Terkait</h6>
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>No. Pranota</th>
                            <th>Agent</th>
                            <th>Gross Ton</th>
                            <th>Jumlah Hari</th>
                            <th>Currency</th>
                            <th>Total (Rp)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        $subtotal = 0;
                        foreach ($pranota_list as $p):
                            $subtotal += $p['grand_total'] ?? 0;

                            // Gunakan null coalescing operator untuk nilai yang mungkin kosong
                            $gross_ton = $p['gross_ton'] ?? '-';
                            $hari = $p['hari'] ?? '-';
                            $currency = $p['currency'] ?? '-';
                            $grand_total = $p['grand_total'] ?? 0;
                        ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= htmlspecialchars($p['pranota_number'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($p['agent_name'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($gross_ton) ?></td>
                                <td><?= htmlspecialchars($hari) ?></td>
                                <td><?= htmlspecialchars($currency) ?></td>
                                <td><?= number_format((float)$grand_total, 2, ',', '.') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>

                    <tfoot>
                        <tr class="table-light">
                            <th colspan="6" class="text-end">Total Invoice:</th>
                            <th><?= number_format($subtotal, 2, ',', '.') ?></th>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <div class="mt-4 d-flex justify-content-between">
                <a href="<?= base_url('invoice') ?>" class="btn btn-outline-secondary">
                    ← Kembali
                </a>
                <button class="btn btn-primary" onclick="window.print()">
                    🖨️ Print Invoice
                </button>
            </div>
        </div>
    </div>
</body>

</html>