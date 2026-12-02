<?php
include "01_nav.php";
error_reporting(0);
include "../config/koneksi.php";

$username = mysqli_real_escape_string($kon, (string) ($_SESSION['username'] ?? ''));
$query = mysqli_query($kon, "SELECT * FROM tb_formulir5 WHERE username='$username'");
$hasApplicant = false;
?>

<div id="page-wrapper">
    <div id="page-inner">
        <h2>Formulir Pendaftaran</h2>
        <h5>Periksa jadwal ujian dan perbarui informasi pendaftaran Anda.</h5>
        <hr>

        <?php if ($query) { ?>
            <?php while ($applicant = mysqli_fetch_assoc($query)) {
                $hasApplicant = true;
                $formId = (int) $applicant['id_formulir'];
                $applicantId = htmlspecialchars((string) $applicant['username'], ENT_QUOTES, 'UTF-8');
                $fullName = htmlspecialchars((string) $applicant['nama_lengkap'], ENT_QUOTES, 'UTF-8');
                $program = htmlspecialchars((string) $applicant['pilihan_prodi'], ENT_QUOTES, 'UTF-8');
                $examDate = trim((string) ($applicant['tanggal_ujian'] ?? ''));
                $examPlace = trim((string) ($applicant['tempat_ujian'] ?? ''));
                $examRoom = trim((string) ($applicant['ruang_ujian'] ?? ''));
                $examSession = trim((string) ($applicant['sesi_ujian'] ?? ''));
            ?>
                <section class="formulir-summary-card">
                    <div class="formulir-summary-details">
                        <div class="formulir-summary-item"><span>ID Pendaftar</span><strong><?php echo $applicantId; ?></strong></div>
                        <div class="formulir-summary-item"><span>Nama Lengkap</span><strong><?php echo $fullName; ?></strong></div>
                        <div class="formulir-summary-item"><span>Program Studi</span><strong><?php echo $program; ?></strong></div>
                    </div>
                    <div class="formulir-summary-actions">
                        <a href="01_edit_formulir.php?id_formulir=<?php echo $formId; ?>" class="btn btn-success"><i class="fa fa-pencil" aria-hidden="true"></i> Edit Formulir</a>
                        <a href="01_lihat_formulir.php?id_formulir=<?php echo $formId; ?>" class="btn grade-action-secondary"><i class="fa fa-eye" aria-hidden="true"></i> Lihat Formulir</a>
                    </div>
                    <?php if ($examDate !== '' || $examPlace !== '' || $examRoom !== '' || $examSession !== '') { ?>
                        <div class="formulir-summary-details formulir-exam-details">
                            <div class="formulir-summary-item"><span>Tanggal Ujian</span><strong><?php echo htmlspecialchars($examDate !== '' ? $examDate : 'Belum ditentukan', ENT_QUOTES, 'UTF-8'); ?></strong></div>
                            <div class="formulir-summary-item"><span>Tempat / Ruang</span><strong><?php echo htmlspecialchars(trim($examPlace . ' ' . $examRoom) ?: 'Belum ditentukan', ENT_QUOTES, 'UTF-8'); ?></strong></div>
                            <div class="formulir-summary-item"><span>Sesi</span><strong><?php echo htmlspecialchars($examSession !== '' ? $examSession : 'Belum ditentukan', ENT_QUOTES, 'UTF-8'); ?></strong></div>
                        </div>
                    <?php } ?>
                </section>
            <?php } ?>
        <?php } ?>

        <?php if (!$hasApplicant) { ?>
            <div class="grade-semester-empty">Data pendaftaran belum tersedia.</div>
        <?php } ?>

        <aside class="portal-note">
            <i class="fa fa-info-circle" aria-hidden="true"></i>
            <span>Jadwal, tempat, ruang, dan sesi ujian akan ditampilkan setelah informasi tersedia.</span>
        </aside>
    </div>
</div>
