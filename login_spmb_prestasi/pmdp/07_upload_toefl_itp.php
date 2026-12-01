<?php
    include "01_nav.php";
    error_reporting(0);
    include "../config/koneksi.php";

    $username = mysqli_real_escape_string($kon, $_SESSION['username']);
    $query = mysqli_query($kon, "SELECT * FROM tb_formulir3 WHERE username='$username'");
?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function showToeflUploadWarning(linkTujuan) {
    Swal.fire({
        title: "Sebelum Upload Sertifikat",
        html: "<div class='upload-warning-content'><p>Unggah sertifikat TOEFL/ITP Prediction yang terbaca jelas.</p><p>Ukuran maksimal 500 KB. Format yang diterima: JPG, JPEG, PNG, atau PDF.</p></div>",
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

<div id="page-wrapper">
    <div id="page-inner">
        <h2>Sertifikat TOEFL/ITP Prediction</h2>
        <h5>Unggah dan periksa status sertifikat kemampuan bahasa Inggris Anda.</h5>
        <hr>

        <?php
        $hasData = false;
        if ($query) {
            while ($data = mysqli_fetch_assoc($query)) {
                $hasData = true;
                $formId = (int) $data['id_formulir'];
                $studentId = htmlspecialchars($data['username'], ENT_QUOTES, 'UTF-8');
                $fullName = htmlspecialchars($data['nama_lengkap'], ENT_QUOTES, 'UTF-8');
                $toeflFile = !empty($data['sertifikat_toefl']) ? basename($data['sertifikat_toefl']) : '';
        ?>
            <section class="recommendation-card accreditation-card">
                <div class="recommendation-card-header">
                    <span class="recommendation-icon"><i class="fa fa-language" aria-hidden="true"></i></span>
                    <div>
                        <span class="recommendation-eyebrow">Sertifikat TOEFL/ITP Prediction</span>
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
                        <?php if ($toeflFile !== '') { ?>
                            <a href="toefl/<?php echo rawurlencode($toeflFile); ?>" target="_blank" rel="noopener" class="recommendation-status is-complete">
                                <i class="fa fa-check-circle" aria-hidden="true"></i> Sudah Lengkap — Lihat Sertifikat
                            </a>
                        <?php } else { ?>
                            <span class="recommendation-status is-pending"><i class="fa fa-clock-o" aria-hidden="true"></i> Belum Lengkap</span>
                        <?php } ?>
                    </div>
                    <div class="recommendation-detail recommendation-action">
                        <span>Aksi</span>
                        <a href="javascript:void(0)" onclick="showToeflUploadWarning('07_edituploadtoeflitp.php?id_formulir=<?php echo $formId; ?>')" class="btn btn-success">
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
                <p>Siapkan sertifikat TOEFL/ITP Prediction dengan hasil scan atau foto yang jelas. Ukuran berkas maksimal 500 KB.</p>
            </div>
        </aside>
    </div>
</div>
