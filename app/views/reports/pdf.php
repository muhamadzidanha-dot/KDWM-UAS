<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan — <?= APP_NAME ?></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; font-size: 12px; color: #1a1a1a; padding: 30px; }

        .kop {
            display: flex; align-items: center; gap: 20px;
            border-bottom: 3px solid #1e3a8a; padding-bottom: 14px; margin-bottom: 20px;
        }
        .kop-logo {
            width: 60px; height: 60px; border-radius: 50%;
            background: #1e3a8a; color: #fff;
            display: flex; align-items: center; justify-content: center;
            font-size: 24px; font-weight: 900; flex-shrink: 0;
        }
        .kop-text h2 { font-size: 18px; color: #1e3a8a; font-weight: 900; }
        .kop-text p  { color: #555; font-size: 11px; }

        .report-meta {
            background: #f1f5f9; border-radius: 6px; padding: 10px 14px;
            margin-bottom: 20px; font-size: 11px; color: #555;
        }
        .report-meta strong { color: #1e3a8a; }

        h3 { font-size: 13px; color: #1e3a8a; margin: 20px 0 8px;
             padding-bottom: 4px; border-bottom: 1px solid #dde3ef; }

        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        thead th {
            background: #1e3a8a; color: #fff;
            padding: 7px 10px; text-align: left; font-size: 11px;
        }
        tbody tr:nth-child(even) { background: #f8fafc; }
        tbody td { padding: 6px 10px; border-bottom: 1px solid #e5e7eb; }

        tfoot td { padding: 7px 10px; font-weight: 700; background: #e0e7ff; color: #1e3a8a; }

        .badge {
            display: inline-block; padding: 2px 8px; border-radius: 20px;
            font-size: 10px; font-weight: 700;
        }
        .badge-draft      { background: #e2e8f0; color: #475569; }
        .badge-dikirim    { background: #fef3c7; color: #92400e; }
        .badge-selesai    { background: #d1fae5; color: #065f46; }
        .badge-dibatalkan { background: #fee2e2; color: #7f1d1d; }

        .summary-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; margin-bottom: 20px; }
        .summary-box {
            border: 1px solid #dde3ef; border-radius: 6px; padding: 12px;
            text-align: center;
        }
        .summary-box .num { font-size: 22px; font-weight: 900; color: #1e3a8a; }
        .summary-box .lbl { font-size: 10px; color: #777; margin-top: 2px; }

        .footer {
            margin-top: 30px; padding-top: 12px; border-top: 1px solid #dde3ef;
            font-size: 10px; color: #999; display: flex; justify-content: space-between;
        }

        @media print {
            body { padding: 15px; }
            .no-print { display: none !important; }
            table { page-break-inside: auto; }
            tr { page-break-inside: avoid; }
        }
    </style>
</head>
<body>

<!-- Tombol Print (hilang saat print) -->
<div class="no-print" style="text-align:right; margin-bottom:16px;">
    <button onclick="window.print()"
            style="background:#1e3a8a;color:#fff;border:none;padding:10px 24px;border-radius:6px;cursor:pointer;font-size:13px;">
        🖨️ Cetak / Simpan PDF
    </button>
<button onclick="window.close()"
        style="margin-left:8px;background:#fff;color:#374151;border:1px solid #d1d5db;padding:10px 20px;border-radius:6px;cursor:pointer;font-size:13px;">
    ✖ Tutup
</button>
</div>

<!-- Kop Surat -->
<div class="kop">
    <div class="kop-logo">MJ</div>
    <div class="kop-text">
        <h2>PT MAJU JAYA</h2>
        <p>Distribusi Alat Elektronik · Jl. Sudirman No. 100, Jakarta Pusat</p>
        <p>Telp: (021) 1234-5678 · Email: info@ptmajujaya.id</p>
    </div>
</div>

<div style="text-align:center; margin-bottom:16px;">
    <h1 style="font-size:16px; text-transform:uppercase; letter-spacing:1px; color:#1e3a8a;">
        Laporan Penjualan
    </h1>
    <?php if (!empty($start) && !empty($end)) : ?>
    <p style="color:#555; font-size:11px; margin-top:4px;">
        Periode: <?= date('d F Y', strtotime($start)) ?> — <?= date('d F Y', strtotime($end)) ?>
    </p>
    <?php else : ?>
    <p style="color:#555; font-size:11px; margin-top:4px;">Semua Periode</p>
    <?php endif; ?>
</div>

<!-- Ringkasan -->
<?php
$totalOrder     = count($orders);
$totalPenjualan = array_sum(array_column($orders, 'total'));
$totalSelesai   = count(array_filter($orders, function($o) { return $o['status'] === 'selesai'; }));
?>
<div class="summary-grid">
    <div class="summary-box">
        <div class="num"><?= $totalOrder ?></div>
        <div class="lbl">Total Order</div>
    </div>
    <div class="summary-box">
        <div class="num">Rp <?= number_format($totalPenjualan, 0, ',', '.') ?></div>
        <div class="lbl">Total Penjualan</div>
    </div>
    <div class="summary-box">
        <div class="num"><?= $totalSelesai ?></div>
        <div class="lbl">Order Selesai</div>
    </div>
</div>

<!-- Laporan Per Sales -->
<?php if (!empty($reportSales)) : ?>
<h3>📊 Penjualan Per Sales</h3>
<table>
    <thead>
        <tr>
            <th width="30">No</th>
            <th>Nama Sales</th>
            <th>Jumlah Order</th>
            <th>Total Penjualan</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($reportSales as $i => $s) : ?>
        <tr>
            <td><?= $i + 1 ?></td>
            <td><?= htmlspecialchars($s['sales_name']) ?></td>
            <td style="text-align:center"><?= $s['total_order'] ?></td>
            <td>Rp <?= number_format($s['total_penjualan'], 0, ',', '.') ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
    <tfoot>
        <tr>
            <td colspan="2" style="text-align:right">Total</td>
            <td style="text-align:center"><?= array_sum(array_column($reportSales, 'total_order')) ?></td>
            <td>Rp <?= number_format(array_sum(array_column($reportSales, 'total_penjualan')), 0, ',', '.') ?></td>
        </tr>
    </tfoot>
</table>
<?php endif; ?>

<!-- Laporan Per Produk -->
<?php if (!empty($reportProduct)) : ?>
<h3>📦 Penjualan Per Produk</h3>
<table>
    <thead>
        <tr>
            <th width="30">No</th>
            <th>Kode</th>
            <th>Nama Produk</th>
            <th>Total Qty</th>
            <th>Total Penjualan</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($reportProduct as $i => $p) : ?>
        <tr>
            <td><?= $i + 1 ?></td>
            <td><code><?= htmlspecialchars($p['product_code']) ?></code></td>
            <td><?= htmlspecialchars($p['product_name']) ?></td>
            <td style="text-align:center"><?= $p['total_qty'] ?></td>
            <td>Rp <?= number_format($p['total_penjualan'], 0, ',', '.') ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
    <tfoot>
        <tr>
            <td colspan="3" style="text-align:right">Total</td>
            <td style="text-align:center"><?= array_sum(array_column($reportProduct, 'total_qty')) ?></td>
            <td>Rp <?= number_format(array_sum(array_column($reportProduct, 'total_penjualan')), 0, ',', '.') ?></td>
        </tr>
    </tfoot>
</table>
<?php endif; ?>

<!-- Rekap Semua Order -->
<?php if (!empty($orders)) : ?>
<h3>🧾 Rekap Semua Sales Order</h3>
<table>
    <thead>
        <tr>
            <th>#ID</th>
            <th>Customer</th>
            <th>Sales</th>
            <th>Tanggal</th>
            <th>Total</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($orders as $o) : ?>
        <tr>
            <td>#<?= $o['id'] ?></td>
            <td><?= htmlspecialchars($o['customer_name']) ?></td>
            <td><?= htmlspecialchars($o['sales_name']) ?></td>
            <td><?= date('d/m/Y', strtotime($o['order_date'])) ?></td>
            <td>Rp <?= number_format($o['total'], 0, ',', '.') ?></td>
            <td><span class="badge badge-<?= $o['status'] ?>"><?= ucfirst($o['status']) ?></span></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
    <tfoot>
        <tr>
            <td colspan="4" style="text-align:right">Grand Total</td>
            <td>Rp <?= number_format(array_sum(array_column($orders, 'total')), 0, ',', '.') ?></td>
            <td></td>
        </tr>
    </tfoot>
</table>
<?php endif; ?>

<div class="footer">
    <span>Dicetak oleh sistem <?= APP_NAME ?> • <?= APP_VERSION ?></span>
    <span>Tanggal cetak: <?= date('d F Y H:i') ?></span>
</div>

</body>
</html>
