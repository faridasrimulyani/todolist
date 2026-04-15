<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("location: login.php");
    exit;
}

$user_id = $_POST['user_id'];
$meja    = $_POST['meja'];
$menu    = trim($_POST['menu']);
$jumlah  = $_POST['jumlah'];
$harga   = $_POST['harga'];

if($user_id == '' || $meja == '' || $menu == '' || $jumlah == '' || $harga == ''){
    echo "<script>alert('Semua data wajib diisi!');window.location='admin.php';</script>";
    exit;
}

$total = $jumlah * $harga;

// Buat folder upload jika belum ada
if(!is_dir("upload")){
    mkdir("upload", 0777, true);
}

$nama_baru = NULL;

if ($_FILES['file']['name'] != '') {
    $nama_file = $_FILES['file']['name'];
    $tmp       = $_FILES['file']['tmp_name'];
    $ext = strtolower(pathinfo($nama_file, PATHINFO_EXTENSION));
    $allowed = ['jpg','jpeg','png','pdf','doc','docx','xls','xlsx'];

    if(!in_array($ext, $allowed)){
        echo "<script>alert('File tidak didukung!');window.location='admin.php';</script>";
        exit;
    }

    $nama_baru = time() . '_' . $nama_file;
    $hasil_upload = move_uploaded_file($tmp, "upload/" . $nama_baru);
    
    if(!$hasil_upload){
        echo "<script>alert('Gagal upload file! Cek folder upload');window.location='admin.php';</script>";
        exit;
    }
}

$query = "INSERT INTO pesanan (meja,menu,jumlah,harga,total,status,file,user_id) 
          VALUES ('$meja','$menu','$jumlah','$harga','$total','open','$nama_baru','$user_id')";

if(mysqli_query($conn, $query)){
    echo "<script>alert('Pesanan berhasil disimpan!');window.location='admin.php';</script>";
} else {
    echo "<script>alert('Error: " . mysqli_error($conn) . "');window.location='admin.php';</script>";
}
?>