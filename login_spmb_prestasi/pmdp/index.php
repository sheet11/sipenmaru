<?php
include "01_nav.php";
error_reporting(0);
include "../config/koneksi.php";
include "fucnt_tgl.php";

$username = mysqli_real_escape_string($kon, $_SESSION['username']);
$query = mysqli_query($kon, "SELECT * FROM tb_formulir3 WHERE username='$username'");
$applicantRows = [];
if ($query) {
    while ($applicant = mysqli_fetch_assoc($query)) {
        $applicantRows[] = $applicant;
    }
}

date_default_timezone_set('Asia/Jakarta');
$d = tgl_indo(date('l, d-m-Y  H:i:s'));
$releaseQuery = mysqli_query($kon, "SELECT * FROM tb_formulir3 WHERE username='$username' LIMIT 1");
$releaseRow = $releaseQuery ? mysqli_fetch_assoc($releaseQuery) : null;
?>

<div id="page-wrapper">
    <div id="page-inner">
        <h2>Poltekkes Kemenkes Bengkulu</h2>
        <h5>Selamat Datang <strong><?php echo htmlspecialchars($_SESSION['nama_lengkap'], ENT_QUOTES, 'UTF-8'); ?></strong> di Halaman Seleksi Pendaftaran Mahasiswa Baru Online Jalur <strong>Prestasi</strong></h5>
        <hr>

        <div class="dashboard-profile-list">
            <?php if (empty($applicantRows)) { ?>
                <div class="grade-semester-empty">Data pendaftaran belum tersedia.</div>
            <?php } else { ?>
                <?php foreach ($applicantRows as $applicant) {
                    $name = htmlspecialchars($applicant['nama_lengkap'], ENT_QUOTES, 'UTF-8');
                    $studentId = htmlspecialchars($applicant['username'], ENT_QUOTES, 'UTF-8');
                    $program = htmlspecialchars($applicant['pilihan_prodi'], ENT_QUOTES, 'UTF-8');
                    $paymentStatus = trim((string) $applicant['status']);
                    $paymentStatus = htmlspecialchars($paymentStatus !== '' ? $paymentStatus : 'Belum ada informasi', ENT_QUOTES, 'UTF-8');
                ?>
                    <section class="dashboard-profile-card">
                        <div class="dashboard-profile-heading">
                            <span class="dashboard-profile-icon"><i class="fa fa-user" aria-hidden="true"></i></span>
                            <div class="dashboard-profile-title">
                                <span>Profil Pendaftar</span>
                                <h3><?php echo $name; ?></h3>
                            </div>
                            <span class="dashboard-payment-status"><?php echo $paymentStatus; ?></span>
                        </div>

                        <div class="dashboard-profile-details">
                            <div class="dashboard-profile-detail">
                                <span>ID Pendaftar</span>
                                <strong><?php echo $studentId; ?></strong>
                            </div>
                            <div class="dashboard-profile-detail dashboard-profile-program">
                                <span>Program Studi</span>
                                <strong><?php echo $program; ?></strong>
                            </div>
                        </div>

                        <?php if ($applicant['status_pmdp_2'] === 'LULUS TAHAP 2') { ?>
                            <div class="dashboard-resource-section">
                                <h4>Informasi Kelulusan</h4>
                                <div class="dashboard-resource-actions">
                                    <a href="01_cetak_kelulusan_2.php" class="btn btn-success"><i class="fa fa-certificate" aria-hidden="true"></i> Cetak Kelulusan</a>
                                    <a href="file/ukt1.pdf" class="btn grade-action-secondary"><i class="fa fa-file-pdf-o" aria-hidden="true"></i> Uang Kuliah Tunggal</a>
                                    <a href="file/seragam.pdf" class="btn grade-action-secondary"><i class="fa fa-file-pdf-o" aria-hidden="true"></i> Seragam</a>
                                    <a href="file/surat_pernyataan.doc" class="btn grade-action-secondary"><i class="fa fa-file-text-o" aria-hidden="true"></i> Surat Pernyataan</a>
                                </div>
                            </div>
                        <?php } ?>
                    </section>
                <?php } ?>
            <?php } ?>
        </div>

        <?php if ($releaseRow && $_SESSION['kelulusan'] === 'tahap1' && $releaseRow['status_pmdp'] != '') { ?>
            <div class="dashboard-announcement">
                <span><i class="fa fa-bullhorn" aria-hidden="true"></i> Pengumuman Kelulusan Tahap 1</span>
                <a href="cetak_pengumuman1.php" class="btn btn-success">Lihat Pengumuman</a>
            </div>
        <?php } elseif ($releaseRow && $_SESSION['kelulusan'] === 'tahap2' && $releaseRow['status_pmdp_2'] != '') { ?>
            <div class="dashboard-announcement">
                <span><i class="fa fa-bullhorn" aria-hidden="true"></i> Pengumuman Kelulusan Tahap 2</span>
                <a href="cetak_pengumuman2.php" class="btn btn-success">Lihat Pengumuman</a>
            </div>
        <?php } ?>
    </div>
</div>
</div>
