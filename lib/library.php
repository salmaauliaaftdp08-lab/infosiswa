<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_pwbp_18";

$mysqli = new mysqli($host, $user, $pass, $db);

if ($mysqli->connect_error) {
    die("Koneksi gagal: " . $mysqli->connect_error);
}

// Set charset agar karakter spesial tidak rusak
$mysqli->set_charset("utf8");
?>