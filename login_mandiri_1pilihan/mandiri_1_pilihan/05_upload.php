<?php
include "01_nav.php";
error_reporting(0);
include_once "../config/koneksi.php";
$username = mysqli_real_escape_string($kon, (string) ($_SESSION['username'] ?? ''));
$query = mysqli_query($kon, "SELECT id_formulir FROM tb_formulir5 WHERE username='$username' LIMIT 1");
$applicant = $query ? mysqli_fetch_assoc($query) : null;
?>
<div id="page-wrapper">
    <div id="page-inner">
        <section class="grade-upload-page declaration-upload-page">
            <div class="grade-upload-page-heading">
                <span class="grade-upload-heading-icon"><i class="fa fa-upload" aria-hidden="true"></i></span>
                <div>
                    <h2>Upload Dokumen Pernyataan</h2>
                    <p>Unggah Daftar Riwayat Hidup dan Surat Pernyataan yang telah dilengkapi.</p>
                </div>
            </div>

            <?php if ($applicant) { ?>
                <form method="post" action="05_proses_upload.php" enctype="multipart/form-data" class="declaration-upload-form">
                    <input type="hidden" name="id_formulir" value="<?php echo (int) $applicant['id_formulir']; ?>">
                    <div class="declaration-upload-grid">
                        <div class="grade-upload-field">
                            <label class="grade-upload-label" for="declaration-riwayat">Daftar Riwayat Hidup</label>
                            <label class="grade-file-dropzone" for="declaration-riwayat">
                                <i class="fa fa-file-word-o grade-file-icon" aria-hidden="true"></i>
                                <strong>Pilih dokumen riwayat hidup</strong>
                                <span class="grade-selected-file" data-file-label="declaration-riwayat">Belum ada file dipilih</span>
                                <input id="declaration-riwayat" type="file" name="riwayat" class="grade-upload-file-input" accept=".pdf,application/pdf">
                            </label>
                            <small class="grade-upload-help">Format PDF, ukuran maksimal 1 MB. Dokumen Word dapat disimpan sebagai PDF terlebih dahulu.</small>
                        </div>
                        <div class="grade-upload-field">
                            <label class="grade-upload-label" for="declaration-pernyataan">Surat Pernyataan</label>
                            <label class="grade-file-dropzone" for="declaration-pernyataan">
                                <i class="fa fa-file-text-o grade-file-icon" aria-hidden="true"></i>
                                <strong>Pilih surat pernyataan</strong>
                                <span class="grade-selected-file" data-file-label="declaration-pernyataan">Belum ada file dipilih</span>
                                <input id="declaration-pernyataan" type="file" name="pernyataan" class="grade-upload-file-input" accept=".pdf,application/pdf">
                            </label>
                            <small class="grade-upload-help">Format PDF, ukuran maksimal 1 MB. Pastikan sudah ditandatangani dan dibubuhi meterai.</small>
                        </div>
                    </div>
                    <div class="grade-upload-actions declaration-upload-actions">
                        <a href="05_download.php" class="btn grade-upload-back"><i class="fa fa-arrow-left" aria-hidden="true"></i> Kembali</a>
                        <button type="reset" class="btn grade-upload-back"><i class="fa fa-undo" aria-hidden="true"></i> Bersihkan</button>
                        <button type="submit" name="submit" value="Simpan" class="btn btn-success"><i class="fa fa-upload" aria-hidden="true"></i> Simpan Berkas</button>
                    </div>
                </form>
            <?php } else { ?>
                <div class="grade-semester-empty">Data pendaftaran belum tersedia.</div>
            <?php } ?>
        </section>
    </div>
</div>
<script>
(function () {
    var inputs = document.querySelectorAll('.declaration-upload-form .grade-upload-file-input');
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
