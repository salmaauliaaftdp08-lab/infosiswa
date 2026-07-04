<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

include 'lib/library.php';

$error = ""; // Inisialisasi dulu

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    // Gunakan prepared statement (lebih aman dari SQL Injection)
    $stmt = $mysqli->prepare("SELECT * FROM t_login WHERE username = ? AND password = SHA1(?)");
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows != 0) {
        $row = $result->fetch_object();
        $_SESSION['username'] = $row->username;
        $_SESSION['level']    = $row->level;
        header('Location: index.php');
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}

include 'views/v_login.php';
?>