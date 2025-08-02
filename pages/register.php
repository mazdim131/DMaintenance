<?php
include "service/config.php";

if (isset($_POST['button_register'])) {
    $username = $_POST['username'] ?? "";
    $password = $_POST['password'] ?? "";
    $sql = "INSERT INTO `akun` (`username`, `password`) VALUES ('$username', '$password')";
    if ($conn->query($sql)) {
        $register_message = "Registrasi Berhasil! SELAMAT DATANG";
        $_SESSION['username'] = $username;
        echo "<script>alert('$register_message'); window.location.href='index.php?menu=akun';</script>";
        exit;
    } else {
        $register_message = "Registrasi Gagal! COBA KEMBALI";
        echo "<script>alert('$register_message'); window.location.href='index.php?menu=akun';</script>";
        exit;
    }
}

// if (isset($_SESSION['username'])) {
//     echo "<p class='sesi_username_success'>Sesi username: " . $_SESSION['username'] . "</p>";
// } else {
//     echo "<p class='sesi_username_error'>Sesi username tidak terisi</p>";
// }
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
    <link rel="stylesheet" href="style/style_register.css">
</head>

<body>
    <top></top>
    <main>
        <form method="post">
            <h1 class="tittle-top">Pendaftaran-akun</h1>
            <p class="tittle-p">Daftar akun anda disini untuk masuk menuju fitur pendaftaran service roda dua</p>
            <div class="container_register">
                <h1>REGISTRASI</h1>
                <p>Buat Akun Anda Disini!</p>
                <input type="text" name="username" placeholder="Input Username" required>
                <input type="password" name="password" placeholder="Input Password" required>
                <button type="submit" name="button_register">Buat Akun!</button>
                <p class="tittle-p">Saya sudah mempunyai akun <a href="index.php?menu=home">Login</a></p>
            </div>
        </form>
    </main>
</body>

</html>