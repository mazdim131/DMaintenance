<?php
include "service/config.php";

if (isset($_POST['btn_log_market'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM `akun` WHERE username = '$username' AND password = '$password'";

    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $data = $result->fetch_assoc();
        echo "<script>alert('Sesi login berhasil!'); window.location.href = 'index.php?menu=market';</script>";
    } else {
        echo "<script>alert('Sesi login gagal! Periksa kembali username dan password...'); window.location.href = 'index.php?menu=home';</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Untuk Melanjutkan!</title>
    <link rel="stylesheet" href="style/style_logmarket.css">
</head>

<body>
    <form method="post">
        <div class="container_log_all">
            <h1>Login Untuk Masuk!</h1>
            <p>Masuk menuju akun anda untuk melanjutkan aktifitas</p>

            <input type="text" name="username" placeholder="Masukkan username" required><br>
            <input type="password" name="password" placeholder="Masukkan password" required><br>

            <button type="submit" name="btn_log_market">Login</button>
        </div>
    </form>
</body>

</html>