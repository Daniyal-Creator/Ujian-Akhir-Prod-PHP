<?php
date_default_timezone_set("Asia/Jakarta");

// class parent
class User {
    // Encapsulation
    protected $nama;
    protected $alamat;

    public function __construct($nama, $alamat) {
        $this->nama = $nama;
        $this->alamat = $alamat;
    }

    // Encapsulatio Getter 
    public function getNama() {
        return $this->nama;
    }

    public function getAlamat() {
        return $this->alamat;
    }

    // Polymorphism: Method yang akan di-override
    public function getRole() {
        return "Pengguna Sistem";
    }
}

// class child
class Pembeli extends User {
    // Polymorphism
    public function getRole() {
        return "Pembeli (Customer)";
    }

    public function lacakPaket($paket) {
        // getter 
        return "Pembeli " . $this->nama . " sedang melacak paket " . $paket->getNomorResi();
    }
}

// class paket
class Paket {
    // Encapsulation private
    private $nomorResi;
    private $berat;

    public function __construct($nomorResi, $berat) {
        $this->nomorResi = $nomorResi;
        $this->berat = $berat;
    }

    // Encapsulation Getter methods
    public function getNomorResi() {
        return $this->nomorResi;
    }

    public function getBerat() {
        return $this->berat;
    }

    // validasi nomor resi
    public function cekResi() {
        $awalan = substr($this->nomorResi, 0, 2); 
        if ($awalan == "QS" && strlen($this->nomorResi) == 8) {
            return true;
        } else {
            return false;
        }
    }
}
$hasil = ""; // nampung output

if (isset($_POST['cek'])) {
    // ambil data dari form
    $namaPembeli = trim($_POST['nama']);
    $alamat      = trim($_POST['alamat']);
    $nomorResi   = trim($_POST['resi']);
    $berat       = trim($_POST['berat']);

    // buat object
    $pembeli = new Pembeli($namaPembeli, $alamat);
    $paket   = new Paket($nomorResi, $berat);

    // daftar kurir random
    $daftarKurir = array(
        "Budi",
        "Andi",
        "Siti",
        "Joko",
        "Widodo"
    );
    $kurir = $daftarKurir[rand(0, 4)];

    // string buat gudang
    $gudang = "Gudang Pusat Bekasi";

    // cek validasi resi
    if ($paket->cekResi()) {
        $validasi = "VALID";
    } else {
        $validasi = "TIDAK VALID";
    }

    // waktu 
    $waktuCek = date("d-m-Y H:i:s");

    // susun output
    $hasil .= "<h3>Riwayat Pengiriman Paket</h3>";
    $hasil .= "Waktu Pengecekan : " . $waktuCek . "<br>";
    $hasil .= "Role : " . $pembeli->getRole() . "<br>"; // manggil Polymorphism
    $hasil .= "Nama Pembeli : " . $pembeli->getNama() . "<br>"; // manggil Encapsulation
    $hasil .= "Alamat : " . $pembeli->getAlamat() . "<br>";
    $hasil .= "Nomor Resi : " . $paket->getNomorResi() . "<br>";
    $hasil .= "Validasi Resi : " . $validasi . "<br>";
    $hasil .= "Berat Paket : " . $paket->getBerat() . " kg<br>";
    $hasil .= "Kurir : " . $kurir . "<br>";
    $hasil .= "Gudang : " . $gudang . "<br><br>";

    if ($validasi == "VALID") {
        $hasil .= "<b>Status Paket:</b><br>";
        $hasil .= "1. Paket sedang di lacak<br>";
        $hasil .= "2. Kurir sedang mengantar paket<br>";
        $hasil .= "3. Dalam pengiriman<br>";
        $hasil .= "4. Paket telah di terima<br>";
    } else {
        $hasil .= "<b style='color:red'>Nomor resi salah! Paket tidak dapat diproses.</b><br>";
        $hasil .= "(Contoh resi valid: QS123456 - diawali 'QS' dan 8 karakter)";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            margin: 0;
            padding: 30px;
        }
        .container {
            max-width: 500px;
            margin: auto;
            background: #ffffff;
            padding: 25px;
            border: 1px solid #ddd;
            border-radius: 8px;
        }
        h2 {
            color: #ee4d2d;
            text-align: center;
            margin-top: 0;
        }
        h3 {
            color: #ee4d2d;
        }
        label {
            display: block;
            margin-top: 12px;
            font-size: 14px;
        }
        input {
            width: 100%;
            padding: 8px;
            margin-top: 4px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        button {
            width: 100%;
            margin-top: 18px;
            padding: 10px;
            background: #ee4d2d;
            color: #ffffff;
            border: none;
            border-radius: 4px;
            font-size: 15px;
            cursor: pointer;
        }
        button:hover {
            background: #d8431f;
        }
        hr {
            margin: 25px 0;
            border: none;
            border-top: 1px solid #ddd;
        }
        .output {
            line-height: 1.7;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Sistem Pengambilan Paket</h2>

        <form method="post">
            <label>Nama Pembeli</label>
            <input type="text" name="nama" required>

            <label>Alamat</label>
            <input type="text" name="alamat" required>

            <label>Nomor Resi</label>
            <input type="text" name="resi" required>

            <label>Berat Paket (kg)</label>
            <input type="number" step="0.1" name="berat" required>

            <button type="submit" name="cek">Cek Pengiriman</button>
        </form>

        <hr>

        <div class="output">
            <?php echo $hasil; ?>
        </div>
    </div>
</body>
</html>
