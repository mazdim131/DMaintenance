<?php session_start() ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
    <link rel="stylesheet" href="global_games.css">
    <!-- <script>
        alert("Notifikasi checking... klik ok untuk melanjutkan");
        alert("Mempersiapkan permainan...")
        alert("Selamat bermain!");
    </script> -->

</head>

<body>

    <!-- level1 -->
    <form method="post" id="level1" class="level1">
        <p class="detail_themontir">Jawab lah pertanyaan dengan benar!</p>
        <div class="hr"></div>
        <img src="games/image_games/level1.png" alt="..." style="height: 250px; margin-left: 40%;">

        <p class="quest">Gambar diatas merupakan gambar...</p>
        <input type="text" id="input_answer" class="answer" placeholder="Jawab disini!"><br>
        <button type="submit" onclick="question1()" name="btn_submit">Periksa</button><br>
        <script>
            function question1() {
                const answervalue = document.getElementById('input_answer').value.trim();

                if (answervalue == 'motor' || answervalue == 'Motor' || answervalue == 'Sebuah motor' || answervalue == 'sebuah motor' || answervalue == 'motor matic' || answervalue == 'Motor matic') {
                    alert('Jawaban anda benar!');
                } else {
                    alert('Jawaban anda/ejaan anda salah! coba kembali');
                }
            }
        </script>

        <button type="submit" name="btn_lamp1">Lihat jawaban</button><br><br>
        <?php
        if (isset($_POST['btn_lamp1'])) {
            echo "<script>alert('Jawaban benar : Motor | Sebuah motor | Motor matic');</script>";
        }
        ?>
    </form>

    <!-- level2 -->
    <form method="post" id="level2" class="level1">
        <div class="hr"></div>
        <img src="games/image_games/level2.png" alt="..." style="height: 250px; margin-left: 40%;">

        <p class="quest">Gambar diatas merupakan gambar...</p>
        <input type="text" id="input_answer2" class="answer" placeholder="Jawab disini!"><br>
        <button type="submit" onclick="question2()" name="btn_submit">Periksa</button><br>
        <script>
            function question2() {
                const answervalue = document.getElementById('input_answer2').value.trim();

                if (answervalue == 'montir' || answervalue == 'Montir' || answervalue == 'Seorang montir' || answervalue == 'seorang montir') {
                    alert('Jawaban anda benar!');
                } else {
                    alert('Jawaban anda/ejaan anda salah! coba kembali');
                }
            }
        </script>
        <button type="submit" name="btn_lamp2">Lihat jawaban</button><br><br>
        <?php 
            if (isset($_POST['lamp2'])) {
                echo "<script>alert('Jawaban benar : Montir | Seorang montir');</script>";
            }
        ?>
    </form>

    <!-- level3 -->
    <form method="post" id="level3" class="level1">
        <div class="hr"></div>
        <img src="games/image_games/level3.png" alt="..." style="height: 250px; margin-left: 40%;">

        <p class="quest">Gambar diatas merupakan gambar...</p>
        <input type="text" id="input_answer3" class="answer" placeholder="Jawab disini!"><br>
        <button type="submit" onclick="question3()" name="btn_submit">Periksa</button><br>
        <script>
            function question3() {
                const answervalue = document.getElementById('input_answer3').value.trim();

                if (answervalue == 'motor bebek' || answervalue == 'Motor bebek') {
                    alert('Jawaban anda benar!');
                } else {
                    alert('Jawaban anda/ejaan anda salah! coba kembali');
                }
            }
        </script>
        <button type="submit" name="lamp3">Lihat jawaban</button><br><br>
        <?php
            if (isset($_POST['lamp3'])) {
                echo "<script>alert('Jawaban benar : Motor bebek');</script>";
            }
        ?>
    </form>

    <!-- level4 -->
    <form method="post" id="level4" class="level1">
        <div class="hr"></div>
        <img src="games/image_games/level4.png" alt="..." style="height: 250px; margin-left: 37%;">

        <p class="quest">Gambar diatas merupakan service...</p>
        <input type="text" id="input_answer4" class="answer" placeholder="Jawab disini!"><br>
        <button type="submit" onclick="question4()" name="btn_submit">Periksa</button><br>
        <script>
            function question4() {
                const answervalue = document.getElementById('input_answer4').value.trim();

                if (answervalue == 'Shockbreaker belakang' || answervalue == 'shockbreaker belakang') {
                    alert('Jawaban anda benar!');
                } else {
                    alert('Jawaban anda/ejaan anda salah! coba kembali');
                }
            }
        </script>
        <button type="submit" name="btn_lamp4">Lihat jawaban</button><br><br>
        <?php
            if (isset($_POST['btn_lamp4'])) {
                echo "<script>alert('Jawaban benar : Shockbreaker belakang');</script>";
            }
        ?>
    </form>

    <!-- level5 -->
    <form method="post" id="level5" class="level1">
        <div class="hr"></div>
        <img src="games/image_games/level5.png" alt="..." style="height: 250px; margin-left: 37%;">

        <p class="quest">Benda yang dipegang pegawai tersebut adalah...</p>
        <input type="text" id="input_answer5" class="answer" placeholder="Jawab disini!"><br>
        <button type="submit" onclick="question5()" name="btn_submit">Periksa</button><br>
        <script>
            function question5() {
                const answervalue = document.getElementById('input_answer5').value.trim();

                if (answervalue == 'penggerak roda' || answervalue == 'Penggerak roda' || answervalue == 'Penbel' || answervalue == 'penbel') {
                    alert('Jawaban anda benar!');
                } else {
                    alert('Jawaban anda/ejaan anda salah! coba kembali');
                }
            }
        </script>
        <button type="submit" name="btn_lamp5">Lihat jawaban</button><br><br>
        <?php
            if (isset($_POST['btn_lamp5'])) {
                echo "<script>alert('Jawaban benar : Penggerak roda | Penbel');</script>";
            }
        ?>
    </form>

</body>

</html>