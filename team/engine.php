<?php
include 'config_team.php';

if (isset($_POST['btn_engine'])) {
    $name = $_POST['name'] ?? "";
    $telepon = $_POST['telepon'] ?? "";
    $koordinat = $_POST['koordinat'] ?? "";

    $sql = "INSERT INTO `engine` (`name`, `telepon`, `koordinat`) VALUES ('$name', '$telepon', '$koordinat')";

    if ($conn->query($sql)) {
        $engine_message = "Keluhan Terkirim! Tunggu Petugas Kami Menghubungi Anda Untuk Informasi Lebih Lanjut";
        echo "<script>alert('$engine_message'); window.location.href='finish.html';</script>";
    } else {
        $engine_message = "Keluhan Gagal Terkirim!";
        echo "<script>alert('$engine_message'); window.location.href='engine.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
    <link rel="stylesheet" href="style_team.css">
</head>

<body>
    <main>
        <form method="post">
            <div class="container_engine">
                <h1>Spesialis Mesin</h1>
                <p>Team Ini Dipanggil Khusus Untuk Spesialis Mesin</p>    

                <input type="text" name="name" placeholder="Input Your Name" required><br>
                <input type="text" name="telepon" placeholder="Input No Telepon" required><br>
                <input type="text" name="koordinat" placeholder="Input Koordinat Place" required><br>
                <textarea name="statement" placeholder="Describe Your problem" required></textarea><br>

                <button type="submit" name="btn_engine">Kirim Keluhan</button>
            </div>
        </form>
    </main>
</body>

</html>