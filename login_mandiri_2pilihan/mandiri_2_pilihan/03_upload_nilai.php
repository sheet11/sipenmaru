<?php
include "01_nav.php";
error_reporting(0);
include_once "../config/koneksi.php";
$username = mysqli_real_escape_string($kon, (string) ($_SESSION['username'] ?? ''));
$query = mysqli_query($kon, "SELECT id_formulir, username, nama_lengkap, pilihan_prodi FROM tb_formulir3 WHERE username='$username'");
$hasApplicant = false;
?>
<div id="page-wrapper">
    <div id="page-inner">
        <h2>Upload Nilai Rapor</h2>
        <h5>Unggah foto rapor untuk setiap semester yang dipersyaratkan.</h5>
        <hr>
        <?php if ($query) { ?>
            <?php while ($applicant = mysqli_fetch_assoc($query)) {
                $hasApplicant = true;
                $formId = (int) $applicant['id_formulir'];
            ?>
                <section class="upload-grade-card">
                    <div class="upload-grade-details">
                        <div class="upload-grade-detail"><span>ID Pendaftar</span><strong><?php echo htmlspecialchars((string) $applicant['username'], ENT_QUOTES, 'UTF-8'); ?></strong></div>
                        <div class="upload-grade-detail"><span>Nama Lengkap</span><strong><?php echo htmlspecialchars((string) $applicant['nama_lengkap'], ENT_QUOTES, 'UTF-8'); ?></strong></div>
                        <div class="upload-grade-detail"><span>Program Studi</span><strong><?php echo htmlspecialchars((string) $applicant['pilihan_prodi'], ENT_QUOTES, 'UTF-8'); ?></strong></div>
                    </div>
                    <div class="upload-grade-semester-section">
                        <div class="upload-grade-section-heading"><h3>Unggah foto rapor</h3><span class="grade-input-count">5 Semester</span></div>
                        <div class="upload-grade-semesters">
                            <?php for ($semester = 1; $semester <= 5; $semester++) { ?>
                                <a href="03_edit_upload_nilai<?php echo $semester; ?>.php?id_formulir=<?php echo $formId; ?>" class="btn <?php echo $semester <= 2 ? 'btn-success' : 'grade-action-secondary'; ?>"><i class="fa fa-upload" aria-hidden="true"></i> Semester <?php echo $semester; ?></a>
                            <?php } ?>
                        </div>
                        <div class="upload-grade-actions">
                            <span class="registration-print-hint"><i class="fa fa-info-circle" aria-hidden="true"></i> Unggah foto yang jelas dan dapat dibaca.</span>
                            <a href="03_lihat_upload_nilai.php?id_formulir=<?php echo $formId; ?>" class="btn btn-success"><i class="fa fa-eye" aria-hidden="true"></i> Lihat Unggahan</a>
                        </div>
                    </div>
                </section>
            <?php } ?>
        <?php } ?>
        <?php if (!$hasApplicant) { ?><div class="grade-semester-empty">Data pendaftar belum tersedia.</div><?php } ?>
    </div>
</div>
