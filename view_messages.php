<?php
$messages = json_decode(file_get_contents('contact_messages.json'), true);
foreach($messages as $msg) {
    echo "Nama: {$msg['name']}<br>";
    echo "Email: {$msg['email']}<br>";
    echo "Pesan: {$msg['message']}<br><hr>";
}
?>