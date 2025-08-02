<?php
include "service/config.php";

if (isset($_POST['btn_logugd'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM `akun` WHERE username = '$username' AND password = '$password'";

    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $data = $result->fetch_assoc();
        echo "<script>alert('Sesi login berhasil'); window.location.href = 'index.php?menu=ugd';</script>";
    } else {
        echo "<script>alert('Sesi login gagal! Periksa kembali username dan password...');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Untuk Melanjutka</title>
    <link rel="stylesheet" href="style/style_logugd.css">
</head>

<body>
    <form method="post">
        <div class="container_logugd">
            <h1>Login Untuk Masuk!</h1>
            <p>Masuk menuju akun anda untuk melanjutkan aktifitas</p>

            <input type="text" name="username" placeholder="Masukkan username" required><br>
            <input type="password" name="password" placeholder="Masukkan password" required><br>

            <button type="submit" name="btn_logugd">Login</button>
        </div>
    </form>
</body>

</html>