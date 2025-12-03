<?php
include 'koneksi.php';

if (isset($_POST['simpan'])) {
    $nama = $_POST['nama_pelanggan'];
    $hp   = $_POST['no_hp'];

    mysqli_query($conn, "INSERT INTO pelanggan (nama_pelanggan, no_hp)
                         VALUES ('$nama', '$hp')");

    header("Location: pelanggan.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Pelanggan</title>
</head>
<body>

    <h2>Tambah Pelanggan</h2>
    <form method="POST">
        Nama Pelanggan: <input type="text" name="nama_pelanggan" required><br><br>
        No HP: <input type="text" name="no_hp" required><br><br>
        <button type="submit" name="simpan">Simpan</button>
    </form>

</body>
</html>
