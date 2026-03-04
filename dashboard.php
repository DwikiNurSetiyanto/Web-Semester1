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

  <title>Dashboard</title>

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

      <!-- Dynamic username -->
      <a class="navbar-brand text-white" href="#">
        SELAMAT DATANG <?= $username; ?>, (<?= ucfirst($role); ?>)
      </a>

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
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

      <h3><i class="fas fa-tachometer-alt me-2"></i> Dashboard</h3>
      <hr>

      <!-- Dashboard Cards -->
      <div class="row text-white">

        <div class="col-md-4">
          <div class="card bg-primary mb-3">
            <div class="card-body">
              <h5 class="card-title"><i class="fas fa-user-graduate me-2"></i>Mahasiswa</h5>
              <p class="card-text">Total: 100</p>
            </div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card bg-success mb-3">
            <div class="card-body">
              <h5 class="card-title"><i class="fas fa-chalkboard-teacher me-2"></i>Dosen</h5>
              <p class="card-text">Total: 50</p>
            </div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card bg-warning mb-3">
            <div class="card-body">
              <h5 class="card-title"><i class="fas fa-users me-2"></i>Pegawai</h5>
              <p class="card-text">Total: 30</p>
            </div>
          </div>
        </div>

      </div>

    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
