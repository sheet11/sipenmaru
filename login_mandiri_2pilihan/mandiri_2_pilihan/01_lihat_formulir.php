<?php
include "01_nav.php";
include "../assets/js/date.php";
error_reporting(0);
require_once "../config/koneksi.php";
$formId = (int) ($_GET['id_formulir'] ?? 0);
$query = mysqli_query($kon, "SELECT * FROM tb_formulir4 WHERE id_formulir='$formId' LIMIT 1");
$applicant = $query ? mysqli_fetch_assoc($query) : null;
$escape = static function ($value) {
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
};
?>
<div id="page-wrapper">
    <div id="page-inner">
        <?php if (!$applicant) { ?>
            <div class="grade-semester-empty">Data formulir tidak ditemukan.</div>
        <?php } else {
            $photo = basename((string) ($applicant['nama_foto'] ?? ''));
        ?>
            <section class="profile-view-card">
                <header class="profile-view-heading">
                    <span class="profile-view-icon"><i class="fa fa-file-text-o" aria-hidden="true"></i></span>
                    <div>
                        <span class="profile-view-eyebrow">Data pendaftaran</span>
                        <h2>Formulir Pendaftaran</h2>
                        <p>Ringkasan data yang telah Anda masukkan untuk dua pilihan program studi.</p>
                    </div>
                    <span class="profile-view-id">ID <?php echo $escape($applicant['username']); ?></span>
                </header>

                <section class="profile-view-section">
                    <h3><i class="fa fa-user-o" aria-hidden="true"></i> Identitas dan pilihan</h3>
                    <div class="profile-view-grid">
                        <div class="profile-view-item"><span>Nama Lengkap</span><strong><?php echo $escape($applicant['nama_lengkap']); ?></strong></div>
                        <div class="profile-view-item"><span>ID / Nomor Kartu Ujian</span><strong><?php echo $escape($applicant['username']); ?></strong></div>
                        <div class="profile-view-item"><span>Pilihan Program Studi 1</span><strong><?php echo $escape($applicant['pilihan_prodi']); ?></strong></div>
                        <div class="profile-view-item"><span>Pilihan Program Studi 2</span><strong><?php echo $escape($applicant['pilihan_prodi2']); ?></strong></div>
                    </div>
                </section>

                <section class="profile-view-section">
                    <h3><i class="fa fa-address-card-o" aria-hidden="true"></i> Data pribadi</h3>
                    <div class="profile-view-grid">
                        <div class="profile-view-item profile-view-item-wide"><span>Alamat</span><strong><?php echo $escape($applicant['alamat']); ?></strong></div>
                        <div class="profile-view-item"><span>Jenis Kelamin</span><strong><?php echo $escape($applicant['jenis_kelamin']); ?></strong></div>
                        <div class="profile-view-item"><span>Agama</span><strong><?php echo $escape($applicant['agama']); ?></strong></div>
                        <div class="profile-view-item"><span>No. Handphone</span><strong><?php echo $escape($applicant['no_hp']); ?></strong></div>
                        <div class="profile-view-item"><span>Tempat Lahir</span><strong><?php echo $escape($applicant['tempat_lahir']); ?></strong></div>
                        <div class="profile-view-item"><span>Tanggal Lahir</span><strong><?php echo $escape($applicant['tanggal_lahir']); ?></strong></div>
                        <div class="profile-view-item"><span>Berat Badan</span><strong><?php echo $escape($applicant['berat_badan']); ?> kg</strong></div>
                        <div class="profile-view-item"><span>Tinggi Badan</span><strong><?php echo $escape($applicant['tinggi_badan']); ?> cm</strong></div>
                        <div class="profile-view-item"><span>Golongan Darah</span><strong><?php echo $escape($applicant['golongan_darah']); ?></strong></div>
                        <div class="profile-view-item"><span>NIK</span><strong><?php echo $escape($applicant['nik']); ?></strong></div>
                    </div>
                </section>

                <section class="profile-view-section">
                    <h3><i class="fa fa-users" aria-hidden="true"></i> Data orang tua</h3>
                    <div class="profile-view-grid">
                        <div class="profile-view-item"><span>Nama Orang Tua</span><strong><?php echo $escape($applicant['nama_orang_tua']); ?></strong></div>
                        <div class="profile-view-item"><span>Pekerjaan Orang Tua</span><strong><?php echo $escape($applicant['pekerjaan_orang_tua']); ?></strong></div>
                        <div class="profile-view-item"><span>Penghasilan Orang Tua</span><strong><?php echo $escape($applicant['penghasilan_orang_tua']); ?></strong></div>
                        <div class="profile-view-item"><span>No. Kartu BPJS</span><strong><?php echo $escape($applicant['kartu_bpjs']); ?></strong></div>
                    </div>
                </section>

                <section class="profile-view-section">
                    <h3><i class="fa fa-graduation-cap" aria-hidden="true"></i> Asal pendidikan</h3>
                    <div class="profile-view-grid">
                        <div class="profile-view-item"><span>Nama Sekolah</span><strong><?php echo $escape($applicant['nama_sekolah']); ?></strong></div>
                        <div class="profile-view-item"><span>Akreditasi Sekolah</span><strong><?php echo $escape($applicant['akreditasi']); ?></strong></div>
                        <div class="profile-view-item"><span>Asal Sekolah</span><strong><?php echo $escape($applicant['asal_sekolah']); ?></strong></div>
                        <div class="profile-view-item"><span>Keterangan Sekolah</span><strong><?php echo $escape($applicant['keterangan_sekolah']); ?></strong></div>
                        <div class="profile-view-item profile-view-item-wide"><span>Daerah Asal</span><strong><?php echo $escape($applicant['daerah_asal']); ?></strong></div>
                    </div>
                </section>

                <section class="profile-view-section">
                    <h3><i class="fa fa-camera" aria-hidden="true"></i> Foto pendaftar</h3>
                    <?php if ($photo !== '') { ?>
                        <a class="profile-view-photo" href="../assets/img/<?php echo rawurlencode($photo); ?>" target="_blank" rel="noopener">
                            <img src="../assets/img/<?php echo rawurlencode($photo); ?>" alt="Foto <?php echo $escape($applicant['nama_lengkap']); ?>">
                            <span><i class="fa fa-search-plus" aria-hidden="true"></i> Lihat foto</span>
                        </a>
                    <?php } else { ?>
                        <div class="profile-view-photo-empty"><i class="fa fa-image" aria-hidden="true"></i> Foto belum diunggah.</div>
                    <?php } ?>
                </section>

                <div class="profile-view-actions">
                    <a href="01_formulir.php" class="btn grade-action-secondary"><i class="fa fa-arrow-left" aria-hidden="true"></i> Kembali ke Formulir</a>
                    <a href="01_edit_formulir.php?id_formulir=<?php echo (int) $applicant['id_formulir']; ?>" class="btn btn-success"><i class="fa fa-pencil" aria-hidden="true"></i> Edit Formulir</a>
                </div>
            </section>
        <?php } ?>
    </div>
</div>
