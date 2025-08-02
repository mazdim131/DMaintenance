<?php

$menu = isset($_GET['menu']) ? basename($_GET['menu']) : 'home';

$halaman_terdaftar = ['home_games', 'the_montir', 'cocokologies'];

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Games~~~</title>
    <link rel="stylesheet" href="games/global_games.css">
</head>

<body>
    <navbar>
        <div class="navbar">
            <a href="games.php?menu=home_games" class="home">Home</a>
            <a href="index.php?menu=home" class="halaman_awal">Halaman-awal</a>
        </div>
    </navbar>
    <main>
        <?php
            if (in_array($menu, $halaman_terdaftar)) {
                include "games/$menu.php";
            }
        ?>
    </main>
</body>

</html>