<?php
session_start();
if (isset($_SESSION['login'])) {
    header("Location: admin/dashboard.php");
    exit;
}
$error = isset($_GET['error']) ? $_GET['error'] : '';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — SMP Negeri 7 Manado</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <div class="auth-wrapper">
        <div style="width:100%;max-width:440px;">

            <!-- Back link -->
            <a href="index.php" class="back-link" style="display:flex;justify-content:center;margin-bottom:24px;color:var(--gray);">
                <i class="bi bi-arrow-left"></i> Kembali ke Beranda
            </a>

            <div class="auth-card">
                <div class="auth-card-header">
                    <img src="assets/image/logo.jpg" alt="Logo SMP" style="width: 15%; height: 15%; object-fit: cover;">
                    <h1>Login Admin</h1>
                    <p>SMP Negeri 7 Manado</p>
                </div>

                <div class="auth-card-body">

                    <?php if ($error == 'salah'): ?>
                        <div class="alert-custom alert-danger">
                            <i class="bi bi-exclamation-circle-fill"></i>
                            Username atau password salah. Coba lagi.
                        </div>
                    <?php endif; ?>

                    <form action="proses_login.php" method="POST">

                        <div class="form-group">
                            <label class="form-label">Username</label>
                            <div class="input-icon-wrap">
                                <i class="bi bi-person input-icon"></i>
                                <input type="text" name="username" class="form-control-custom"
                                    placeholder="Masukkan username" required autocomplete="username">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Password</label>
                            <div class="input-icon-wrap" style="position:relative;">
                                <i class="bi bi-lock input-icon"></i>
                                <input type="password" name="password" id="passwordInput" class="form-control-custom"
                                    placeholder="Masukkan password" required autocomplete="current-password">
                                <button type="button" onclick="togglePassword()"
                                    style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:var(--gray);font-size:15px;padding:0;">
                                    <i class="bi bi-eye" id="eyeIcon"></i>
                                </button>
                            </div>
                        </div>

                        <button type="submit" class="btn-custom btn-custom-primary" style="width:100%;justify-content:center;padding:14px;">
                            <i class="bi bi-box-arrow-in-right"></i>
                            Masuk ke Dashboard
                        </button>

                    </form>

                    <p style="text-align:center;font-size:12px;color:var(--gray);margin-top:20px;">
                        Hanya untuk Administrator Sekolah
                    </p>

                </div>
            </div>

        </div>
    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById('passwordInput');
            const icon = document.getElementById('eyeIcon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.className = 'bi bi-eye-slash';
            } else {
                input.type = 'password';
                icon.className = 'bi bi-eye';
            }
        }
    </script>
</body>

</html>