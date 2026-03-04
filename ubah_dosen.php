<?php
include 'koneksi.php';

// Ambil data dari form
$nidn = $_POST['nidn'];
$nama = $_POST['nama'];
$alamat = $_POST['alamat'];
$jabatan = $_POST['jabatan'];

// Query update dosen
$result = mysqli_query($koneksi, 
    "UPDATE dosen 
     SET nama='$nama', alamat='$alamat', jabatan='$jabatan' 
     WHERE nidn='$nidn'");

// Redirect kembali ke halaman dosen
header("Location: dosen.php");
exit();
?>
