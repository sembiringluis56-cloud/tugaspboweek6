<?php

/**
 * 1. Interface Notifikasi
 */
interface Notifikasi {
    public function kirim();
}

/**
 * 2. Implementasi - Email
 */
class Email implements Notifikasi {
    public function kirim() {
        echo "Notifikasi dikirim melalui Email<br>";
    }
}

/**
 * 3. Implementasi - SMS
 */
class SMS implements Notifikasi {
    public function kirim() {
        echo "Notifikasi dikirim melalui SMS<br>";
    }
}

/**
 * 4. Implementasi - WhatsApp
 */
class WhatsApp implements Notifikasi {
    public function kirim() {
        echo "Notifikasi dikirim melalui WhatsApp<br>";
    }
}

// --- TAMBAHAN 2 INTERFACE NOTIFIKASI BARU ---

/**
 * 5. Implementasi - Telegram
 */
class Telegram implements Notifikasi {
    public function kirim() {
        echo "Notifikasi dikirim melalui Telegram<br>";
    }
}

/**
 * 6. Implementasi - Push Notification (Aplikasi)
 */
class PushNotification implements Notifikasi {
    public function kirim() {
        echo "Notifikasi dikirim melalui Push Notification<br>";
    }
}

/**
 * Fungsi pembantu (Polymorphism)
 */
function prosesKirim(Notifikasi $media) {
    $media->kirim();
}

// --- EKSEKUSI OUTPUT ---

$email = new Email();
$sms = new SMS();
$wa = new WhatsApp();
$telegram = new Telegram();       // Baru
$push = new PushNotification();   // Baru

prosesKirim($email);
prosesKirim($sms);
prosesKirim($wa);
prosesKirim($telegram);     // Baru
prosesKirim($push);         // Baru

?>