<?php
include "01_nav.php";
error_reporting(0);
include "../config/koneksi.php";

$username = mysqli_real_escape_string($kon, (string) ($_SESSION['username'] ?? ''));
$rplQuery = mysqli_query($kon, "SELECT username FROM tb_rpl WHERE username='$username' LIMIT 1");
$hasRpl = $rplQuery && mysqli_num_rows($rplQuery) > 0;
$applicantQuery = mysqli_query($kon, "SELECT username, nama_lengkap, pilihan_prodi FROM tb_formulir5 WHERE username='$username' LIMIT 1");
$applicant = $applicantQuery ? mysqli_fetch_assoc($applicantQuery) : null;
?>

<div id="page-wrapper">
    <div id="page-inner">
        <h2>Form Asesmen</h2>
        <h5>Kelola data asesmen mata kuliah untuk program studi pilihan Anda.</h5>
        <hr>

        <?php if (!$applicant) { ?>
            <div class="grade-semester-empty">Data pendaftaran belum tersedia.</div>
        <?php } else {
            $applicantId = htmlspecialchars((string) $applicant['username'], ENT_QUOTES, 'UTF-8');
            $fullName = htmlspecialchars((string) $applicant['nama_lengkap'], ENT_QUOTES, 'UTF-8');
            $program = htmlspecialchars((string) $applicant['pilihan_prodi'], ENT_QUOTES, 'UTF-8');
        ?>
            <section class="formulir-summary-card">
                <div class="formulir-summary-details">
                    <div class="formulir-summary-item"><span>ID Pendaftar</span><strong><?php echo $applicantId; ?></strong></div>
                    <div class="formulir-summary-item"><span>Nama Lengkap</span><strong><?php echo $fullName; ?></strong></div>
                    <div class="formulir-summary-item"><span>Program Studi</span><strong><?php echo $program; ?></strong></div>
                </div>
                <div class="formulir-summary-actions">
                    <?php if ($hasRpl) { ?>
                        <a href="02_edit_nilai.php?username=<?php echo rawurlencode($applicantId); ?>" class="btn btn-success"><i class="fa fa-pencil" aria-hidden="true"></i> Edit Asesmen</a>
                        <a href="02_cetak_nilai.php?username=<?php echo rawurlencode($applicantId); ?>" class="btn grade-action-secondary"><i class="fa fa-print" aria-hidden="true"></i> Cetak Asesmen</a>
                    <?php } else { ?>
                        <a href="02_input_nilai.php" class="btn btn-success"><i class="fa fa-plus" aria-hidden="true"></i> Isi Form Asesmen</a>
                    <?php } ?>
                </div>
            </section>
        <?php } ?>

        <aside class="portal-note">
            <i class="fa fa-info-circle" aria-hidden="true"></i>
            <span>Isi data mata kuliah sesuai transkrip pendidikan sebelumnya. Pastikan setiap nilai dan SKS sudah benar sebelum disimpan.</span>
        </aside>
    </div>
</div>
