<?php
include "01_nav.php";
error_reporting(0);
require_once "../config/koneksi.php";

$username = mysqli_real_escape_string($kon, $_SESSION['username']);
$query = mysqli_query($kon, "SELECT * FROM tb_formulir3 WHERE username='$username'");
$gradeQuery = mysqli_query($kon, "SELECT COUNT(*) AS jumlah_baris FROM tb_nilai WHERE username='$username'");
$gradeResult = $gradeQuery ? mysqli_fetch_assoc($gradeQuery) : ['jumlah_baris' => 0];
$gradeCountComplete = (int) $gradeResult['jumlah_baris'] === 5;
$hasApplicant = false;
?>

<div id="page-wrapper">
    <div id="page-inner">
        <h2>Cetak Kartu Pendaftaran</h2>
        <h5>Periksa kelengkapan data sebelum mencetak kartu pendaftaran.</h5>
        <hr>

        <?php if ($query) { ?>
            <?php while ($applicant = mysqli_fetch_assoc($query)) {
                $hasApplicant = true;
                $formId = (int) $applicant['id_formulir'];
                $applicantId = htmlspecialchars($applicant['username'], ENT_QUOTES, 'UTF-8');
                $fullName = htmlspecialchars($applicant['nama_lengkap'], ENT_QUOTES, 'UTF-8');
                $program = htmlspecialchars($applicant['pilihan_prodi'], ENT_QUOTES, 'UTF-8');

                $formComplete = $applicant['nama_foto'] != null;
                $uploadComplete = $applicant['photo1'] != null
                    && $applicant['photo2'] != null
                    && $applicant['photo3'] != null
                    && $applicant['photo4'] != null
                    && $applicant['photo5'] != null;
                $akreditasi = strtoupper(trim((string) $applicant['akreditasi']));
                $sertifikatAkreditasi = trim((string) $applicant['sertifikat_akreditasi']);
                $accreditationComplete = $sertifikatAkreditasi !== '';
                $allComplete = $formComplete && $gradeCountComplete && $uploadComplete && $accreditationComplete;
            ?>
                <section class="registration-status-card">
                    <div class="registration-status-heading">
                        <span class="registration-status-icon"><i class="fa fa-id-card-o" aria-hidden="true"></i></span>
                        <div>
                            <span class="recommendation-eyebrow">Status Pendaftaran</span>
                            <h3><?php echo $fullName; ?></h3>
                        </div>
                    </div>

                    <div class="registration-status-identity">
                        <div class="recommendation-detail">
                            <span>ID Pendaftar</span>
                            <strong><?php echo $applicantId; ?></strong>
                        </div>
                        <div class="recommendation-detail registration-program-detail">
                            <span>Program Studi</span>
                            <strong><?php echo $program; ?></strong>
                        </div>
                    </div>

                    <div class="registration-completion-grid">
                        <div class="registration-completion-item">
                            <span>Formulir</span>
                            <?php if ($formComplete) { ?>
                                <span class="recommendation-status is-complete"><i class="fa fa-check-circle" aria-hidden="true"></i> Sudah Lengkap</span>
                            <?php } else { ?>
                                <span class="recommendation-status is-pending"><i class="fa fa-clock-o" aria-hidden="true"></i> Belum Lengkap</span>
                            <?php } ?>
                        </div>
                        <div class="registration-completion-item">
                            <span>Input Nilai / Rapor</span>
                            <?php if ($gradeCountComplete) { ?>
                                <span class="recommendation-status is-complete"><i class="fa fa-check-circle" aria-hidden="true"></i> 5 Semester Lengkap</span>
                            <?php } else { ?>
                                <span class="recommendation-status is-pending"><i class="fa fa-clock-o" aria-hidden="true"></i> <?php echo (int) $gradeResult['jumlah_baris']; ?> dari 5 semester</span>
                            <?php } ?>
                        </div>
                        <div class="registration-completion-item">
                            <span>Upload Nilai / Rapor</span>
                            <?php if ($uploadComplete) { ?>
                                <span class="recommendation-status is-complete"><i class="fa fa-check-circle" aria-hidden="true"></i> Sudah Lengkap</span>
                            <?php } else { ?>
                                <span class="recommendation-status is-pending"><i class="fa fa-clock-o" aria-hidden="true"></i> Belum Lengkap</span>
                            <?php } ?>
                        </div>
                        <div class="registration-completion-item">
                            <span>Akreditasi Sekolah</span>
                            <?php if ($accreditationComplete) { ?>
                                <span class="recommendation-status is-complete"><i class="fa fa-check-circle" aria-hidden="true"></i> Sudah Di-upload</span>
                            <?php } else { ?>
                                <span class="recommendation-status is-pending"><i class="fa fa-clock-o" aria-hidden="true"></i> Belum Di-upload</span>
                            <?php } ?>
                        </div>
                    </div>

                    <div class="registration-status-actions">
                        <?php if ($allComplete) { ?>
                            <a href="01_cetak_formulir.php?id_formulir=<?php echo $formId; ?>" class="btn btn-success">
                                <i class="fa fa-print" aria-hidden="true"></i> Cetak Kartu
                            </a>
                        <?php } else { ?>
                            <span class="registration-print-hint"><i class="fa fa-info-circle" aria-hidden="true"></i> Lengkapi semua bagian untuk mengaktifkan cetak kartu.</span>
                            <button type="button" class="btn btn-default" disabled aria-disabled="true"><i class="fa fa-print" aria-hidden="true"></i> Cetak Kartu</button>
                        <?php } ?>
                    </div>
                </section>
            <?php } ?>
        <?php } ?>

        <?php if (!$hasApplicant) { ?>
            <div class="grade-semester-empty">Data pendaftaran belum tersedia.</div>
        <?php } ?>

        <aside class="recommendation-guide-card registration-status-note">
            <div class="recommendation-guide-copy">
                <strong><i class="fa fa-info-circle" aria-hidden="true"></i> Catatan sebelum mencetak</strong>
                <ul>
                    <li>Lengkapi formulir pendaftaran.</li>
                    <li>Masukkan nilai untuk tepat 5 semester.</li>
                    <li>Pastikan dokumen nilai untuk semua semester sudah diunggah.</li>
                    <li>Lengkapi akreditasi sekolah sebelum mencetak kartu.</li>
                </ul>
            </div>
        </aside>
    </div>
</div>
