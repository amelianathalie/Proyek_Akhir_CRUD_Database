<?php include "koneksi.php"; ?>

<h2>Data Produk</h2>
<a href="produk_tambah.php">Tambah Produk</a>
<br><br>

<table border = "1" cellpadding="5">
    <tr>
        <th>ID</th>
        <th>Nama Produk</th>
        <th>Harga</th>
        <th>Stok</th>
        <th>Aksi</th>
    </tr>

    <?php
    $q = mysqli_query($conn, "SELECT * FROM produk");
    while($d = mysqli_fetch_assoc($q)){
    ?>
    <tr>
        <td><?= $d['id_produk'] ?></td>
        <td><?= $d['nama_produk'] ?></td>
        <td><?= $d['harga'] ?></td>
        <td><?= $d['stok'] ?></td>
        <td>
            <a href="produk_edit.php?id=<?= $d['id_produk'] ?>">Edit</a>
            <a href="produk_hapus.php?id=<?= $d['id_produk'] ?>">Hapus</a>
        </td>
    </tr>
    <?php } ?>

</table>
