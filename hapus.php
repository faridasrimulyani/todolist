<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['role'])) {
    header("location: login.php");
    exit;
}

$id = intval($_GET['id']);
$user_id = $_SESSION['id'];
$role = $_SESSION['role'];

/* RBAC */
if($role == 'admin'){
    $query = "DELETE FROM pesanan WHERE id='$id'";
} else {
    $query = "DELETE FROM pesanan WHERE id='$id' AND user_id='$user_id'";
}

if(mysqli_query($conn, $query)){
    if(mysqli_affected_rows($conn) > 0){
        echo "<script>
        alert('✅ Pesanan berhasil dihapus!');
        window.location='admin.php';
        </script>";
    } else {
        echo "<script>
        alert('❌ Gagal menghapus! Data tidak ditemukan atau akses ditolak.');
        window.location='admin.php';
        </script>";
    }
} else {
    echo "<script>
    alert('❌ Error: " . mysqli_error($conn) . "');
    window.location='admin.php';
    </script>";
}
?>