<?php
// Parent Class
abstract class BangunDatar {
    abstract public function hitungLuas();
}

// 1. Persegi
class Persegi extends BangunDatar {
    private $sisi;
    public function __construct($sisi) { $this->sisi = $sisi; }
    public function hitungLuas() { return $this->sisi * $this->sisi; }
}

// 2. Lingkaran
class Lingkaran extends BangunDatar {
    private $jariJari;
    public function __construct($jariJari) { $this->jariJari = $jariJari; }
    public function hitungLuas() { return pi() * pow($this->jariJari, 2); }
}

// 3. Segitiga
class Segitiga extends BangunDatar {
    private $alas;
    private $tinggi;
    public function __construct($alas, $tinggi) { $this->alas = $alas; $this->tinggi = $tinggi; }
    public function hitungLuas() { return 0.5 * $this->alas * $this->tinggi; }
}

// --- TAMBAHAN 2 BANGUN DATAR BARU ---

// 4. Persegi Panjang
class PersegiPanjang extends BangunDatar {
    private $panjang;
    private $lebar;

    public function __construct($panjang, $lebar) {
        $this->panjang = $panjang;
        $this->lebar = $lebar;
    }

    public function hitungLuas() {
        return $this->panjang * $this->lebar;
    }
}

// 5. Jajar Genjang
class JajarGenjang extends BangunDatar {
    private $alas;
    private $tinggi;

    public function __construct($alas, $tinggi) {
        $this->alas = $alas;
        $this->tinggi = $tinggi;
    }

    public function hitungLuas() {
        return $this->alas * $this->tinggi;
    }
}

// --- EKSEKUSI ---

$bangun1 = new Persegi(4);
$bangun2 = new Lingkaran(7);
$bangun3 = new Segitiga(10, 5);

// --- EKSEKUSI 2 TAMBAHAN BANGUN DATAR ---
$bangun4 = new PersegiPanjang(8, 5); // Baru
$bangun5 = new JajarGenjang(12, 6);   // Baru

echo "Luas Persegi: " . $bangun1->hitungLuas() . "<br>";
echo "Luas Lingkaran: " . number_format($bangun2->hitungLuas(), 2) . "<br>";
echo "Luas Segitiga: " . $bangun3->hitungLuas() . "<br>";

// --- PEMANGGILAN 2 TAMBAHAN BANGUN DATAR ---  
echo "Luas Persegi Panjang: " . $bangun4->hitungLuas() . "<br>";
echo "Luas Jajar Genjang: " . $bangun5->hitungLuas() . "<br>";
?>