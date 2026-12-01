<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
  session_start();
}
$loginError = $_SESSION['login_error'] ?? '';
unset($_SESSION['login_error']);
?>
<!DOCTYPE html>
<html>

<head>
  <meta charset="UTF-8">
  <title>Login Jalur Prestasi | Poltekkes Kemenkes Bengkulu</title>
  <link href="assets/css/font-awesome.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/reset.css">
  <link rel="stylesheet" href="assets/css/stylelogin.css?v=20261201">
  <script src="js/prefixfree.min.js"></script>

</head>

<body class="prestasi-login-page">
  <?php
  error_reporting(0);
  include "config/koneksi.php";
  $sql = mysqli_query($kon, "select * from periode where nama_periode='Login Prestasi' and status_periode='Buka'");
  $a = mysqli_fetch_array($sql);
  if ($a && $a['status_periode'] == "Buka") { ?>
    <main class="login">
      <div class="login-heading">
        <span class="login-mark">P</span>
        <div><h1>SPMB Online</h1><p>Jalur Prestasi</p></div>
      </div>
      <p class="login-intro">Masuk untuk melanjutkan proses pendaftaran Anda.</p>
      <?php if ($loginError !== ''): ?>
        <div class="login-error" role="alert"><?php echo htmlspecialchars($loginError, ENT_QUOTES, 'UTF-8'); ?></div>
      <?php endif; ?>
      <form class="form" action="proseslogin.php" method="post" enctype="multipart/form-data">
        <p class="field">
          <input type="text" name="username" placeholder="ID " required />
          <i class="fa fa-user"></i>
        </p>

        <p class="field">
          <input type="password" name="password" placeholder="Password / Pin" required />
          <i class="fa fa-lock"></i>
        </p>
        <p class="submit"><input type="submit" name="sent" value="Login"></p>
      </form>
    </main>

    <div class="copyright">
      <p>Seleksi Pendaftaran Mahasiswa Baru Jalur Prestasi </a></p>
      <p>Copyright &copy; Poltekkes Kemenkes Bengkulu </a></p>
    </div>
  <?php } else {
    echo "<script>alert('Maaf, Login Jalur Prestasi Sedang Ditutup');window.location='" . $_SERVER['HTTP_REFERER'] . "'</script>";
  }
  ?>


</body>

</html>
