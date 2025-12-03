<?php
include "koneksi.php";

$id = $_GET['id'];
$q = mysqli_query($conn, "SELECT * FROM produk WHERE id_produk=$id");
$d = mysqli_fetch_assoc($q);
?>

<h2>Edit Produk</h2>

<form method="post">
    Nama Produk:
    <input type="text" name="nama" value="<?= $d['nama_produk'] ?>"><br><br>

    Harga:
    <input type="number" name="harga" value="<?= $d['harga'] ?>"><br><br>

    Stok:
    <input type="number" name="stok" value="<?= $d['stok'] ?>"><br><br>

    <button type="submit" name="update">Simpan Perubahan</button>
</form>

<?php
if(isset($_POST['update'])){
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];

    mysqli_query($conn, "UPDATE produk SET 
        nama_produk='$nama',
        harga='$harga',
        stok='$stok'
        WHERE id_produk=$id
    ");

    header("location:produk.php");
}
?>
