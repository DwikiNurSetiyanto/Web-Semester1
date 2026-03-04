<?php
include 'koneksi.php';
$nim = $_POST['nim'];
$nama = $_POST['nama'];
$jurusan = $_POST['jurusan'];
$angkatan = $_POST['angkatan'];
$input = mysqli_query($koneksi, "INSERT INTO mahasiswa (nim, nama, jurusan, angkatan) VALUES ('$nim', '$nama', '$jurusan', '$angkatan')") or die(mysqli_error($koneksi));

if ($input) {
    echo " <script>alert('Data Berhasil Ditambahkan'); 
            window.location='mahasiswa.php';
            </script>";
}else {
    echo " <script>alert('Data Gagal Ditambahkan'); 
            window.location='mahasiswa.php';
            </script>";
}
?>