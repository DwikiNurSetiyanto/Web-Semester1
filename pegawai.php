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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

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
            <h3><i class="fas fa-users me-2"></i> Daftar Pegawai</h3>
            <hr>

            <!-- Button Tambah -->
            <button type="button" class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#tambahDataModal">
                <i class="fas fa-plus-circle me-2"></i>TAMBAH DATA PEGAWAI
            </button>

            <!-- Modal Tambah -->
            <div class="modal fade" id="tambahDataModal" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
              <div class="modal-dialog">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title" id="staticBackdropLabel">Tambah Data Pegawai</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
                  <div class="modal-body">
                    <form action="tambah_pegawai.php" method="post">
                        <div class="mb-3">
                            <label for="nik" class="form-label">NIK</label>
                            <input type="text" class="form-control" id="nik" name="nik" required>
                        </div>
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama Pegawai</label>
                            <input type="text" class="form-control" id="nama" name="nama" required>
                        </div>
                        <div class="mb-3">
                            <label for="bagian" class="form-label">Bagian</label>
                            <input type="text" class="form-control" id="bagian" name="bagian" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Simpan</button>
                    </form>
                  </div>
                </div>
              </div>
            </div>

            <!-- Tabel Pegawai -->
            <table class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>NO</th>
                        <th>NIK</th>
                        <th>NAMA PEGAWAI</th>
                        <th>BAGIAN</th>
                        <th>AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    include 'koneksi.php';
                    $query = mysqli_query($koneksi, "SELECT * FROM pegawai");
                    $no = 1;
                    while ($data = mysqli_fetch_assoc($query)) {
                    ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= $data['nik']; ?></td>
                            <td><?= $data['nama']; ?></td>
                            <td><?= $data['bagian']; ?></td>
                            <td>
                                <button class="btn btn-success btn-sm me-1 edit-button"
                                    data-bs-toggle="modal" data-bs-target="#editDataModal"
                                    data-nik="<?= $data['nik']; ?>"
                                    data-nama="<?= $data['nama']; ?>"
                                    data-bagian="<?= $data['bagian']; ?>">
                                    <i class="fas fa-edit"></i> Edit
                                </button>

                                <a href="hapus_pegawai.php?nik=<?= $data['nik']; ?>" class="btn btn-danger btn-sm"
                                   onclick="return confirm('Apakah Anda yakin ingin menghapus pegawai ini?');">
                                   <i class="fas fa-trash-alt"></i> Delete
                                </a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>

            <!-- Modal Edit Pegawai -->
            <div class="modal fade" id="editDataModal" tabindex="-1" aria-labelledby="editDataLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="editDataLabel">Edit Data Pegawai</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form action="ubah_pegawai.php" method="POST">
                                <input type="hidden" id="edit-nik" name="nik">
                                <div class="mb-3">
                                    <label for="edit-nama" class="form-label">Nama Pegawai</label>
                                    <input type="text" class="form-control" id="edit-nama" name="nama" required>
                                </div>
                                <div class="mb-3">
                                    <label for="edit-bagian" class="form-label">Bagian</label>
                                    <input type="text" class="form-control" id="edit-bagian" name="bagian" required>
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
                    document.getElementById('edit-nik').value = this.getAttribute('data-nik');
                    document.getElementById('edit-nama').value = this.getAttribute('data-nama');
                    document.getElementById('edit-bagian').value = this.getAttribute('data-bagian');
                });
            });
        });
    </script>
</body>
</html>
