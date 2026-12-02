<?php
include_once "../config/koneksi.php";
$statusUsername = mysqli_real_escape_string($kon, (string) ($_SESSION['username'] ?? ''));
$statusQuery = mysqli_query($kon, "SELECT * FROM tb_formulir5 WHERE username='$statusUsername'");
$statusHasApplicant = false;
?>
<div id="page-wrapper">
    <div id="page-inner">
        <h2>Cetak Kartu Pendaftaran</h2>
        <h5>Periksa status persyaratan sebelum melakukan validasi dan mencetak kartu.</h5>
        <hr>

        <?php if ($statusQuery) { ?>
            <?php while ($statusApplicant = mysqli_fetch_assoc($statusQuery)) {
                $statusHasApplicant = true;
                $requirementsComplete = true;
                $statusDocuments = [];
                foreach ($statusDocumentFields as $documentIndex => $document) {
                    $documentComplete = true;
                    foreach (($document['fields'] ?? []) as $field) {
                        if (($statusApplicant[$field] ?? null) == null) {
                            $documentComplete = false;
                            break;
                        }
                    }
                    $document['label'] = $document['label'] ?? 'Dokumen pendaftaran';
                    $document['complete'] = $documentComplete;
                    $statusDocuments[] = $document;
                    if (!$documentComplete) {
                        $requirementsComplete = false;
                    }
                }
                $statusFormId = (int) $statusApplicant['id_formulir'];
                $statusName = htmlspecialchars((string) $statusApplicant['nama_lengkap'], ENT_QUOTES, 'UTF-8');
                $statusProgram = htmlspecialchars((string) $statusApplicant['pilihan_prodi'], ENT_QUOTES, 'UTF-8');
                $examSessionReady = ($statusApplicant['sesi_ujian'] ?? null) != '';
            ?>
                <section class="registration-status-card">
                    <div class="registration-status-heading">
                        <span class="registration-status-icon"><i class="fa fa-id-card-o" aria-hidden="true"></i></span>
                        <div><span class="recommendation-eyebrow">Kartu pendaftaran</span><h3><?php echo $statusName; ?></h3></div>
                    </div>
                    <div class="registration-status-identity">
                        <div class="recommendation-detail"><span>Nomor pendaftar</span><strong><?php echo htmlspecialchars((string) ($statusApplicant['username'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></strong></div>
                        <div class="recommendation-detail"><span>Program Studi</span><strong><?php echo $statusProgram; ?></strong></div>
                    </div>
                    <div class="registration-completion-grid">
                        <?php foreach ($statusDocuments as $document) { ?>
                            <div class="registration-completion-item">
                                <span><?php echo htmlspecialchars($document['label'], ENT_QUOTES, 'UTF-8'); ?></span>
                                <?php if ($document['complete']) { ?>
                                    <span class="recommendation-status is-complete"><i class="fa fa-check-circle" aria-hidden="true"></i> Sudah lengkap</span>
                                <?php } else { ?>
                                    <span class="recommendation-status is-pending"><i class="fa fa-clock-o" aria-hidden="true"></i> Belum lengkap</span>
                                <?php } ?>
                            </div>
                        <?php } ?>
                    </div>
                    <div class="registration-status-actions">
                        <?php if (!$requirementsComplete) { ?>
                            <span class="registration-print-hint"><i class="fa fa-info-circle" aria-hidden="true"></i> Lengkapi persyaratan di menu terkait sebelum mencetak kartu.</span>
                        <?php } elseif (!$examSessionReady) { ?>
                            <span class="registration-print-hint"><i class="fa fa-info-circle" aria-hidden="true"></i> Validasi formulir diperlukan sebelum kartu dapat dicetak.</span>
                            <a href="01_validasi_formulir.php?id_formulir=<?php echo $statusFormId; ?>" class="btn btn-success"><i class="fa fa-check" aria-hidden="true"></i> Validasi Formulir</a>
                        <?php } else { ?>
                            <span class="registration-print-hint"><i class="fa fa-check-circle" aria-hidden="true"></i> Persyaratan pendaftaran telah lengkap.</span>
                            <a href="01_cetak_formulir.php?id_formulir=<?php echo $statusFormId; ?>" class="btn btn-success"><i class="fa fa-print" aria-hidden="true"></i> Cetak Kartu</a>
                        <?php } ?>
                    </div>
                </section>
            <?php } ?>
        <?php } ?>

        <?php if (!$statusHasApplicant) { ?>
            <div class="grade-semester-empty">Data pendaftaran belum tersedia.</div>
        <?php } ?>
        <aside class="portal-note registration-status-note">
            <i class="fa fa-info-circle" aria-hidden="true"></i>
            <div class="recommendation-guide-copy"><strong>Catatan</strong><ul><li>Lengkapi semua formulir dan dokumen yang dipersyaratkan untuk jalur/program studi Anda.</li><li>Pastikan berkas yang diunggah dapat dibaca sebelum melakukan validasi.</li></ul></div>
        </aside>
    </div>
</div>
