<?php
session_start();
include 'lib/library.php';
include 'lib/helper.php';

checkLogin();

$search  = isset($_GET['search'])  ? $_GET['search']  : '';
$jurusan = isset($_GET['jurusan']) ? $_GET['jurusan'] : '';
$kelas   = isset($_GET['kelas'])   ? $_GET['kelas']   : '';

$search  = $mysqli->real_escape_string($search);
$jurusan = $mysqli->real_escape_string($jurusan);
$kelas   = $mysqli->real_escape_string($kelas);

$sql = "SELECT s.*, k.nama_kelas, k.jurusan 
        FROM siswa s 
        LEFT JOIN kelas k ON s.id_kelas = k.id_kelas 
        WHERE 1=1";

if (!empty($search)) {
    $sql .= " AND (s.nis LIKE '%$search%' OR s.nama_lengkap LIKE '%$search%')";
}
if (!empty($jurusan)) {
    $sql .= " AND k.jurusan LIKE '%$jurusan%'";
}
if (!empty($kelas)) {
    $sql .= " AND k.nama_kelas LIKE '%$kelas%'";
}

$allowed_sort = ['nis', 'nama_lengkap'];
$order_field  = isset($_GET['sort'])  ? $_GET['sort']  : '';
$order_mode   = isset($_GET['order']) ? $_GET['order'] : '';
$order_mode   = strtoupper($order_mode) == 'DESC' ? 'DESC' : 'ASC';

if (!empty($order_field) && in_array($order_field, $allowed_sort)) {
    $sql .= " ORDER BY s.$order_field $order_mode";
}

$listSiswa = $mysqli->query($sql) or die($mysqli->error);

$success = flash('sukses');
$error   = flash('error');

include 'views/v_index.php';
?>