<?php
include 'koneksi.php';
$nik = $_GET['nik'];
mysqli_query($koneksi, "DELETE FROM pegawai WHERE nik='$nik'");
header("Location: pegawai.php");
exit();
?>
