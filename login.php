<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<style>
body{
    font-family:Segoe UI;
    background:linear-gradient(to right,#667eea,#764ba2);
}
.login-box{
    width:300px;
    margin:100px auto;
    background:white;
    padding:25px;
    border-radius:10px;
}
.login-box h2{
    text-align:center;
    margin-bottom:20px;
}
.login-box input{
    width:100%;
    height:40px;
    margin-bottom:15px;
    padding:0 10px;
    border:1px solid #ccc;
    border-radius:6px;
    box-sizing:border-box;
}
.login-box button{
    width:100%;
    height:40px;
    background:#667eea;
    color:white;
    border:none;
    border-radius:6px;
    cursor:pointer;
}
.login-box p{
    text-align:center;
    margin-top:10px;
}
.login-box a{
    color:#667eea;
    font-weight:bold;
    text-decoration:underline;
}
</style>
</head>
<body>

<form class="login-box" method="POST" action="proses_login.php">
<h2>🍽️ RestFar</h2>
<input type="text" name="username" placeholder="Username" required>
<input type="password" name="password" placeholder="Password" required>
<button type="submit">Login</button>
<p>Belum punya akun? <a href="register.php">Daftar</a></p>
</form>

</body>
</html>