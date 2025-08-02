<?php
session_start();
$menu = isset($_GET['menu']) ? $_GET['menu'] : 'home';

$halaman_terdaftar = ['home', 'akun', 'motorcyle', 'login', 'struk', 'keluhan', 'about', 'pgw', 'register', 'ugd', 'finish', 'market', 'panduan', 'kontak', 'games', 'cookies', 'log_market', 'log_ugd']
?>

<!-- query input_keluhan -->
<?php
include "service/config.php";

if (isset($_POST['btn_keluhan'])) {
    $email = $_POST['email'] ?? "";
    $input_problem = $_POST['input_problem'] ?? "";
    $sql = "INSERT INTO `keluhan` (`email`, `input_problem`) VALUES ('$email', '$input_problem')";

    if ($conn->query($sql)) {
        echo "<script>alert('Keluhan Terkirim! Kami akan memeriksa keluhan anda...');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>.DMaintenence.</title>
    <link rel="stylesheet" href="style/style_index.css">
</head>

<body>
    <navbar>
        <form method="post">
            <div class="navbar">
                <!-- function search -->
                <script>
                    function searchpage() {
                        const searchvalue = document.getElementById('search').value.trim()
                        if (!searchvalue) {
                            alert('Harap isi input an!')
                            return
                        }

                        function searchpage() {
                            console.log('searchpage sudah di-load')
                        }

                        if (searchvalue == 'xampp') {
                            alert('Selamat datang di halaman database')
                            window.location.href = "http://localhost/phpmyadmin/"
                        } else if (searchvalue == 'youtube') {
                            alert('Selamat datang di halaman youtube')
                            window.location.href = "https://www.youtube.com/"
                        } else if (searchvalue == 'goggle') {
                            alert('Selamat datang di halaman goggle')
                            window.location.href = "https://www.google.com/search?q="
                        } else if (searchvalue == 'whatsapp') {
                            alert('Selamat datang di halaman whatsapp')
                            window.location.href = "https://web.whatsapp.com/"


                        } else if (searchvalue == 'beranda') {
                            alert('Anda sekarang berada di halaman beranda')
                            window.location.href = "index.php?menu=home"
                        } else if (searchvalue == 'akun') {
                            alert('Selamat datang di halaman pengaturan akun')
                            window.location.href = "index.php?menu=akun"
                        } else if (searchvalue == 'gawat darurat') {
                            alert('Selamat datang di halaman gawat darurat')
                            window.location.href = "index.php?menu=ugd";
                        } else if (searchvalue == 'pendaftaran akun') {
                            alert('Selamat datang di halaman pendaftaran akun')
                            window.location.href = "index.php?menu=register"
                        } else if (searchvalue == 'tentang') {
                            alert('Selamat datang di halaman yang membahas tentang DMaintenance')
                            window.location.href = "index.php?menu=about"
                        } else if (searchvalue == 'marketplace') {
                            alert('Selamat datang di halaman pembelian item/barang')
                            window.location.href = 'index.php?menu=market'
                        } else if (searchvalue == 'panduan') {
                            window.location.href = 'index.php?menu=panduan'
                        } else if (searchvalue == 'Recruitment') {
                            alert('Selamat datang di halaman perekrutan calon pegawai baru!')
                            window.location.href = 'rekrut.php?menu=home_rekrut'
                        } else if (searchvalue == 'games') {
                            alert('Selamat datang di halaman bermain DMaintenance... Enjoy your game!')
                            window.location.href = 'games.php?menu=home_games'
                        } else if (searchvalue == 'keluhan') {
                            alert('Selamat datang di halaman keluhan pengguna! silahkan ketik keluhan yang anda rasakan')
                            window.location.href = 'index.php?menu=keluhan'
                        } else if (searchvalue == 'register') {
                            alert('Selamat datang di halaman register akun Dmaintenance')
                            window.location.href = "index.php?menu=register"
                        } else if (searchvalue == 'ugd') {
                            alert('Selamat datang di halaman unit gawat darurat')
                            window.location.href = "index.php?menu=ugd"
                        } else if (searchvalue == 'costumer service') {
                            alert('Selamat datang di halaman costumer service')
                            window.location.href = "index.php?menu=kontak"
                        }
                    }
                </script>
                <!-- function dropdown -->

                <button type="button" onclick="searchpage()" name="btn_search" class="btn_search">Search</button>
                <input id="search" class="search_engine" placeholder="Type here to search page">

                <a href="index.php?menu=home" class="home" style="margin-left: 50px;">Beranda</a>
                <a href="index.php?menu=akun" class="akun" style="margin-left: 160px;">Akun</a>
                <a href="index.php?menu=panduan" class="panduan" style="margin-left: 250px;">Panduan</a>
                <a href="index.php?menu=register" class="register" style="margin-left: 360px;">Register</a>
                <a href="index.php?menu=about" class="tentang" style="margin-left: 460px;">Tentang</a>
                <a href="index.php?menu=market" class="market" style="margin-left: 550px;">Marketplace</a>
            </div>
        </form>
    </navbar>

    <content>
        <?php

        if (in_array($menu, $halaman_terdaftar)) {
            include "pages/$menu.php";
        } else {
            echo "<p>Halaman Tidak Ditemukan!</p>";
        }

        ?>
    </content>

    <footer>
        <link rel="stylesheet" href="style/style_footer.css">
        <form method="post">
            <div class="container_footer_top">

                <button type="submit" name="btn_youtube">Subscribe</button>
                <?php
                if (isset($_POST['btn_youtube'])) {
                    echo "<script>alert('Selamat datang di chanel kami!'); window.location.href='https://www.youtube.com/results?search_query=Dimazzhs10';</script>";
                }
                ?>
                <a href="https://www.youtube.com/">
                    <img src="image/yt.png" alt="..." style="height: 80px; position: absolute; margin-left: 550px; margin-top: 15px; border-radius: 30px;">
                </a>

                <h1>Dukung Chanel Kami!</h1>
                <p>Kami mempunyai chanel youtube yang berisi seputaran dunia<br>
                    otomotif mencakup tips tips perawatan motor yang bisa<br>
                    membantu hobi otomotif anda. Jadi tunggu apa lagi?<br> Subscribe chanel kami sekarang juga!
                </p>

            </div>
            <form method="post">
                <div class="container_footer_bottom">
                    <!-- forum keluhan(trial) -->
                    <h2 class="keluhan_tittle">Form Keluhan</h2>
                    <input type="email" name="email" class="input_email" placeholder="Masukkan email anda"><br>
                    <textarea name="input_problem" placeholder="Masukkan keluhan anda" class="input_keluhan"></textarea><br>
                    <button type="submit" name="btn_keluhan" class="btn_keluhan">Kirim keluhan</button>

                    <a href="index.php?menu=about">
                        <img src="image/Black Retro Motorcycle Circle Logo.png" alt="..." style="height: 130px; margin-left: 40px; border-radius: 50px; position: absolute; border-radius: 50px; margin-top: 30px;"><br>
                    </a>

                    <a class="fitur" style="color: black;">Tentang-kami</a><br><br>
                    <a href="index.php?menu=about" class="fitur">Kontak</a><br><br>
                    <a href="index.php?menu=about" class="fitur">Alamat kantor</a><br><br>
                    <a href="index.php?menu=about" class="fitur">Media sosial</a>
                </div>
            </form>
        </form>
    </footer>
</body>

</html>