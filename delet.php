<?php
session_start();
include 'lib/library.php';
include 'lib/helper.php';

checkLogin();

$nis = $_REQUEST['nis'] ?? '';

if (!empty($nis)) {
    $nis = $mysqli->real_escape_string($nis);

    // Ambil nama file foto dulu sebelum dihapus (opsional: hapus file fisik)
    $q = $mysqli->query("SELECT file FROM siswa WHERE nis='$nis'");
    if ($q && $row = $q->fetch_assoc()) {
        $filePath = 'media/images/' . $row['file'];
        if (!empty($row['file']) && file_exists($filePath)) {
            unlink($filePath); // hapus file foto dari server
        }
    }

    $sql = "DELETE FROM siswa WHERE nis = '$nis'";

    if ($mysqli->query($sql)) {
        echo 1;
    } else {
        echo 0;
    }
} else {
    echo 0;
}
?>