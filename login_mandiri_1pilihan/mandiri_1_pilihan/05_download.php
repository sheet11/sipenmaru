<?php
include "01_nav.php";
error_reporting(0);
include_once "../config/koneksi.php";
$username = mysqli_real_escape_string($kon, (string) ($_SESSION['username'] ?? ''));
$query = mysqli_query($kon, "SELECT username, nama_lengkap, pilihan_prodi, photo4, photo5 FROM tb_formulir5 WHERE username='$username' LIMIT 1");
$applicant = $query ? mysqli_fetch_assoc($query) : null;
$downloads = [
    ['title' => 'Daftar Riwayat Hidup', 'description' => 'Unduh dan lengkapi dokumen riwayat hidup sebelum mengunggahnya kembali.', 'file' => '../media/DAFTAR RIWAYAT HIDUP.docx', 'icon' => 'fa-file-word-o'],
    ['title' => 'Surat Pernyataan', 'description' => 'Unduh, cetak, tanda tangani, dan bubuhkan meterai sesuai petunjuk.', 'file' => '../media/SURAT PERNYATAAN CAMABA AJ-RPL.docx', 'icon' => 'fa-file-text-o'],
];
?>
<div id="page-wrapper">
    <div id="page-inner">
        <div class="declaration-page-heading">
            <span class="grade-upload-heading-icon"><i class="fa fa-folder-open-o" aria-hidden="true"></i></span>
            <div>
                <span class="grade-input-eyebrow">Dokumen pendaftaran</span>
                <h2>Daftar Riwayat Hidup &amp; Surat Pernyataan</h2>
                <p>Unduh dokumen, lengkapi, lalu unggah kembali melalui menu Upload Berkas.</p>
            </div>
        </div>

        <div class="declaration-download-grid">
            <?php foreach ($downloads as $download) { ?>
                <article class="declaration-download-card">
                    <span class="declaration-download-icon"><i class="fa <?php echo $download['icon']; ?>" aria-hidden="true"></i></span>
                    <div class="declaration-download-copy">
                        <h3><?php echo htmlspecialchars($download['title'], ENT_QUOTES, 'UTF-8'); ?></h3>
                        <p><?php echo htmlspecialchars($download['description'], ENT_QUOTES, 'UTF-8'); ?></p>
                    </div>
                    <a href="<?php echo htmlspecialchars($download['file'], ENT_QUOTES, 'UTF-8'); ?>" download class="btn btn-success"><i class="fa fa-download" aria-hidden="true"></i> Unduh Berkas</a>
                </article>
            <?php } ?>
        </div>

        <?php if ($applicant) { ?>
            <section class="declaration-status-card">
                <div class="declaration-status-heading">
                    <div><span class="recommendation-eyebrow">Status dokumen</span><h3><?php echo htmlspecialchars((string) $applicant['nama_lengkap'], ENT_QUOTES, 'UTF-8'); ?></h3></div>
                    <span class="declaration-status-id">ID <?php echo htmlspecialchars((string) $applicant['username'], ENT_QUOTES, 'UTF-8'); ?></span>
                </div>
                <div class="registration-completion-grid declaration-completion-grid">
                    <?php foreach ([['Daftar Riwayat Hidup', 'photo4'], ['Surat Pernyataan', 'photo5']] as $document) {
                        $isComplete = trim((string) ($applicant[$document[1]] ?? '')) !== '';
                    ?>
                        <div class="registration-completion-item">
                            <span><?php echo htmlspecialchars($document[0], ENT_QUOTES, 'UTF-8'); ?></span>
                            <?php if ($isComplete) { ?>
                                <span class="recommendation-status is-complete"><i class="fa fa-check-circle" aria-hidden="true"></i> Sudah diunggah</span>
                            <?php } else { ?>
                                <span class="recommendation-status is-pending"><i class="fa fa-clock-o" aria-hidden="true"></i> Belum diunggah</span>
                            <?php } ?>
                        </div>
                    <?php } ?>
                </div>
                <div class="declaration-status-actions">
                    <span class="registration-print-hint"><i class="fa fa-info-circle" aria-hidden="true"></i> Setelah dokumen siap, unggah berkas melalui halaman upload.</span>
                    <a href="05_upload.php" class="btn btn-success"><i class="fa fa-upload" aria-hidden="true"></i> Upload Berkas</a>
                </div>
            </section>
        <?php } else { ?>
            <div class="grade-semester-empty">Data pendaftaran belum tersedia.</div>
        <?php } ?>

        <aside class="portal-note declaration-instructions">
            <i class="fa fa-info-circle" aria-hidden="true"></i>
            <div>
                <strong>Petunjuk pengisian</strong>
                <ul>
                    <li>Daftar riwayat hidup dapat diisi menggunakan Word atau diketik oleh calon mahasiswa.</li>
                    <li>Cetak surat pernyataan, tanda tangani, dan sertakan meterai Rp10.000 sebelum mengunggahnya.</li>
                    <li>Pastikan dokumen sudah lengkap sebelum mengirim berkas.</li>
                </ul>
            </div>
        </aside>
    </div>
</div>
