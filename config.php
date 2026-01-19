<?php
session_start();
$koneksi = mysqli_connect("localhost","root","","toko");

if (!$koneksi) {
    die("Koneksi gagal");
}
?>
