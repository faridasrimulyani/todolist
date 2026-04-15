<?php
session_start();
include 'koneksi.php';

if ($_SESSION['role'] != 'admin') {
    header("location: login.php");
    exit;
}

$id     = $_POST['id'];
$meja   = $_POST['meja'];
$menu   = $_POST['menu'];
$jumlah = $_POST['jumlah'];
$harga  = $_POST['harga'];

$total = $jumlah * $harga;

mysqli_query($conn,
"UPDATE pesanan SET 
meja='$meja',
menu='$menu',
jumlah='$jumlah',
harga='$harga',
total='$total'
WHERE id='$id'"
);

header("location: admin.php");
?>