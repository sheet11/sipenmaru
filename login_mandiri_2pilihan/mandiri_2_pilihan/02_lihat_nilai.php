<?php
include "01_nav.php";
error_reporting(0);
include_once "../config/koneksi.php";
$username = mysqli_real_escape_string($kon, (string) ($_SESSION['username'] ?? ''));
$query = mysqli_query($kon, "SELECT id_nilai, semester FROM tb_nilai WHERE username='$username' ORDER BY semester ASC");
$hasGrades = $query && mysqli_num_rows($query) > 0;
?>
<div id="page-wrapper">
    <div id="page-inner">
        <h2>Nilai Semester</h2>
        <h5>Kelola nilai pengetahuan dan keterampilan untuk semester yang telah ditempuh.</h5>
        <hr>
        <div class="formulir-summary-actions" style="justify-content:flex-start;padding:0 0 16px;border:0">
            <a href="02_input_nilai.php" class="btn btn-success"><i class="fa fa-plus" aria-hidden="true"></i> Tambah Nilai Semester</a>
            <a href="02_cetak_nilai.php" class="btn grade-action-secondary"><i class="fa fa-print" aria-hidden="true"></i> Cetak Nilai</a>
        </div>
        <?php if ($hasGrades) { ?>
            <div class="grade-semester-list">
                <?php while ($grade = mysqli_fetch_assoc($query)) { ?>
                    <section class="grade-semester-card">
                        <div class="grade-semester-card-heading">
                            <span class="grade-semester-caption">Data nilai</span>
                            <strong class="grade-semester-number">Semester <?php echo htmlspecialchars((string) $grade['semester'], ENT_QUOTES, 'UTF-8'); ?></strong>
                        </div>
                        <div class="grade-semester-card-actions">
                            <a href="02_edit_nilai.php?id_nilai=<?php echo (int) $grade['id_nilai']; ?>" class="btn btn-success"><i class="fa fa-pencil" aria-hidden="true"></i> Edit</a>
                            <a href="02_delete_nilai.php?id_nilai=<?php echo (int) $grade['id_nilai']; ?>" class="btn btn-danger" onclick="return confirm('Anda yakin akan menghapus semester ini?')"><i class="fa fa-trash" aria-hidden="true"></i> Hapus</a>
                        </div>
                    </section>
                <?php } ?>
            </div>
        <?php } else { ?>
            <div class="grade-semester-empty">Belum ada nilai semester yang ditambahkan.</div>
        <?php } ?>
        <aside class="portal-note">
            <i class="fa fa-info-circle" aria-hidden="true"></i>
            <div><strong>Catatan pengisian</strong><br>Nilai Kurikulum 2013 (K13) dikonversi menjadi nilai tunggal. Jika mata pelajaran tidak memiliki nilai, isi dengan 0. Raport asli dibawa saat pengumpulan berkas.</div>
        </aside>
    </div>
</div>
