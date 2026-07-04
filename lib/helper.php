<?php

function base_url() {
    return "http://localhost/Siswa/pwpb20/";
}

function flash($tipe, $pesan = '') {
    if (empty($pesan)) {
        $pesan = @$_SESSION[$tipe];
        unset($_SESSION[$tipe]);
        return $pesan;
    } else {
        $_SESSION[$tipe] = $pesan;
    }
}

function checkLogin() {
    $username = @$_SESSION['username'];
    $level    = @$_SESSION['level'];

    if (empty($username) && empty($level)) {
        header("Location: login.php");
        exit;
    }
}

function sudahLogin() {
    $username = @$_SESSION['username'];
    $level    = @$_SESSION['level'];

    if (!empty($username) && !empty($level)) {
        header("Location: index.php");
        exit;
    }
}
?>