<?php
include "koneksi.php";

// Redirect to dashboard if already logged in
if (isset($_SESSION['login'])) {
    header("Location: dashboard.php");
    exit;
}

$error_msg = "";
if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' AND password='$password'");
    $cek = mysqli_num_rows($query);

    if ($cek > 0) {
        $_SESSION['login'] = true;
        header("Location: dashboard.php");
        exit;
    } else {
        $error_msg = "Username atau Password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Smart Campus</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="style.css?v=<?= time(); ?>">
</head>
<body class="login-bg">

<div class="blob-container">
    <div class="glowing-blob blob-1"></div>
    <div class="glowing-blob blob-2"></div>
    <div class="glowing-blob blob-3"></div>
</div>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5 col-lg-4">
            <div class="card p-4 login-box border-0 shadow-lg">
                <div class="text-center mb-4">
                    <div class="d-inline-flex align-items-center justify-content-center bg-primary bg-opacity-10 text-primary rounded-circle p-3 mb-3" style="width: 60px; height: 60px;">
                        <i class="bi bi-mortarboard-fill fs-3"></i>
                    </div>
                    <h2 class="text-center mb-1 font-bold">SMART CAMPUS</h2>
                    <p class="text-muted small">Silakan masuk ke akun Administrator Anda</p>
                </div>

                <form method="POST" autocomplete="off">
                    <div class="mb-3">
                        <label class="form-label"><i class="bi bi-person-fill me-1"></i>Username</label>
                        <div class="input-group">
                            <span class="input-group-text bg-transparent border-end-0 text-muted"><i class="bi bi-person"></i></span>
                            <input type="text" name="username" class="form-control border-start-0 ps-0" placeholder="Masukkan username" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label"><i class="bi bi-lock-fill me-1"></i>Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-transparent border-end-0 text-muted"><i class="bi bi-key"></i></span>
                            <input type="password" name="password" class="form-control border-start-0 ps-0" placeholder="Masukkan password" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 mt-2 py-2.5 font-semibold" name="login">
                        Masuk <i class="bi bi-box-arrow-in-right ms-1"></i>
                    </button>
                </form>

                <?php if (!empty($error_msg)): ?>
                    <div class="alert alert-danger border-0 bg-danger bg-opacity-10 text-danger text-center mt-3 mb-0 py-2 rounded-3" style="font-size: 0.9rem;" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-1"></i> <?= $error_msg; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

</body>
</html>