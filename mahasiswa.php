<?php 
session_start();

// Cek login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];
$role     = $_SESSION['role'];
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet"href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <title>ADMINISTRATOR</title>

  <style>
    .nav-link:hover {
      background-color: gold;
      color: white !important;
    }
    .icon-btn {
      color: white;
      font-size: 18px;
      margin-right: 12px;
      cursor: pointer;
    }
    .icon-btn:hover {
      color: gold;
    }
  </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-info fixed-top">
        <div class="container-fluid">
            <a class="navbar-brand text-white" href="#">
                SELAMAT DATANG <?= $username; ?>, (<?= ucfirst($role); ?>)
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <div class="ms-auto d-flex align-items-center">

                <a class="icon-btn"><i class="fas fa-envelope-square"></i></a>
                <a class="icon-btn"><i class="fas fa-bell-slash"></i></a>
                <a class="icon-btn"><i class="fas fa-user-circle"></i></a>

                <!-- Logout icon only -->
                <a href="logout.php" class="icon-btn">
                    <i class="fas fa-sign-out-alt"></i>
                </a>

                </div>
            </div>
        </div>
    </nav>

    <div class="row g-0 mt-5">

        <!-- Sidebar -->
        <div class="col-md-2 bg-info mt-2 pt-4">
            <ul class="nav flex-column ms-3 mb-5">

                <!-- Dashboard (semua role) -->
                <li class="nav-item">
                <a class="nav-link active text-white" href="dashboard.php">
                    <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                </a>
                <hr class="bg-secondary">
                </li>

                <!-- Mahasiswa (admin & dosen) -->
                <li class="nav-item">
                <a class="nav-link text-white" href="mahasiswa.php">
                    <i class="fas fa-user-graduate me-2"></i>Daftar Mahasiswa
                </a>
                <hr class="bg-secondary">
                </li>

                <!-- Menu khusus ADMIN -->
                <?php if ($role === 'admin'): ?>

                <li class="nav-item">
                    <a class="nav-link text-white" href="dosen.php">
                    <i class="fas fa-chalkboard-teacher me-2"></i>Daftar Dosen
                    </a>
                    <hr class="bg-secondary">
                </li>

                <li class="nav-item">
                    <a class="nav-link text-white" href="pegawai.php">
                    <i class="fas fa-users me-2"></i>Daftar Pegawai
                    </a>
                    <hr class="bg-secondary">
                </li>

                <?php endif; ?>

            </ul>
        </div>

        <!-- Content -->
        <div class="col-md-10 p-5 pt-2">

            <h3><i class="fas fa-user-graduate me-2"></i> Daftar Mahasiswa</h3>
            <hr>

            <!-- Button Tambah -->
            <button type="button" class="btn btn-primary mb-3"
                data-bs-toggle="modal"
                data-bs-target="#tambahDataModal">
                <i class="fas fa-plus-circle me-2"></i>TAMBAH DATA MAHASISWA
            </button>

            <div class="modal fade" id="tambahDataModal" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdrop" aria-hidden="true">
              <div class="modal-dialog">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title" id="staticBackdropLabel">Tambah Data Mahasiswa</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                    </button>
                  </div>
                  <div class="modal-body">
                    <form action="tambah_mhs.php" method="post">
                        <div class="mb-3">
                            <label for="nim" class="form-label">NIM</label>
                            <input type="text" class="form-control" id="nim" name="nim" required>
                        </div>
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama Mahasiswa</label>
                            <input type="text" class="form-control" id="nama" name="nama" required>
                        </div>
                        <div class="mb-3">
                            <label for="jurusan" class="form-label">Jurusan</label>
                            <input type="text" class="form-control" id="jurusan" name="jurusan" required>
                        </div>
                        <div class="mb-3">
                            <label for="angkatan" class="form-label">Angkatan</label>
                            <input type="text" class="form-control" id="angkatan" name="angkatan" required>
                        </div>
                        <div>
                            <button type="submit" class="btn btn-primary">Simpan</button>
                        </div>
                    </form>
                  </div>
                   
                </div>
              </div>
            </div>
            

            <!-- Tabel -->
            <table class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>NO</th>
                        <th>NIM</th>
                        <th>NAMA MAHASISWA</th>
                        <th>JURUSAN</th>
                        <th>ANGKATAN</th>
                        <th>AKSI</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    include 'koneksi.php';
                    $query = mysqli_query($koneksi, "SELECT * FROM mahasiswa");
                    $no = 1;

                    while ($data = mysqli_fetch_assoc($query)) {
                    ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= $data['nim']; ?></td>
                            <td><?= $data['nama']; ?></td>
                            <td><?= $data['jurusan']; ?></td>
                            <td><?= $data['angkatan']; ?></td>
                            <td>
                                <button class="btn btn-success btn-sm me-1 edit-button"
                                    data-bs-toggle="modal"
                                    data-bs-target="#editDataModal"
                                    data-nim=" <?= $data['nim']; ?>"
                                    data-nama=" <?= $data['nama']; ?>"
                                    data-jurusan=" <?= $data['jurusan']; ?>"
                                    data-angkatan=" <?= $data['angkatan']; ?>">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                                <a href="hapus_mhs.php?nim=<?= $data['nim']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus mahasiswa ini?');">
                                    <i class="fas fa-trash-alt"></i> Delete
                                </a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>

            <!-- Modal Edit Data -->
            <div class="modal fade" id="editDataModal" tabindex="-1" aria-labelledby="editDataLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        
                        <div class="modal-header">
                            <h5 class="modal-title" id="editDataLabel">Edit Data Mahasiswa</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>

                        <div class="modal-body">
                            <form action="ubah_mhs.php" method="POST">
                                <input type="hidden" id="edit-nim" name="nim">

                                <div class="mb-3">
                                    <label for="edit-nama" class="form-label">Nama Mahasiswa</label>
                                    <input type="text" class="form-control" id="edit-nama" name="nama" required>
                                </div>

                                <div class="mb-3">
                                    <label for="edit-jurusan" class="form-label">Jurusan</label>
                                    <input type="text" class="form-control" id="edit-jurusan" name="jurusan" required>
                                </div>

                                <div class="mb-3">
                                    <label for="edit-angkatan" class="form-label">Angkatan</label>
                                    <input type="text" class="form-control" id="edit-angkatan" name="angkatan" required>
                                </div>

                                <button type="submit" class="btn btn-primary w-100">Update</button>
                            </form>
                        </div>

                    </div>
                </div>
            </div>  


        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const editButtons = document.querySelectorAll('.edit-button');

            editButtons.forEach(function (button) {
                button.addEventListener('click', function () {

                    const nim = this.getAttribute('data-nim').trim();
                    const nama = this.getAttribute('data-nama').trim();
                    const jurusan = this.getAttribute('data-jurusan').trim();
                    const angkatan = this.getAttribute('data-angkatan').trim();

                    document.getElementById('edit-nim').value = nim;
                    document.getElementById('edit-nama').value = nama;
                    document.getElementById('edit-jurusan').value = jurusan;
                    document.getElementById('edit-angkatan').value = angkatan;
                });
            });
        });
    </script>

</body>

</html>
