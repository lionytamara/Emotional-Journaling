<?php
$host = "localhost";
$user = "root";
$pass = "";      // isi kalau MySQL kamu pakai password
$db   = "emotional_journal";

$conn = new mysqli($host,$user,$pass,$db);

if($conn->connect_error){
    die("Database gagal konek");
}
?>
