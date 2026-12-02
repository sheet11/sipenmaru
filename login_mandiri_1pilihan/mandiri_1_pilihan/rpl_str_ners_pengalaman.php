<?php
include "01_nav.php";
error_reporting(0);
include_once "../config/koneksi.php";
$username = mysqli_real_escape_string($kon, (string) ($_SESSION['username'] ?? ''));
$query = false;
$loadError = false;
$applicants = [];
try {
    // Match the legacy page's SELECT * so local databases with optional columns
    // do not fail the entire page when a field is absent in one schema version.
    $query = mysqli_query($kon, "SELECT * FROM tb_formulir5 WHERE username='$username'");
    if ($query) {
        while ($row = mysqli_fetch_assoc($query)) {
            $applicants[] = $row;
        }
    } else {
        $loadError = true;
    }
} catch (Throwable $exception) {
    $loadError = true;
}
$escape = static function ($value) {
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
};
$documentStatus = static function ($filename, $label) use ($escape) {
    $storedName = basename((string) ($filename ?? ''));
    if ($storedName === '') {
        return '<span class="experience-status is-pending"><i class="fa fa-clock-o" aria-hidden="true"></i> Belum diunggah</span>';
    }
    $url = '../assets/berkas/' . rawurlencode($storedName);
    return '<a href="' . $escape($url) . '" target="_blank" rel="noopener" class="experience-status is-complete"><i class="fa fa-check-circle" aria-hidden="true"></i> Sudah diunggah <span class="sr-only">— ' . $escape($label) . '</span></a>';
};
?>
<div id="page-wrapper">
    <div id="page-inner">
        <section class="experience-page-card">
            <header class="experience-page-heading">
                <span class="grade-upload-heading-icon"><i class="fa fa-briefcase" aria-hidden="true"></i></span>
                <div>
                    <span class="grade-input-eyebrow">Dokumen pendukung RPL</span>
                    <h2>Pengalaman Kerja</h2>
                    <p>Lengkapi dokumen pengalaman kerja dan surat izin dari pimpinan.</p>
                </div>
                <span class="experience-optional-tag"><i class="fa fa-info-circle" aria-hidden="true"></i> Opsional</span>
            </header>

            <?php if ($loadError) { ?>
                <div class="grade-semester-empty"><i class="fa fa-exclamation-circle" aria-hidden="true"></i> Data pengalaman kerja gagal dimuat. Silakan muat ulang halaman atau hubungi administrator.</div>
            <?php } elseif (!$applicants) { ?>
                <div class="grade-semester-empty"><i class="fa fa-user-o" aria-hidden="true"></i> Data pendaftaran belum tersedia.</div>
            <?php } else { ?>
                <?php foreach ($applicants as $index => $applicant) { ?>
                    <article class="experience-applicant-card">
                        <div class="experience-applicant-heading">
                            <span class="experience-applicant-number"><?php echo (int) ($index + 1); ?></span>
                            <div>
                                <span class="recommendation-eyebrow">Data pendaftar</span>
                                <h3><?php echo $escape($applicant['nama_lengkap']); ?></h3>
                            </div>
                            <span class="experience-applicant-id">ID <?php echo $escape($applicant['username']); ?></span>
                        </div>
                        <div class="experience-applicant-program">
                            <span><i class="fa fa-graduation-cap" aria-hidden="true"></i> Program Studi</span>
                            <strong><?php echo $escape($applicant['pilihan_prodi']); ?></strong>
                        </div>
                        <div class="experience-document-grid">
                            <div class="experience-document-item">
                                <span class="experience-document-icon"><i class="fa fa-file-text-o" aria-hidden="true"></i></span>
                                <div class="experience-document-info">
                                    <strong>Surat Pengalaman Kerja</strong>
                                    <small>Unggah dokumen yang menerangkan pengalaman kerja.</small>
                                </div>
                                <?php echo $documentStatus($applicant['pengalaman_kerja'], 'Surat Pengalaman Kerja'); ?>
                            </div>
                            <div class="experience-document-item">
                                <span class="experience-document-icon"><i class="fa fa-file-text-o" aria-hidden="true"></i></span>
                                <div class="experience-document-info">
                                    <strong>Surat Izin dari Pimpinan</strong>
                                    <small>Surat izin dari pimpinan tempat kerja.</small>
                                </div>
                                <?php echo $documentStatus($applicant['izin_pimpinan'], 'Surat Izin dari Pimpinan'); ?>
                            </div>
                        </div>
                        <div class="experience-applicant-actions">
                            <span><i class="fa fa-info-circle" aria-hidden="true"></i> Klik tombol untuk melengkapi atau memperbarui dokumen.</span>
                            <a href="rpl_pengalaman_upload.php" class="btn btn-success"><i class="fa fa-upload" aria-hidden="true"></i> Upload Berkas</a>
                        </div>
                    </article>
                <?php } ?>
            <?php } ?>
        </section>
    </div>
</div>
