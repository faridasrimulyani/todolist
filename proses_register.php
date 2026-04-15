<?php
include 'koneksi.php';

$username = $_POST['username'];
$password = $_POST['password'];
$role     = $_POST['role'];

/* CEK USERNAME SUDAH ADA */
$cek = mysqli_query($conn, "SELECT * FROM user WHERE username='$username'");
if(mysqli_num_rows($cek) > 0){
    echo "<script>alert('Username sudah dipakai!');window.location='register.php';</script>";
} else {

    mysqli_query($conn,
    "INSERT INTO user (username,password,role)
     VALUES ('$username','$password','$role')");

    echo "<script>alert('Registrasi berhasil!');window.location='login.php';</script>";
}
?>