<?php
include 'koneksi.php';

$produk = mysqli_query($conn, "SELECT * FROM produk");
$pelanggan = mysqli_query($conn, "SELECT * FROM pelanggan");

if (isset($_POST['simpan'])) {
    $id_produk = $_POST['id_produk'];
    $id_pelanggan = $_POST['id_pelanggan'];
    $tanggal = $_POST['tanggal'];
    $jumlah = $_POST['jumlah'];

    // ambil harga produk
    $data_produk = mysqli_fetch_assoc(mysqli_query($conn, "SELECT harga FROM produk WHERE id_produk=$id_produk"));
    $total_harga = $data_produk['harga'] * $jumlah;

    mysqli_query($conn, "INSERT INTO penjualan (id_produk, id_pelanggan, tanggal, jumlah, total_harga)
                         VALUES ('$id_produk', '$id_pelanggan', '$tanggal', '$jumlah', '$total_harga')");

    header("Location: penjualan.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Penjualan</title>
</head>
<body>

<h2>Tambah Penjualan</h2>

<form method="POST">

    Produk:
    <select name="id_produk" required>
        <option value="">-- Pilih Produk --</option>
        <?php while($p = mysqli_fetch_assoc($produk)) { ?>
            <option value="<?= $p['id_produk'] ?>"><?= $p['nama_produk'] ?></option>
        <?php } ?>
    </select>
    <br><br>

    Pelanggan:
    <select name="id_pelanggan" required>
        <option value="">-- Pilih Pelanggan --</option>
        <?php while($c = mysqli_fetch_assoc($pelanggan)) { ?>
            <option value="<?= $c['id_pelanggan'] ?>"><?= $c['nama_pelanggan'] ?></option>
        <?php } ?>
    </select>
    <br><br>

    Tanggal:
    <input type="date" name="tanggal" required><br><br>

    Jumlah:
    <input type="number" name="jumlah" required><br><br>

    <button type="submit" name="simpan">Simpan</button>
</form>

</body>
</html>
