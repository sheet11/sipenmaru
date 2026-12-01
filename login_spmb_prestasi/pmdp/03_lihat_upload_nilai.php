<?php
include "01_nav.php";
include "../config/koneksi.php";

$formId = isset($_GET['id_formulir']) ? (int) $_GET['id_formulir'] : 0;
$username = mysqli_real_escape_string($kon, $_SESSION['username']);
$query = mysqli_query(
    $kon,
    "SELECT * FROM tb_formulir3 WHERE id_formulir = $formId AND username = '$username' LIMIT 1"
);
$applicant = $query ? mysqli_fetch_assoc($query) : null;
$semesterFiles = [];

if ($applicant) {
    for ($semester = 1; $semester <= 5; $semester++) {
        $filename = trim((string) ($applicant['photo' . $semester] ?? ''));
        $safeFilename = basename($filename);
        $extension = strtolower(pathinfo($safeFilename, PATHINFO_EXTENSION));
        $semesterFiles[] = [
            'semester' => $semester,
            'filename' => $safeFilename,
            'extension' => $extension,
            'url' => '../assets/img/' . rawurlencode($safeFilename),
            'isImage' => in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true),
            'isPdf' => $extension === 'pdf',
        ];
    }
}
?>

<div id="page-wrapper">
    <div id="page-inner">
        <div class="grade-preview-page-heading">
            <div>
                <h2>Preview Upload Nilai</h2>
                <h5>Klik preview dokumen untuk melihat ukuran penuh.</h5>
            </div>
            <a href="03_upload_nilai.php" class="btn grade-action-secondary">
                <i class="fa fa-arrow-left" aria-hidden="true"></i> Kembali
            </a>
        </div>
        <hr>

        <?php if (!$applicant) { ?>
            <div class="grade-semester-empty">Data nilai tidak ditemukan atau Anda tidak memiliki akses ke data ini.</div>
        <?php } else { ?>
            <div class="grade-preview-meta">
                <div><span>Nama</span><strong><?php echo htmlspecialchars($applicant['nama_lengkap'], ENT_QUOTES, 'UTF-8'); ?></strong></div>
                <div><span>ID Pendaftar</span><strong><?php echo htmlspecialchars($applicant['username'], ENT_QUOTES, 'UTF-8'); ?></strong></div>
                <div><span>Program Studi</span><strong><?php echo htmlspecialchars($applicant['pilihan_prodi'], ENT_QUOTES, 'UTF-8'); ?></strong></div>
            </div>

            <div class="grade-document-grid">
                <?php foreach ($semesterFiles as $file) { ?>
                    <section class="grade-document-card">
                        <h3>Semester <?php echo $file['semester']; ?></h3>
                        <?php if ($file['filename'] === '') { ?>
                            <div class="grade-document-empty">
                                <i class="fa fa-file-o" aria-hidden="true"></i>
                                <span>Belum ada dokumen</span>
                            </div>
                        <?php } elseif ($file['isImage']) { ?>
                            <button type="button" class="grade-document-preview" data-toggle="modal" data-target="#gradePreviewModal"
                                data-preview-src="<?php echo htmlspecialchars($file['url'], ENT_QUOTES, 'UTF-8'); ?>"
                                data-preview-type="image" data-preview-title="Nilai Semester <?php echo $file['semester']; ?>">
                                <img src="<?php echo htmlspecialchars($file['url'], ENT_QUOTES, 'UTF-8'); ?>" alt="Preview dokumen nilai semester <?php echo $file['semester']; ?>" loading="lazy">
                                <span class="grade-document-open"><i class="fa fa-search-plus" aria-hidden="true"></i> Klik untuk perbesar</span>
                            </button>
                        <?php } elseif ($file['isPdf']) { ?>
                            <button type="button" class="grade-document-preview grade-document-pdf" data-toggle="modal" data-target="#gradePreviewModal"
                                data-preview-src="<?php echo htmlspecialchars($file['url'], ENT_QUOTES, 'UTF-8'); ?>"
                                data-preview-type="pdf" data-preview-title="Dokumen Nilai Semester <?php echo $file['semester']; ?>">
                                <i class="fa fa-file-pdf-o" aria-hidden="true"></i>
                                <span>Lihat dokumen PDF</span>
                                <small>Klik untuk membuka preview</small>
                            </button>
                        <?php } else { ?>
                            <a class="grade-document-empty" href="<?php echo htmlspecialchars($file['url'], ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener">
                                <i class="fa fa-external-link" aria-hidden="true"></i>
                                <span>Buka dokumen</span>
                            </a>
                        <?php } ?>
                    </section>
                <?php } ?>
            </div>
        <?php } ?>
    </div>
</div>

<div class="modal fade grade-preview-modal" id="gradePreviewModal" tabindex="-1" role="dialog" aria-labelledby="gradePreviewTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Tutup"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title" id="gradePreviewTitle">Preview Dokumen</h4>
            </div>
            <div class="modal-body">
                <img class="grade-preview-full-image" src="" alt="Preview dokumen nilai" hidden>
                <iframe class="grade-preview-full-pdf" src="" title="Preview dokumen PDF" hidden></iframe>
            </div>
        </div>
    </div>
</div>

<script>
$(function () {
    var $previewModal = $('#gradePreviewModal');
    $previewModal.on('show.bs.modal', function (event) {
        var $trigger = $(event.relatedTarget);
        var source = $trigger.attr('data-preview-src');
        var type = $trigger.attr('data-preview-type');
        var title = $trigger.attr('data-preview-title') || 'Preview Dokumen';

        $('#gradePreviewTitle').text(title);
        if (type === 'pdf') {
            $('.grade-preview-full-image').prop('hidden', true).attr('src', '');
            $('.grade-preview-full-pdf').prop('hidden', false).attr('src', source);
        } else {
            $('.grade-preview-full-pdf').prop('hidden', true).attr('src', '');
            $('.grade-preview-full-image').prop('hidden', false).attr('src', source);
        }
    });
    $previewModal.on('hidden.bs.modal', function () {
        $('.grade-preview-full-image').attr('src', '');
        $('.grade-preview-full-pdf').attr('src', '');
    });
});
</script>
