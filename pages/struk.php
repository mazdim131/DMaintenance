<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
    <link rel="stylesheet" href="style/style_struk.css">
</head>

<body>
    <main>
        <div class="container_struk">
            <h1>STRUK PENDAFTARAN</h1>
            <p>Harap Untuk Menscreenshoot Struk Tersebut Untuk Nanti Menjadi Bukti Anda Telah Mengisi Form Pendaftaran</p>
            <?php
            include "service/config.php";

            $sql = "SELECT * FROM `tamu` ORDER BY `id` DESC LIMIT 1";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<h3>ID: </h3>" . $row["id"] . "<br>";
                    echo "<h3>Nama: </h3> " . $row["name"] . "<br>";
                    echo "<h3>Plat No: </h3>" . $row["plat"] . "<br>";
                    echo "<h3>Jenis Motor: </h3>" . $row["motorcyle"] . "<br>";
                    echo "<h3>Jenis Service: </h3>" . $row["service"] . "<br>";
                }
            } else {
                echo "Tidak ada data / data belum di isi";
            }
            ?>
        </div>

        <form method="post" action="index.php?menu=home">
            <button type="submit" class="btn_strk">Selesai!</button>
        </form>
    </main>
</body>

</html>