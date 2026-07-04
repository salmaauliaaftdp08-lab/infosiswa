<?php
session_start();
include 'lib/library.php';
include 'lib/helper.php';

checkLogin();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nis           = isset($_POST['nis'])           ? $_POST['nis']           : '';
    $nama_lengkap  = isset($_POST['nama_lengkap'])  ? $_POST['nama_lengkap']  : '';
    $jenis_kelamin = isset($_POST['jenis_kelamin']) ? $_POST['jenis_kelamin'] : '';
    $id_kelas      = isset($_POST['id_kelas'])      ? $_POST['id_kelas']      : '';
    $alamat        = isset($_POST['alamat'])        ? $_POST['alamat']        : '';
    $gol_darah     = isset($_POST['gol_darah'])     ? $_POST['gol_darah']     : '';
    $nama_ibu      = isset($_POST['nama_ibu'])      ? $_POST['nama_ibu']      : '';
    $no_telp       = isset($_POST['no_telp'])       ? $_POST['no_telp']       : '';

    if (empty($nis) || !is_numeric($nis)) {
        flash('error', 'Mohon masukan NIS dengan benar (harus angka)');
    } elseif (empty($nama_lengkap)) {
        flash('error', 'Mohon masukan Nama Lengkap dengan benar');
    } elseif (empty($id_kelas)) {
        flash('error', 'Mohon pilih Kelas terlebih dahulu');
    } else {
        // Cek duplikat NIS
        $cekNis = $mysqli->query("SELECT nis FROM siswa WHERE nis='" . $mysqli->real_escape_string($nis) . "'");
        if ($cekNis->num_rows > 0) {
            flash('error', 'NIS ' . htmlspecialchars($nis) . ' sudah terdaftar, gunakan NIS lain');
        } else {
            $file = '';
            if (!empty($_FILES['foto']['name'])) {
                $ext  = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
                $file = time() . '_' . $nis . '.' . $ext;
                move_uploaded_file($_FILES['foto']['tmp_name'], 'media/images/' . $file);
            }

            $nis           = $mysqli->real_escape_string($nis);
            $nama_lengkap  = $mysqli->real_escape_string($nama_lengkap);
            $jenis_kelamin = $mysqli->real_escape_string($jenis_kelamin);
            $id_kelas      = $mysqli->real_escape_string($id_kelas);
            $alamat        = $mysqli->real_escape_string($alamat);
            $gol_darah     = $mysqli->real_escape_string($gol_darah);
            $nama_ibu      = $mysqli->real_escape_string($nama_ibu);
            $no_telp       = $mysqli->real_escape_string($no_telp);

            $sql = "INSERT INTO siswa 
                    (nis, nama_lengkap, jenis_kelamin, id_kelas, alamat, gol_darah, nama_ibu, no_telp, file)
                    VALUES 
                    ('$nis','$nama_lengkap','$jenis_kelamin','$id_kelas','$alamat','$gol_darah','$nama_ibu','$no_telp','$file')";

            if ($mysqli->query($sql)) {
                flash('sukses', 'Data siswa berhasil ditambahkan!');
                header("Location: index.php");
                exit;
            } else {
                flash('error', 'Gagal: ' . $mysqli->error);
            }
        }
    }
}

$success = flash('sukses');
$error   = flash('error');

$listKelas = $mysqli->query("SELECT * FROM kelas") or die($mysqli->error);

$form   = 'add';
$url    = 'tambah.php';
$result = (object)[
    'nis'           => isset($_POST['nis'])           ? $_POST['nis']           : '',
    'nama_lengkap'  => isset($_POST['nama_lengkap'])  ? $_POST['nama_lengkap']  : '',
    'jenis_kelamin' => isset($_POST['jenis_kelamin']) ? $_POST['jenis_kelamin'] : '',
    'id_kelas'      => isset($_POST['id_kelas'])      ? $_POST['id_kelas']      : '',
    'alamat'        => isset($_POST['alamat'])        ? $_POST['alamat']        : '',
    'gol_darah'     => isset($_POST['gol_darah'])     ? $_POST['gol_darah']     : '',
    'nama_ibu'      => isset($_POST['nama_ibu'])      ? $_POST['nama_ibu']      : '',
    'no_telp'       => isset($_POST['no_telp'])       ? $_POST['no_telp']       : '',
    'file'          => '',
];

include 'views/v_tambah.php';
?>