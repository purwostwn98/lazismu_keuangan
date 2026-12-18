<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Penerimaan — <?= esc($data['nomor_jurnal'] ?? '') ?></title>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Arial', sans-serif;
            font-size: 10.5pt;
            color: #222;
            background: #e9ecef;
        }

        @page {
            size: 80mm auto;
            margin: 3mm;
        }
        @media print {
            body { background: #fff; }
            .no-print { display: none !important; }
        }

        .struk {
            width: 320px;
            margin: 24px auto;
            background: #fff;
            padding: 16px 14px;
            box-shadow: 0 2px 10px rgba(0,0,0,.12);
        }
        @media print {
            .struk { width: 100%; margin: 0; padding: 0; box-shadow: none; }
        }

        .struk-header { text-align: center; margin-bottom: 8px; }
        .struk-logo   { max-width: 90px; max-height: 60px; object-fit: contain; margin: 0 auto 6px; display: block; }
        .struk-org    { font-weight: bold; font-size: 12pt; }
        .struk-alamat { font-size: 8.5pt; color: #333; line-height: 1.4; margin-top: 2px; }

        .divider { border: none; border-top: 1px dashed #888; margin: 8px 0; }

        .kv-row {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            font-size: 9.5pt;
            padding: 1.5px 0;
        }
        .kv-row .k { color: #333; white-space: nowrap; }
        .kv-row .v { text-align: right; font-weight: 600; word-break: break-word; }
        .kv-row.amount .v { font-size: 11pt; }

        .kv-block { font-size: 9.5pt; padding: 1.5px 0; }
        .kv-block .k { color: #333; }
        .kv-block .v { font-weight: 600; line-height: 1.4; margin-top: 1px; word-break: break-word; }

        .catatan { font-size: 8.5pt; text-align: center; line-height: 1.5; margin: 8px 0; }
        .doa {
            font-size: 8.5pt;
            font-style: italic;
            text-align: center;
            line-height: 1.6;
            margin: 8px 0;
        }
        .footer-legal {
            text-align: center;
            font-size: 8.5pt;
            font-weight: bold;
            line-height: 1.5;
        }

        .toolbar {
            max-width: 320px;
            margin: 0 auto 8px;
            display: flex;
            gap: 8px;
            justify-content: center;
        }
        .btn-print, .btn-back {
            border: none; border-radius: 4px; padding: 7px 16px;
            font-size: 9.5pt; cursor: pointer; text-decoration: none;
        }
        .btn-print { background: #1a3f6f; color: #fff; font-weight: bold; }
        .btn-print:hover { background: #133054; }
        .btn-back  { background: #6c757d; color: #fff; }
        .btn-back:hover { background: #565e64; }
    </style>
</head>
<body>

<!-- Toolbar (tidak ikut cetak) -->
<div class="toolbar no-print" style="margin-top:16px;">
    <button class="btn-print" onclick="window.print()">&#128438; Cetak</button>
    <a class="btn-back" href="javascript:history.back()">&#8592; Kembali</a>
</div>

<?php
$kodeDonatur = $data['kode_donatur'] ?? null;
$namaDonatur = $data['nama_donatur'] ?? null;

$tglTransaksi = $data['tanggal']    ? date('Y-m-d', strtotime($data['tanggal']))       : '-';
$jamDicatat   = $data['created_at'] ? date('H:i:s', strtotime($data['created_at']))    : '';
$tanggalFull  = trim($tglTransaksi . ' ' . $jamDicatat) . ($jamDicatat ? ' WIB' : '');

$logoPath = FCPATH . 'assets/img/logo/logo.png';
?>

<div class="struk">

    <!-- Header / Kop -->
    <div class="struk-header">
        <?php if (file_exists($logoPath)): ?>
            <img src="<?= base_url('assets/img/logo/logo.png') ?>" class="struk-logo" alt="Logo">
        <?php endif; ?>
        <div class="struk-org">LAZISMU UMS</div>
        <div class="struk-alamat">
            Lembaga Amil Zakat, Infak dan Sedekah Muhammadiyah<br>
            Universitas Muhammadiyah Surakarta<br>
            Jl. A. Yani Tromol Pos 1, Pabelan, Kartasura, Sukoharjo 57162
        </div>
    </div>

    <hr class="divider">

    <!-- Detail Transaksi -->
    <div class="kv-row">
        <span class="k">No Muzaki</span>
        <span class="v"><?= esc($kodeDonatur ?: '-') ?></span>
    </div>
    <div class="kv-row">
        <span class="k">Nama</span>
        <span class="v"><?= esc($namaDonatur ?: 'Anonim') ?></span>
    </div>
    <div class="kv-row">
        <span class="k">Produk</span>
        <span class="v"><?= esc($label ?? '-') ?></span>
    </div>
    <div class="kv-row">
        <span class="k">Tanggal</span>
        <span class="v"><?= esc($tanggalFull) ?></span>
    </div>
    <div class="kv-row">
        <span class="k">No Trans</span>
        <span class="v"><?= esc($data['nomor_jurnal'] ?? '-') ?></span>
    </div>
    <div class="kv-row">
        <span class="k">Sandi</span>
        <span class="v">01-Penerimaan</span>
    </div>
    <div class="kv-row amount">
        <span class="k">Penerimaan</span>
        <span class="v">Rp <?= number_format((float)($data['jumlah'] ?? 0), 0, ',', '.') ?></span>
    </div>
    <div class="kv-row">
        <span class="k">Petugas</span>
        <span class="v"><?= esc($data['nama_petugas'] ?? '-') ?></span>
    </div>
    <div class="kv-block">
        <span class="k">Keterangan</span>
        <div class="v"><?= nl2br(esc(trim($data['keterangan'] ?? '') ?: '-')) ?></div>
    </div>

    <hr class="divider">

    <div class="catatan">
        *) Nota ini merupakan bukti pembayaran resmi dan diakui sebagai pembayaran yang sah.
    </div>

    <div class="doa">
        &ldquo;Ya Allah limpahkanlah pahala kepada mereka atas yang telah mereka keluarkan
        dan jadikanlah bagi mereka suci dan mensucikan serta berkahilah mereka dan sisa hartanya&rdquo;
    </div>

    <hr class="divider">

    <div class="footer-legal">
        LEMBAGA AMIL ZAKAT NASIONAL<br>
        SK. Menteri Agama RI<br>
        No. 90 Tahun 2022
    </div>

</div>

<script>
    if (!document.referrer.includes('/cetak/')) {
        window.addEventListener('load', function () {
            setTimeout(function () { window.print(); }, 400);
        });
    }
</script>
</body>
</html>
