<?php
session_start();
include 'lib/library.php';
include 'lib/helper.php';

checkLogin();

if (!isset($_GET['nis'])) {
    flash('error', 'NIS tidak ditemukan.');
    header("Location: index.php");
    exit;
}

$nis = $mysqli->real_escape_string($_GET['nis']);

$query = $mysqli->query("SELECT s.*, k.nama_kelas, k.jurusan FROM siswa s LEFT JOIN kelas k ON s.id_kelas = k.id_kelas WHERE s.nis='$nis'");
if ($query->num_rows == 0) {
    flash('error', 'Data siswa tidak ditemukan.');
    header("Location: index.php");
    exit;
}

$result = $query->fetch_object();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // NIS, nama, jenis_kelamin, gol_darah tidak bisa diubah — ambil dari DB
    $jenis_kelamin = $mysqli->real_escape_string($result->jenis_kelamin ?? '');
    $gol_darah     = $mysqli->real_escape_string($result->gol_darah     ?? '');
    $id_kelas      = $mysqli->real_escape_string(isset($_POST['id_kelas']) ? $_POST['id_kelas'] : '');
    $alamat        = $mysqli->real_escape_string(isset($_POST['alamat'])   ? $_POST['alamat']   : '');
    $nama_ibu      = $mysqli->real_escape_string(isset($_POST['nama_ibu']) ? $_POST['nama_ibu'] : '');
    $no_telp       = $mysqli->real_escape_string(isset($_POST['no_telp'])  ? $_POST['no_telp']  : '');

    // Ambil file lama dari hidden input
    $file = $mysqli->real_escape_string(isset($_POST['foto']) ? $_POST['foto'] : '');

    // Upload foto baru jika ada
    if (!empty($_FILES['foto']['name']) && $_FILES['foto']['error'] == 0) {
        $ext    = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $file   = time() . '_' . $nis . '.' . $ext;
        $upload = move_uploaded_file($_FILES['foto']['tmp_name'], 'media/images/' . $file);
        if (!$upload) {
            flash('error', 'Upload file gagal');
            header('Location: edit.php?nis=' . urlencode($nis));
            exit;
        }
    }

    $sql = "UPDATE siswa SET 
            jenis_kelamin = '$jenis_kelamin',
            id_kelas      = '$id_kelas',
            alamat        = '$alamat',
            gol_darah     = '$gol_darah',
            nama_ibu      = '$nama_ibu',
            no_telp       = '$no_telp',
            file          = '$file'
            WHERE nis = '$nis'";

    if ($mysqli->query($sql)) {
        flash('sukses', 'Data siswa berhasil diubah!');
    } else {
        flash('error', 'Gagal update: ' . $mysqli->error);
    }

    header("Location: index.php");
    exit;
}

$listKelas = $mysqli->query("SELECT * FROM kelas") or die($mysqli->error);

$success = flash('sukses');
$error   = flash('error');

$form = 'edit';
$url  = 'edit.php?nis=' . urlencode($nis);

include 'views/v_tambah.php';
?>