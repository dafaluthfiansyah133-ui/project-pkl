<?php
include 'config.php';

if (isset($_POST['register'])) {
    $username = $_POST['username'];
    $email    = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role     = $_POST['role'];

    // Cek apakah email sudah ada
    $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    if (mysqli_num_rows($check) > 0) {
        echo "<script>alert('Email sudah terdaftar! Gunakan email lain.'); window.location='register.php';</script>";
        exit;
    }

    // Kalau belum ada, baru insert
    $query = "INSERT INTO users (username, email, password, role)
              VALUES ('$username', '$email', '$password', '$role')";


    echo "<script>alert('Registrasi berhasil! Silakan login.'); window.location='index.php';</script>";
}
?>

<form method="POST">
    <h2>Register</h2>

    <input type="text" name="username" placeholder="Username" required><br>
    <input type="email" name="email" placeholder="Email" required><br>
    <input type="password" name="password" placeholder="Password" required><br>

    <select name="role" required>
        <option value="">Pilih Role</option>
        <option value="1">Role Level 1</option>
        <option value="2">Role Level 2</option>
        <option value="3">Role Level 3</option>
    </select><br>

    <button type="submit" name="register">Daftar</button>
    <p>sudah punya akun? <a href="index.php">masuk</a></p>
</form>