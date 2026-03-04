<?php
include 'koneksi.php' ; 
$nim= $_POST['nim'] ; 
$nama=$_POST['nama'] ; 
$jurusan=$_POST['jurusan'] ;
$angkatan=$_POST['angkatan'] ; 
$result = mysqli_query($koneksi, "UPDATE mahasiswa SET nama='$nama',Jurusan='$jurusan',angkatan='$angkatan' WHERE nim='$nim'");

header("Location: mahasiswa.php");
?>