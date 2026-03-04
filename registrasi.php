<?php
include 'koneksi.php';

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Ambil & amankan input
    $username = mysqli_real_escape_string($koneksi, $_POST['user']);
    $password = mysqli_real_escape_string($koneksi, $_POST['pass']);
    $role     = mysqli_real_escape_string($koneksi, $_POST['role']);

    // Validasi role (hanya admin & dosen)
    if (!in_array($role, ['admin', 'dosen'])) {
        $error = "Role tidak valid.";
    } else {

        // Cek username sudah ada atau belum
        $check = mysqli_query(
            $koneksi,
            "SELECT id FROM user WHERE username = '$username'"
        );

        if (mysqli_num_rows($check) > 0) {
            $error = "Username sudah digunakan.";
        } else {

            // Hash password
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            // Simpan ke database
            $query = "
                INSERT INTO user (username, password, role)
                VALUES ('$username', '$hashedPassword', '$role')
            ";

            if (mysqli_query($koneksi, $query)) {
                $success = "Registrasi berhasil! Silakan login.";
            } else {
                $error = "Terjadi kesalahan: " . mysqli_error($koneksi);
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Registrasi</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet"href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-4">

            <h3 class="text-center mb-4">Registrasi</h3>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?= $error; ?></div>
            <?php endif; ?>

            <?php if (!empty($success)): ?>
                <div class="alert alert-success"><?= $success; ?></div>
            <?php endif; ?>

            <form method="POST">

                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="user" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="pass" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Role</label>
                    <select name="role" class="form-control" required>
                        <option value="">-- Pilih Role --</option>
                        <option value="admin">Admin</option>
                        <option value="dosen">Dosen</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-success w-100">
                    Daftar
                </button>

                <a href="login.php" class="btn btn-link w-100 mt-2">
                    Sudah punya akun? Login
                </a>

            </form>

        </div>
    </div>
</div>

</body>
</html>
