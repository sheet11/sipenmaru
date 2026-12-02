<?php
include "session.php";
$currentPage = basename($_SERVER['SCRIPT_NAME'] ?? '');
$activeMenuKey = '';
$menuRoutes = [
    'home' => ['index.php'],
    'formulir' => ['01_formulir.php', '01_edit_formulir.php', '01_edit_formulir(1).php', '01_lihat_formulir.php'],
];
foreach ($menuRoutes as $menuKey => $routes) {
    if (in_array($currentPage, $routes, true)) {
        $activeMenuKey = $menuKey;
        break;
    }
}
$scrollPages = ['01_edit_formulir.php', '01_edit_formulir(1).php', '01_lihat_formulir.php', '02_input_nilai.php', '02_edit_nilai.php', '03_upload_nilai.php', '04_upload_prestasi.php'];
$bodyClasses = 'portal-user portal-mandiri portal-mandiri-dua';
if (in_array($currentPage, $scrollPages, true)) {
    $bodyClasses .= ' portal-scroll-card';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SPMB Mandiri 2 Pilihan | Poltekkes Kemenkes Bengkulu</title>
    <script src="../assets/js/jquery-1.11.0.js"></script>
    <script src="../assets/js/bootstrap.min.js"></script>
    <link href="../assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/font-awesome.css" rel="stylesheet">
    <link href="../assets/css/custom.css" rel="stylesheet">
    <link href="../assets/css/portal-theme.css?v=20261202-mandiri-dua" rel="stylesheet">
    <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->
</head>
<body class="<?php echo htmlspecialchars($bodyClasses, ENT_QUOTES, 'UTF-8'); ?>">
<div id="wrapper">
    <nav class="navbar navbar-default navbar-cls-top portal-topbar" role="navigation">
        <div class="navbar-header">
            <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#user-sidebar" aria-expanded="false" aria-controls="user-sidebar">
                <span class="sr-only">Buka navigasi</span><span class="icon-bar"></span><span class="icon-bar"></span><span class="icon-bar"></span>
            </button>
            <a class="navbar-brand" href="index.php">SPMB <span>MANDIRI</span></a>
        </div>
        <div class="portal-topbar-actions">
            <span>Poltekkes Kemenkes Bengkulu</span>
            <a href="logout.php" class="btn btn-danger square-btn-adjust"><i class="fa fa-sign-out" aria-hidden="true"></i> Keluar</a>
        </div>
    </nav>
    <nav class="navbar-default navbar-side" role="navigation">
        <div class="sidebar-collapse" id="user-sidebar">
            <ul class="nav" id="main-menu">
                <li class="text-center"><div class="portal-sidebar-brand"><span class="portal-logo-mark">2</span><strong>Poltekkes</strong><small>Kemenkes Bengkulu</small></div></li>
                <li><a href="index.php" class="<?php echo $activeMenuKey === 'home' ? 'active-menu' : ''; ?>"><i class="fa fa-home fa-2x"></i> Beranda</a></li>
                <li><a href="01_formulir.php" class="<?php echo $activeMenuKey === 'formulir' ? 'active-menu' : ''; ?>"><i class="fa fa-file-text-o fa-2x"></i> Formulir</a></li>
            </ul>
        </div>
    </nav>
<script src="../assets/js/jquery.metisMenu.js"></script>
<script src="../assets/js/morris/raphael-2.1.0.min.js"></script>
<script src="../assets/js/morris/morris.js"></script>
<script src="../assets/js/custom.js"></script>
