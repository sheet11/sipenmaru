<?php 
    include "01_nav.php";
    error_reporting(0);
    include "../config/koneksi.php"; 

    // Ambil data user (satu baris)
    $username = mysqli_real_escape_string($kon, $_SESSION['username']);
    $query = mysqli_query($kon, "SELECT * FROM tb_formulir3 WHERE username='$username' LIMIT 1");
    $data = $query ? mysqli_fetch_assoc($query) : null;
    $recommendationFile = $data && !empty($data['rekomendasi_sekolah'])
        ? basename($data['rekomendasi_sekolah'])
        : '';
?>

<div id="page-wrapper">
    <div id="page-inner">
        <h2>Surat Rekomendasi Sekolah</h2>
        <h5>Unggah dan periksa status surat rekomendasi dari sekolah.</h5>
        <hr>

        <?php if (!$data) { ?>
            <div class="grade-semester-empty">Data pendaftaran belum tersedia.</div>
        <?php } else {
            $formId = (int) $data['id_formulir'];
            $studentId = htmlspecialchars($data['username'], ENT_QUOTES, 'UTF-8');
            $fullName = htmlspecialchars($data['nama_lengkap'], ENT_QUOTES, 'UTF-8');
        ?>
            <section class="recommendation-card">
                <div class="recommendation-card-header">
                    <span class="recommendation-icon"><i class="fa fa-envelope-o" aria-hidden="true"></i></span>
                    <div>
                        <span class="recommendation-eyebrow">Surat Rekomendasi Sekolah</span>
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
                        <?php if ($recommendationFile !== '') { ?>
                            <a href="surat/<?php echo rawurlencode($recommendationFile); ?>" target="_blank" rel="noopener" class="recommendation-status is-complete">
                                <i class="fa fa-check-circle" aria-hidden="true"></i> Sudah Lengkap — Lihat Surat
                            </a>
                        <?php } else { ?>
                            <span class="recommendation-status is-pending"><i class="fa fa-clock-o" aria-hidden="true"></i> Belum Lengkap</span>
                        <?php } ?>
                    </div>
                    <div class="recommendation-detail recommendation-action">
                        <span>Aksi</span>
                        <a href="06_edituploadrekomendasi.php?id_formulir=<?php echo $formId; ?>" class="btn btn-success">
                            <i class="fa fa-upload" aria-hidden="true"></i> Upload Surat
                        </a>
                    </div>
                </div>
            </section>
        <?php } ?>

        <aside class="recommendation-guide-card">
            <div class="recommendation-guide-copy">
                <strong><i class="fa fa-info-circle" aria-hidden="true"></i> Catatan</strong>
                <p>Gunakan contoh surat atau format surat resmi dari sekolah, lalu unggah dokumen yang sudah dilengkapi.</p>
            </div>
            <a href="contoh_surat_rekomendasi_sekola/FORMAT SURAT REKOMENDASI KEPALA SEKOLAH.docx" download class="btn grade-action-secondary">
                <i class="fa fa-download" aria-hidden="true"></i> Download Format Surat
            </a>
        </aside>

    </div>
</div>
