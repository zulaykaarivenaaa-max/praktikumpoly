<?php
interface Notifikasi {
    public function kirim();
}

class Email implements Notifikasi {
    public function kirim() {
        echo "Notifikasi dikirim melalui Email" ;
    }
}

class SMS implements Notifikasi {
    public function kirim() {
        echo "Notifikasi dikirim melalui SMS";
    }
}

class WhatsApp implements Notifikasi {
    public function kirim(){
        echo "Notifikasi dikirim melalui WhatsApp";
    }
}

$p1 = new Email();
$p2 = new SMS();
$p3 = new WhatsApp();

$p1->kirim();
echo "<br><br>";
$p2->kirim();
echo "<br><br>";
$p3->kirim();
echo "<br><br>";

?>