<?php
include "recruitment/config_rekrut.php";

$menu = isset($_GET['menu']) ? basename($_GET['menu']) : 'home';

$halaman_terdaftar = ['rekrut', 'register', 'home_rekrut', 'panduan_rekrut'];

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recruitment~~</title>
    <link rel="stylesheet" href="recruitment/global.css">
</head>

<body>
    <navbar>
        <div class="navbar">
            <a href="rekrut.php?menu=home_rekrut" class="home">Home</a>
            <a href="rekrut.php?menu=register" class="pendaftaran">Daftar</a>
            <a href="rekrut.php?menu=panduan_rekrut" class="panduan">Panduan</a>
            <a href="index.php?menu=home" class="halaman_awal">Halaman-awal</a>
        </div>
    </navbar>

    <main>
        <?php
        if (in_array($menu, $halaman_terdaftar)) {
            include "recruitment/$menu.php";
        }
        ?>
    </main>

    <!-- <footer>
        <hr />
        <p class="footer">Copyright @maz 2025</p>
    </footer> -->
</body>

</html>