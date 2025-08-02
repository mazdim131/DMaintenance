<?php
include 'service/config.php';

if (isset($_POST['btn_submit_market'])) {
    $username = $_POST['username'];
    $telepon = $_POST['telepon'];
    $mpx1 = $_POST['mpx1'];
    $mpx2 = $_POST['mpx2'];
    $busi = $_POST['busi'];
    $remdepan = $_POST['remdepan'];
    $rembelakang = $_POST['rembelakang'];

    $sql = "INSERT INTO `market` (`username`, `telepon`, `mpx1`, `mpx2`, `busi`, `remdepan`, `rembelakang`) VALUES ('$username' , '$telepon', '$mpx1', '$mpx2', '$busi', '$remdepan', '$rembelakang')";

    if ($conn->query($sql)) {
        $true_message = "Data pembelian tersimpan! Harap tunggu hingga petugas kami memvalidasi data tersebut";
        echo "<script>alert('$true_message'); window.location.href = 'index.php?menu=home';</script>";
    } else {
        $false_message = "Data pembelian gagal tersimpan! Coba kembali";
        echo "<script>alert('$false_message'); window.location.href = 'index.php?menu=market';</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
    <link rel="stylesheet" href="style/style_market.css">
</head>

<body>
    <form method="post">
        <div class="top">
            <h1>Form Pembelian Item</h1>
            <p>Ketik Jumlah Item Yang Anda Beli Di Form Item Yang Akan Anda Beli!</p>
        </div>
        <div class="container_market">
            <p>Identitas Diri</p>
            <input type="text" name="username" placeholder="Masukkan Nama Lengkap" required>
            <input type="text" name="telepon" placeholder="Masukkan No Telepon" required>

            <p>Jumlah Pembelian Item</p>
            <label>Oli Mesin Motor MPX1:</label><br>
            <input type="text" name="mpx1" placeholder="Masukkan Jumlah Pembelian"><br>

            <label>Oli Mesin Motor MPX2:</label><br>
            <input type="text" name="mpx2" placeholder="Masukkan Jumlah Pembelian"><br>

            <label>Tutup kepala busi:</label><br>
            <input type="text" name="busi" placeholder="Masukkan Jumlah Pembelian"><br>

            <label>Kampas rem depan(satria 150):</label><br>
            <input type="text" name="remdepan" placeholder="Masukkan Jumlah Pembelian"><br>

            <label>Kampas rem belakang:</label><br>
            <input type="text" name="rembelakang" placeholder="Masukkan Jumlah Pembelian"><br>

            <button type="submit" name="btn_submit_market">Beli</button>
            <p>*isi yang perlu, kosongkan yang tidak perlu, Identitas Wajib Di isi!</p>
            <hr />

            <h3>Keterangan Harga</h3>
            <table>
                <div class="table">
                    <!-- top -->
                    <tr>
                        <th>Produk</th>
                        <th>Merk</th>
                        <th>Harga</th>
                    </tr>

                    <!-- bottom -->
                    <tr>
                        <td>Oli Mesin</td>
                        <td>MPX1&MPX2</td>
                        <td>RP 65.000</td>
                    </tr>

                    <tr>
                        <td>Oli Gardan</td>
                        <td>AHM</td>
                        <td>RP 25.000</td>
                    </tr>

                    <tr>
                        <td>Minyak Rem</td>
                        <td>Jumbo</td>
                        <td>RP 10.000</td>
                    </tr>

                    <tr>
                        <td>Tutup Kepala Busi</td>
                        <td>Hinowa</td>
                        <td>RP 40.000</td>
                    </tr>
                </div>
            </table>
        </div>
    </form>
</body>

</html>