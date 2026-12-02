<?php
include "01_nav.php";
error_reporting(0);
include_once "../config/koneksi.php";
$username = mysqli_real_escape_string($kon, (string) ($_SESSION['username'] ?? ''));
$applicantQuery = mysqli_query($kon, "SELECT * FROM tb_formulir5 WHERE username='$username' LIMIT 1");
$applicant = $applicantQuery ? mysqli_fetch_assoc($applicantQuery) : null;
$escape = static function ($value) {
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
};
?>
<div id="page-wrapper">
    <div id="page-inner">
        <section class="grade-upload-page experience-upload-page">
            <header class="grade-upload-page-heading">
                <span class="grade-upload-heading-icon"><i class="fa fa-briefcase" aria-hidden="true"></i></span>
                <div>
                    <span class="grade-input-eyebrow">Dokumen pendukung RPL</span>
                    <h2>Upload Berkas Pengalaman Kerja</h2>
                    <p>Unggah surat pengalaman kerja dan surat izin dari pimpinan.</p>
                </div>
            </header>

            <?php if (!$applicant) { ?>
                <div class="grade-semester-empty"><i class="fa fa-exclamation-circle" aria-hidden="true"></i> Data pendaftaran belum tersedia. Silakan kembali ke halaman sebelumnya.</div>
                <div class="grade-upload-actions">
                    <a href="rpl_str_ners_pengalaman.php" class="btn grade-upload-back"><i class="fa fa-arrow-left" aria-hidden="true"></i> Kembali</a>
                </div>
            <?php } else { ?>
                <div class="recommendation-upload-current experience-upload-identity">
                    <i class="fa fa-user-circle-o" aria-hidden="true"></i>
                    <span><?php echo $escape($applicant['nama_lengkap'] ?? ''); ?></span>
                    <span class="experience-upload-id">ID <?php echo $escape($applicant['username'] ?? ''); ?></span>
                </div>

                <form method="post" action="rpl_pengalaman_proses.php" enctype="multipart/form-data" class="experience-upload-form">
                    <input type="hidden" name="id_formulir" value="<?php echo (int) ($applicant['id_formulir'] ?? 0); ?>">
                    <div class="experience-upload-fields">
                        <div class="grade-upload-field">
                            <label class="grade-upload-label" for="experience-file">Surat Pengalaman Kerja</label>
                            <label class="grade-file-dropzone" for="experience-file">
                                <i class="fa fa-file-text-o grade-file-icon" aria-hidden="true"></i>
                                <strong>Pilih surat pengalaman kerja</strong>
                                <span class="grade-selected-file" data-file-label="experience-file">Belum ada file dipilih</span>
                                <input id="experience-file" type="file" name="pengalaman_kerja" class="grade-upload-file-input">
                            </label>
                            <small class="grade-upload-help">File maksimal 1 MB. Format yang diterima: PDF, JPG, atau PNG.</small>
                        </div>
                        <div class="grade-upload-field">
                            <label class="grade-upload-label" for="permission-file">Surat Izin dari Pimpinan</label>
                            <label class="grade-file-dropzone" for="permission-file">
                                <i class="fa fa-file-text-o grade-file-icon" aria-hidden="true"></i>
                                <strong>Pilih surat izin dari pimpinan</strong>
                                <span class="grade-selected-file" data-file-label="permission-file">Belum ada file dipilih</span>
                                <input id="permission-file" type="file" name="izin_pimpinan" class="grade-upload-file-input">
                            </label>
                            <small class="grade-upload-help">File maksimal 1 MB. Format yang diterima: PDF, JPG, atau PNG.</small>
                        </div>
                    </div>

                    <div class="grade-upload-actions experience-upload-actions">
                        <a href="rpl_str_ners_pengalaman.php" class="btn grade-upload-back"><i class="fa fa-arrow-left" aria-hidden="true"></i> Kembali</a>
                        <button type="reset" class="btn grade-upload-back"><i class="fa fa-undo" aria-hidden="true"></i> Bersihkan</button>
                        <button type="submit" name="submit" value="Simpan" class="btn btn-success"><i class="fa fa-upload" aria-hidden="true"></i> Simpan Berkas</button>
                    </div>
                </form>
            <?php } ?>
        </section>
    </div>
</div>
<script>
(function () {
    var inputs = document.querySelectorAll('.experience-upload-form .grade-upload-file-input');
    Array.prototype.forEach.call(inputs, function (input) {
        input.addEventListener('change', function () {
            var label = document.querySelector('[data-file-label="' + input.id + '"]');
            if (!label) return;
            label.textContent = input.files && input.files.length ? input.files[0].name : 'Belum ada file dipilih';
            label.classList.toggle('has-file', !!(input.files && input.files.length));
        });
    });
})();
</script>
