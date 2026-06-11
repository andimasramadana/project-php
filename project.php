<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Perhitungan Ojek Online Anime Pro</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        /* ==================== NEO-BRUTALISM MANGA / ANIME POP ==================== */
        @import url('https://fonts.googleapis.com/css2?family=Bangers&family=Fredoka:wght@500;600;700&family=Plus+Jakarta+Sans:wght@500;700;800&display=swap');

        :root {
            --ink: #1a1a1a;
            --paper: #ffffff;
            --bg-color: #bee3f8;            /* langit cerah anime */
            --bg-pattern: radial-gradient(#1a1a1a 1.5px, transparent 1.5px);
            --accent-yellow: #ffe24b;       /* kuning cerah */
            --accent-sky: #4cc9f0;          /* biru langit */
            --accent-poppy: #ff6b9d;        /* pastel poppy pink */
            --accent-lime: #b9fbc0;         /* pastel lime */
            --text-main: #1a1a1a;
            --text-muted: #4a4a4a;
            --shadow-style: 5px 5px 0px #1a1a1a;
            --shadow-hover: 2px 2px 0px #1a1a1a;
            --border-main: 3px solid #1a1a1a;
        }

        body.light-theme {
            --bg-color: #fff3a0;
            --bg-pattern: radial-gradient(#1a1a1a 1.5px, transparent 1.5px);
            --accent-yellow: #ff6b9d;
            --accent-sky: #ffe24b;
            --accent-poppy: #4cc9f0;
        }

        * { box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; margin: 0; padding: 0; }
        h1, h2, h3, h4, .panel-title, button { font-family: 'Fredoka', sans-serif; letter-spacing: 0.5px; }

        body {
            background-color: var(--bg-color);
            background-image: var(--bg-pattern);
            background-size: 22px 22px;
            color: var(--text-main);
            display: flex; justify-content: center; align-items: flex-start;
            min-height: 100vh; padding: 40px 20px;
        }

        .super-container { width: 100%; max-width: 950px; animation: popIn 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards; }
        @keyframes popIn { from { opacity: 0; transform: scale(0.92) translateY(20px); } to { opacity: 1; transform: scale(1) translateY(0); } }

        /* HEADER */
        .header-bar {
            display: flex; justify-content: space-between; align-items: center;
            background: var(--accent-yellow);
            padding: 18px 26px; border-radius: 16px;
            border: var(--border-main);
            margin-bottom: 25px;
            box-shadow: var(--shadow-style);
        }
        .user-greeting { display: flex; align-items: center; gap: 15px; }
        .greeting-text h2 { font-size: 22px; color: var(--ink); font-family: 'Bangers', cursive; letter-spacing: 1px; }
        .greeting-text p { font-size: 12px; color: var(--ink); font-weight: 800; margin-top: 2px; text-transform: uppercase; }

        .avatar-wrapper {
            width: 55px; height: 55px; border-radius: 14px;
            border: var(--border-main); cursor: pointer; overflow: hidden; position: relative;
            background: var(--accent-poppy); box-shadow: 3px 3px 0px var(--ink);
        }
        .avatar-wrapper img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .avatar-overlay {
            position: absolute; inset: 0; background: rgba(0,0,0,0.7);
            display: flex; justify-content: center; align-items: center;
            color: #fff; font-size: 10px; opacity: 0; font-weight: 800; gap: 4px;
        }
        .avatar-wrapper:hover .avatar-overlay { opacity: 1; }

        .tools { display: flex; gap: 12px; align-items: center; }
        .digital-clock {
            background: var(--accent-sky); border: var(--border-main);
            padding: 8px 14px; border-radius: 12px;
            font-size: 14px; font-weight: 800; color: var(--ink);
            box-shadow: 3px 3px 0px var(--ink);
            display: flex; align-items: center; gap: 8px;
        }
        .theme-toggle {
            background: var(--paper); border: var(--border-main);
            width: 42px; height: 42px; border-radius: 12px; cursor: pointer;
            display: flex; justify-content: center; align-items: center;
            color: var(--ink); font-size: 16px; box-shadow: 3px 3px 0px var(--ink);
        }
        .theme-toggle:active { transform: translate(2px, 2px); box-shadow: 1px 1px 0px var(--ink); }

        /* GRID */
        .dashboard-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 25px; }
        @media (max-width: 768px) { .dashboard-grid { grid-template-columns: 1fr; } }

        /* PANEL */
        .panel {
            background: var(--paper); border-radius: 18px;
            border: var(--border-main); padding: 28px;
            box-shadow: var(--shadow-style); position: relative;
        }
        .panel.form-panel { background: var(--accent-lime); }
        .panel-title {
            font-size: 20px; margin-bottom: 22px; color: var(--ink);
            display: flex; align-items: center; gap: 10px;
            background: var(--accent-poppy); border: var(--border-main);
            padding: 8px 14px; border-radius: 10px;
            box-shadow: 3px 3px 0px var(--ink);
            text-transform: uppercase;
        }
        .panel-title i { font-size: 18px; }

        /* FORM */
        .form-group { margin-bottom: 18px; position: relative; }
        .form-group label {
            display: block; font-size: 12px; font-weight: 800;
            color: var(--ink); text-transform: uppercase;
            margin-bottom: 6px; letter-spacing: 0.5px;
            display: flex; align-items: center; gap: 6px;
        }
        .form-group input, .form-group select {
            width: 100%; padding: 13px 15px; font-size: 14px; font-weight: 700;
            color: var(--ink); border: var(--border-main); border-radius: 10px;
            background: var(--paper); outline: none;
            box-shadow: 3px 3px 0px var(--ink);
            transition: transform 0.1s, box-shadow 0.1s;
        }
        .form-group input:focus, .form-group select:focus {
            background: var(--accent-yellow);
            transform: translate(1px, 1px);
            box-shadow: 2px 2px 0px var(--ink);
        }

        .gps-tracker { position: absolute; right: 14px; top: 40px; display: flex; align-items: center; gap: 5px; }
        .gps-dot { width: 12px; height: 12px; background: var(--accent-poppy); border: 2px solid var(--ink); border-radius: 50%; animation: pulse 1s infinite alternate; }
        @keyframes pulse { from { transform: scale(0.8); } to { transform: scale(1.25); } }

        button.btn-submit {
            width: 100%; background: var(--accent-poppy); color: var(--ink);
            border: var(--border-main); padding: 16px;
            font-size: 16px; font-weight: 800; border-radius: 12px;
            cursor: pointer; margin-top: 10px;
            box-shadow: var(--shadow-style);
            text-transform: uppercase; letter-spacing: 1px;
            display: flex; align-items: center; justify-content: center; gap: 10px;
        }
        button.btn-submit:hover { transform: translate(3px, 3px); box-shadow: var(--shadow-hover); }

        /* LOADER */
        .loader-overlay {
            display: none; position: absolute; inset: 0;
            background: rgba(255, 255, 255, 0.95); border-radius: 14px; z-index: 10;
            flex-direction: column; justify-content: center; align-items: center; color: var(--ink);
        }
        .spinner { width: 45px; height: 45px; border: 5px solid var(--ink); border-top: 5px solid var(--accent-poppy); border-radius: 50%; animation: spin 0.8s linear infinite; margin-bottom: 15px; }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }

        /* TOAST */
        #toast {
            visibility: hidden; min-width: 280px;
            background-color: var(--accent-poppy); color: var(--ink);
            text-align: center; border: var(--border-main); border-radius: 12px;
            padding: 14px; position: fixed; z-index: 100;
            left: 50%; bottom: 30px; transform: translateX(-50%);
            font-weight: 800; box-shadow: var(--shadow-style);
            opacity: 0; transition: opacity 0.4s, bottom 0.4s;
            display: flex; align-items: center; justify-content: center; gap: 8px;
        }
        #toast.show { visibility: visible; opacity: 1; bottom: 50px; }

        /* ==================== STRUK INDOMARET THERMAL ==================== */
        .receipt-card {
            background: #f5f5f0;            /* kertas thermal abu tipis */
            color: #000;
            border: 1px dashed #888;
            padding: 16px 14px;
            position: relative;
            margin-top: 5px;
            box-shadow: 2px 2px 8px rgba(0,0,0,0.12);
            font-family: 'Courier New', Courier, monospace !important;
            line-height: 1.35;
            max-width: 320px; margin-left: auto; margin-right: auto;
        }
        .receipt-card * {
            font-family: 'Courier New', Courier, monospace !important;
            color: #000 !important;
            font-weight: bold;
        }
        .r-header { text-align: center; margin-bottom: 6px; }
        .r-header h3 { font-size: 14px; text-transform: uppercase; margin-bottom: 2px; letter-spacing: 0.5px; }
        .r-header p { font-size: 11px; margin: 1px 0; text-transform: uppercase; }
        .r-divider {
            border: none; height: 0; margin: 6px 0;
            color: #000; overflow: hidden; text-align: center;
            white-space: nowrap; font-size: 12px;
        }
        .r-divider::before {
            content: "--------------------------------";
            display: block; letter-spacing: 0;
        }
        .r-row { display: flex; justify-content: space-between; font-size: 12px; margin-bottom: 3px; text-transform: uppercase; }
        .r-row.total { font-size: 13px; margin: 4px 0; }
        .barcode {
            display: flex; justify-content: center; align-items: flex-end;
            margin: 12px 0 6px 0; height: 38px; gap: 1px;
        }
        .bar { background: #000 !important; height: 100%; }
        .b1 { width: 1px;} .b2 { width: 2px;} .b3 { width: 3px;} .b4 { width: 4px;}
        .barcode-num { text-align: center; font-size: 11px; letter-spacing: 2px; }

        /* EMPTY STATE */
        .empty-state {
            text-align: center; color: var(--ink);
            display: flex; flex-direction: column; justify-content: center; align-items: center;
            height: 100%; min-height: 300px;
            background: var(--accent-yellow); border: var(--border-main); border-radius: 14px;
            padding: 30px; box-shadow: 3px 3px 0px var(--ink);
        }
        .empty-state i { font-size: 55px; margin-bottom: 18px; color: var(--ink); }
        .empty-state h4 { font-family: 'Bangers', cursive; font-size: 22px; letter-spacing: 1.5px; margin-bottom: 6px;}

        /* BTN PRINT */
        .btn-print {
            background: var(--accent-sky); border: var(--border-main); color: var(--ink);
            width: 100%; padding: 14px; border-radius: 12px; margin-top: 20px;
            cursor: pointer; font-weight: 800;
            display: flex; justify-content: center; align-items: center; gap: 10px;
            box-shadow: var(--shadow-style); text-transform: uppercase; letter-spacing: 1px;
            font-family: 'Fredoka', sans-serif; font-size: 14px;
        }
        .btn-print:hover { transform: translate(3px, 3px); box-shadow: var(--shadow-hover); }

        .transaksi-count {
            text-align: center; font-size: 12px; margin-top: 18px; font-weight: 800;
            background: var(--ink); color: var(--accent-yellow) !important;
            padding: 8px 12px; border-radius: 8px; border: var(--border-main);
            display: flex; align-items: center; justify-content: center; gap: 8px;
        }

        @media print {
            body { background: #fff; color: #000; background-image: none; }
            .header-bar, .panel.form-panel, .btn-print, .panel-title, .transaksi-count { display: none !important; }
            .panel { box-shadow: none; border: none; padding: 0; background: transparent; }
            .super-container { max-width: 100%; }
            .receipt-card { border: none; box-shadow: none; padding: 0; background: #fff; }
        }
    </style>
</head>
<body>

<div id="toast"><i class="fas fa-triangle-exclamation"></i> Masukkan No HP yang benar (10-12 digit)</div>

<div class="super-container">
    <div class="header-bar">
        <div class="user-greeting">
            <div class="avatar-wrapper" onclick="document.getElementById('avatarInput').click()">
                <img id="avatarImage" src="ojek.png" onerror="this.src='https://cdn-icons-png.flaticon.com/512/3135/3135715.png'" alt="Profil">
                <div class="avatar-overlay"><i class="fas fa-camera"></i> GANTI</div>
                <input type="file" id="avatarInput" accept="image/*" style="display: none;" onchange="loadAvatar(event)">
            </div>
            <div class="greeting-text">
                <h2 id="greetText">Selamat Datang</h2>
                <p><i class="fas fa-bolt"></i> OJOL SUPER APP V2.0</p>
            </div>
        </div>
        <div class="tools">
            <div class="digital-clock" id="clock"><i class="fas fa-clock"></i> 00:00 WIB</div>
            <button class="theme-toggle" id="themeBtn" onclick="toggleTheme()" title="Ganti Tema"><i class="fas fa-sun"></i></button>
        </div>
    </div>

    <div class="dashboard-grid">

        <div class="panel form-panel">
            <div class="loader-overlay" id="loader">
                <div class="spinner"></div>
                <p style="font-weight: 800; text-transform: uppercase;">Memproses Rute Anime...</p>
            </div>

            <h3 class="panel-title"><i class="fas fa-map-location-dot"></i> Detail Perjalanan</h3>
            <form id="ojolForm" action="" method="POST" onsubmit="handleFormSubmit(event)">
                <div class="form-group">
                    <label><i class="fas fa-user"></i> Nama Pelanggan</label>
                    <input type="text" id="nama" name="Nama_Pelanggan" placeholder="Ketik nama Anda" required>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-phone"></i> Nomor HP</label>
                    <input type="number" id="no_hp" name="No_HP" placeholder="08xxxxxxxxxx" required>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-route"></i> Jarak Tempuh (KM)</label>
                    <input type="number" id="jarak" name="Jarak_Tempuh" step="0.1" placeholder="Contoh: 5.5" required>
                    <div class="gps-tracker"><div class="gps-dot"></div></div>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-ticket"></i> Kode Voucher (Opsional)</label>
                    <input type="text" id="voucher" name="Kode_Voucher" placeholder="HEMAT10 / HEMAT20">
                </div>
                <div class="dashboard-grid" style="gap: 15px; grid-template-columns: 1fr 1fr;">
                    <div class="form-group" style="margin-bottom: 0;">
                        <label><i class="fas fa-motorcycle"></i> Layanan</label>
                        <select name="Jenis_Layanan">
                            <option value="Goride Reguler">Goride Reguler</option>
                            <option value="Goride Prioritas">Goride Prioritas</option>
                            <option value="Gocar">Gocar</option>
                            <option value="Gocar XL">Gocar XL</option>
                            <option value="Gofood">Gofood</option>
                        </select>
                    </div>
                    <div class="form-group" style="margin-bottom: 0;">
                        <label><i class="fas fa-wallet"></i> Pembayaran</label>
                        <select name="Metode_Pembayaran">
                            <option value="cash">Uang Tunai</option>
                            <option value="ewallet">GoPay / E-Wallet</option>
                            <option value="transfer_bank">Transfer Bank</option>
                        </select>
                    </div>
                </div>

                <input type="hidden" name="hitung" value="1">
                <button type="submit" class="btn-submit"><i class="fas fa-rocket"></i> Hitung &amp; Pesan</button>
            </form>
        </div>

        <div class="panel result-panel">
            <h3 class="panel-title"><i class="fas fa-receipt"></i> Tiket &amp; Tagihan</h3>

            <?php
            // ==================== LOGIKAL PHP (TIDAK ADA YANG DIUBAH LOGIKANYA) ====================
            class User{ public $nama; protected $noHp; public function __construct($nama, $noHp) { $this->nama = $nama; $this->noHp = $noHp; } public function getNama() { return $this->nama; } }
            class Pelanggan extends User { public $poin; public function __construct($nama, $noHp, $poin) { parent::__construct($nama, $noHp); $this->poin = $poin; } public function tambahpoin($totalBayar) { $this->poin = ($totalBayar / 10000); return $this->poin; } }
            class Layanan { public $jenisLayanan; public $tarifPerKm; public $unitLayanan; public function __construct($jenisLayanan, $tarifPerKm, $unitLayanan){ $this->jenisLayanan = $jenisLayanan; $this->tarifPerKm = $tarifPerKm; $this->unitLayanan = $unitLayanan; } public function getTarif(){ return $this->tarifPerKm; } public function getJenis(){ return $this->jenisLayanan; } }
            class Voucher{ public $kodeVoucher; public $diskonPersen; public function __construct($kodeVoucher) { $this->kodeVoucher = $kodeVoucher; if ($kodeVoucher == "HEMAT10") { $this->diskonPersen = 10; } else if ($kodeVoucher == "HEMAT20") { $this->diskonPersen = 20; } else if ($kodeVoucher == "HEMAT30") { $this->diskonPersen = 30; } else { $this->diskonPersen = 0; } } public function hitungDiskon($subtotal) { return $subtotal * ($this->diskonPersen / 100); } }
            class Pembayaran { public function getmetode() { return "Metode Pembayaran Umum"; } }
            class Pembayaran1 extends Pembayaran{ public $ewallet; public $transferBank; public $cash; public $pilihanUser; public function __construct($ewallet, $transferBank, $cash, $pilihanUser) { $this->ewallet = $ewallet; $this->transferBank = $transferBank; $this->cash = $cash; $this->pilihanUser = $pilihanUser; } public function getmetode(){ if($this->pilihanUser == "ewallet"){ return "E-Wallet"; }else if($this->pilihanUser == "transfer_bank"){ return "Transfer Bank"; }else{ return "Cash"; } } public function getBiayaAdmin() { if($this->pilihanUser == "ewallet"){ return $this->ewallet; }else if($this->pilihanUser == "transfer_bank"){ return $this->transferBank; }else{ return $this->cash; } } }
            class Transaksi{ public $pelanggan; public $layanan; public $pembayaran; public $voucher; public $jarakTempuh; private static $totaltransaksi = 0; public function __construct($pelanggan, $layanan, $pembayaran, $voucher, $jarakTempuh){ $this->pelanggan = $pelanggan; $this->layanan = $layanan; $this->pembayaran = $pembayaran; $this->voucher = $voucher; $this->jarakTempuh = $jarakTempuh; self::$totaltransaksi++; } public static function gettotaltransaksi(){ return self::$totaltransaksi; } public function hitungSubtotal(){ return $this->jarakTempuh * $this->layanan->getTarif(); } public function hitungDiskonMember(){ $subtotal = $this->hitungSubtotal(); if($subtotal > 50000){ return $subtotal * 0.05; } return 0; } public function hitungDiskonVoucher(){ if ($this->voucher != null) { return $this->voucher->hitungDiskon($this->hitungSubtotal()); } return 0; } public function hitungTotal(){ return $this->hitungSubtotal() - $this->hitungDiskonMember() - $this->hitungDiskonVoucher() + $this->pembayaran->getBiayaAdmin(); } }

            // PROSES JIKA FORM DI SUBMIT
            if (isset($_POST['hitung']) && strlen($_POST['No_HP']) >= 10 && strlen($_POST['No_HP']) <= 12) {
                $tarifLayanan = 0;
                if ($_POST['Jenis_Layanan'] == "Goride Reguler"){ $tarifLayanan = 2500; }
                if ($_POST['Jenis_Layanan'] == "Goride Prioritas"){ $tarifLayanan = 3000; }
                if ($_POST['Jenis_Layanan'] == "Gocar"){ $tarifLayanan = 4500; }
                if ($_POST['Jenis_Layanan'] == "Gocar XL"){ $tarifLayanan = 6000; }
                if ($_POST['Jenis_Layanan'] == "Gofood"){ $tarifLayanan = 2000; }

                $objPelanggan = new Pelanggan($_POST['Nama_Pelanggan'], $_POST['No_HP'], 0);
                $objLayanan   = new Layanan($_POST['Jenis_Layanan'], $tarifLayanan, "Unit 1");
                $objVoucher   = new Voucher($_POST['Kode_Voucher']);
                $objPembayaran = new Pembayaran1(1000, 2500, 0, $_POST['Metode_Pembayaran']);
                $hasil = new Transaksi($objPelanggan, $objLayanan, $objPembayaran, $objVoucher, $_POST['Jarak_Tempuh']);

                $trxNo   = rand(10000,99999);
                $barcode = str_pad(rand(0, 999999999999), 12, '0', STR_PAD_LEFT);
            ?>
                <div class="receipt-card">
                    <div class="r-header">
                        <h3>INDOMARET OJOLTAMA</h3>
                        <p>JL. RAYA ANIME NO. 2026</p>
                        <p>JAKARTA - INDONESIA</p>
                        <p>NPWP: 01.234.567.8-999.000</p>
                    </div>

                    <div class="r-divider"></div>

                    <div class="r-row"><span>BON#</span><span>TRX-<?php echo $trxNo; ?></span></div>
                    <div class="r-row"><span>TGL</span><span><?php echo date('d-m-y'); ?></span></div>
                    <div class="r-row"><span>JAM</span><span><?php echo date('H:i:s'); ?></span></div>
                    <div class="r-row"><span>KASIR</span><span>BOT-ANIME</span></div>

                    <div class="r-divider"></div>

                    <div class="r-row"><span>PELANGGAN</span><span><?php echo strtoupper($hasil->pelanggan->getNama()); ?></span></div>
                    <div class="r-row"><span>LAYANAN</span><span><?php echo strtoupper($hasil->layanan->getJenis()); ?></span></div>
                    <div class="r-row"><span>BAYAR</span><span><?php echo strtoupper($hasil->pembayaran->getmetode()); ?></span></div>

                    <div class="r-divider"></div>

                    <div class="r-row">
                        <span>TARIF (<?php echo $hasil->jarakTempuh; ?> KM)</span>
                        <span>Rp<?php echo number_format($hasil->hitungSubtotal(), 0, ',', '.'); ?></span>
                    </div>
                    <div class="r-row">
                        <span>BIAYA ADMIN</span>
                        <span>Rp<?php echo number_format($hasil->pembayaran->getBiayaAdmin(), 0, ',', '.'); ?></span>
                    </div>

                    <?php if($hasil->hitungDiskonMember() > 0): ?>
                    <div class="r-row">
                        <span>DISC JARAK 5%</span>
                        <span>-Rp<?php echo number_format($hasil->hitungDiskonMember(), 0, ',', '.'); ?></span>
                    </div>
                    <?php endif; ?>

                    <?php if($hasil->hitungDiskonVoucher() > 0): ?>
                    <div class="r-row">
                        <span>PROMO <?php echo strtoupper($_POST['Kode_Voucher']); ?></span>
                        <span>-Rp<?php echo number_format($hasil->hitungDiskonVoucher(), 0, ',', '.'); ?></span>
                    </div>
                    <?php endif; ?>

                    <div class="r-divider"></div>

                    <div class="r-row total">
                        <span>TOTAL BAYAR</span>
                        <span>Rp<?php echo number_format($hasil->hitungTotal(), 0, ',', '.'); ?></span>
                    </div>

                    <div class="r-divider"></div>

                    <div class="r-row">
                        <span>REWARD POIN</span>
                        <span>+<?php echo $hasil->pelanggan->tambahpoin($hasil->hitungTotal()); ?> POIN</span>
                    </div>

                    <div class="r-divider"></div>

                    <div class="r-header" style="margin-top: 10px;">
                        <p>LAYANAN KONSUMEN</p>
                        <p>SMS/WA: 08123456789</p>
                        <p>KRITIK SARAN: 1500280</p>
                        <p style="margin-top: 8px;">*** TERIMA KASIH ***</p>
                        <p>*** SELAMAT BELANJA ***</p>
                    </div>

                    <div class="barcode">
                        <div class="bar b1"></div><div class="bar b3"></div><div class="bar b2"></div><div class="bar b4"></div><div class="bar b1"></div><div class="bar b4"></div><div class="bar b2"></div><div class="bar b1"></div><div class="bar b3"></div><div class="bar b4"></div><div class="bar b1"></div><div class="bar b2"></div><div class="bar b3"></div><div class="bar b1"></div><div class="bar b4"></div><div class="bar b2"></div><div class="bar b3"></div><div class="bar b1"></div><div class="bar b2"></div><div class="bar b4"></div><div class="bar b1"></div><div class="bar b3"></div>
                    </div>
                    <div class="barcode-num"><?php echo $barcode; ?></div>
                </div>

                <button class="btn-print" onclick="window.print()"><i class="fas fa-print"></i> Cetak Struk</button>

            <?php
            } else {
                if(isset($_POST['hitung'])) {
                    echo "<script>document.addEventListener('DOMContentLoaded', function() { showToast('Gagal: No HP harus 10-12 digit!'); });</script>";
                }
            ?>
                <div class="empty-state">
                    <i class="fas fa-motorcycle"></i>
                    <h4>BELUM ADA TAGIHAN</h4>
                    <p style="font-size: 13px; margin-top: 5px; font-weight: 700;">Silakan isi formulir rute untuk mencetak struk kasir Anda.</p>
                </div>
            <?php } ?>

            <?php if(isset($hasil)) { ?>
                <p class="transaksi-count"><i class="fas fa-database"></i> TOTAL HISTORI TRANSAKSI SERVER: <?php echo Transaksi::gettotaltransaksi(); ?></p>
            <?php } ?>
        </div>
    </div>
</div>

<script>
    // 1. Waktu & Sapaan
    function updateTimeAndGreeting() {
        const now = new Date();
        const hour = now.getHours();
        const timeString = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
        document.getElementById('clock').innerHTML = '<i class="fas fa-clock"></i> ' + timeString + " WIB";

        let greeting = "Selamat Malam";
        if (hour >= 5 && hour < 11) greeting = "Selamat Pagi";
        else if (hour >= 11 && hour < 15) greeting = "Selamat Siang";
        else if (hour >= 15 && hour < 18) greeting = "Selamat Sore";
        document.getElementById('greetText').innerText = greeting + "!";
    }
    setInterval(updateTimeAndGreeting, 60000);
    updateTimeAndGreeting();

    // 2. Toast
    function showToast(message) {
        const toast = document.getElementById("toast");
        toast.innerHTML = '<i class="fas fa-triangle-exclamation"></i> ' + message;
        toast.className = "show";
        setTimeout(function(){ toast.className = toast.className.replace("show", ""); }, 3000);
    }

    // 3. Submit + Loader
    function handleFormSubmit(event) {
        event.preventDefault();
        const noHp = document.getElementById('no_hp').value;
        if (noHp.length < 10 || noHp.length > 12) {
            showToast('No HP Tidak Valid (Harus 10-12 digit)');
            return false;
        }
        document.getElementById('loader').style.display = 'flex';
        setTimeout(() => { document.getElementById('ojolForm').submit(); }, 1200);
    }

    // 4. Avatar
    function loadAvatar(event) {
        const output = document.getElementById('avatarImage');
        output.src = URL.createObjectURL(event.target.files[0]);
        output.onload = function() { URL.revokeObjectURL(output.src); }
    }

    // 5. Theme Toggle
    function toggleTheme() {
        const body = document.body;
        const btn = document.getElementById('themeBtn');
        body.classList.toggle('light-theme');
        if(body.classList.contains('light-theme')) {
            btn.innerHTML = '<i class="fas fa-moon"></i>';
            localStorage.setItem('anime-theme', 'light');
        } else {
            btn.innerHTML = '<i class="fas fa-sun"></i>';
            localStorage.setItem('anime-theme', 'dark');
        }
    }

    window.onload = function() {
        if(localStorage.getItem('anime-theme') === 'light') {
            document.body.classList.add('light-theme');
            document.getElementById('themeBtn').innerHTML = '<i class="fas fa-moon"></i>';
        }
        if(window.innerWidth < 768 && document.querySelector('.receipt-card')) {
            document.querySelector('.result-panel').scrollIntoView({ behavior: 'smooth' });
        }
    }
</script>
</body>
</html>
