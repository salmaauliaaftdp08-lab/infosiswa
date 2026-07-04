<?php
session_start();
include 'lib/library.php';
include 'lib/helper.php';

checkLogin();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nis           = $_POST['nis'];
    $nama_lengkap  = $_POST['nama_lengkap'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $kelas         = $_POST['kelas'];
    $jurusan       = $_POST['jurusan'];
    $alamat        = $_POST['alamat'];
    $gol_darah     = $_POST['gol_darah'];
    $nama_ibu      = $_POST['nama_ibu'];
    $no_telp       = $_POST['no_telp'];

    // Cek apakah NIS sudah ada
    $cek = $mysqli->query("SELECT * FROM siswa WHERE nis='$nis'");
    if ($cek->num_rows > 0) {
        flash('error', 'NIS ' . $nis . ' sudah terdaftar. Gunakan NIS lain.');
        header("Location: tambah.php");
        exit;
    }

    // Proses upload foto
    $file = '';
    if (!empty($_FILES['foto']['name'])) {
        $ext        = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $file       = time() . '_' . $nis . '.' . $ext;
        $upload_dir = 'media/images/';
        move_uploaded_file($_FILES['foto']['tmp_name'], $upload_dir . $file);
    }

    $sql = "INSERT INTO siswa 
            (nis, nama_lengkap, jenis_kelamin, kelas, jurusan, alamat, gol_darah, nama_ibu, no_telp, file)
            VALUES 
            ('$nis','$nama_lengkap','$jenis_kelamin','$kelas','$jurusan','$alamat','$gol_darah','$nama_ibu','$no_telp','$file')";

    if ($mysqli->query($sql)) {
        flash('sukses', 'Data siswa berhasil ditambahkan!');
    } else {
        flash('error', 'Gagal menyimpan data: ' . $mysqli->error);
    }
} else {
    flash('error', 'Akses tidak valid.');
}

header("Location: index.php");
exit;
?>