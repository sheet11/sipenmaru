<?php
include "01_nav.php";
error_reporting(0);
include "../config/koneksi.php";

$username = mysqli_real_escape_string($kon, (string) ($_SESSION['username'] ?? ''));
$query = mysqli_query($kon, "SELECT * FROM tb_prestasi WHERE username='$username' ORDER BY tingkat ASC");
$hasPrestasi = $query && mysqli_num_rows($query) > 0;
$tingkatText = [1 => 'Internasional', 2 => 'Nasional', 3 => 'Regional', 4 => 'Provinsi', 5 => 'Kabupaten/Kota', 6 => 'Sekolah'];
?>

<div id="page-wrapper">
    <div id="page-inner">
        <h2>Prestasi</h2>
        <h5>Tambahkan dan periksa prestasi yang mendukung pendaftaran Anda.</h5>
        <hr>

        <?php if (!$hasPrestasi) { ?>
            <div class="prestasi-form-actions" style="margin-bottom:18px">
                <a class="btn btn-success" href="04_input_prestasi.php"><i class="fa fa-plus" aria-hidden="true"></i> Tambah Prestasi</a>
            </div>
            <div class="grade-semester-empty">Belum ada prestasi yang ditambahkan.</div>
        <?php } else { ?>
            <h2 class="prestasi-section-title">Data Prestasi</h2>
            <div class="prestasi-table-scroll">
                <table class="table table-bordered prestasi-data-table prestasi-table-standard">
                    <colgroup><col style="width:6%"><col style="width:22%"><col style="width:16%"><col style="width:14%"><col style="width:20%"><col style="width:12%"><col style="width:10%"></colgroup>
                    <thead><tr><th>No</th><th>Nama Prestasi</th><th>Tingkat</th><th>Tanggal</th><th>Bukti</th><th>Keterangan</th><th>Aksi</th></tr></thead>
                    <tbody>
                    <?php $number = 1; while ($row = mysqli_fetch_assoc($query)) {
                        $proof = basename((string) ($row['bukti_n'] ?? ''));
                        $proofUrl = 'prestasi/' . rawurlencode($proof);
                    ?>
                        <tr>
                            <td><?php echo $number++; ?></td>
                            <td><?php echo htmlspecialchars((string) $row['nama'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?php echo htmlspecialchars($tingkatText[(int) $row['tingkat']] ?? '-', ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?php echo htmlspecialchars((string) $row['tgl'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td class="prestasi-proof-cell">
                                <?php if ($proof !== '') { ?>
                                    <a class="prestasi-proof-link" href="<?php echo htmlspecialchars($proofUrl, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener" aria-label="Buka bukti prestasi"><img src="<?php echo htmlspecialchars($proofUrl, ENT_QUOTES, 'UTF-8'); ?>" alt="Bukti prestasi" loading="lazy"></a>
                                <?php } else { ?><span class="prestasi-proof-missing">Bukti tidak tersedia</span><?php } ?>
                            </td>
                            <td><?php echo htmlspecialchars((string) $row['ket'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><a href="04_delete_prestasi.php?id=<?php echo (int) $row['id']; ?>" class="btn btn-danger btn-sm prestasi-delete-btn" onclick="return confirm('Anda yakin ingin menghapus data ini?')"><i class="fa fa-trash" aria-hidden="true"></i> Hapus</a></td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>
        <?php } ?>

    </div>
</div>
