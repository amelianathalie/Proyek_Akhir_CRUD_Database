<?php
include 'koneksi.php';

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM pelanggan WHERE id_pelanggan = $id");
$pelanggan = mysqli_fetch_assoc($data);

if (isset($_POST['update'])) {
    $nama = $_POST['nama_pelanggan'];
    $hp   = $_POST['no_hp'];

    mysqli_query($conn, "UPDATE pelanggan SET 
            nama_pelanggan='$nama',
            no_hp='$hp'
        WHERE id_pelanggan = $id");

    header("Location: pelanggan.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Pelanggan</title>
</head>
<body>

    <h2>Edit Pelanggan</h2>
    <form method="POST">
        Nama Pelanggan: <input type="text" name="nama_pelanggan" value="<?= $pelanggan['nama_pelanggan'] ?>" required><br><br>
        No HP: <input type="text" name="no_hp" value="<?= $pelanggan['no_hp'] ?>" required><br><br>
        <button type="submit" name="update">Update</button>
    </form>

</body>
</html>
