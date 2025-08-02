<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
</head>

<body>
    <main>
        <form method="post">
            <div class="container_job">
                <h1 class="row">Job-dibutuhkan</h1>
                <p class="raw">Papan pemberitahuan job yang sedang dibutuhkan</p>
                <hr />
                <table>
                    <?php
                    include "config_rekrut.php";
                    $sql_tabel_job = mysqli_query($conn, "SELECT * FROM `job_rekrut` ORDER BY created_at DESC");
                    if (!$sql_tabel_job) {
                        die('SQL error: ' . mysqli_error($conn));
                    }
                    if (mysqli_num_rows($sql_tabel_job) == 0) {
                        echo "<tr><td colspan='5'>Belum ada data yang tersedia</td></tr>";
                    } else {
                    ?>
                        <tr>
                            <th class="detail2">| Nama Pekerjaan |</th>
                            <th class="detail2">| Usia |</th>
                            <th class="detail2">| Kelamin |</th>
                            <th class="detail2">| Kontrak |</th>
                            <th class="detail2">| Gaji |</th>
                            <th class="detail2">| Aksi |</th>
                        </tr>
                        <?php
                        while ($list_tabel_job = mysqli_fetch_array($sql_tabel_job)) {
                        ?>
                            <tr>
                                <td class="output"><?php echo $list_tabel_job['nama']; ?></td>
                                <td class="output"><?php echo $list_tabel_job['usia']; ?></td>
                                <td class="output"><?php echo $list_tabel_job['kelamin']; ?></td>
                                <td class="output"><?php echo $list_tabel_job['kontrak']; ?></td>
                                <td class="output"><?php echo $list_tabel_job['gaji']; ?></td>
                                <td>
                                    <button type="button" class="btn_view" onclick="viewItem('<?php echo $list_tabel_job['nama']; ?>', '<?php echo $list_tabel_job['usia']; ?>', '<?php echo $list_tabel_job['kelamin']; ?>', '<?php echo $list_tabel_job['kontrak']; ?>', '<?php echo $list_tabel_job['gaji'] ?>')">View</button>
                                </td>
                            </tr>
                    <?php
                        }
                    }
                    ?>
                </table>
        </form>
        </div>
        <div id="viewModal" class="modal">
            <div class="modal-content">
                <span class="close" onclick="closeModal()">&times;</span>
                <h2>Detail Pekerjaan</h2>
                <p><strong class="row">Nama:</strong> <span id="modalNama" class="detail4"></span></p>
                <p><strong class="row">Usia:</strong> <span id="modalUsia" class="detail4"></span></p>
                <p><strong class="row">Kelamin:</strong> <span id="modalKelamin" class="detail4"></span></p>
                <p><strong class="row">Kontrak:</strong> <span id="modalKontrak" class="detail4"></span></p>
                <p><strong class="row">Gaji:</strong> <span id="modalGaji" class="detail4"></span></p>
            </div>
        </div>
        <script>
            function viewItem(nama, usia, kelamin, kontrak, gaji) {
                document.getElementById('modalNama').innerText = nama;
                document.getElementById('modalUsia').innerText = usia;
                document.getElementById('modalKelamin').innerText = kelamin;
                document.getElementById('modalKontrak').innerText = kontrak;
                document.getElementById('modalGaji').innerText = gaji;
                document.getElementById('viewModal').style.display = 'block';
            }

            function closeModal() {
                document.getElementById('viewModal').style.display = 'none';
            }

            window.onclick = function(event) {
                const modal = document.getElementById('viewModal');
                if (event.target === modal) {
                    modal.style.display = 'none';
                }
            }
        </script>

        </div>
        <div>
            <h1 class="tittle2">Gabung lebih dekat dengan kami!</h1>
            <p class="detail2">Daftar kan diri anda untuk bisa bergabung menjadi pegawai kami!</p>

            <form method="post" action="rekrut.php?menu=register">
                <button type="submit" name="btn_daftar" class="btn_daftar">Daftar di sini!</button>
            </form>

            <form method="post" action="rekrut.php?menu=panduan_rekrut">
                <button type="submit" name="btn_panduan" class="btn_daftar">Lihat panduan</button>
            </form>

            <p class="detail2">Masih ragu? hubungi kami disini!</p>
            <form method="post" action="https://api.whatsapp.com" target="_blank">
                <button type="submit" name="btn_wa" class="btn_daftar_wa">Whatsapp</button>
            </form>
            <form method="post" action="https://www.instagram.com" target="_blank">
                <button type="submit" name="btn_ig" class="btn_daftar_ig">Instagram</button>
            </form>
            <form method="post" action="https://www.facebook.com" target="_blank">
                <button type="submit" name="btn_fb" class="btn_daftar_fb">Facebook</button>
            </form>
        </div>
    </main>
</body>

</html>