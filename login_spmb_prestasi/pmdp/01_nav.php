<?php
	include "session.php";
	$currentPage = basename($_SERVER['SCRIPT_NAME'] ?? '');
	$menuRoutes = [
		'home' => ['index.php'],
		'formulir' => ['01_formulir.php', '01_edit_formulir.php', '01_lihat_formulir.php'],
		'nilai' => ['02_input_nilai.php', '02_edit_nilai.php', '02_lihat_nilai.php'],
		'upload-nilai' => ['03_upload_nilai.php', '03_lihat_upload_nilai.php', '03_edit_upload_nilai1.php', '03_edit_upload_nilai2.php', '03_edit_upload_nilai3.php', '03_edit_upload_nilai4.php', '03_edit_upload_nilai5.php'],
		'rekomendasi' => ['06_upload_rekomendasi.php', '06_edituploadrekomendasi.php'],
		'akreditasi' => ['07_upload_akreditasi.php', '07_edituploadakreditasi.php'],
		'toefl' => ['07_upload_toefl_itp.php', '07_edituploadtoeflitp.php'],
		'prestasi' => ['04_upload_prestasi.php', '04_input_prestasi.php'],
		'kartu' => ['05_status.php'],
	];
	$activeMenuKey = '';
	foreach ($menuRoutes as $menuKey => $routes) {
		if (in_array($currentPage, $routes, true)) {
			$activeMenuKey = $menuKey;
			break;
		}
	}
?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">

    <title></title>
    <script src="../assets/js/jquery-1.11.0.js"></script>
    <script src="../assets/js/bootstrap.min.js"></script>
    <link href="../assets/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom Fonts -->
    <link href="../assets/font-awesome-4.1.0/css/font-awesome.min.css" rel="stylesheet" type="text/css">
     <!-- FONTAWESOME STYLES-->
    <link href="../assets/css/font-awesome.css" rel="stylesheet" />
     <!-- MORRIS CHART STYLES-->
    <link href="../assets/js/morris/morris-0.4.3.min.css" rel="stylesheet" />
     <!-- CUSTOM STYLES-->
    <link href="../assets/css/custom.css" rel="stylesheet" />
    <link href="../assets/css/portal-theme.css?v=20261208-prestasi-proof-links" rel="stylesheet" />

    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->

</head>

<body class="portal-user<?php echo in_array($currentPage, ['01_edit_formulir.php', '01_lihat_formulir.php', '02_input_nilai.php', '02_edit_nilai.php', '04_upload_prestasi.php', '05_status.php'], true) ? ' portal-scroll-card' : ''; ?>">
<div id="wrapper">
        <nav class="navbar navbar-default navbar-cls-top portal-topbar" role="navigation">
            <div class="navbar-header">
                <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#user-sidebar" aria-expanded="false" aria-controls="user-sidebar">
                    <span class="sr-only">Toggle navigation</span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>
                <a class="navbar-brand" href="index.php">SPMB <span>PRESTASI</span></a>
            </div>

            <div class="portal-topbar-actions"><span>Poltekkes Kemenkes Bengkulu</span><a href="logout.php" class="btn btn-danger square-btn-adjust"><i class="fa fa-sign-out"></i> Keluar</a></div>
        </nav>   
           <!-- /. NAV TOP  -->
                <nav class="navbar-default navbar-side" role="navigation">
                    <div class="sidebar-collapse" id="user-sidebar">
                        <ul class="nav" id="main-menu">
                            <li class="text-center">
                                <div class="portal-sidebar-brand"><span class="portal-logo-mark">P</span><strong>Poltekkes</strong><small>Kemenkes Bengkulu</small></div>
                            </li>              
                            
                            <li>
                                <a href="index.php" class="<?php echo $activeMenuKey === 'home' ? 'active-menu' : ''; ?>" <?php echo $activeMenuKey === 'home' ? 'aria-current="page"' : ''; ?>><i class="fa fa-home fa-2x"></i> Beranda</a>
                            </li>
                            
                            
                            <li>
                                <a href="01_formulir.php" class="<?php echo $activeMenuKey === 'formulir' ? 'active-menu' : ''; ?>" <?php echo $activeMenuKey === 'formulir' ? 'aria-current="page"' : ''; ?>><i class="fa fa-file-text-o fa-2x"></i> Formulir </a>
                            </li>
                            

                            <li>
                                <a href="02_lihat_nilai.php" class="<?php echo $activeMenuKey === 'nilai' ? 'active-menu' : ''; ?>" <?php echo $activeMenuKey === 'nilai' ? 'aria-current="page"' : ''; ?>><i class="fa fa-pencil-square-o fa-2x"></i> Input Nilai </a>
                            </li>
							
							<li>
                                <a href="03_upload_nilai.php" class="<?php echo $activeMenuKey === 'upload-nilai' ? 'active-menu' : ''; ?>" <?php echo $activeMenuKey === 'upload-nilai' ? 'aria-current="page"' : ''; ?>><i class="fa fa-upload fa-2x"></i> Upload Scan Raport </a>
                            </li>
                            <!-- <li>
                                <a href="06_upload_rekomendasi.php" class="<?php echo $activeMenuKey === 'rekomendasi' ? 'active-menu' : ''; ?>" <?php echo $activeMenuKey === 'rekomendasi' ? 'aria-current="page"' : ''; ?>><i class="fa fa-envelope-o fa-2x"></i> Surat Rekomendasi Sekolah </a>
                            </li> -->
                            <li>
                                <a href="07_upload_akreditasi.php" class="<?php echo $activeMenuKey === 'akreditasi' ? 'active-menu' : ''; ?>" <?php echo $activeMenuKey === 'akreditasi' ? 'aria-current="page"' : ''; ?>><i class="fa fa-certificate fa-2x"></i> Sertifikat Akreditas Sekolah </a>
                            </li>
                             <!-- <li>
                                <a  href="07_upload_toefl_itp.php"><i class="fa fa-trophy fa-2x"></i> Sertifikat Toefl Itp/Prediction </a>
                            </li> -->
                            <?php 
                                if ($_SESSION['prodi'] == "Sarjana Terapan Keperawatan dan Pendidikan Profesi Ners (Kelas Internasional)" || $_SESSION['prodi'] == "Sarjana Terapan Keperawatan dan Pendidikan Profesi Ners (Kelas Internasional)" || $_SESSION['prodi'] == "Sarjana Terapan Keperawatan dan Pendidikan Profesi Ners (Kelas Internasional)") { ?>
                                    <li>
                                        <a href="07_upload_toefl_itp.php" class="<?php echo $activeMenuKey === 'toefl' ? 'active-menu' : ''; ?>" <?php echo $activeMenuKey === 'toefl' ? 'aria-current="page"' : ''; ?>><i class="fa fa-language fa-2x"></i> Sertifikat Toefl/ITP Prediction</a>
                                    </li>
                                <?php } ?>
                            <li>
                                <a href="04_upload_prestasi.php" class="<?php echo $activeMenuKey === 'prestasi' ? 'active-menu' : ''; ?>" <?php echo $activeMenuKey === 'prestasi' ? 'aria-current="page"' : ''; ?>><i class="fa fa-trophy fa-2x"></i> Upload Prestasi </a>
                            </li>

							<li>
                                <a href="05_status.php" class="<?php echo $activeMenuKey === 'kartu' ? 'active-menu' : ''; ?>" <?php echo $activeMenuKey === 'kartu' ? 'aria-current="page"' : ''; ?>><i class="fa fa-print fa-2x"></i> Cetak Kartu  </a>
                            </li>
                        </ul>                          
                    </div>
        </nav>
  
           
        <!-- /. WRAPPER  -->
    <!-- SCRIPTS -AT THE BOTOM TO REDUCE THE LOAD TIME-->
    <!-- JQUERY SCRIPTS -->
    <!-- METISMENU SCRIPTS -->
    <script src="../assets/js/jquery.metisMenu.js"></script>
     <!-- MORRIS CHART SCRIPTS -->
     <script src="../assets/js/morris/raphael-2.1.0.min.js"></script>
    <script src="../assets/js/morris/morris.js"></script>
      <!-- CUSTOM SCRIPTS -->
     <script src="../assets/js/custom.js?v=20261206"></script>
