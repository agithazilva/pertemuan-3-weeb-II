<?php
include 'koneksi.php';

if (isset($_POST['register'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = mysqli_query($koneksi, "INSERT INTO tb_user (username, password) VALUES ('$username','$password')");
    if ($query) {
        echo "<script>alert('Registrasi berhasil, silakan login'); window.location='login.php';</script>";
    } else {
        echo "<script>alert('Gagal registrasi');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
</head>
<body>
    <h2>Registrasi Akun</h2>
    <form method="POST">
        <label>Username</label><br>
        <input type="text" name="username" required><br><br>

        <label>Password</label><br>
        <input type="password" name="password" required><br><br>

        <input type="submit" name="register" value="Register"><br><br>

        Sudah punya akun? <a href="login.php">Login</a>
    </form>
</body>
</html>
