<?php
include 'service/config.php';
?>

<head>
    <link rel="stylesheet" href="style/style_akun.css">
</head>

<body>
    <top>
        <h1 class="akun_h1_settingakun">Pengaturan Akun</h1>
    </top>
    <main>
        <div class="account-container">
            <?php
            if (!isset($_SESSION['username'])) {
                echo "<p>Anda belum mempunyai akun</p>";
            } else {
                $username = $_SESSION['username'];
                $sql = "SELECT * FROM `akun` WHERE username = '$username'";
                $result = $conn->query($sql);
                $user_data = $result->fetch_assoc();
                if ($user_data) {
                    echo "<div class='account-info'>";
                    echo "<p class='account-title'>Your Account</p> <hr />";
                    echo "<p class='account-detail'>Username: " . $user_data['username'] . "</p>";
                    echo "<p class='account-detail'>Password: " . $user_data['password'] . "</p>";
                    echo "</div>";
                } else {
                    echo "<p>Data pengguna tidak ditemukan / anda mungkin belum terdaftar</p>";
                }
                if (!$result) {
                    echo "Error: " . $conn->error;
                }
            }

            if (isset($_POST['delete_account'])) {
                $username = $_SESSION['username'];
                $sql = "DELETE FROM `akun` WHERE username = '$username'";
                if ($conn->query($sql)) {
                    session_destroy();
                    echo "<script>alert('Akun berhasil dihapus!'); window.location.href='index.php?menu=akun';</script>";
                } else {
                    echo "<script>alert('Gagal menghapus akun!');</script>";
                }
            }
            ?>

            <form method="post">
                <button type="submit" name="delete_account" class="btn_delete">Hapus Akun Ini</button>
            </form>
            <a href="index.php?menu=register" class="create_account">Buat Akun</a><br>
        </div>
    </main>
</body>