<?php
    include "01_nav.php";
    error_reporting(0);
    include "../config/koneksi.php";

    $username = mysqli_real_escape_string($kon, $_SESSION['username']);
    $query = mysqli_query($kon, "SELECT * FROM tb_formulir3 WHERE username='$username'");
?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function showPeringatan(linkTujuan) {
    Swal.fire({
        title: "Sebelum Upload Akreditasi",
        html: "<div class='upload-warning-content'><p>Sertifikat akreditasi sekolah dapat diminta langsung kepada sekolah masing-masing.</p><p>Pastikan dokumen yang akan diunggah terbaca dengan jelas.</p></div>",
        icon: "warning",
        iconColor: "#176b57",
        showCancelButton: true,
        confirmButtonText: "Lanjut Upload",
        cancelButtonText: "Batal",
        buttonsStyling: false,
        customClass: {
            popup: "portal-swal-popup",
            title: "portal-swal-title",
            htmlContainer: "portal-swal-content",
            confirmButton: "portal-swal-confirm",
            cancelButton: "portal-swal-cancel"
        }
    }).then(function (result) {
        if (result.isConfirmed) window.location.href = linkTujuan;
    });
}
</script>
<?php if (isset($_GET['upload_status'], $_GET['upload_message']) && in_array($_GET['upload_status'], ['success', 'error'], true)) { ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var status = <?php echo json_encode($_GET['upload_status'], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;
    var message = <?php echo json_encode($_GET['upload_message'], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;
    var success = status === 'success';

    Swal.fire({
        icon: success ? 'success' : 'error',
        iconColor: success ? '#176b57' : '#b7424c',
        title: success ? 'Berhasil' : 'Gagal',
        text: message,
        confirmButtonText: 'Mengerti',
        buttonsStyling: false,
        customClass: {
            popup: 'portal-swal-popup',
            title: 'portal-swal-title',
            htmlContainer: 'portal-swal-content',
            confirmButton: success ? 'portal-swal-confirm' : 'portal-swal-danger'
        }
    });
});
</script>
<?php } ?>

<div id="page-wrapper">
    <div id="page-inner">
        <h2>Sertifikat Akreditasi Sekolah</h2>
        <h5>Unggah dokumen akreditasi sekolah sebagai bagian dari kelengkapan pendaftaran.</h5>
        <hr>

        <?php
        $hasData = false;
        if ($query) {
            while ($data = mysqli_fetch_assoc($query)) {
                $hasData = true;
                $formId = (int) $data['id_formulir'];
                $studentId = htmlspecialchars($data['username'], ENT_QUOTES, 'UTF-8');
                $fullName = htmlspecialchars($data['nama_lengkap'], ENT_QUOTES, 'UTF-8');
                $accreditationFile = !empty($data['sertifikat_akreditasi']) ? basename($data['sertifikat_akreditasi']) : '';
        ?>
            <section class="recommendation-card accreditation-card">
                <div class="recommendation-card-header">
                    <span class="recommendation-icon"><i class="fa fa-certificate" aria-hidden="true"></i></span>
                    <div>
                        <span class="recommendation-eyebrow">Sertifikat Akreditasi Sekolah</span>
                        <h3><?php echo $fullName; ?></h3>
                    </div>
                </div>
                <div class="recommendation-card-details">
                    <div class="recommendation-detail">
                        <span>ID Pendaftar</span>
                        <strong><?php echo $studentId; ?></strong>
                    </div>
                    <div class="recommendation-detail">
                        <span>Status Dokumen</span>
                        <?php if ($accreditationFile !== '') { ?>
                            <a href="surat/<?php echo rawurlencode($accreditationFile); ?>" target="_blank" rel="noopener" class="recommendation-status is-complete">
                                <i class="fa fa-check-circle" aria-hidden="true"></i> Sudah Lengkap — Lihat Sertifikat
                            </a>
                        <?php } else { ?>
                            <span class="recommendation-status is-pending"><i class="fa fa-clock-o" aria-hidden="true"></i> Belum Lengkap</span>
                        <?php } ?>
                    </div>
                    <div class="recommendation-detail recommendation-action">
                        <span>Aksi</span>
                        <a href="javascript:void(0)" onclick="showPeringatan('07_edituploadakreditasi.php?id_formulir=<?php echo $formId; ?>')" class="btn btn-success">
                            <i class="fa fa-upload" aria-hidden="true"></i> Upload Sertifikat
                        </a>
                    </div>
                </div>
            </section>
        <?php
            }
        }
        if (!$hasData) {
        ?>
            <div class="grade-semester-empty">Data pendaftaran belum tersedia.</div>
        <?php } ?>

        <aside class="recommendation-guide-card">
            <div class="recommendation-guide-copy">
                <strong><i class="fa fa-info-circle" aria-hidden="true"></i> Catatan</strong>
                <p>Sertifikat akreditasi dapat diminta kepada sekolah masing-masing. Unggah dokumen yang jelas dalam format JPG, PNG, atau PDF.</p>
            </div>
        </aside>
    </div>
</div>
