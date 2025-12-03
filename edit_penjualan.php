<?php
include 'koneksi.php';

$id = $_GET['id'];
$q = mysqli_query($conn, "SELECT * FROM penjualan WHERE id_penjualan=$id");
$data = mysqli_fetch_assoc($q);

$produk = mysqli_query($conn, "SELECT * FROM produk");
$pelanggan = mysqli_query($conn, "SELECT * FROM pelanggan");

if (isset($_POST['update'])) {
    $id_produk = $_POST['id_produk'];
    $id_pelanggan = $_POST['id_pelanggan'];
    $tanggal = $_POST['tanggal'];
    $jumlah = $_POST['jumlah'];

    $harga = mysqli_fetch_assoc(mysqli_query($conn, "SELECT harga FROM produk WHERE id_produk=$id_produk"))['harga'];

    $total_harga = $harga * $jumlah;

    mysqli_query($conn, "UPDATE penjualan SET 
        id_produk = '$id_produk',
        id_pelanggan = '$id_pelanggan',
        tanggal = '$tanggal',
        jumlah = '$jumlah',
        total_harga = '$total_harga'
        WHERE id_penjualan = $id");

    header("Location: penjualan.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Penjualan</title>
</head>
<body>

<h2>Edit Penjualan</h2>

<form method="POST">

    Produk:
    <select name="id_produk" required>
        <?php while($p = mysqli_fetch_assoc($produk)) { ?>
            <option value="<?= $p['id_produk'] ?>" <?= $p['id_produk']==$data['id_produk']?'selected':'' ?>>
                <?= $p['nama_produk'] ?>
            </option>
        <?php } ?>
    </select>
    <br><br>

    Pelanggan:
    <select name="id_pelanggan" required>
        <?php while($c = mysqli_fetch_assoc($pelanggan)) { ?>
            <option value="<?= $c['id_pelanggan'] ?>" <?= $c['id_pelanggan']==$data['id_pelanggan']?'selected':'' ?>>
                <?= $c['nama_pelanggan'] ?>
            </option>
        <?php } ?>
    </select>
    <br><br>

    Tanggal:
    <input type="date" name="tanggal" value="<?= $data['tanggal'] ?>" required><br><br>

    Jumlah:
    <input type="number" name="jumlah" value="<?= $data['jumlah'] ?>" required><br><br>

    <button type="submit" name="update">Update</button>
</form>

</body>
</html>
