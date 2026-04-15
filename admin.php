<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("location: login.php");
    exit;
}

$username = $_SESSION['username'];
$role     = $_SESSION['role'];

/* STATISTIK */
$total_pesanan = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM pesanan"))['total'];
$total_user    = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM user WHERE role='koki'"))['total'];
$total_admin   = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM user WHERE role='admin'"))['total'];

$open     = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM pesanan WHERE status='open'"))['total'];
$progress = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM pesanan WHERE status='in_progress'"))['total'];
$done     = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM pesanan WHERE status='done'"))['total'];

/* DATA */
$data = mysqli_query($conn,"
SELECT p.*, u.username 
FROM pesanan p
LEFT JOIN user u ON p.user_id=u.id
ORDER BY p.id DESC
");

$koki = mysqli_query($conn,"SELECT * FROM user WHERE role='koki'");
$user  = mysqli_query($conn,"SELECT * FROM user");
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard Admin</title>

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

.form-grid{
    display:flex;
    flex-wrap:wrap;
    gap:10px;
}
.form-grid > *{
    flex:1 1 calc(33.333% - 10px);
}
.form-grid input,
.form-grid select{
    height:40px;
    padding:0 10px;
    border:1px solid #ccc;
    border-radius:6px;
    width:100%;
    box-sizing:border-box;
}

input[type="number"]{
    appearance:textfield;
}
input[type="number"]::-webkit-inner-spin-button{
    display:none;
}

input[type="file"]{
    border:none;
}

.form-grid button{
    flex:1 1 100%;
    height:40px;
    background:#667eea;
    color:white;
    border:none;
    border-radius:6px;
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
.edit{background:blue;}
.hapus{background:red;}
.logout{
    background:red;
    color:white;
    padding:6px 12px;
    border-radius:6px;
    text-decoration:none;
}

.file-link{
    font-weight:bold;
}
</style>

<script>
function confirmDelete(id) {
    if (confirm("Apakah Anda yakin ingin menghapus pesanan ini?")) {
        window.location.href = "hapus.php?id=" + id;
    }
}
</script>

</head>
<body>

<div class="container">

<h2>📊 Dashboard Admin</h2>

<div class="header">
<div>👤 <?= $username ?> (<?= $role ?>)</div>
<a href="logout.php" class="logout">Logout</a>
</div>

<!-- STAT -->
<div class="stat-box">
<div class="card"><?= $total_pesanan ?><br>Pesanan</div>
<div class="card"><?= $total_user ?><br>Koki</div>
<div class="card"><?= $total_admin ?><br>Admin</div>
<div class="card"><?= $open ?><br>Open</div>
<div class="card"><?= $progress ?><br>Progress</div>
<div class="card"><?= $done ?><br>Done</div>
</div>

<!-- FORM -->
<h3>Tambah Pesanan</h3>
<form class="form-grid" action="simpan_pesanan.php" method="POST" enctype="multipart/form-data">

<select name="user_id" required>
<option value="">-- Pilih Koki --</option>
<?php while($k=mysqli_fetch_assoc($koki)){ ?>
<option value="<?= $k['id'] ?>"><?= $k['username'] ?></option>
<?php } ?>
</select>

<select name="meja" required>
<option value="">-- Pilih Meja --</option>
<?php for($i=1;$i<=10;$i++){ ?>
<option value="<?= $i ?>">Meja <?= $i ?></option>
<?php } ?>
</select>

<input type="text" name="menu" placeholder="Menu" required>
<input type="number" name="jumlah" placeholder="Jumlah" required>
<input type="number" name="harga" placeholder="Harga" required>
<input type="file" name="file">

<button type="submit">Simpan</button>
</form>

<!-- DATA -->
<h3>📋 Data Pesanan</h3>
<table border="1" cellpadding="10" cellspacing="0">
<tr>
<th>No</th><th>User</th><th>Meja</th><th>Menu</th>
<th>Jumlah</th><th>Harga</th><th>Total</th>
<th>Status</th><th>File</th><th>Aksi</th>
</tr>

<?php $no=1; while($r=mysqli_fetch_assoc($data)){
$status=strtolower($r['status']); ?>
<tr>
<td><?= $no++ ?></td>
<td><?= $r['username'] ?? '-' ?></td>
<td><?= $r['meja'] ?></td>
<td><?= $r['menu'] ?></td>
<td><?= $r['jumlah'] ?></td>
<td><?= $r['harga'] ?></td>
<td><?= $r['total'] ?></td>

<td>
<?= $status=='open' ? "<span class='status-open'>Open</span>" :
($status=='in_progress' ? "<span class='status-progress'>Progress</span>" :
"<span class='status-done'>Done</span>") ?>
</td>

<!-- FILE -->
<td>
<?php 
if(!empty($r['file']) && file_exists("upload/" . $r['file'])){
    $path = "upload/" . $r['file'];
    $ext = strtolower(pathinfo($r['file'], PATHINFO_EXTENSION));

    if(in_array($ext, ['jpg','jpeg','png'])){
        $label = "🖼️ Gambar";
    }elseif($ext == 'pdf'){
        $label = "📄 PDF";
    }elseif(in_array($ext, ['xls','xlsx'])){
        $label = "📊 Excel";
    }elseif(in_array($ext, ['doc','docx'])){
        $label = "📝 Word";
    }else{
        $label = "📁 File";
    }
    echo "<a href='$path' target='_blank'>$label</a>";
} else { 
    echo "-"; 
} 
?>
</td>

<!-- AKSI DENGAN ALERT KONFIRMASI -->
<td class="aksi">

<?php if($status=='open'){ ?>
<form action="status.php" method="GET">
<input type="hidden" name="id" value="<?= $r['id'] ?>">
<input type="hidden" name="status" value="in_progress">
<button class="proses" type="submit">Proses</button>
</form>
<?php } ?>

<?php if($status=='in_progress'){ ?>
<form action="status.php" method="GET">
<input type="hidden" name="id" value="<?= $r['id'] ?>">
<input type="hidden" name="status" value="done">
<button class="selesai" type="submit">Selesai</button>
</form>
<?php } ?>

<?php if($status=='done'){ ?>
<button class="done-btn" disabled>✓ Selesai</button>
<?php } ?>

<a class="edit" href="edit.php?id=<?= $r['id'] ?>">Edit</a>
<a class="hapus" href="javascript:void(0)" onclick="confirmDelete(<?= $r['id'] ?>)">Hapus</a>

</td>
</tr>
<?php } ?>
</table>

<!-- USER -->
<h3>👥 Daftar User</h3>
<table border="1" cellpadding="10" cellspacing="0">
<tr>
<th>No</th><th>Username</th><th>Role</th>
</tr>

<?php $no=1; while($u=mysqli_fetch_assoc($user)){ ?>
<tr>
<td><?= $no++ ?></td>
<td><?= $u['username'] ?></td>
<td><?= $u['role'] ?></td>
</tr>
<?php } ?>

</table>

</div>
</body>
</html>