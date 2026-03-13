<?php
#Contoh Implementasi Interface
interface Pembayaran {

    public function ProsesPembayaran();

}

#Contoh Implementasi Class
class TransferBank implements Pembayaran {
    public function ProsesPembayaran() {
    echo"Pembayaran melalui Transfer Bank";
    }
}

class Ewallet implements Pembayaran {
    public function ProsesPembayaran() {
        echo "Pembayaran melalui E-wallet";
    }
}

class KartuKredit implements Pembayaran {
    public function prosesPembayaran(){
        echo "Pembayaran melaui kartu kredit";
    }
}

$p1 = new TransferBank();
$p2 = new EWallet();
$p3 = new KartuKredit();

$p1->prosesPembayaran();
echo "<br><br>";
$p2->prosesPembayaran();
echo "<br><br>";
$p3->prosesPembayaran();
echo "<br><br>";

?>