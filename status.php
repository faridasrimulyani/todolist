<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['role'])) {
    header("location: login.php");
    exit;
}

$id = intval($_GET['id']);
$status = $_GET['status'];

$user_id = $_SESSION['id'];
$role = $_SESSION['role'];

/* RBAC */
if($role == 'admin'){
    mysqli_query($conn, "UPDATE pesanan SET status='$status' WHERE id='$id'");
    header("location: admin.php");
} else {
    mysqli_query($conn, "UPDATE pesanan SET status='$status' WHERE id='$id' AND user_id='$user_id'");
    header("location: koki.php");
}
?>