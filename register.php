<?php
session_start();
$reg_status = $_SESSION['reg_status'] ?? '';
unset($_SESSION['reg_status']);
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Register</title>
    <link rel="shortcut icon" type="image/png" href="assets/images/new/favnew.png" />
    <link rel="stylesheet" href="assets/css/styles.min.css" />
    <link rel="stylesheet" href="assets/bootstrap/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
    <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
        data-sidebar-position="fixed" data-header-position="fixed">
        <div
            class="position-relative overflow-hidden radial-gradient min-vh-100 d-flex align-items-center justify-content-center">
            <div class="d-flex align-items-center justify-content-center w-100">
                <div class="row justify-content-center w-100">
                    <div class="col-md-8 col-lg-6 col-xxl-3">
                        <div class="card mb-0">
                            <div class="card-body">
                                <a href="index.php" class="text-nowrap logo-img text-center d-block py-3 w-100">
                                    <img src="assets/images/new/logonew.png" width="250" alt="">
                                </a>
                                <p class="text-center">Silahkan Melakukan Pendaftaran</p>
                                <form method="POST" action="auth/proses_register.php">
                                    <div class="mb-3">
                                        <label class="form-label">Username</label>
                                        <input type="text" class="form-control" name="username" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Password</label>
                                        <input type="password" class="form-control" name="password" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Role</label>
                                        <select name="role" class="form-control" required>
                                            <option disabled selected>Pilih Role</option>
                                            <option value="admin">Admin</option>
                                            <option value="penilai">Penilai</option>
                                        </select>
                                    </div>
                                    <button type="submit" class="btn btn-warning w-100 py-8 fs-4 mb-4 rounded-2">Sign
                                        Up</button>
                                    <div class="d-flex align-items-center justify-content-center">
                                        <p class="fs-4 mb-0 fw-bold">Already have an Account?</p>
                                        <a class="text-warning fw-bold ms-2" href="login">Sign In</a>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="assets/libs/jquery/dist/jquery.min.js"></script>
    <script src="assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>

    <!-- SweetAlert -->
    <script>
    <?php if ($reg_status == 'success'): ?>
    Swal.fire({
        icon: 'success',
        title: 'Registrasi Berhasil!',
        showConfirmButton: false,
        timer: 1500
    }).then(() => {
        window.location.href = "login.php";
    });
    <?php elseif ($reg_status == 'exists'): ?>
    Swal.fire({
        icon: 'warning',
        title: 'Username sudah terdaftar!'
    });
    <?php elseif ($reg_status == 'error'): ?>
    Swal.fire({
        icon: 'error',
        title: 'Gagal registrasi. Coba lagi.'
    });
    <?php endif; ?>
    </script>
</body>

</html>