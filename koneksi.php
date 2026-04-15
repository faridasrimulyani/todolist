<?php
$conn = mysqli_connect("localhost", "root", "", "taskhub_farida");
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>