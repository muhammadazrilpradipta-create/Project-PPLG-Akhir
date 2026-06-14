<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project Assessment - Ojek Online</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php 
class User {
    public $nama;
    public $noHP;

    public function __construct($nama, $noHP) {
        $this->nama = $nama;
        $this->setnoHP($noHP); 
    }

    public function setNama($nama) {
        $this->nama = $nama;
    }

    public function getNama() {
        return $this->nama;
    }
    
    public function getStatus() {
        return "User";
    }

    public function setnoHP($noHP) {
        if (strlen($noHP) < 10 || !is_numeric($noHP)) {
            throw new Exception("Nomor HP harus berupa angka dan minimal 10 Digit!");
        }
        $this->noHP = $noHP;
    }
}

class Pelanggan extends User {
    public $poin;

    public function __construct($nama, $noHP, $poin = 1) {
        parent::__construct($nama, $noHP);
        $this->poin = $poin;
    }

    public function getStatus() {
        return "Member";
    }

    public function tambahPoin() {
        $this->poin++;
    }
}

class Layanan {
    public $layanan;
    public $tarif;

    public function __construct($layanan) {
        $this->layanan = $layanan;
        $this->DaftarLayanan($layanan);
    }

    public function DaftarLayanan($layanan) {
        if ($layanan == "GoRide Reguler") {
            $this->tarif = 2500;
        } else if ($layanan == "GoRide Prioritas") {
            $this->tarif = 3000;
        } else if ($layanan == "GoCar") {
            $this->tarif = 4500;
        } else if ($layanan == "GoCar XL") {
            $this->tarif = 6000;
        } else if ($layanan == "GoFood") {
            $this->tarif = 2000;
        } else {
            $this->tarif = 0;
        }
    }

    public function getTarif() {
        return $this->tarif;
    }

    public function getLayanan() {
        return $this->layanan;
    }
}

class Voucher {
    public $kodeVoucher;
    public $diskonPersen;

    public function __construct($kodeVoucher = "") {
        $this->kodeVoucher = strtoupper(trim($kodeVoucher));

        if ($this->kodeVoucher == "HEMAT10") {
            $this->diskonPersen = 10;
        } elseif ($this->kodeVoucher == "HEMAT20") {
            $this->diskonPersen = 20;
        } elseif ($this->kodeVoucher == "HEMAT30") {
            $this->diskonPersen = 30;
        } else {
            $this->diskonPersen = 0;
        }
    }

    public function hitungDiskon($subtotal) {
        return ($subtotal * $this->diskonPersen) / 100;
    }
}

class Pembayaran {
    public function getMetode() { 
        return "Pembayaran"; 
    }
    public function getBiayaAdmin() {
         return 0; 
    }
}

class Ewallet extends Pembayaran {
    public function getMetode() { 
        return "Ewallet"; 
    }
    public function getBiayaAdmin() { 
        return 1000; 
    }
}

class TransferBank extends Pembayaran {
    public function getMetode() { 
        return "Transfer Bank"; 
    }
    public function getBiayaAdmin() { 
        return 2500; 
    }
}

class Cash extends Pembayaran {
    public function getMetode() { 
        return "Cash"; 
    }
    public function getBiayaAdmin() { 
        return 0; 
    }
}

class Transaksi {
    public $pelanggan;
    public $layanan;
    public $pembayaran;
    public $voucher;
    public $jarakTempuh;

    private static $totalTransaksi = 0;

    public function __construct($pelanggan, $layanan, $pembayaran, $voucher, $jarakTempuh) {
        $this->pelanggan = $pelanggan;
        $this->layanan = $layanan;
        $this->pembayaran = $pembayaran;
        $this->voucher = $voucher;
        $this->jarakTempuh = $jarakTempuh;

        self::$totalTransaksi++;
    }

    public function HitungSubtotal(){
        return $this->jarakTempuh * $this->layanan->getTarif();
    }
    public function HitungDiskon(){
        return $this->voucher->hitungDiskon($this->HitungSubtotal());
    }
    public function HitungBiayaAdmin(){
        return $this->pembayaran->getBiayaAdmin();
    }
    public function HitungTotal(){
        return $this->HitungSubtotal() - $this->HitungDiskon() + $this->HitungBiayaAdmin();
    }
    
    public static function getTotalTransaksi() {
        return self::$totalTransaksi;
    }
}
?>

<div class="container">
    <h2>Tukang Ojek Pengkolan</h2>
    <form method="POST">
        <label for="nama">Nama Pengguna</label>
        <input type="text" id="nama" name="nama" placeholder="Masukkan nama" required>
        
        <label for="nomor">No Handphone</label>
        <input type="number" id="nomor" name="nomor" required>
        
        <label for="km">Jarak Tempuh (KM)</label>
        <input type="number" id="km" step="1" name="km" required>
        
        <label for="option">Jenis Layanan</label>
        <select id="option" name="option">
            <option value="GoRide Reguler">GoRide Reguler</option>
            <option value="GoRide Prioritas">GoRide Prioritas</option>
            <option value="GoCar">GoCar</option>
            <option value="GoCar XL">GoCar XL</option>
            <option value="GoFood">GoFood</option>
        </select>

        <label for="pembayaran">Metode Pembayaran</label>
        <select id="pembayaran" name="pembayaran">
            <option value="Cash">Cash (Admin Rp0)</option>
            <option value="Ewallet">E-Wallet (Admin Rp1.000)</option>
            <option value="TransferBank">Transfer Bank (Admin Rp2.500)</option>
        </select>

        <label for="voucher">Kode Voucher</label>
        <input type="text" id="voucher" name="voucher">

        <button type="submit" name="submit">Hitung Biaya Total</button>
    </form>
</div>

<?php 
if (isset($_POST['submit'])) {
    $inputNama = trim($_POST['nama']);
    $inputNomor = trim($_POST['nomor']);
    $inputKm = intval($_POST['km']);
    $inputLayanan = $_POST['option'];
    $inputMetode = $_POST['pembayaran'];
    $inputVoucher = $_POST['voucher'];

    $errors = [];

    
    if (strlen($inputNomor) < 10 || strlen($inputNomor) > 12 || !is_numeric($inputNomor)) {
            $errors[] = "Nomor Hp harus diantara 10 sampai 12 digit ";
    }

    if ($inputKm <= 0) {
        $errors[] = "Gabisa jalan karna ga ada jarak";
    }

    if (!empty($errors)) {
        echo '<div class="container error-box">';
        echo '<h3>Terjadi Kesalahan:</h3><ul>';
        foreach ($errors as $error) {
            echo '<li>' . htmlspecialchars($error) . '</li>';
        }
        echo '</ul></div>';
    } else {
        try {
            $pelanggan = new Pelanggan($inputNama, $inputNomor);
            $layanan = new Layanan($inputLayanan);
            $voucher = new Voucher($inputVoucher);

            $pembayaran = match ($inputMetode) {
                "Ewallet" => new Ewallet(),
                "TransferBank" => new TransferBank(),
                default => new Cash() 
            };

            $transaksi = new Transaksi($pelanggan, $layanan, $pembayaran, $voucher, $inputKm);
            ?>

            <div class="container output-card">
                <h3>Detail Transaksi</h3>
                
                <div class="output-row">
                    <span class="output-label">Nama Pelanggan</span>
                    <span class="output-value"><?php echo htmlspecialchars($pelanggan->getNama()); ?></span>
                </div>
                <div class="output-row">
                    <span class="output-label">Status</span>
                    <span class="output-value"><?php echo $pelanggan->getStatus(); ?></span>
                </div>
                <div class="output-row">
                    <span class="output-label">No. HP</span>
                    <span class="output-value"><?php echo htmlspecialchars($pelanggan->noHP); ?></span>
                </div>
                <div class="output-row">
                    <span class="output-label">Layanan</span>
                    <span class="output-value"><?php echo htmlspecialchars($layanan->getLayanan()); ?></span>
                </div>
                <div class="output-row">
                    <span class="output-label">Tarif per KM</span>
                    <span class="output-value">Rp <?php echo number_format($layanan->getTarif(), 0, ',', '.'); ?></span>
                </div>
                <div class="output-row">
                    <span class="output-label">Jarak Tempuh</span>
                    <span class="output-value"><?php echo $transaksi->jarakTempuh; ?> KM</span>
                </div>
                <div class="output-row">
                    <span class="output-label">Metode Bayar</span>
                    <span class="output-value"><?php echo $pembayaran->getMetode(); ?></span>
                </div>

                <hr style="border: 0; border-top: 1px solid rgba(0,0,0,0.1); margin: 15px 0;">

                <div class="output-row">
                    <span class="output-label">Subtotal Jarak</span>
                    <span class="output-value">Rp <?php echo number_format($transaksi->HitungSubtotal(), 0, ',', '.'); ?></span>
                </div>
                <div class="output-row">
                    <span class="output-label">Diskon (Voucher)</span>
                    <span class="output-value" style="color: #ef4444;">- Rp <?php echo number_format($transaksi->HitungDiskon(), 0, ',', '.'); ?></span>
                </div>
                <div class="output-row">
                    <span class="output-label">Biaya Admin</span>
                    <span class="output-value">Rp <?php echo number_format($transaksi->HitungBiayaAdmin(), 0, ',', '.'); ?></span>
                </div>

                <div class="output-row" style="margin-top: 10px; padding-top: 10px; border-top: 2px solid rgba(0,0,0,0.05);">
                    <span class="output-label" style="font-weight: bold;">Total Bayar</span>
                    <span class="total-price">Rp <?php echo number_format($transaksi->HitungTotal(), 0, ',', '.'); ?></span>
                </div>
            </div>

            <?php 
        } catch (Exception $e) {
            echo '<div class="container error-box"><h3>Error:</h3>' . htmlspecialchars($e->getMessage()) . '</div>';
        }
    }
} 
?>

</body>
</html>