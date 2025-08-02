<?php
include "service/config.php";

if (isset($_POST['btn_agreement'])) {
    $name1 = $_POST['name1'] ?? "";
    $call1 = $_POST['call1'] ?? "";
    $name2 = $_POST['name2'] ?? "";
    $name3 = $_POST['name3'] ?? "";
    $call2 = $_POST['call2'] ?? "";

    $sql = "INSERT INTO `persetujuan` (`name1`, `call1`, `name2`, `name3`, `call2`) VALUES ('$name1', '$call1', '$name2', '$name3', '$call2')";

    if ($conn->query($sql)) {
        echo "<script>alert('Data telah berhasil kami terima!');</script>";
        echo "<script>window.location.href = 'index.php?menu=home';</script>";
    } else {
        echo "<script>alert('Data gagal terkirim!');</script>";
        echo "<script>window.location.href = 'agreement.php';</script>";
    }
}
?>
<script>
    // function codeverifikasi() {
    //     var code = prompt('Masukkan code verifikasi');

    //     if (code == 123) {
    //         alert('Code verifikasi yang anda masukkan BENAR');
    //         window.location.assign("index.php?menu=market")
    //     } else {
    //         alert('Code verifikasi yang anda masukkan SALAH');
    //         window.location.assign("agreement.php")
    //     }
    // }
</script>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Persetujuan orang tua</title>
    <link rel="stylesheet" href="style/style_agreeement.css">
</head>

<body>
    <main>
        <form method="post">
            <h1 class="tittle_agreement">Form Persetujuan orang tua</h1>
            <p class="detail_agreement">Di mohon untuk mengisi semua input an agar kami bisa mengirimkan kode verifikasi</p>
            <div class="container_agreement">
                <label>Nama lengkap anda :</label><br>
                <input type="text" name="name1" placeholder="Masukkan nama lengkap"><br>

                <label>Nomer telepon anda :</label><br>
                <input type="text" name="call1" placeholder="Masukkan nomer telepon"><br><br><br>

                <label>Nama lengkap ayah:</label><br>
                <input type="text" name="name2" placeholder="Masukkan nama lengkap"><br>

                <label>Nama lengkap ibu :</label><br>
                <input type="text" name="name3" placeholder="Masukkan nama lengkap"><br>

                <label>Nomer telepon orang tua :</label><br>
                <input type="text" name="call2" placeholder="Masukkan nomer telepon"><br>

                <button type="submit" name="btn_agreement">Simpan</button>
                <a href="login_agreement.php">Sudah memiliki persetujuan</a>
            </div>
        </form>
    </main>
</body>

</html>