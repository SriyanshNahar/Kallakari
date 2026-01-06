<?php
session_start();
require '../database/connection.php';
$msg = '';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $username = $conn->real_escape_string($_POST['username']);
    $password = md5($_POST['password']); // use bcrypt later

    $stmt = $conn->prepare("SELECT id FROM admins WHERE username=? AND password=? LIMIT 1");
    $stmt->bind_param('ss',$username,$password);
    $stmt->execute();
    $stmt->store_result();
    if($stmt->num_rows){
        $stmt->bind_result($id); $stmt->fetch();
        $_SESSION['admin_id'] = $id;
        header('Location: dashboard.php'); exit;
    } else {
        $msg = '❌ Invalid username or password';
    }
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Kallakari Admin Login</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">

<style>
body {
    background: linear-gradient(135deg, #111827, #1f2937);
    height: 100vh;
    display:flex;
    align-items:center;
    justify-content:center;
    font-family: 'Segoe UI', sans-serif;
}
.login-box {
    width:400px;
    background:#ffffff10;
    backdrop-filter: blur(12px);
    border-radius:12px;
    padding:35px;
    box-shadow:0 8px 20px rgba(0,0,0,0.25);
    border:1px solid rgba(255,255,255,0.2);
}
.login-title {
    text-align:center;
    font-weight:700;
    font-size:24px;
    color:white;
    margin-bottom:20px;
}
input {
    background:#1f2937 !important;
    border:none;
    color:white !important;
}
input::placeholder{ color:#9ca3af; }
.btn-login {
    background:#facc15;
    border:none;
    color:#111;
    font-weight:bold;
}
.btn-login:hover { background:#eab308; }
.logo-box {
    text-align:center;
    margin-bottom:20px;
}
.logo-box img{
    width:80px;
    filter: drop-shadow(0px 0px 10px #facc15);
}
.alert-custom {
    background: #ff4444;
    color: white;
    border:none;
    padding:10px;
    border-radius:6px;
    font-size:14px;
}
.demo {
    font-size:13px; text-align:center; color:#e5e7eb; margin-top:10px;
}
</style>
</head>
<body>

<div class="login-box">

    <div class="logo-box">
        <img src="../assets/images/logo1.png" alt="Logo">
    </div>

    <h2 class="login-title">Kallakari Admin</h2>

    <?php if($msg): ?>
      <div class="alert-custom mb-3"><?= $msg ?></div>
    <?php endif; ?>

    <form method="post">
        <div class="mb-3">
            <input type="text" name="username" class="form-control py-2" placeholder="Username" required>
        </div>

        <div class="mb-3">
            <input type="password" name="password" class="form-control py-2" placeholder="Password" required>
        </div>

        <button class="btn btn-login w-100 py-2">Login</button>
    </form>



</div>

</body>
</html>
