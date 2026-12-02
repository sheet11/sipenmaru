<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
$loginError = $_SESSION['login_error'] ?? '';
unset($_SESSION['login_error']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Jalur Mandiri 2 Pilihan | Poltekkes Kemenkes Bengkulu</title>
    <link href="assets/css/font-awesome.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/reset.css">
    <link rel="stylesheet" href="assets/css/stylelogin.css?v=20261202-mandiri-dua-login">
    <script src="assets/js/prefixfree.min.js"></script>
</head>
<body class="prestasi-login-page mandiri-login-page">
    <?php
    error_reporting(0);
    include "config/koneksi.php";
    $periodQuery = mysqli_query($kon, "SELECT * FROM periode WHERE nama_periode='Login Mandiri' AND status_periode='Buka'");
    $period = $periodQuery ? mysqli_fetch_assoc($periodQuery) : null;
    ?>
    <main class="login">
        <div class="login-heading">
            <span class="login-mark">2</span>
            <div><h1>SPMB Online</h1><p>Jalur Mandiri 2 Pilihan</p></div>
        </div>
        <?php if ($period && $period['status_periode'] === 'Buka') { ?>
            <p class="login-intro">Masuk untuk mengelola pendaftaran dua pilihan program studi.</p>
            <?php if ($loginError !== '') { ?><div class="login-error" role="alert"><?php echo htmlspecialchars($loginError, ENT_QUOTES, 'UTF-8'); ?></div><?php } ?>
            <form class="form" action="proseslogin.php" method="post">
                <p class="field">
                    <input type="text" name="username" placeholder="ID Pendaftar" autocomplete="username" required>
                    <i class="fa fa-user" aria-hidden="true"></i>
                </p>
                <p class="field">
                    <input type="password" name="password" placeholder="Password / PIN" autocomplete="current-password" required>
                    <i class="fa fa-lock" aria-hidden="true"></i>
                    <button type="button" class="password-toggle" aria-label="Tampilkan password" aria-pressed="false"><span class="fa fa-eye" aria-hidden="true"></span></button>
                </p>
                <p class="submit"><input type="submit" name="sent" value="Masuk"></p>
            </form>
        <?php } else { ?>
            <div class="login-error" role="status">Login Jalur Mandiri sedang ditutup.</div>
        <?php } ?>
    </main>
    <footer class="copyright">
        <p>Seleksi Pendaftaran Mahasiswa Baru Jalur Mandiri 2 Pilihan</p>
        <p>Copyright &copy; Poltekkes Kemenkes Bengkulu</p>
    </footer>
    <script>
    (function () {
        var toggle = document.querySelector('.password-toggle');
        var password = document.querySelector('.form input[name="password"]');
        if (!toggle || !password) return;
        var icon = toggle.querySelector('.fa');
        toggle.addEventListener('click', function () {
            var showPassword = password.type === 'password';
            password.type = showPassword ? 'text' : 'password';
            toggle.setAttribute('aria-pressed', showPassword ? 'true' : 'false');
            toggle.setAttribute('aria-label', showPassword ? 'Sembunyikan password' : 'Tampilkan password');
            icon.classList.toggle('fa-eye', !showPassword);
            icon.classList.toggle('fa-eye-slash', showPassword);
        });
    })();
    </script>
</body>
</html>
