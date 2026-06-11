<?php
    class User{
        public $nama;
        private $noHp;

        public function getNama(){
            return $this->nama;
        }
        
        public function getStatus(){
            return "Member";
        }
        
        public function getNoHp(){
            return $this->noHp;
        }
        public function setNoHp($noHp){
            if (strlen($noHp) >= 10) $this->noHp = $noHp;
        }
    }

    class Pelanggan extends User{
        private $poin = 0;

        public function getStatus(){
            return "Member";
        }

        public function getPoin(){
            return $this->poin;
        }

        public function tambahPoin($poin){
            $this->poin += $poin;
        }
    }

    interface PembayaranInterface{
        public function getMetode();
        public function getBiayaAdmin();
    }

    class Ewallet implements PembayaranInterface{
        public function getMetode(){
            return "Ewallet";
        }

        public function getBiayaAdmin(){
            return 1000;
        }
    }

    class TransferBank implements PembayaranInterface {
        public function getMetode() { return "Transfer Bank"; }
        public function getBiayaAdmin() { return 2500; }
    }

    class Cash implements PembayaranInterface {
        public function getMetode() { return "Cash"; }
        public function getBiayaAdmin() { return 0; }
    }

    class Layanan{
        private $jenis;
        private $tarif;
        private static $daftarLayanan = [
            "Goride Reguler" => 2500, "Goride Prioritas" => 3000,
            "Gocar" => 4500, "Gocar XL" => 6000, "Gofood" => 2000
        ];

        public function __construct($jenis) {
            if (isset(self::$daftarLayanan[$jenis])) {
                $this->jenis = $jenis;
                $this->tarif = self::$daftarLayanan[$jenis];
            } else {
                throw new Exception("Layanan tidak valid");
            }
        }

        public function getTarif(){
            return $this->tarif;
        }

        public function getJenisLayanan(){
            return $this->jenis;
        }

        public static function getDaftarLayanan(){
            return self::$daftarLayanan;
        }
    }

    class Voucher{
        private $kode;
        private $diskon;
        private static $daftarVoucher = [
            "HEMAT10" => 10, "HEMAT20" => 20, "HEMAT30" => 30
        ];

        public function __construct($kode){
            if (isset(self::$daftarVoucher[$kode])){
                $this->kode = $kode;
                $this->diskon = self::$daftarVoucher[$kode];
            }else{
                return"Voucher tidak valid";
            }
        }

        public function getKode(){
            return $this->kode;
        }
        
        public function getDiskon(){
            return $this->diskon;
        }

        public function hitungDiskon($subtotal){
            return ($subtotal * $this->diskon) / 100;
        }

        public static function getDaftarVoucher() { return self::$daftarVoucher; }
    }

    class Transaksi{
        private $pelanggan, $layanan, $pembayaran, $voucher, $jarakTempuh;
        private static $totalTransaksi = 0;

        public function __construct($pelanggan, $layanan, $pembayaran, $jarakTempuh, $voucher = null) {
            if (strlen($pelanggan->getNama()) == 0){
                return"Nama tidak boleh kosong";
            }
            if ($jarakTempuh <= 0){
                return"Jarak harus lebih dari 0";
            }

            $this->pelanggan = $pelanggan;
            $this->layanan = $layanan;
            $this->pembayaran = $pembayaran;
            $this->jarakTempuh = $jarakTempuh;
            $this->voucher = $voucher;
            
            self::$totalTransaksi++;
        }

        public function hitungSubtotal(){
            return $this->jarakTempuh * $this->layanan->getTarif();
        }
        
        public function hitungDiskonMember(){
            $subtotal = $this->hitungSubtotal();
            return $subtotal > 50000 ? ($subtotal * 5) / 100 : 0;
        }

        public function hitungDiskonVoucher(){
            return $this->voucher ? $this->voucher->hitungDiskon($this->hitungSubtotal()) : 0;
        }

        public function hitungBiayaAdmin(){
            return $this->pembayaran->getBiayaAdmin();
        }

        public function hitungTotal(){
            return $this->hitungSubtotal() - $this->hitungDiskonMember() - $this->hitungDiskonVoucher() + $this->hitungBiayaAdmin();
        }

        public function getPelanggan(){
            return $this->pelanggan;
        }

        public function getLayanan(){
            return $this->layanan;
        }
        
        public function getPembayaran(){
            return $this->pembayaran;
        }

        public function getJarakTempuh(){
            return $this->jarakTempuh;
        }
        
        public static function getTotalTransaksi(){
            return self::$totalTransaksi;
        }
    }
?>
<!DOCTYPE html>
<html>
<head>
    <link href="https" rel="stylesheet">
    <title>Aplikasi Transaksi GO</title>
    <style>
        body{
            font-family: Chunky Playful, sans-serif;
            background: #FFAFBD;
            background: -webkit-linear-gradient(to right, #ffc3a0, #FFAFBD);
            background: linear-gradient(to right, #ffc3a0, #FFAFBD);
            margin: 0;
            padding: 20px;
        }

        @keyframes kedipPink {
        0%, 100% {
            color: #ff69b4;
            opacity: 1;
        }
        50% {
            color: #ff0088c3;
            opacity: 0;
        }
}

        .judul-kedip {
            animation: kedipPink 1.5s infinite;
        }


        .container {
            max-width: 800px;
            margin: auto;
            background-color: #fff;
            padding: 35px 30px;
            border-radius: 15px;
            box-shadow: 0 8px 32px rgba(255, 111, 145, 0.15);
        }

        .header {
            text-align: center;
            margin-bottom: 35px;
            font-size: 28px;
            font-weight: 700;
            font-family: 'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif, sans-serif;
            letter-spacing: 1px;
        }

        .form-section, .result-section {
            margin-bottom: 30px;
        }

       button {
            background: linear-gradient(135deg, #FF85A2 0%, #FF4D79 100%); /* Warna pink yang lebih cerah */
            color: #fff;
            border: none;
            padding: 14px 35px;
            border-radius: 10px;
            cursor: pointer;
            display: block;
            margin: 25px auto 0;
            font-size: 16px;
            font-weight: 600;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            animation: pulse 2s infinite; 
}

        button:hover {
            transform: translateY(-3px);
            background: linear-gradient(135deg, #FF6B8B 0%, #FF2E5B 100%);
            box-shadow: 0 8px 25px rgba(255, 77, 121, 0.5);
            animation: none;
        }

        button:active {
            transform: translateY(-1px);
            box-shadow: 0 4px 10px rgba(255, 77, 121, 0.4);
        }

        @keyframes pulse {
            0% {
                box-shadow: 0 4px 15px rgba(255, 133, 162, 0.4);
            }
            50% {
                box-shadow: 0 4px 25px rgba(255, 77, 121, 0.7);
            }
            100% {
                box-shadow: 0 4px 15px rgba(255, 133, 162, 0.4);
            }
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
            font-size: 15px;
            letter-spacing: 0.3px;
        }

        .input, select {
            width: 100%;
            padding: 14px 16px;
            margin-top: 0;
            border: 2px solid #f0f0f0;
            border-radius: 10px;
            font-size: 15px;
            color: #333;
            background-color: #fafafa;
            outline: none;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-sizing: border-box;
            font-family: inherit;
        }

        .input:hover, select:hover {
            border-color: #FFB3C6;
            background-color: #fff;
            box-shadow: 0 4px 12px rgba(255, 175, 189, 0.15);
        }

        .input:focus, select:focus {
            border-color: #FF6F91;
            background-color: #fff;
            box-shadow: 0 0 0 4px rgba(255, 111, 145, 0.1), 0 4px 12px rgba(255, 111, 145, 0.2);
        }

        .input::placeholder {
            color: #b0b0b0;
            font-weight: 400;
        }

        select {
            appearance: none;
            cursor: pointer;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath fill='%23FF6F91' d='M1 1l5 5 5-5'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 14px center;
            padding-right: 40px;
        }

        select:hover {
            border-color: #FFB3C6;
        }

        select:focus {
            border-color: #FF6F91;
        }

        .result-box {
            background: linear-gradient(135deg, #fff 0%, #fff5f7 100%);
            padding: 20px;
            border-radius: 12px;
            border: 2px solid #FFE0E8;
            box-shadow: 0 4px 15px rgba(255, 175, 189, 0.1);
        }

        .ktk-input {
            width: 100%;
            padding: 12px 15px;
            background-color: #f7f9fc;
            border: none;
            border-bottom: 2px solid #cbd5e1;
            border-radius: 8px 8px 0 0;
            font-size: 16px;
            color: #334155;
            outline: none;
            transition: all 0.3s ease;
            box-sizing: border-box;
        }

        .ktk-input:focus {
            background-color: #ffffff;
            border-bottom: 2px solid #3b82f6;
            box-shadow: 0 2px 0 rgba(59, 130, 246, 0.2);
        }

        .ktk-input::placeholder {
            color: #94a3b8;
        }
        .result-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            padding: 8px 0;
            align-items: center;
        }

        .label {
            font-weight: 700;
            color: #2c3e50;
            font-size: 15px;
        }

        .value {
            color: #34495e;
            font-size: 15px;
            font-weight: 500;
        }

        .divider {
            height: 2px;
            background: linear-gradient(to right, #FFB3C6, #FFE0E8, #FFB3C6);
            margin: 18px 0;
        }

        .total-section {
            background: linear-gradient(135deg, #FF6F91 0%, #FF5577 100%);
            color: #fff;
            padding: 18px;
            border-radius: 10px;
            text-align: center;
            margin-top: 15px;
            box-shadow: 0 4px 15px rgba(255, 111, 145, 0.2);
        }

        .total-row {
            font-size: 18px;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .error {
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a52 100%);
            color: #fff;
            padding: 15px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(255, 107, 107, 0.2);
            font-weight: 600;
        }

        img{
            width: 300px;
            height: auto;
            margin-top: auto;
            border-radius: 50%;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1 class="judul-kedip">OJOL OJEK ONLINE</h1>
            <img src="gojek.png" alt="Logo Gojek" >
        </div>
        
        <div class="content">
            <div class="form-section">
                <form method="POST">
                    <div class="ktk-input">
                    <div class="form-group">
                        <label>Nama Pelanggan</label>
                        <input type="text" name="nama" required>
                    </div>
                    <div class="form-group">
                        <label>No HP (Minimal 10 digit)</label>
                        <input type="text" name="noHp" required minlength="10">
                    </div>
                    <div class="form-group">
                        <label>Jarak Tempuh (KM)</label>
                        <input type="number" name="jarak" step="0.1" required min="0">
                    </div> 
                    </div>
                    <div class="form-group">
                        <label>Jenis Layanan</label>
                        <select name="layanan" required>
                            <option value="">Pilih Layanan</option>
                            <option value="Goride Reguler">Goride Reguler</option>
                            <option value="Goride Prioritas">Goride Prioritas</option>
                            <option value="Gocar">Gocar</option>
                            <option value="Gocar XL">Gocar XL</option>
                            <option value="Gofood">Gofood</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Metode Pembayaran</label>
                        <select name="pembayaran" required>
                            <option value="">Pilih Metode</option>
                            <option value="Ewallet">Ewallet (Biaya Admin: Rp.1.000)</option>
                            <option value="TransferBank">Transfer Bank (Biaya Admin: Rp.2.500)</option>
                            <option value="Cash">Cash (Biaya Admin: Rp.0)</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Voucher (Opsional)</label>
                        <select name="voucher">
                            <option value="">Tidak Menggunakan Voucher</option>
                            <option value="HEMAT10">HEMAT10 = Diskon 10%</option>
                            <option value="HEMAT20">HEMAT20 = Diskon 20%</option>
                            <option value="HEMAT30">HEMAT30 = Diskon 30%</option>
                        </select>
                    </div>
                    <button type="submit" name="hitung">Hitung Biaya</button>
                </form>
            </div>
            <div class="result-section">
                <?php
                if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['hitung'])):
                    try {
                        $nama = trim($_POST['nama']);
                        $noHp = trim($_POST['noHp']);
                        $jarak = floatval($_POST['jarak']);
                        $jenisLayanan = $_POST['layanan'];
                        $metodePembayaran = $_POST['pembayaran'];
                        $kodeVoucher = $_POST['voucher'];

                        if (empty($nama)) throw new Exception("Nama tidak boleh kosong");
                        if (strlen($noHp) < 10) throw new Exception("Nomor HP minimal 10 digit");
                        if ($jarak <= 0) throw new Exception("Jarak harus lebih dari 0");

                        $pelanggan = new Pelanggan();
                        $pelanggan->nama = $nama;
                        $pelanggan->setNoHp($noHp);

                        $layanan = new Layanan($jenisLayanan);

                        $pembayaran = match($metodePembayaran) {
                            "Ewallet" => new Ewallet(),
                            "TransferBank" => new TransferBank(),
                            default => new Cash()
                        };

                        $voucher = !empty($kodeVoucher) ? new Voucher($kodeVoucher) : null;
                        $transaksi = new Transaksi($pelanggan, $layanan, $pembayaran, $jarak, $voucher);

                        $subtotal = $transaksi->hitungSubtotal();
                        $diskonMember = $transaksi->hitungDiskonMember();
                        $diskonVoucher = $transaksi->hitungDiskonVoucher();
                        $biayaAdmin = $transaksi->hitungBiayaAdmin();
                        $total = $transaksi->hitungTotal();
                        
                        $poinTambah = intdiv($subtotal, 10000);
                        $pelanggan->tambahPoin($poinTambah);
                ?>
                        <div class="result-box">
                            <div class="result-row"><span class="label">Nama Pelanggan:</span> <span class="value"><?= htmlspecialchars($pelanggan->getNama()) ?></span></div>
                            <div class="result-row"><span class="label">Status:</span> <span class="value"><?= $pelanggan->getStatus() ?></span></div>
                            <div class="divider"></div>
                            <div class="result-row"><span class="label">Layanan:</span> <span class="value"><?= $layanan->getJenisLayanan() ?></span></div>
                            <div class="result-row"><span class="label">Jarak:</span> <span class="value"><?= $jarak ?> KM</span></div>
                            <div class="result-row"><span class="label">Tarif/KM:</span> <span class="value">Rp.<?= number_format($layanan->getTarif(), 0, ',', '.') ?></span></div>
                            <div class="divider"></div>
                            <div class="result-row"><span class="label">Subtotal:</span> <span class="value">Rp.<?= number_format($subtotal, 0, ',', '.') ?></span></div>
                            
                            <?php if ($diskonMember > 0): ?>
                                <div class="result-row"><span class="label">Diskon Member 5%:</span> <span class="value">-Rp.<?= number_format($diskonMember, 0, ',', '.') ?></span></div>
                            <?php endif; ?>

                            <?php if ($diskonVoucher > 0): ?>
                                <div class="result-row"><span class="label">Diskon Voucher <?= $kodeVoucher ?>:</span> <span class="value">-Rp.<?= number_format($diskonVoucher, 0, ',', '.') ?></span></div>
                            <?php endif; ?>

                            <?php if ($biayaAdmin > 0): ?>
                                <div class="result-row"><span class="label">Biaya Admin (<?= $pembayaran->getMetode() ?>):</span> <span class="value">+Rp.<?= number_format($biayaAdmin, 0, ',', '.') ?></span></div>
                            <?php endif; ?>

                            <div class="total-section">
                                <div class="total-row"><span>Total Bayar:</span> <span>Rp.<?= number_format($total, 0, ',', '.') ?></span></div>
                            </div>
                            <div class="result-row" style="margin-top: 15px; padding-top: 15px; border-top: 1px solid #ddd;">
                                <span class="label">Poin Diperoleh:</span> <span class="value">+<?= $poinTambah ?> Poin</span>
                            </div>
                            <div class="result-row"><span class="label">Total Poin:</span> <span class="value"><?= $pelanggan->getPoin() ?> Poin</span></div>
                        </div>
                <?php
                    } catch (Exception $e) {
                ?>
                        <div class="error"><strong>Error:</strong> <?= $e->getMessage() ?></div>
                <?php
                    }
                endif;
                ?>
            </div>
        </div>
    </div>
</body>
</html>