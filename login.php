<?php
require 'function.php';

// redirect kalau sudah login
if (isset($_SESSION['log']) && isset($_SESSION['role'])) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: assets/admin/index.php");
    } else {
        header("Location: assets/user/index.php");
    }
    exit;
}

if (isset($_POST['login'])) {
    $email    = $_POST['email'];
    $password = $_POST['password'];

    $cek = mysqli_query($conn,
        "SELECT * FROM login WHERE email='$email' AND password='$password'"
    );

    if ($cek && mysqli_num_rows($cek) > 0) {
        $user = mysqli_fetch_assoc($cek);
        $_SESSION['log']  = true;
        $_SESSION['role'] = $user['role'];

        header("Location: assets/".$user['role']."/index.php");
        exit;
    } else {
        echo "<script>alert('Email atau password salah');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login - IASPRO</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
<link href="css/styles.css" rel="stylesheet">
<script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js"></script>

<style>
*{box-sizing:border-box}

body{
    font-family:'Inter',sans-serif;
    min-height:100vh;
    margin:0;
    display:flex;
    align-items:center;
    justify-content:center;
    background:
        radial-gradient(circle at top left, rgba(255,255,255,.25), transparent 40%),
        linear-gradient(135deg,#4e73df,#1cc88a);
}

/* CARD */
.card-login{
    background:rgba(255,255,255,.96);
    width:100%;
    max-width:420px;
    padding:45px 40px;
    border-radius:28px;
    box-shadow:
        0 25px 60px rgba(0,0,0,.25),
        inset 0 0 0 1px rgba(255,255,255,.4);
    text-align:center;
    animation:fadeUp .8s ease;
}

@keyframes fadeUp{
    from{opacity:0;transform:translateY(20px)}
    to{opacity:1;transform:none}
}

/* LOGO */
.logo-img{
    width:110px;
    margin-bottom:18px;
    border-radius:16px;
    box-shadow:0 8px 20px rgba(0,0,0,.15);
}

.card-login h3{
    font-weight:700;
    color:#1f2d3d;
    margin-bottom:4px;
    letter-spacing:-.5px;
}

.card-login p{
    font-size:14px;
    color:#6c757d;
    margin-bottom:35px;
}

/* INPUT */
.form-floating>.form-control{
    border-radius:14px;
    border:1px solid #dbe3ec;
    background:#f9fbff;
    padding-left:14px;
}

.form-floating>.form-control:focus{
    border-color:#4e73df;
    box-shadow:0 0 0 .2rem rgba(78,115,223,.15);
    background:#fff;
}

/* BUTTON */
.btn-login{
    background:linear-gradient(135deg,#4e73df,#224abe);
    border:none;
    padding:14px;
    border-radius:14px;
    font-weight:600;
    letter-spacing:.5px;
    transition:.3s;
}

.btn-login:hover{
    transform:translateY(-2px);
    box-shadow:0 10px 25px rgba(78,115,223,.4);
}

/* FOOTER */
.footer-text{
    margin-top:30px;
    font-size:11px;
    color:#9aa0a6;
    letter-spacing:1px;
}
</style>
</head>

<body>

<div class="card-login">
    <img src="iaspro.jpg" class="logo-img" alt="IASPRO">

    <h3>IASPRO</h3>
    <p>Sistem Informasi Arsip Surat</p>

    <form method="post">
        <div class="form-floating mb-3 text-start">
            <input type="email" class="form-control" name="email" id="email"
                   placeholder="Email" required>
            <label for="email"><i class="fas fa-envelope me-1"></i> Email</label>
        </div>

        <div class="form-floating mb-4 text-start">
            <input type="password" class="form-control" name="password" id="password"
                   placeholder="Password" required>
            <label for="password"><i class="fas fa-lock me-1"></i> Password</label>
        </div>

        <button type="submit" name="login"
                class="btn btn-login text-white w-100">
            <i class="fas fa-sign-in-alt me-2"></i> MASUK KE SISTEM
        </button>
    </form>

    <div class="footer-text">
        © <?= date('Y'); ?> IASPRO DIGITAL ARCHIVE
    </div>
</div>

</body>
</html>
