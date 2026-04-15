<?php
session_start();
include 'koneksi.php';

/* PROTEKSI KOKI */
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'koki') {
    header("location: login.php");
    exit;
}

/* CEK ID LOGIN */
$user_id = $_SESSION['id'];
$username = $_SESSION['username'];
$role = $_SESSION['role'];

/* STATISTIK */
$total_pesanan = mysqli_fetch_assoc(mysqli_query($conn, 
"SELECT COUNT(*) as total FROM pesanan WHERE user_id='$user_id'"))['total'];

$open = mysqli_fetch_assoc(mysqli_query($conn, 
"SELECT COUNT(*) as total FROM pesanan WHERE status='open' AND user_id='$user_id'"))['total'];

$progress = mysqli_fetch_assoc(mysqli_query($conn, 
"SELECT COUNT(*) as total FROM pesanan WHERE status='in_progress' AND user_id='$user_id'"))['total'];

$done = mysqli_fetch_assoc(mysqli_query($conn, 
"SELECT COUNT(*) as total FROM pesanan WHERE status='done' AND user_id='$user_id'"))['total'];

/* DATA PESANAN */
$data = mysqli_query($conn,
"SELECT * FROM pesanan WHERE user_id='$user_id' ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard Koki</title>

<style>
body{
    font-family:Segoe UI;
    background:linear-gradient(to right,#667eea,#764ba2);
}
.container{
    width:95%;
    margin:20px auto;
    background:white;
    padding:20px;
    border-radius:10px;
}

.header{
    display:flex;
    justify-content:space-between;
    margin-bottom:15px;
}

.stat-box{
    display:flex;
    gap:10px;
    flex-wrap:wrap;
}
.card{
    flex:1;
    min-width:120px;
    background:#667eea;
    color:white;
    padding:10px;
    border-radius:8px;
    text-align:center;
}

table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
}
th{
    background:#667eea;
    color:white;
    padding:10px;
}
td{
    padding:10px;
    text-align:center;
    border-bottom:1px solid #ddd;
}

.status-open{background:gold;padding:5px;border-radius:5px;}
.status-progress{background:orange;color:white;padding:5px;border-radius:5px;}
.status-done{background:green;color:white;padding:5px;border-radius:5px;}

td.aksi{
    display:flex;
    justify-content:center;
    align-items:center;
    gap:6px;
}
td.aksi form{ margin:0; }

td.aksi button,
td.aksi a{
    height:30px;
    padding:0 10px;
    border-radius:6px;
    color:white;
    text-decoration:none;
    border:none;
    display:flex;
    align-items:center;
}

.proses{background:orange;}
.selesai{background:green;}
.done-btn{
    background:green;
    color:white;
    padding:6px 12px;
    border-radius:6px;
    border:none;
    cursor:default;
}
.logout{
    background:red;
    color:white;
    padding:6px 12px;
    border-radius:6px;
    text-decoration:none;
}
</style>
</head>

<body>

<div class="container">

<!-- HEADER -->
<div class="header">
    <div>👤 <?= $username ?> (<?= $role ?>)</div>
    <a href="logout.php" class="logout">Logout</a>
</div>

<h2>📊 Dashboard Koki</h2>

<!-- STAT BOX -->
<div class="stat-box">
    <div class="card"><?= $total_pesanan ?><br>Pesanan</div>
    <div class="card"><?= $open ?><br>Open</div>
    <div class="card"><?= $progress ?><br>Progress</div>
    <div class="card"><?= $done ?><br>Done</div>
</div>

<!-- TABEL -->
<h3>📋 Data Pesanan</h3>

<table border="1" cellpadding="10" cellspacing="0">
<tr>
<th>No</th><th>Meja</th><th>Menu</th>
<th>Jumlah</th><th>Harga</th><th>Total</th>
<th>Status</th><th>File</th><th>Aksi</th>
</tr>

<?php 
$no=1; 
if(mysqli_num_rows($data) == 0){
    echo "<tr><td colspan='9' style='text-align:center'>⚠️ Belum ada pesanan</td></tr>";
}

while($row = mysqli_fetch_assoc($data)){ 
$status = strtolower($row['status']);
?>
<tr>
<td><?= $no++ ?></td>
<td><?= $row['meja'] ?></td>
<td><?= $row['menu'] ?></td>
<td><?= $row['jumlah'] ?></td>
<td><?= number_format($row['harga'],0,',','.') ?></td>
<td><?= number_format($row['total'],0,',','.') ?></td>

<td>
<?= $status=='open' ? "<span class='status-open'>Open</span>" :
($status=='in_progress' ? "<span class='status-progress'>Progress</span>" :
"<span class='status-done'>Done</span>") ?>
</td>

<!-- FILE -->
<td>
<?php 
$file = $row['file'];
if($file && file_exists("upload/" . $file)){
    $path = "upload/" . $file;
    $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
    
    if(in_array($ext,['jpg','jpeg','png'])){
        echo "<a href='$path' target='_blank'>🖼️ Gambar</a>";
    }elseif($ext=='pdf'){
        echo "<a href='$path' target='_blank'>📄 PDF</a>";
    }elseif(in_array($ext,['xls','xlsx'])){
        echo "<a href='$path' target='_blank'>📊 Excel</a>";
    }elseif(in_array($ext,['doc','docx'])){
        echo "<a href='$path' target='_blank'>📝 Word</a>";
    }else{
        echo "<a href='$path' download>⬇ Download</a>";
    }
} else {
    echo "-";
}
?>
</td>

<!-- AKSI -->
<td class="aksi">

<?php if($status=='open'){ ?>
<form action="status.php" method="GET">
<input type="hidden" name="id" value="<?= $row['id']; ?>">
<input type="hidden" name="status" value="in_progress">
<button class="proses" type="submit">Proses</button>
</form>
<?php } ?>

<?php if($status=='in_progress'){ ?>
<form action="status.php" method="GET">
<input type="hidden" name="id" value="<?= $row['id']; ?>">
<input type="hidden" name="status" value="done">
<button class="selesai" type="submit">Selesai</button>
</form>
<?php } ?>

<?php if($status=='done'){ ?>
<button class="done-btn" disabled>✓ Selesai</button>
<?php } ?>

</td>

</tr>
<?php } ?>

</table>

</div>
</body>
</html>