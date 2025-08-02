<?php

include "service/config.php";

if (isset($_POST['button_regis_motorcyle'])) {
    $name = $_POST['name'];
    $plat = $_POST['plat'];
    $motorcyle = $_POST['motorcyle'];
    $service = $_POST['service'];
    
    $sql = "INSERT INTO `tamu` (`name`, `plat`, `motorcyle`, `service`) VALUES ('$name', '$plat', '$motorcyle', '$service')";

    if ($conn->query($sql)) {
        $motorcyle_message = "Pendaftaran Berhasil! SILAHKAN SCREENSHOOT PERNYATAAN DIBAWAH INI";
        echo "<script>alert('$motorcyle_message'); window.location.href='index.php?menu=struk';</script>";
        exit;
    } else {
        $motorcyle_message = "Pendaftaran Gagal! COBA KEMBALI";
        echo "<script>alert('$motorcyle_message'); window.location.href='index.php?menu=motorcyle';</script>";
        exit;
    }
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
    <link rel="stylesheet" href="style/style_motorcyle.css">
</head>

<body>
    <!-- <script>
        alert('Login Berhasil!')
    </script> -->
    
    <form method="post">
        <div class="container_regis_motorcyle">
            <h1>PENDAFTARAN SERVICE RODA DUA</h1>
            <p>Varian Service Yang Bisa Anda Coba!</p>

            <button type="button" class="btn1">KARBURATOR</button>
            <button type="button" class="btn2">REM</button>
            <button type="button" class="btn3">Lampu</button>
            <button type="button" class="btn4">CVT</button>
            <button type="button" class="btn5">SHOCKBREAKER</button><br>

            <input type="text" name="name" placeholder="Input Name" required><br>
            <input type="text" name="plat" placeholder="Input Plat No" required><br>
            <input type="text" name="motorcyle" placeholder="Input Merk Motorcyle" required><br>
            <input type="text" name="service" placeholder="Input Variant Service" required><br>

            <button type="submit" name="button_regis_motorcyle" class="button_regis_motorcyle">Daftar Sekarang!</button>
        </div>
    </form>
</body>

</html>