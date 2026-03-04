<?php
include 'koneksi.php';

// Ambil NIDN dari URL
$nidn = $_GET['nidn'];

// Query hapus dosen
$result = mysqli_query($koneksi, "DELETE FROM dosen WHERE nidn='$nidn'");

// Redirect kembali ke halaman dosen
header("Location: dosen.php");
exit();
?>
