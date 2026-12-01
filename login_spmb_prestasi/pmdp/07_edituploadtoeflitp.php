<?php
    include "01_nav.php";
    error_reporting(0);
    require_once "../config/koneksi.php";

    $formId = isset($_GET['id_formulir']) ? (int) $_GET['id_formulir'] : 0;
    $query = mysqli_query($kon, "SELECT * FROM tb_formulir3 WHERE id_formulir='$formId'");
    $data = $query ? mysqli_fetch_assoc($query) : null;
?>

<div id="page-wrapper">
    <div id="page-inner">
        <?php if (!$data) { ?>
            <div class="grade-semester-empty">Data pendaftaran tidak ditemukan.</div>
        <?php } else {
            $studentName = htmlspecialchars($data['nama_lengkap'], ENT_QUOTES, 'UTF-8');
        ?>
            <section class="grade-upload-page">
                <div class="grade-upload-page-heading">
                    <span class="grade-upload-heading-icon"><i class="fa fa-language" aria-hidden="true"></i></span>
                    <div>
                        <h2>Upload Sertifikat TOEFL/ITP Prediction</h2>
                        <p>Unggah sertifikat kemampuan bahasa Inggris untuk <?php echo $studentName; ?>.</p>
                    </div>
                </div>

                <form method="post" action="07_prosesedituploadtoeflitp.php" enctype="multipart/form-data" class="grade-upload-form">
                    <input type="hidden" name="id_formulir" value="<?php echo (int) $data['id_formulir']; ?>">
                    <div class="grade-upload-field">
                        <label class="grade-upload-label" for="toefl-certificate-file">Dokumen Sertifikat</label>
                        <label class="grade-file-dropzone" for="toefl-certificate-file">
                            <input type="file" id="toefl-certificate-file" name="gambar" class="grade-upload-file-input" accept=".jpg,.jpeg,.png,.pdf">
                            <span class="grade-file-icon"><i class="fa fa-file-image-o" aria-hidden="true"></i></span>
                            <strong>Pilih file dari perangkat</strong>
                            <span class="grade-selected-file">Belum ada file yang dipilih</span>
                        </label>
                        <small class="grade-upload-help">Maksimal 500 KB. Format yang diterima: JPG, JPEG, PNG, atau PDF.</small>
                    </div>
                    <div class="grade-upload-actions">
                        <button type="submit" name="submit" class="btn btn-success"><i class="fa fa-save" aria-hidden="true"></i> Simpan Sertifikat</button>
                        <button type="reset" class="btn grade-action-secondary"><i class="fa fa-undo" aria-hidden="true"></i> Reset Pilihan</button>
                        <a href="07_upload_toefl_itp.php" class="btn grade-upload-back"><i class="fa fa-arrow-left" aria-hidden="true"></i> Kembali</a>
                    </div>
                </form>
            </section>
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
        filename.textContent = input.files && input.files.length ? input.files[0].name : 'Belum ada file yang dipilih';
        filename.classList.toggle('has-file', !!(input.files && input.files.length));
    }
    input.addEventListener('change', updateFilename);
    form.addEventListener('reset', function () { window.setTimeout(updateFilename, 0); });
})();
</script>
