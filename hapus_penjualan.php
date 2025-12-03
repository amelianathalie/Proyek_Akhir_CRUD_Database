<?php
include 'koneksi.php';

$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM penjualan WHERE id_penjualan=$id");

header("Location: penjualan.php");
?>
