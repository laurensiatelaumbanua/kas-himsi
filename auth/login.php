<?php
include '../config/koneksi.php';
session_start();

if (isset($_SESSION['log'])) {
    header("location:../pages/dashboard.php");
    exit;
}

$error_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = md5($_POST['password']);

    $sql   = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $query = mysqli_query($conn, $sql);

    if (!$query) {
        $error_message = "Terjadi Kendala Sistem: " . mysqli_error($conn);
    } else {
        if (mysqli_num_rows($query) > 0) {
            $user_data = mysqli_fetch_assoc($query);
            $_SESSION['log']  = true;
            $_SESSION['user'] = $username;
            $_SESSION['role'] = $user_data['role'];
            header("location:../pages/dashboard.php");
            exit;
        } else {
            $error_message = "Username atau Password salah!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Portal - KAS HIMSI USM</title>

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Montserrat',sans-serif;
        }

        body{
            background:linear-gradient(135deg,#0f766e 0%,#134e4a 40%,#065f46 100%);
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            padding:20px;
        }

        .login-card{
            background:rgba(255,255,255,0.12);
            backdrop-filter:blur(20px);
            width:100%;
            max-width:440px;
            padding:40px 35px;
            border-radius:20px;
            text-align:center;
            border:1px solid rgba(255,255,255,0.25);
            box-shadow:0 25px 50px -12px rgba(0,0,0,0.25);
        }

        .logo-box{
            width:80px;
            height:80px;
            border-radius:50%;
            margin:0 auto 15px;
            overflow:hidden;
            border:2px solid rgba(255,255,255,0.6);
        }

        .logo-box img{
            width:100%;
            height:100%;
            object-fit:cover;
        }

        h2{
            color:#fff;
            margin-bottom:25px;
            letter-spacing:1px;
        }

        .alert-danger{
            background:rgba(239,68,68,0.2);
            color:#fca5a5;
            padding:12px;
            border-radius:8px;
            margin-bottom:20px;
            font-size:13px;
            font-weight:600;
        }

        .form-group{
            margin-bottom:18px;
        }

        .form-group input{
            width:100%;
            padding:16px;
            border:none;
            border-radius:10px;
            background:#fff;
            font-size:15px;
            outline:none;
        }

        .btn-login{
            width:100%;
            background:#2a3241;
            color:#fff;
            border:none;
            padding:16px;
            border-radius:30px;
            cursor:pointer;
            font-size:16px;
            font-weight:600;
            margin-top:10px;
        }

        .btn-login:hover{
            background:#1e2530;
        }

        .footer-links{
            margin-top:20px;
        }

        .footer-links button{
            background:rgba(255,255,255,0.07);
            color:#fff;
            border:1px solid rgba(255,255,255,0.25);
            padding:10px 22px;
            border-radius:6px;
            cursor:pointer;
            font-weight:600;
        }
    </style>
</head>
<body>

<div class="login-card">

    <div class="logo-box">
        <img src="../assets/Logo.jpeg" alt="Logo HIMSI">
    </div>

    <h2>LOGIN</h2>

    <?php if(!empty($error_message)): ?>
        <div class="alert-danger">
            ⚠️ <?= $error_message; ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <input type="text" name="username" placeholder="Username" required>
        </div>

        <div class="form-group">
            <input type="password" name="password" placeholder="Password" required>
        </div>

        <button type="submit" class="btn-login">SIGN IN</button>
    </form>

    <div class="footer-links">
        <button type="button" onclick="window.location.href='../index.php';">
            Kembali
        </button>
    </div>

</div>

</body>
</html>