<?php
include "config_rekrut.php";

if (isset($_POST['btn_rekrut'])) {
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $kontak = $_POST['kontak'];
    $email = $_POST['email'];
    $riwayat_pekerjaan = $_POST['riwayat_pekerjaan'];
    $riwayat_pendidikan = $_POST['riwayat_pendidikan'];
    $alasan_bekerja = $_POST['alasan_bekerja'];

    $sql = "INSERT INTO `recruitment` (`nama`, `alamat`, `kontak`, `email`, `riwayat_pekerjaan`, `riwayat_pendidikan`, `alasan_bekerja`) VALUES ('$nama', '$alamat', '$kontak', '$email', '$riwayat_pekerjaan', '$riwayat_pendidikan', '$alasan_bekerja')";

    if ($conn->query($sql)) {
        $rekrut_message = "Lamaran telah terkirim..., tunggu hingga petugas kami memberi anda pesan";
        echo "<script>alert('$rekrut_message'); window.location.href='rekrut.php?menu=home_rekrut';</script>";
    } else {
        $rekrut_message = "Lamaran gagal terkirim..., coba kembali";
        echo "<script>alert('$rekrut_message'); window.location.href='rekrut.php?menu=register;'</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
    <link rel="stylesheet" href="global.css">
</head>

<body>
    <main>
        <form method="post">
            <div class="container_recruitment">
                <h2 class="tittle">Pendaftaran</h2>
                <p class="detail">Form pendaftaran pegawai baru DMaintenance</p>

                <label>Nama panjang:</label><br>
                <input type="text" name="nama" placeholder="Masukkan nama panjang" required><br>

                <label>Alamat lengkap:</label><br>
                <input type="text" name="alamat" placeholder="Masukkan alamat lengkap" required><br>

                <label>No telepon:</label><br>
                <input type="text" name="kontak" placeholder="Masukkan nomor telepon" required><br>

                <label>Email aktif:</label><br>
                <input type="email" name="email" placeholder="Masukkan alamat email" required><br>

            <label>Riwayat pekerjaan:</label><br>
            <textarea name="riwayat_pekerjaan" placeholder="Masukkan riwayat pekerjaan" required></textarea><br>
            
            <label>Riwayat pendidikan:</label><br>
            <textarea name="riwayat_pendidikan" placeholder="Masukkan riwayat pendidikan" required></textarea><br>

            <label>Alasan bekerja:</label><br>
            <textarea name="alasan_bekerja" placeholder="Masukkan alasan bekerja" required></textarea><br>

                <button type="submit" name="btn_rekrut">Kirim lamaran</button>
            </div>
        </form>
    </main>
</body>

</html>