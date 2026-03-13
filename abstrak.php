<?php 
#Contoh Abstract Class
abstract class Kendaraan {

    abstract public function berjalan();

}

#Contoh Child Class Mobil
class Mobil extends Kendaraan {

    public function berjalan() {
        echo"Mobil berjalan di jalan raya";
    }
}

#Contoh Child Class Kapal
class Kapal extends Kendaraan {
    public function berjalan() {
        echo "Kapal berlayar di laut";
    }
}

#Contoh Child Class Motor
class Motor extends Kendaraan {
    public function berjalan() {
        echo "Motor berjalan di Jalanan Kota";
    }
}

#Contoh Child Class Kereta 
class KeretaApi extends Kendaraan {
    public function berjalan() {
        echo "Kereta Api berjalan di atas Rel";
    }
}


#Pemanggilan Class
$Mobil = new Mobil();
$Kapal = new Kapal();
$Motor = new Motor();
$KeretaApi = new KeretaApi();

$Mobil->berjalan();
echo"<br>";
$Kapal->berjalan();
echo "<br>";   
$Motor->berjalan();
echo "<br>";
$KeretaApi->berjalan();
echo "<br>";
?>