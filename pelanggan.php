<?php
include 'koneksi.php';
$pelanggan = mysqli_query($conn, "SELECT * FROM pelanggan");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Pelanggan</title>
</head>
<body>
    <h2>Daftar Pelanggan</h2>
    <a href="tambah_pelanggan.php">+ Tambah Pelanggan</a>
    <br><br>

    <table border="1" cellpadding="8">
        <tr>
            <th>ID</th>
            <th>Nama Pelanggan</th>
            <th>No HP</th>
            <th>Aksi</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($pelanggan)) { ?>
        <tr>
            <td><?= $row['id_pelanggan'] ?></td>
            <td><?= $row['nama_pelanggan'] ?></td>
            <td><?= $row['no_hp'] ?></td>
            <td>
                <a href="edit_pelanggan.php?id=<?= $row['id_pelanggan'] ?>">Edit</a> |
                <a href="hapus_pelanggan.php?id=<?= $row['id_pelanggan'] ?>" onclick="return confirm('Yakin hapus?')">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>

</body>
</html>
