<?php

class User {
    public $nama;
    protected $noHp;

    public function __construct($nama, $noHp) {
        $this->nama = $nama;
        $this->noHp = $noHp;
    }

    public function getNama() {
        return $this->nama;
    }
}

class Pelanggan extends User {
    public $poin;

    public function __construct($nama, $noHp, $poin) {
        parent::__construct($nama, $noHp);
        $this->poin = $poin;
    }

    public function tambahpoin($totalBayar) {
        $this->poin = ($totalBayar / 10000);
        return $this->poin;
    }
}

class Layanan {
    public $jenisLayanan;
    public $tarifPerKm;
    public $unitLayanan;

    public function __construct($jenisLayanan, $tarifPerKm, $unitLayanan) {
        $this->jenisLayanan = $jenisLayanan;
        $this->tarifPerKm = $tarifPerKm;
        $this->unitLayanan = $unitLayanan;
    }

    public function getTarif() {
        return $this->tarifPerKm;
    }

    public function getJenis() {
        return $this->jenisLayanan;
    }
}

class Voucher {
    public $kodeVoucher;
    public $diskonPersen;

    public function __construct($kodeVoucher) {
        $this->kodeVoucher = $kodeVoucher;
        if ($kodeVoucher == "HEMAT10") {
            $this->diskonPersen = 10;
        } else if ($kodeVoucher == "HEMAT20") {
            $this->diskonPersen = 20;
        } else if ($kodeVoucher == "HEMAT30") {
            $this->diskonPersen = 30;
        } else {
            $this->diskonPersen = 0;
        }
    }

    public function hitungDiskon($subtotal) {
        return $subtotal * ($this->diskonPersen / 100);
    }
}

class Pembayaran {
    public function getmetode() {
        return "Metode Pembayaran Umum";
    }
}

class Pembayaran1 extends Pembayaran {
    public $ewallet;
    public $transferBank;
    public $cash;
    public $pilihanUser;

    public function __construct($ewallet, $transferBank, $cash, $pilihanUser) {
        $this->ewallet = $ewallet;
        $this->transferBank = $transferBank;
        $this->cash = $cash;
        $this->pilihanUser = $pilihanUser;
    }

    public function getmetode() {
        if ($this->pilihanUser == "ewallet") {
            return "E-Wallet";
        } else if ($this->pilihanUser == "transfer_bank") {
            return "Transfer Bank";
        } else {
            return "Cash";
        }
    }

    public function getBiayaAdmin() {
        if ($this->pilihanUser == "ewallet") {
            return $this->ewallet;
        } else if ($this->pilihanUser == "transfer_bank") {
            return $this->transferBank;
        } else {
            return $this->cash;
        }
    }
}

class Transaksi {
    public $pelanggan;
    public $layanan;
    public $pembayaran;
    public $voucher;
    public $jarakTempuh;
    private static $totaltransaksi = 0;

    public function __construct($pelanggan, $layanan, $pembayaran, $voucher, $jarakTempuh) {
        $this->pelanggan = $pelanggan;
        $this->layanan = $layanan;
        $this->pembayaran = $pembayaran;
        $this->voucher = $voucher;
        $this->jarakTempuh = $jarakTempuh;
        self::$totaltransaksi++;
    }

    public static function gettotaltransaksi() {
        return self::$totaltransaksi;
    }

    public function hitungSubtotal() {
        return $this->jarakTempuh * $this->layanan->getTarif();
    }

    public function hitungDiskonMember() {
        $subtotal = $this->hitungSubtotal();
        if ($subtotal > 50000) {
            return $subtotal * 0.05;
        }
        return 0;
    }

    public function hitungDiskonVoucher() {
        if ($this->voucher != null) {
            return $this->voucher->hitungDiskon($this->hitungSubtotal());
        }
        return 0;
    }

    public function hitungTotal() {
        return $this->hitungSubtotal() - $this->hitungDiskonMember() - $this->hitungDiskonVoucher() + $this->pembayaran->getBiayaAdmin();
    }
}

?>
