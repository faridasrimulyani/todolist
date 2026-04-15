<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>
<style>
body{
    font-family:Segoe UI;
    background:linear-gradient(to right,#667eea,#764ba2);
}
.register-box{
    width:300px;
    margin:100px auto;
    background:white;
    padding:25px;
    border-radius:10px;
}
.register-box h2{
    text-align:center;
    margin-bottom:20px;
}
.register-box input,
.register-box select{
    width:100%;
    height:40px;
    margin-bottom:15px;
    padding:0 10px;
    border:1px solid #ccc;
    border-radius:6px;
    box-sizing:border-box;
}
.register-box button{
    width:100%;
    height:40px;
    background:#667eea;
    color:white;
    border:none;
    border-radius:6px;
    cursor:pointer;
}
.register-box p{
    text-align:center;
    margin-top:10px;
}
.register-box a{
    color:#667eea;
    font-weight:bold;
    text-decoration:underline;
}
</style>
</head>
<body>

<form class="register-box" method="POST" action="proses_register.php">
<h2>📝 Register</h2>
<input type="text" name="username" placeholder="Username" required>
<input type="password" name="password" placeholder="Password" required>
<select name="role" required>
<option value="">-- Pilih Role --</option>
<option value="admin">Admin</option>
<option value="koki">Koki</option>
</select>
<button type="submit">Daftar</button>
<p>Sudah punya akun? <a href="login.php">Login</a></p>
</form>

</body>
</html>