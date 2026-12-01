<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$loginError = $_SESSION['login_error'] ?? '';
unset($_SESSION['login_error']);
?>
<!DOCTYPE html>
<html >
  <head>
    <meta charset="UTF-8">
    <title>Poltekkes Kemenkes Bengkulu</title>
    <link href="assets/css/font-awesome.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/reset.css">
    <link rel="stylesheet" href="assets/css/stylelogin.css?v=20261201-1">
    <script src="js/prefixfree.min.js"></script>
  </head>

  <body><!--/  Form Login -->
        <div class="login">
          <h1>SPMB Online </h1>
              <?php if ($loginError !== ''): ?>
                <div class="login-error" role="alert">
                  <i class="fa fa-exclamation-circle" aria-hidden="true"></i>
                  <?php echo htmlspecialchars($loginError, ENT_QUOTES, 'UTF-8'); ?>
                </div>
              <?php endif; ?>
              <form class="form" action="proseslogin.php" method="post" enctype="multipart/form-data">
                  <p class="field">
                    <input type="text" name="username" placeholder="Username" required/>
                    <i class="fa fa-user"></i>
                  </p>

                  <p class="field">
                    <input type="password" name="password" placeholder="Password" required/>
                    <i class="fa fa-lock"></i>
                  </p>
                <p class="submit"><input type="submit" name="sent" value="Login"></p>
              </form>
        </div> <!--/ Login-->

<div class="copyright">
    <p>Halaman Administrator </a></p>
    <p>Copyright &copy;.Poltekkes Kemenkes Bengkulu </a></p>
</div>
      
  </body>
</html>
