<?php
include 'koneksi.php';

$sql = "SELECT penjualan.*, produk.nama_produk, pelanggan.nama_pelanggan
        FROM penjualan
        JOIN produk ON penjualan.id_produk = produk.id_produk
        JOIN pelanggan ON penjualan.id_pelanggan = pelanggan.id_pelanggan";

$data = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Penjualan</title>
</head>
<body>

<h2>Daftar Penjualan</h2>
<a href="tambah_penjualan.php">+ Tambah Penjualan</a>
<br><br>

<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Produk</th>
        <th>Pelanggan</th>
        <th>Tanggal</th>
        <th>Jumlah</th>
        <th>Total Harga</th>
        <th>Aksi</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($data)) { ?>
    <tr>
        <td><?= $row['id_penjualan'] ?></td>
        <td><?= $row['nama_produk'] ?></td>
        <td><?= $row['nama_pelanggan'] ?></td>
        <td><?= $row['tanggal'] ?></td>
        <td><?= $row['jumlah'] ?></td>
        <td><?= $row['total_harga'] ?></td>
        <td>
            <a href="edit_penjualan.php?id=<?= $row['id_penjualan'] ?>">Edit</a> |
            <a href="hapus_penjualan.php?id=<?= $row['id_penjualan'] ?>" onclick="return confirm('Yakin hapus?')">Hapus</a>
        </td>
    </tr>
    <?php } ?>
</table>

</body>
</html>
