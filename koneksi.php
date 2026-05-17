<?php
$host = "sql111.infinityfree.com";
$user = "if0_41934755";
$pass = "yZiz4mxzzYTj2rO";
$db   = "if0_41934755_luvlaundry"; // Sesuaikan dengan nama DB di phpMyAdmin kamu

$conn = mysqli_connect($host, $user, $pass, $db);

// Cek koneksi biar gak bingung kalau ada error
if (!$conn) {
    die("Koneksi gagal, Bro: " . mysqli_connect_error());
}
?>