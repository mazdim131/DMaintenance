<?php

$hostname = "localhost";
$username = "root";
$password = "";
$database_name = "dimas";

$conn = mysqli_connect($hostname, $username, $password, $database_name);

if ($conn->connect_error) {
    echo "<script>alert('Koneksi database tidak ditemukan!');</script>";
    echo die("Eror!");
} else {
    echo "<script>console.log('Database ditemukan! siap digunakan...');</script>";
}

?>