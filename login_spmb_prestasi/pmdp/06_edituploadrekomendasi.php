<?php
include "01_nav.php";
error_reporting(0);
require_once "../config/koneksi.php";

$formId = isset($_GET['id_formulir']) ? (int) $_GET['id_formulir'] : 0;
$username = mysqli_real_escape_string($kon, (string) ($_SESSION['username'] ?? ''));
$query = mysqli_query($kon, "SELECT * FROM tb_formulir3 WHERE id_formulir=$formId AND username='$username' LIMIT 1");
$a = $query ? mysqli_fetch_assoc($query) : null;
$existingRecommendation = $a && !empty($a['rekomendasi_sekolah'])
    ? basename((string) $a['rekomendasi_sekolah'])
    : '';
?>

<div id="page-wrapper">
    <div id="page-inner">
        <?php if (!$a) { ?>
            <div class="grade-semester-empty">Data pendaftaran tidak ditemukan.</div>
        <?php } else { ?>
            <div class="grade-upload-page recommendation-upload-page">
                <div class="grade-upload-page-heading">
                    <span class="grade-upload-heading-icon"><i class="fa fa-envelope-o" aria-hidden="true"></i></span>
                    <div>
                        <span class="grade-input-eyebrow">Dokumen sekolah</span>
                        <h2>Upload Surat Rekomendasi</h2>
                        <p>Pilih surat rekomendasi resmi dari sekolah untuk diunggah.</p>
                    </div>
                </div>

                <?php if ($existingRecommendation !== '') { ?>
                    <div class="recommendation-upload-current">
                        <i class="fa fa-check-circle" aria-hidden="true"></i>
                        <span>Dokumen saat ini:</span>
                        <a href="surat/<?php echo rawurlencode($existingRecommendation); ?>" target="_blank" rel="noopener">Lihat surat yang tersimpan</a>
                    </div>
                <?php } ?>

                <form method="post" action="06_prosesedituploadrekomendasi.php" enctype="multipart/form-data" class="grade-upload-form">
                    <input type="hidden" name="id_formulir" value="<?php echo (int) $a['id_formulir']; ?>">
                    <div class="grade-upload-field">
                        <label class="grade-upload-label" for="recommendation-upload-file">Surat Rekomendasi Sekolah</label>
                        <label class="grade-file-dropzone" for="recommendation-upload-file">
                            <input type="file" id="recommendation-upload-file" name="gambar" class="grade-upload-file-input" accept=".jpg,.jpeg,.png,.pdf">
                            <span class="grade-file-icon"><i class="fa fa-cloud-upload" aria-hidden="true"></i></span>
                            <strong>Pilih dokumen dari perangkat</strong>
                            <span class="grade-selected-file">Belum ada file yang dipilih</span>
                        </label>
                        <small class="grade-upload-help">Maksimal 500 KB. Format yang diterima: JPG, JPEG, PNG, atau PDF. Biarkan kosong untuk mempertahankan dokumen saat ini.</small>
                    </div>

                    <div class="grade-upload-actions">
                        <button type="submit" name="submit" class="btn btn-success"><i class="fa fa-save" aria-hidden="true"></i> Simpan Surat</button>
                        <button type="reset" class="btn grade-action-secondary"><i class="fa fa-undo" aria-hidden="true"></i> Reset Pilihan</button>
                        <a href="06_upload_rekomendasi.php" class="btn grade-upload-back"><i class="fa fa-arrow-left" aria-hidden="true"></i> Kembali</a>
                    </div>
                </form>
            </div>
        <?php } ?>
    </div>
</div>

<script>
(function () {
    var form = document.querySelector('.grade-upload-form');
    if (!form) return;

    var input = form.querySelector('.grade-upload-file-input');
    var filename = form.querySelector('.grade-selected-file');

    function updateFilename() {
        var hasFile = input.files && input.files.length > 0;
        filename.textContent = hasFile ? input.files[0].name : 'Belum ada file yang dipilih';
        filename.classList.toggle('has-file', !!hasFile);
    }

    input.addEventListener('change', updateFilename);
    form.addEventListener('reset', function () {
        window.setTimeout(updateFilename, 0);
    });
})();
</script>
