<?php
$conn = mysqli_connect("localhost", "root", "", "tokobarokah");

if(!$conn){
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
