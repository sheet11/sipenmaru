<?php
include "session.php";

$currentPage = basename($_SERVER['SCRIPT_NAME'] ?? '');
$activeMenuKey = '';
$menuRoutes = [
    'home' => ['index.php'],
    'formulir' => ['01_formulir.php', '01_edit_formulir.php', '01_edit_formulir(1).php', '01_lihat_formulir.php'],
    'berkas' => ['03_upload_berkas.php', '03_upload.php', '03_upload_berkas.php'],
    'asesmen' => ['02_lihat_nilai.php', '02_lihat_nilai2.php', '02_input_nilai.php', '02_edit_nilai.php', '02_edit_nilai2.php'],
    'asesmen-proses' => ['07_asesmen.php', '08_pendaftaran.php', '11_pendaftaran_gizi.php'],
    'rekomendasi' => ['09_rekomendasi.php'],
    'rekap' => ['10_rekap_pelayanan.php'],
    'link' => ['12_tpmb.php'],
    'prestasi' => ['04_upload_prestasi.php', '04_input_prestasi.php'],
    'kartu' => ['06_status.php', '06_status_rpl.php', '06_status_reguler.php', '06_status_bidan.php', '06_status_gizi.php', '06_status_profesi.php'],
    'pernyataan' => ['05_download.php', '05_upload.php'],
    'pengalaman' => ['rpl_str_ners_pengalaman.php', 'rpl_pengalaman_upload.php'],
];
foreach ($menuRoutes as $menuKey => $routes) {
    if (in_array($currentPage, $routes, true)) {
        $activeMenuKey = $menuKey;
        break;
    }
}

$scrollPages = [
    '01_edit_formulir.php', '01_edit_formulir(1).php', '01_lihat_formulir.php', '05_download.php', '05_upload.php', 'rpl_str_ners_pengalaman.php', 'rpl_pengalaman_upload.php',
    '02_input_nilai.php', '02_edit_nilai.php', '02_edit_nilai2.php',
    '04_upload_prestasi.php', '06_status.php', '06_status_rpl.php',
    '06_status_reguler.php', '06_status_bidan.php', '06_status_gizi.php', '06_status_profesi.php'
];
$bodyClasses = 'portal-user portal-mandiri';
if (in_array($currentPage, $scrollPages, true)) {
    $bodyClasses .= ' portal-scroll-card';
}

include_once "../config/koneksi.php";
$usernameForMenu = mysqli_real_escape_string($kon, (string) ($_SESSION['username'] ?? ''));
$rplQuery = mysqli_query($kon, "SELECT username FROM tb_rpl WHERE username='$usernameForMenu' LIMIT 1");
$hasRplRecord = $rplQuery && mysqli_num_rows($rplQuery) > 0;
$prodi = (string) ($_SESSION['prodi'] ?? '');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SPMB Mandiri | Poltekkes Kemenkes Bengkulu</title>
    <script src="../assets/js/jquery-1.11.0.js"></script>
    <script src="../assets/js/bootstrap.min.js"></script>
    <link href="../assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/font-awesome.css" rel="stylesheet">
    <link href="../assets/js/morris/morris-0.4.3.min.css" rel="stylesheet">
    <link href="../assets/css/custom.css" rel="stylesheet">
    <link href="../assets/css/portal-theme.css?v=20261202-mandiri-portal" rel="stylesheet">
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
                <span class="sr-only">Buka navigasi</span>
                <span class="icon-bar"></span><span class="icon-bar"></span><span class="icon-bar"></span>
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
                <li class="text-center">
                    <div class="portal-sidebar-brand"><span class="portal-logo-mark">M</span><strong>Poltekkes</strong><small>Kemenkes Bengkulu</small></div>
                </li>
                <li><a href="index.php" class="<?php echo $activeMenuKey === 'home' ? 'active-menu' : ''; ?>"><i class="fa fa-home fa-2x"></i> Beranda</a></li>
                <li><a href="01_formulir.php" class="<?php echo $activeMenuKey === 'formulir' ? 'active-menu' : ''; ?>"><i class="fa fa-file-text-o fa-2x"></i> Formulir</a></li>
                <li><a href="03_upload_berkas.php" class="<?php echo $activeMenuKey === 'berkas' ? 'active-menu' : ''; ?>"><i class="fa fa-upload fa-2x"></i> Upload Berkas</a></li>

                <?php if ($hasRplRecord) { ?>
                    <li><a href="02_lihat_nilai.php" class="<?php echo $activeMenuKey === 'asesmen' ? 'active-menu' : ''; ?>"><i class="fa fa-pencil-square-o fa-2x"></i> Form Asesmen</a></li>
                <?php } elseif ($prodi === 'a') { ?>
                    <li><a href="02_lihat_nilai.php" class="<?php echo $activeMenuKey === 'asesmen' ? 'active-menu' : ''; ?>"><i class="fa fa-pencil-square-o fa-2x"></i> Form Asesmen</a></li>
                <?php } ?>

                <?php if (in_array($prodi, ['RPL profesi bidan (khusus TPMB)', 'RPL Sarjana Terapan Kebidanan (Khusus TPMB)', 'a'], true)) { ?>
                    <li><a href="07_asesmen.php" class="<?php echo $activeMenuKey === 'asesmen-proses' ? 'active-menu' : ''; ?>"><i class="fa fa-check-square-o fa-2x"></i> Asesmen</a></li>
                    <li><a href="08_pendaftaran.php" class="<?php echo $activeMenuKey === 'asesmen-proses' ? 'active-menu' : ''; ?>"><i class="fa fa-edit fa-2x"></i> Form Evaluasi</a></li>
                <?php } ?>
                <?php if ($prodi === 'RPL Gizi dan Dietetik Sarjana Terapan') { ?>
                    <li><a href="07_asesmen.php" class="<?php echo $activeMenuKey === 'asesmen-proses' ? 'active-menu' : ''; ?>"><i class="fa fa-check-square-o fa-2x"></i> Asesmen</a></li>
                    <li><a href="11_pendaftaran_gizi.php" class="<?php echo $activeMenuKey === 'asesmen-proses' ? 'active-menu' : ''; ?>"><i class="fa fa-edit fa-2x"></i> Form Pendaftaran</a></li>
                <?php } ?>

                <?php if (in_array($prodi, ['RPL Sarjana Terapan Kebidanan (Khusus TPMB)', 'RPL profesi bidan (khusus TPMB)'], true)) { ?>
                    <li><a href="09_rekomendasi.php" class="<?php echo $activeMenuKey === 'rekomendasi' ? 'active-menu' : ''; ?>"><i class="fa fa-thumbs-up fa-2x"></i> Rekomendasi</a></li>
                <?php } ?>
                <?php if ($prodi === 'RPL profesi bidan (khusus TPMB)') { ?>
                    <li><a href="10_rekap_pelayanan.php" class="<?php echo $activeMenuKey === 'rekap' ? 'active-menu' : ''; ?>"><i class="fa fa-table fa-2x"></i> Rekap Pelayanan</a></li>
                <?php } ?>
                <?php if (in_array($prodi, ['RPL profesi bidan (khusus TPMB)', 'RPL Sarjana Terapan Kebidanan (Khusus TPMB)'], true)) { ?>
                    <li><a href="12_tpmb.php" class="<?php echo $activeMenuKey === 'link' ? 'active-menu' : ''; ?>"><i class="fa fa-link fa-2x"></i> Form Link</a></li>
                <?php } ?>

                <?php if ($prodi === 'RPL Sarjana Terapan Kebidanan (Khusus TPMB)') { ?>
                    <li><a href="06_status.php" class="<?php echo $activeMenuKey === 'kartu' ? 'active-menu' : ''; ?>"><i class="fa fa-print fa-2x"></i> Cetak Kartu</a></li>
                <?php } elseif ($prodi === 'RPL Sarjana Terapan Kebidanan dan Pendidikan Profesi Bidan') { ?>
                    <li><a href="05_download.php" class="<?php echo $activeMenuKey === 'pernyataan' ? 'active-menu' : ''; ?>"><i class="fa fa-file-text-o fa-2x"></i> Pernyataan</a></li>
                    <li><a href="06_status_rpl.php" class="<?php echo $activeMenuKey === 'kartu' ? 'active-menu' : ''; ?>"><i class="fa fa-print fa-2x"></i> Cetak Kartu</a></li>
                <?php } elseif ($prodi === 'RPL Sarjana Terapan Keperawatan dan Pendidikan Profesi Ners') { ?>
                    <li><a href="05_download.php" class="<?php echo $activeMenuKey === 'pernyataan' ? 'active-menu' : ''; ?>"><i class="fa fa-file-text-o fa-2x"></i> Pernyataan</a></li>
                    <li><a href="rpl_str_ners_pengalaman.php" class="<?php echo $activeMenuKey === 'pengalaman' ? 'active-menu' : ''; ?>"><i class="fa fa-book fa-2x"></i> Pengalaman Kerja (opsional)</a></li>
                    <li><a href="06_status_reguler.php" class="<?php echo $activeMenuKey === 'kartu' ? 'active-menu' : ''; ?>"><i class="fa fa-print fa-2x"></i> Cetak Kartu</a></li>
                <?php } elseif ($prodi === 'RPL profesi bidan (khusus TPMB)') { ?>
                    <li><a href="06_status_bidan.php" class="<?php echo $activeMenuKey === 'kartu' ? 'active-menu' : ''; ?>"><i class="fa fa-print fa-2x"></i> Cetak Kartu</a></li>
                <?php } elseif ($prodi === 'RPL Gizi dan Dietetik Sarjana Terapan') { ?>
                    <li><a href="06_status_gizi.php" class="<?php echo $activeMenuKey === 'kartu' ? 'active-menu' : ''; ?>"><i class="fa fa-print fa-2x"></i> Cetak Kartu</a></li>
                <?php } else { ?>
                    <li><a href="06_status_profesi.php" class="<?php echo $activeMenuKey === 'kartu' ? 'active-menu' : ''; ?>"><i class="fa fa-print fa-2x"></i> Cetak Kartu</a></li>
                <?php } ?>
            </ul>
        </div>
    </nav>

<script src="../assets/js/jquery.metisMenu.js"></script>
<script src="../assets/js/morris/raphael-2.1.0.min.js"></script>
<script src="../assets/js/morris/morris.js"></script>
<script src="../assets/js/custom.js?v=20261202-mandiri-portal"></script>
