<?php
include "01_nav.php";
error_reporting(0);
include "../config/koneksi.php";

$username = mysqli_real_escape_string($kon, (string) ($_SESSION['username'] ?? ''));
$query = mysqli_query($kon, "SELECT * FROM tb_formulir5 WHERE username='$username'");
$hasApplicant = false;
?>

<div id="page-wrapper">
    <div id="page-inner">
        <h2>Status Pendaftaran</h2>
        <h5>Periksa kelengkapan persyaratan dan cetak kartu pendaftaran.</h5>
        <hr>

        <?php if ($query) { ?>
            <?php while ($applicant = mysqli_fetch_assoc($query)) {
                $hasApplicant = true;
                $formId = (int) $applicant['id_formulir'];
                $name = htmlspecialchars((string) $applicant['nama_lengkap'], ENT_QUOTES, 'UTF-8');
                $program = htmlspecialchars((string) $applicant['pilihan_prodi'], ENT_QUOTES, 'UTF-8');
                $formComplete = trim((string) ($applicant['nama_foto'] ?? '')) !== '';
                $driveComplete = trim((string) ($applicant['link'] ?? '')) !== '';
                $hasExamSession = trim((string) ($applicant['sesi_ujian'] ?? '')) !== '';
            ?>
                <section class="registration-status-card">
                    <div class="registration-status-heading">
                        <span class="registration-status-icon"><i class="fa fa-id-card-o" aria-hidden="true"></i></span>
                        <div>
                            <span class="recommendation-eyebrow">Kartu pendaftaran</span>
                            <h3><?php echo $name; ?></h3>
                        </div>
                    </div>
                    <div class="registration-status-identity">
                        <div class="recommendation-detail"><span>Nomor pendaftar</span><strong><?php echo htmlspecialchars((string) ($applicant['username'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></strong></div>
                        <div class="recommendation-detail"><span>Program Studi</span><strong><?php echo $program; ?></strong></div>
                    </div>
                    <div class="registration-completion-grid">
                        <div class="registration-completion-item">
                            <span>Formulir pendaftaran</span>
                            <?php if ($formComplete) { ?>
                                <span class="recommendation-status is-complete"><i class="fa fa-check-circle" aria-hidden="true"></i> Sudah lengkap</span>
                            <?php } else { ?>
                                <span class="recommendation-status is-pending"><i class="fa fa-clock-o" aria-hidden="true"></i> Belum lengkap</span>
                            <?php } ?>
                        </div>
                        <div class="registration-completion-item">
                            <span>Link Google Drive</span>
                            <?php if ($driveComplete) { ?>
                                <span class="recommendation-status is-complete"><i class="fa fa-check-circle" aria-hidden="true"></i> Sudah dilengkapi</span>
                            <?php } else { ?>
                                <span class="recommendation-status is-pending"><i class="fa fa-clock-o" aria-hidden="true"></i> Belum dilengkapi</span>
                            <?php } ?>
                        </div>
                    </div>
                    <div class="registration-status-actions">
                        <?php if (!$formComplete || !$driveComplete) { ?>
                            <span class="registration-print-hint"><i class="fa fa-info-circle" aria-hidden="true"></i> Lengkapi formulir dan tautan Google Drive untuk melanjutkan.</span>
                            <a href="01_edit_formulir.php?id_formulir=<?php echo $formId; ?>" class="btn btn-success"><i class="fa fa-pencil" aria-hidden="true"></i> Lengkapi Formulir</a>
                        <?php } elseif (!$hasExamSession) { ?>
                            <span class="registration-print-hint"><i class="fa fa-info-circle" aria-hidden="true"></i> Validasi formulir diperlukan sebelum kartu dapat dicetak.</span>
                            <a href="01_validasi_formulir.php?id_formulir=<?php echo $formId; ?>" class="btn btn-success"><i class="fa fa-check" aria-hidden="true"></i> Validasi Formulir</a>
                        <?php } else { ?>
                            <span class="registration-print-hint"><i class="fa fa-check-circle" aria-hidden="true"></i> Persyaratan pendaftaran telah lengkap.</span>
                            <a href="01_cetak_formulir.php?id_formulir=<?php echo $formId; ?>" class="btn btn-success"><i class="fa fa-print" aria-hidden="true"></i> Cetak Kartu</a>
                        <?php } ?>
                    </div>
                </section>
            <?php } ?>
        <?php } ?>

        <?php if (!$hasApplicant) { ?>
            <div class="grade-semester-empty">Data pendaftaran belum tersedia.</div>
        <?php } ?>

        <aside class="portal-note registration-status-note">
            <i class="fa fa-info-circle" aria-hidden="true"></i>
            <div class="recommendation-guide-copy">
                <strong>Catatan</strong>
                <ul>
                    <li>Lengkapi semua data dan persyaratan sebelum mencetak kartu pendaftaran.</li>
                    <li>Pastikan tautan Google Drive dapat diakses dan berkas yang diunggah sudah benar.</li>
                </ul>
            </div>
        </aside>
    </div>
</div>
