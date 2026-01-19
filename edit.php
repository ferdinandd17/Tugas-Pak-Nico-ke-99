<?php
include 'config.php';
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
}

$id = $_GET['id'];
$data = mysqli_query($koneksi,"SELECT * FROM produk WHERE id='$id'");
$row = mysqli_fetch_assoc($data);

if (isset($_POST['update'])) {
    mysqli_query($koneksi,
        "UPDATE produk SET nama='$_POST[nama]', harga='$_POST[harga]' WHERE id='$id'");
    header("Location: index.php");
}
?>

<h2>Edit Produk</h2>
<form method="POST">
    Nama <br>
    <input type="text" name="nama" value="<?= $row['nama']; ?>"><br>
    Harga <br>
    <input type="number" name="harga" value="<?= $row['harga']; ?>"><br><br>
    <button name="update">Update</button>
</form>
