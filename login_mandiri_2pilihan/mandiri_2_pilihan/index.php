<?php
$page = "Home";
include "01_nav.php";
error_reporting(0);
include_once "../config/koneksi.php";
$username = mysqli_real_escape_string($kon, (string) ($_SESSION['username'] ?? ''));
$applicantQuery = mysqli_query($kon, "SELECT nama_lengkap, pilihan_prodi, pilihan_prodi2 FROM tb_formulir4 WHERE username='$username' LIMIT 1");
$applicant = $applicantQuery ? mysqli_fetch_assoc($applicantQuery) : null;
?>
<div id="page-wrapper">
    <div id="page-inner">
        <section class="dashboard-profile-card">
            <div class="dashboard-profile-heading">
                <span class="dashboard-profile-icon"><i class="fa fa-user" aria-hidden="true"></i></span>
                <div class="dashboard-profile-title">
                    <span>Portal pendaftaran mandiri</span>
                    <h3>Selamat datang, <?php echo htmlspecialchars((string) ($_SESSION['nama_lengkap'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></h3>
                </div>
                <span class="dashboard-payment-status">2 Pilihan</span>
            </div>
            <div class="dashboard-profile-details">
                <div class="dashboard-profile-detail"><span>Pilihan Program Studi 1</span><strong><?php echo htmlspecialchars((string) ($applicant['pilihan_prodi'] ?? '-'), ENT_QUOTES, 'UTF-8'); ?></strong></div>
                <div class="dashboard-profile-detail"><span>Pilihan Program Studi 2</span><strong><?php echo htmlspecialchars((string) ($applicant['pilihan_prodi2'] ?? '-'), ENT_QUOTES, 'UTF-8'); ?></strong></div>
            </div>
            <div class="dashboard-resource-section">
                <h4>Akses cepat</h4>
                <div class="dashboard-resource-actions">
                    <a href="01_formulir.php" class="btn btn-success"><i class="fa fa-file-text-o" aria-hidden="true"></i> Formulir</a>
                </div>
            </div>
        </section>
        <aside class="portal-note" style="margin-top:18px">
            <i class="fa fa-info-circle" aria-hidden="true"></i>
            <span>Periksa kembali kedua pilihan program studi dan data pendaftaran Anda pada menu Formulir.</span>
        </aside>
    </div>
</div>
