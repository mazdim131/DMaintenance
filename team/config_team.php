<?php

$hostname = "localhost";
$username = "root";
$password = "";
$database_name = "team";

$conn = mysqli_connect ($hostname, $username, $password, $database_name);

if ($conn->connect_error) {
    echo "<p>Koneksi Database Tidak Ditemukan!</p>";
} else {
    echo "<script>console.log('Koneksi database ditemukan!');</script>";
}

?>