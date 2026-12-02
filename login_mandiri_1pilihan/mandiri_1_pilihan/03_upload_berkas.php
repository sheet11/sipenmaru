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
        <h2>Upload Berkas Pendaftaran</h2>
        <h5>Periksa kelengkapan dokumen persyaratan pendaftaran Anda.</h5>
        <hr>

        <?php if ($query) { ?>
            <?php while ($applicant = mysqli_fetch_assoc($query)) {
                $hasApplicant = true;
                $applicantId = htmlspecialchars((string) $applicant['username'], ENT_QUOTES, 'UTF-8');
                $fullName = htmlspecialchars((string) $applicant['nama_lengkap'], ENT_QUOTES, 'UTF-8');
                $program = htmlspecialchars((string) $applicant['pilihan_prodi'], ENT_QUOTES, 'UTF-8');
                $documentFields = [
                    ['label' => 'Akreditasi Program Studi', 'filename' => trim((string) ($applicant['photo1'] ?? ''))],
                    ['label' => 'Ijazah', 'filename' => trim((string) ($applicant['photo2'] ?? ''))],
                    ['label' => 'Transkrip Nilai', 'filename' => trim((string) ($applicant['photo3'] ?? ''))],
                ];
            ?>
                <section class="recommendation-card">
                    <div class="recommendation-card-header">
                        <span class="recommendation-icon"><i class="fa fa-folder-open-o" aria-hidden="true"></i></span>
                        <div>
                            <span class="recommendation-eyebrow">Berkas pendaftaran</span>
                            <h3><?php echo $fullName; ?></h3>
                        </div>
                    </div>
                    <div class="recommendation-card-details">
                        <div class="recommendation-detail"><span>ID Pendaftar</span><strong><?php echo $applicantId; ?></strong></div>
                        <div class="recommendation-detail"><span>Program Studi</span><strong><?php echo $program; ?></strong></div>
                    </div>
                    <div class="registration-completion-grid upload-berkas-status-grid">
                        <?php foreach ($documentFields as $document) { ?>
                            <div class="registration-completion-item">
                                <span><?php echo htmlspecialchars($document['label'], ENT_QUOTES, 'UTF-8'); ?></span>
                                <?php if ($document['filename'] !== '') { ?>
                                    <a href="../assets/berkas/<?php echo rawurlencode(basename($document['filename'])); ?>" target="_blank" rel="noopener" class="recommendation-status is-complete"><i class="fa fa-check-circle" aria-hidden="true"></i> Sudah diunggah — Lihat</a>
                                <?php } else { ?>
                                    <span class="recommendation-status is-pending"><i class="fa fa-clock-o" aria-hidden="true"></i> Belum diunggah</span>
                                <?php } ?>
                            </div>
                        <?php } ?>
                    </div>
                    <div class="registration-status-actions">
                        <span class="registration-print-hint"><i class="fa fa-info-circle" aria-hidden="true"></i> Pastikan semua berkas jelas dan dapat dibaca.</span>
                        <a href="03_upload.php" class="btn btn-success"><i class="fa fa-upload" aria-hidden="true"></i> Upload / Perbarui Berkas</a>
                    </div>
                </section>
            <?php } ?>
        <?php } ?>

        <?php if (!$hasApplicant) { ?>
            <div class="grade-semester-empty">Data pendaftar belum tersedia.</div>
        <?php } ?>
    </div>
</div>
