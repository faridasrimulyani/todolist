<?php
session_start();
include 'koneksi.php';

if ($_SESSION['role'] != 'koki') {
    header("location: login.php");
    exit;
}

$id = $_GET['id'];
$status = $_GET['status'];

mysqli_query($conn, "UPDATE pesanan SET status='$status' WHERE id='$id'");

header("location: koki.php");
?>