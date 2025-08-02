<?php

$hostname = "localhost";
$username = "root";
$password = "";
$database_name = "dimas";

$conn = mysqli_connect ($hostname, $username, $password, $database_name);

if ($conn->connect_error){
    echo "<script>alert('Koneksi Database Tidak Ditemukan!');</script>";
} else {
    echo "<script>console.log('Koneksi database siap di gunakan!');</script>";
}

?>