<?php
session_start();
include 'koneksi.php';

/* CEK LOGIN */
if (!isset($_SESSION['role'])) {
    header("location: login.php");
    exit;
}

$id = intval($_GET['id']);
$user_id = $_SESSION['id'];
$role = $_SESSION['role'];

/* RBAC */
if($role == 'admin'){
    $query = "SELECT * FROM pesanan WHERE id='$id'";
} else {
    $query = "SELECT * FROM pesanan WHERE id='$id' AND user_id='$user_id'";
}

$data = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($data);

/* CEK DATA */
if(!$row){
    die("❌ Data tidak ditemukan atau akses ditolak!");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Pesanan</title>

<style>
body {
    font-family: 'Segoe UI';
    background: linear-gradient(to right, #667eea, #764ba2);
}

.container {
    width: 500px;
    margin: 50px auto;
    background: white;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}

h2 {
    text-align: center;
    margin-bottom: 20px;
    color: #333;
}

.form-group {
    margin-bottom: 15px;
}

.form-group label {
    display: block;
    margin-bottom: 5px;
    font-weight: bold;
    color: #555;
}

.form-group input {
    width: 100%;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 6px;
    font-size: 14px;
    box-sizing: border-box;
}

.form-group input:focus {
    outline: none;
    border-color: #667eea;
    box-shadow: 0 0 5px rgba(102,126,234,0.3);
}

.button-group {
    display: flex;
    gap: 10px;
    margin-top: 20px;
}

.button-group button {
    flex: 1;
    padding: 10px;
    border: none;
    border-radius: 6px;
    font-size: 14px;
    cursor: pointer;
    font-weight: bold;
}

.btn-update {
    background: #667eea;
    color: white;
}

.btn-update:hover {
    background: #5a67d8;
}

.btn-back {
    background: #ccc;
    color: #333;
    text-align: center;
    text-decoration: none;
    display: flex;
    align-items: center;
    justify-content: center;
}

.btn-back:hover {
    background: #bbb;
}
</style>
</head>

<body>

<div class="container">

<h2>✏️ Edit Pesanan</h2>

<form action="update.php" method="POST">

<input type="hidden" name="id" value="<?= $row['id']; ?>">

<div class="form-group">
    <label>Meja</label>
    <input type="number" name="meja" value="<?= $row['meja']; ?>" required>
</div>

<div class="form-group">
    <label>Menu</label>
    <input type="text" name="menu" value="<?= $row['menu']; ?>" required>
</div>

<div class="form-group">
    <label>Jumlah</label>
    <input type="number" name="jumlah" value="<?= $row['jumlah']; ?>" required>
</div>

<div class="form-group">
    <label>Harga</label>
    <input type="number" name="harga" value="<?= $row['harga']; ?>" required>
</div>

<div class="button-group">
    <button type="submit" class="btn-update">💾 Update</button>
    <a href="admin.php" class="btn-back">⬅️ Kembali</a>
</div>

</form>

</div>

</body>
</html>