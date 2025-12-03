<?php include "koneksi.php"; ?>

<h2>Tambah Produk</h2>

<form method="post">
    Nama Produk: <input type="text" name="nama"><br><br>
    Harga: <input type="number" name="harga"><br><br>
    Stok: <input type="number" name="stok"><br><br>

    <button type="submit" name="simpan">Simpan</button>
</form>

<?php
if(isset($_POST['simpan'])){
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];

    mysqli_query($conn, "INSERT INTO produk VALUES('', '$nama', '$harga', '$stok')");
    header("location:produk.php");
}
?>
