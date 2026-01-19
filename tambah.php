<?php
include 'config.php';
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
}

if (isset($_POST['simpan'])) {
    mysqli_query($koneksi,
        "INSERT INTO produk VALUES('','$_POST[nama]','$_POST[harga]')");
    header("Location: index.php");
}
?>

<h2>Tambah Produk</h2>
<form method="POST">
    Nama <br>
    <input type="text" name="nama"><br>
    Harga <br>
    <input type="number" name="harga"><br><br>
    <button name="simpan">Simpan</button>
</form>
