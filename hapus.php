<?php
include 'config.php';
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
}

$id = $_GET['id'];
mysqli_query($koneksi,"DELETE FROM produk WHERE id='$id'");
header("Location: index.php");
?>
