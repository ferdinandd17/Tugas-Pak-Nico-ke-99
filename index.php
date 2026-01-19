<?php
include 'config.php';
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
}
?>

<h2>Dashboard Andi (Admin)</h2>
<a href="tambah.php">Tambah Produk</a> |
<a href="logout.php">Logout</a>

<table border="1" cellpadding="5">
<tr>
    <th>No</th>
    <th>Nama</th>
    <th>Harga</th>
    <th>Aksi</th>
</tr>

<?php
$no=1;
$data = mysqli_query($koneksi,"SELECT * FROM produk");
while($row = mysqli_fetch_assoc($data)){
?>
<tr>
    <td><?= $no++; ?></td>
    <td><?= $row['nama']; ?></td>
    <td><?= $row['harga']; ?></td>
    <td>
        <a href="edit.php?id=<?= $row['id']; ?>">Edit</a>
        <a href="hapus.php?id=<?= $row['id']; ?>">Hapus</a>
    </td>
</tr>
<?php } ?>
</table>
