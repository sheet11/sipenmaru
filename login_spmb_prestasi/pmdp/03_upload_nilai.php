<?php 
    include"01_nav.php";
    error_reporting(0);
    include "../config/koneksi.php"; 
?>

<!-- Tambahkan SweetAlert2 (Popup) -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
// Fungsi popup
function showPeringatan(url) {
    Swal.fire({
        title: "Sebelum Upload Nilai",
        html: "<div class='upload-warning-content'>" +
              "<p>Pilih semester ini untuk melengkapi data nilai.</p>" +
              "<p>Pastikan dokumen terbaca jelas, hasil scan, atau foto yang jernih.</p>" +
              "</div>",
        icon: "warning",
        iconColor: "#176b57",
        confirmButtonText: "Lanjutkan Upload",
        showCloseButton: true,
        buttonsStyling: false,
        customClass: {
            popup: "portal-swal-popup",
            title: "portal-swal-title",
            htmlContainer: "portal-swal-content",
            confirmButton: "portal-swal-confirm"
        },
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = url;
        }
    });
}

<?php if (isset($_GET['upload_status'], $_GET['upload_message']) && in_array($_GET['upload_status'], ['success', 'error'], true)) { ?>
document.addEventListener('DOMContentLoaded', function () {
    var uploadStatus = <?php echo json_encode($_GET['upload_status'], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;
    var uploadMessage = <?php echo json_encode($_GET['upload_message'], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;
    var isSuccess = uploadStatus === 'success';

    Swal.fire({
        icon: isSuccess ? 'success' : 'error',
        iconColor: isSuccess ? '#176b57' : '#b7424c',
        title: isSuccess ? 'Berhasil' : 'Belum Berhasil',
        text: uploadMessage,
        confirmButtonText: 'Mengerti',
        buttonsStyling: false,
        customClass: {
            popup: 'portal-swal-popup',
            title: 'portal-swal-title',
            htmlContainer: 'portal-swal-content',
            confirmButton: isSuccess ? 'portal-swal-confirm' : 'portal-swal-danger'
        }
    });
});
<?php } ?>
</script>

<div id="page-wrapper">
    <div id="page-inner">
        <h2>Upload Nilai</h2>
        <h5>Unggah dokumen nilai untuk setiap semester.</h5>
        <hr></hr>
        <div class="upload-grade-list">
            <?php
                $query = mysqli_query($kon, "select * from tb_formulir3 where username='$_SESSION[username]' ");
                $hasApplicant = false;
                while ($a = mysqli_fetch_array($query)) {
                    $hasApplicant = true;
                    $formId = (int) $a['id_formulir'];
                    $username = htmlspecialchars($a['username'], ENT_QUOTES, 'UTF-8');
                    $fullName = htmlspecialchars($a['nama_lengkap'], ENT_QUOTES, 'UTF-8');
                    $program = htmlspecialchars($a['pilihan_prodi'], ENT_QUOTES, 'UTF-8');
            ?>
                <section class="upload-grade-card">
                    <div class="upload-grade-details">
                        <div class="upload-grade-detail">
                            <span>ID Pendaftar</span>
                            <strong><?php echo $username; ?></strong>
                        </div>
                        <div class="upload-grade-detail">
                            <span>Nama Lengkap</span>
                            <strong><?php echo $fullName; ?></strong>
                        </div>
                        <div class="upload-grade-detail upload-grade-program">
                            <span>Program Studi</span>
                            <strong><?php echo $program; ?></strong>
                        </div>
                    </div>

                    <div class="upload-grade-semester-section">
                        <div class="upload-grade-section-heading">
                            <h3>Upload Nilai per Semester</h3>
                            <a href="03_lihat_upload_nilai.php?id_formulir=<?php echo $formId; ?>" class="btn grade-action-secondary">
                                <i class="fa fa-eye" aria-hidden="true"></i> Lihat Nilai
                            </a>
                        </div>
                        <div class="upload-grade-semesters">
                            <?php for ($semester = 1; $semester <= 5; $semester++) { ?>
                                <a href="javascript:void(0)" onclick="showPeringatan('03_edit_upload_nilai<?php echo $semester; ?>.php?id_formulir=<?php echo $formId; ?>')" class="btn btn-success">
                                    Semester <?php echo $semester; ?>
                                </a>
                            <?php } ?>
                        </div>
                    </div>
                </section>
            <?php
                }
                if (!$hasApplicant) {
                    echo '<div class="grade-semester-empty">Data pendaftar belum tersedia.</div>';
                }
            ?>

            <aside class="upload-grade-note">
                <strong><i class="fa fa-info-circle" aria-hidden="true"></i> Catatan</strong>
                <ol>
                    <li>Pilih tombol semester untuk melengkapi data nilai.</li>
                    <li>Pastikan dokumen nilai terbaca jelas, dipindai, atau difoto dengan jernih.</li>
                </ol>
            </aside>
        </div>
    </div>
</div>
