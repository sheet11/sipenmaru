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
        title: "Penting!",
        html: "<b>1.</b> Klik Tombol Semester Untuk Melengkapi Data<br>" +
              "<b>2.</b> Catatan Untuk Form Upload Nilai Dokumen Harus Terbaca Jelas / Discanner / Difoto Dengan Jernih<br>",
        icon: "warning",
        confirmButtonText: "Lanjutkan",
        confirmButtonColor: "#176b57",
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = url;
        }
    });
}
</script>

<div id="page-wrapper">
    <div id="page-inner">
        <h2>Selamat Datang</h2>   
        <h5>Di Halaman Sistem Informasi Pendaftaran Mahasiswa Baru Online</h5>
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
