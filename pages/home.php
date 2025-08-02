<?php
include "service/config.php";

if (isset($_POST['log_motorcyle'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM `akun` WHERE username='$username' AND password='$password'";

    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $data = $result->fetch_assoc();
        echo "<script>alert('Login berhasil..., Selamat datang!'); window.location.href='index.php?menu=motorcyle';</script>";
    } else {
        echo "<script>alert('Username/password anda salah..., Coba kembali!'); window.location.href='index.php?menu=home';</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
    <link rel="stylesheet" href="style/style_home.css">
    <style>
        /* container produk 4 */
        .product-card4 {
            width: 250px;
            border: 1px solid #ddd;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
            margin-left: 65px;
        }

        .product-card4 img {
            width: 100%;
            height: 400px;
            object-fit: cover;
        }

        .product-info4 {
            padding: 15px;
        }

        .product-info4 h2 {
            font-size: 15px;
            margin-bottom: 10px;
            font-family: Verdana, Geneva, Tahoma, sans-serif;
        }

        .product-info4 p {
            font-size: 13px;
            color: #666;
            margin-bottom: 15px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .buy-btn4 {
            background-color: white;
            color: black;
            padding: 10px 20px;
            border: 1px solid black;
            border-radius: 5px;
            cursor: pointer;
        }

        .buy-btn4:hover {
            background-color: navy;
            color: white;
            border: none;
            transition: background-color 0.3s ease-in-out;
        }

        /* container produk 3 */
        .product-card3 {
            width: 250px;
            border: 1px solid #ddd;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
            margin-left: 345px;
            position: absolute;
        }

        .product-card3 img {
            width: 100%;
            height: 403px;
            object-fit: cover;
        }

        .product-info3 {
            padding: 15px;
        }

        .product-info3 h2 {
            font-size: 15px;
            margin-bottom: 10px;
            font-family: Verdana, Geneva, Tahoma, sans-serif;
        }

        .product-info3 p {
            font-size: 13px;
            color: #666;
            margin-bottom: 15px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .buy-btn3 {
            background-color: white;
            color: black;
            padding: 10px 20px;
            border: 1px solid black;
            border-radius: 5px;
            cursor: pointer;
        }

        .buy-btn3:hover {
            background-color: navy;
            color: white;
            border: none;
            transition: background-color 0.3s ease-in-out;
        }

        /* container produk 2 */
        .product-card2 {
            width: 250px;
            border: 1px solid #ddd;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
            margin-left: 620px;
            position: absolute;
        }

        .product-card2 img {
            width: 100%;
            height: 405px;
            object-fit: cover;
        }

        .product-info2 {
            padding: 15px;
        }

        .product-info2 h2 {
            font-size: 15px;
            margin-bottom: 10px;
            font-family: Verdana, Geneva, Tahoma, sans-serif;
        }

        .product-info2 p {
            font-size: 13px;
            color: #666;
            margin-bottom: 15px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .buy-btn2 {
            background-color: white;
            color: black;
            padding: 10px 20px;
            border: 1px solid black;
            border-radius: 5px;
            cursor: pointer;
        }

        .buy-btn2:hover {
            background-color: navy;
            color: white;
            border: none;
            transition: background-color 0.3s ease-in-out;
        }

        /* container produk 1 */
        .product-card1 {
            width: 250px;
            border: 1px solid #ddd;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
            margin-left: 895px;
            position: absolute;
        }

        .product-card1 img {
            width: 100%;
            height: 405px;
            object-fit: cover;
        }

        .product-info1 {
            padding: 15px;
        }

        .product-info1 h2 {
            font-size: 15px;
            margin-bottom: 10px;
            font-family: Verdana, Geneva, Tahoma, sans-serif;
        }

        .product-info1 p {
            font-size: 13px;
            color: #666;
            margin-bottom: 15px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .buy-btn1{
            background-color: white;
            color: black;
            padding: 10px 20px;
            border: 1px solid black;
            border-radius: 5px;
            cursor: pointer;
        }

        .buy-btn1:hover {
            background-color: navy;
            color: white;
            border: none;
            transition: background-color 0.3s ease-in-out;
        }
    </style>
</head>

<body>
    <form method="post" action="index.php?menu=log_ugd">

        <div class="container_gd">
            <h1>Gawat Darurat</h1>
            <p>Motor Anda Mogok? Daftar Melewati Form Ini. Di Form Ini Respon Anda Akan Diutamakan!</p>

            <button type="submit" class="statement">"Tolong rem saya blong"</button><br>
            <button type="submit" class="statement">"Tolong Motor Saya Mati Tiba-tiba"</button><br>
            <button type="submit" class="statement">"Bisa Tolong Check Motor Saya?"</button><br>
            <button type="submit" name="log_gd" class="button_gd">Panggil Montir</button>
        </div>
    </form>

    <form method="post">
        <div class="container_log_motorcyle">
            <h1>Pendaftaran service</h1>
            <p>Daftar kan motor anda untuk mendapatkan pelayanan service</p>

            <button type="button" class="b1">KARBURATOR</button>
            <button type="button" class="b2">REM</button>
            <button type="button" class="b3">CVT</button>
            <button type="button" class="b4">LAMPU</button>
            <button type="button" class="b5">SHOCKBREAKER</button>

            <input type="text" name="username" placeholder="Input Username"><br>
            <input type="password" name="password" placeholder="Input password"><br>

            <button type="submit" name="log_motorcyle" class="button_log_motorcyle">Login</button>
        </div>
    </form>
    <!-- kartu produk -->
    <div class="produk">
        <h1>Suku Cadang Motor</h1>
        <p>Tersedia Beberapa Suku Cadang Motor</p>
    </div>

    <form method="post" action="index.php?menu=log_market">
        <div class="product-card1">
            <img src="image/kampas belakang.jpeg" alt="Produk Image">
            <div class="product-info1">
                <h2>Kampas rem belakang</h2>
                <p>Harga: Rp 65.000</p>
                <button class="buy-btn1">Beli Sekarang</button>
            </div>
        </div>
    </form>

    <form method="post" action="index.php?menu=log_market">
        <div class="product-card2">
            <img src="image/kampas rem kagawa.jpeg" alt="Produk Image">
            <div class="product-info2">
                <h2>Kampas rem depan</h2>
                <p>Harga: Rp 55.000</p>
                <button class="buy-btn2">Beli Sekarang</button>
            </div>
        </div>
    </form>


    <form method="post" action="index.php?menu=log_market">
        <div class="product-card3">
            <img src="image/tutupbusi.jpeg" alt="Produk Image">
            <div class="product-info3">
                <h2>Tutup busi motor</h2>
                <p>Harga: Rp 40.000</p>
                <button class="buy-btn3">Beli Sekarang</button>
            </div>
        </div>
    </form>

    <form method="post" action="index.php?menu=log_market">
        <div class="product-card4">
            <img src="image/oli.jpeg" alt="Produk Image">
            <div class="product-info4">
                <h2>Oli mesin </h2>
                <p>Harga: Rp 65.000</p>
                <button class="buy-btn4">Beli Sekarang</button>
            </div>
        </div>
    </form>

</body>

</html>