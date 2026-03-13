<?php
class BangunDatar {
    public function HitungLuas() {
        echo "Rumus Luas Bangun Datar";
    }
}

class persegi extends BangunDatar {
    public function HitungLuas() {
        echo "Rumus luas persegi = sisi x sisi";
    }
}

class  lingkaran extends BangunDatar {
    public function HitungLuas() {
        echo "Rumus luas lingkaran = π x r x r";
    }
}

class  segitiga extends BangunDatar {
    public function HitungLuas() {
        echo "Rumus luas segitiga = 1/2 x alas x tinggi";
    }
}

// Inisialisasi Objek
$persegi = new Persegi();
$lingkaran = new Lingkaran();
$segitiga = new Segitiga();

// Memanggil Method
$persegi->HitungLuas();
echo "<br>";

$lingkaran->HitungLuas();
echo"<br>";

$segitiga->HitungLuas();
?>