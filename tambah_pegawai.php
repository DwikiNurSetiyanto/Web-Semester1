<?php
include 'koneksi.php';
$nik = $_POST['nik'];
$nama = $_POST['nama'];
$bagian = $_POST['bagian'];
$input = mysqli_query($koneksi, "INSERT INTO pegawai (nik, nama, bagian) VALUES ('$nik', '$nama', '$bagian')") or die(mysqli_error($koneksi));

if ($input) {
    echo " <script>alert('Data Berhasil Ditambahkan'); 
            window.location='pegawai.php';
            </script>";
}else {
    echo " <script>alert('Data Gagal Ditambahkan'); 
            window.location='pegawai.php';
            </script>";
}
?>  