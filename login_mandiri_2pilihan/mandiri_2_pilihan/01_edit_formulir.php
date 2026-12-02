<?php
include "01_nav.php";
include "../assets/js/date.php";
error_reporting(0);
require_once "../config/koneksi.php";

$formId = (int) ($_GET['id_formulir'] ?? 0);
$applicantQuery = mysqli_query($kon, "SELECT * FROM tb_formulir4 WHERE id_formulir='$formId' LIMIT 1");
$applicant = $applicantQuery ? mysqli_fetch_assoc($applicantQuery) : null;
$escape = static function ($value) {
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
};
$loadOptions = static function ($sql, $valueKey, $labelKey) use ($kon) {
    $options = [];
    $result = mysqli_query($kon, $sql);
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $options[] = ['value' => $row[$valueKey] ?? '', 'label' => $row[$labelKey] ?? ''];
        }
    }
    return $options;
};
$programOptions = $loadOptions("SELECT * FROM tb_prodi WHERE aktif=4 ORDER BY nama_prodi DESC", 'nama_prodi', 'nama_prodi');
$genderOptions = $loadOptions("SELECT * FROM tb_jenis_kelamin", 'nama_jenis_kelamin', 'nama_jenis_kelamin');
$religionOptions = $loadOptions("SELECT * FROM tb_agama", 'nama_agama', 'nama_agama');
$jobOptions = $loadOptions("SELECT * FROM tb_pekerjaan_orangtua", 'nama_pekerjaan_orangtua', 'nama_pekerjaan_orangtua');
$incomeOptions = $loadOptions("SELECT * FROM tb_penghasilan_orangtua", 'jumlah_penghasilan_orangtua', 'keterangan');
$schoolOptions = $loadOptions("SELECT * FROM tb_asal_sekolah WHERE status_sekolah='2' ORDER BY asal_sekolah DESC", 'asal_sekolah', 'asal_sekolah');
$schoolNoteOptions = $loadOptions("SELECT * FROM tb_keterangan_sekolah", 'keterangan_sekolah', 'keterangan_sekolah');

$renderSelectOptions = static function ($options, $selectedValue, $escape) {
    $selectedValue = (string) ($selectedValue ?? '');
    $hasCurrent = false;
    foreach ($options as $option) {
        if ((string) $option['value'] === $selectedValue) {
            $hasCurrent = true;
            break;
        }
    }
    if (!$hasCurrent) {
        if ($selectedValue === '') {
            echo '<option value="" selected>Pilih salah satu</option>';
        } else {
            echo '<option value="' . $escape($selectedValue) . '" selected>' . $escape($selectedValue) . '</option>';
        }
    }
    foreach ($options as $option) {
        $value = (string) $option['value'];
        $label = (string) $option['label'];
        echo '<option value="' . $escape($value) . '"' . ($value === $selectedValue ? ' selected' : '') . '>' . $escape($label) . '</option>';
    }
};
?>
<div id="page-wrapper">
    <div id="page-inner">
        <?php if (!$applicant) { ?>
            <div class="grade-semester-empty">Data formulir tidak ditemukan.</div>
        <?php } else { ?>
            <section class="profile-edit-container profile-form-card">
                <header class="profile-form-heading">
                    <span class="profile-view-icon"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></span>
                    <div>
                        <span class="profile-view-eyebrow">Perbarui data pendaftaran</span>
                        <h2>Edit Formulir Pendaftaran</h2>
                        <p>Periksa kembali data pada kedua pilihan Anda sebelum menyimpan perubahan.</p>
                    </div>
                    <span class="profile-view-id">ID <?php echo $escape($applicant['username']); ?></span>
                </header>

                <form method="post" action="01_prosesedit_formulir.php" enctype="multipart/form-data" class="profile-form">
                    <input type="hidden" name="id_formulir" value="<?php echo (int) $applicant['id_formulir']; ?>">

                    <section class="profile-form-section">
                        <h3><i class="fa fa-user-o" aria-hidden="true"></i> Identitas dan pilihan program studi</h3>
                        <div class="profile-form-grid">
                            <div class="profile-form-field"><label for="profile-username">ID / Nomor Kartu Ujian</label><input id="profile-username" type="text" maxlength="20" value="<?php echo $escape($applicant['username']); ?>" disabled class="form-control"></div>
                            <div class="profile-form-field"><label for="profile-name">Nama Lengkap</label><input id="profile-name" type="text" value="<?php echo $escape($applicant['nama_lengkap']); ?>" disabled class="form-control"></div>
                            <div class="profile-form-field"><label for="profile-program-1">Pilihan Program Studi 1</label><select id="profile-program-1" name="pilihan_prodi" class="form-control"><?php $renderSelectOptions($programOptions, $applicant['pilihan_prodi'], $escape); ?></select></div>
                            <div class="profile-form-field"><label for="profile-program-2">Pilihan Program Studi 2</label><select id="profile-program-2" name="pilihan_prodi2" class="form-control"><?php $renderSelectOptions($programOptions, $applicant['pilihan_prodi2'], $escape); ?></select></div>
                        </div>
                    </section>

                    <section class="profile-form-section">
                        <h3><i class="fa fa-address-card-o" aria-hidden="true"></i> Data pribadi</h3>
                        <div class="profile-form-grid">
                            <div class="profile-form-field profile-form-field-wide"><label for="profile-address">Alamat</label><textarea id="profile-address" name="alamat" class="form-control" required><?php echo $escape($applicant['alamat']); ?></textarea></div>
                            <div class="profile-form-field"><label for="profile-gender">Jenis Kelamin</label><select id="profile-gender" name="jenis_kelamin" class="form-control" required><?php $renderSelectOptions($genderOptions, $applicant['jenis_kelamin'], $escape); ?></select></div>
                            <div class="profile-form-field"><label for="profile-religion">Agama</label><select id="profile-religion" name="agama" class="form-control" required><?php $renderSelectOptions($religionOptions, $applicant['agama'], $escape); ?></select></div>
                            <div class="profile-form-field"><label for="profile-phone">No. Handphone</label><input id="profile-phone" type="number" name="no_hp" value="<?php echo $escape($applicant['no_hp']); ?>" class="form-control" required></div>
                            <div class="profile-form-field"><label for="profile-birthplace">Tempat Lahir</label><input id="profile-birthplace" type="text" name="tempat_lahir" value="<?php echo $escape($applicant['tempat_lahir']); ?>" class="form-control" required></div>
                            <div class="profile-form-field"><label for="profile-birthdate">Tanggal Lahir</label><input id="profile-birthdate" type="date" name="tanggal_lahir" value="<?php echo $escape($applicant['tanggal_lahir']); ?>" class="form-control" required></div>
                            <div class="profile-form-field"><label for="profile-weight">Berat Badan (kg)</label><input id="profile-weight" type="number" name="berat_badan" value="<?php echo $escape($applicant['berat_badan']); ?>" class="form-control" required></div>
                            <div class="profile-form-field"><label for="profile-height">Tinggi Badan (cm)</label><input id="profile-height" type="number" name="tinggi_badan" value="<?php echo $escape($applicant['tinggi_badan']); ?>" class="form-control" required></div>
                            <div class="profile-form-field"><label for="profile-blood">Golongan Darah</label><select id="profile-blood" name="golongan_darah" class="form-control" required>
                                <?php foreach (['AB', 'A', 'B', 'O'] as $bloodType) { ?><option value="<?php echo $bloodType; ?>"<?php echo ($applicant['golongan_darah'] ?? '') === $bloodType ? ' selected' : ''; ?>><?php echo $bloodType; ?></option><?php } ?>
                            </select></div>
                            <div class="profile-form-field"><label for="profile-nik">Nomor Induk Keluarga (NIK)</label><input id="profile-nik" type="number" name="nik" value="<?php echo $escape($applicant['nik']); ?>" class="form-control" required></div>
                        </div>
                    </section>

                    <section class="profile-form-section">
                        <h3><i class="fa fa-users" aria-hidden="true"></i> Data orang tua</h3>
                        <div class="profile-form-grid">
                            <div class="profile-form-field"><label for="profile-parent">Nama Orang Tua</label><input id="profile-parent" type="text" name="nama_orang_tua" value="<?php echo $escape($applicant['nama_orang_tua']); ?>" class="form-control" required></div>
                            <div class="profile-form-field"><label for="profile-job">Pekerjaan Orang Tua</label><select id="profile-job" name="pekerjaan_orang_tua" class="form-control"><?php $renderSelectOptions($jobOptions, $applicant['pekerjaan_orang_tua'], $escape); ?></select></div>
                            <div class="profile-form-field"><label for="profile-income">Penghasilan Orang Tua</label><select id="profile-income" name="penghasilan_orang_tua" class="form-control"><?php $renderSelectOptions($incomeOptions, $applicant['penghasilan_orang_tua'], $escape); ?></select></div>
                            <div class="profile-form-field"><label for="profile-bpjs">No. Kartu BPJS</label><input id="profile-bpjs" type="number" name="kartu_bpjs" value="<?php echo $escape($applicant['kartu_bpjs']); ?>" class="form-control" required></div>
                        </div>
                    </section>

                    <section class="profile-form-section">
                        <h3><i class="fa fa-graduation-cap" aria-hidden="true"></i> Asal pendidikan</h3>
                        <div class="profile-form-grid">
                            <div class="profile-form-field"><label for="profile-school-name">Nama Sekolah</label><input id="profile-school-name" type="text" name="nama_sekolah" value="<?php echo $escape($applicant['nama_sekolah']); ?>" class="form-control" required></div>
                            <div class="profile-form-field"><label for="profile-accreditation">Akreditasi Sekolah</label><select id="profile-accreditation" name="akreditasi" class="form-control" required>
                                <?php foreach (['0' => 'Tidak Terakreditasi', 'A' => 'Terakreditasi A', 'B' => 'Terakreditasi B', 'C' => 'Terakreditasi C'] as $value => $label) { ?><option value="<?php echo $value; ?>"<?php echo (string) ($applicant['akreditasi'] ?? '') === $value ? ' selected' : ''; ?>><?php echo $label; ?></option><?php } ?>
                            </select></div>
                            <div class="profile-form-field"><label for="profile-school-origin">Asal Sekolah</label><select id="profile-school-origin" name="asal_sekolah" class="form-control" required><?php $renderSelectOptions($schoolOptions, $applicant['asal_sekolah'], $escape); ?></select></div>
                            <div class="profile-form-field"><label for="profile-school-note">Keterangan Sekolah</label><select id="profile-school-note" name="keterangan_sekolah" class="form-control" required><?php $renderSelectOptions($schoolNoteOptions, $applicant['keterangan_sekolah'], $escape); ?></select></div>
                            <div class="profile-form-field profile-form-field-wide"><label for="profile-region">Daerah Asal</label><input id="profile-region" type="text" name="daerah_asal" value="<?php echo $escape($applicant['daerah_asal']); ?>" class="form-control" required></div>
                        </div>
                    </section>

                    <section class="profile-form-section profile-form-photo-section">
                        <h3><i class="fa fa-camera" aria-hidden="true"></i> Foto pendaftar</h3>
                        <?php $currentPhoto = basename((string) ($applicant['nama_foto'] ?? '')); ?>
                        <?php if ($currentPhoto !== '') { ?><div class="profile-current-photo"><img src="../assets/img/<?php echo rawurlencode($currentPhoto); ?>" alt="Foto saat ini"><span>Foto saat ini</span></div><?php } ?>
                        <div class="profile-form-field"><label for="profile-photo">Ganti Foto (opsional)</label><input id="profile-photo" type="file" name="gambar" class="form-control"><small class="profile-form-help">Pilih file jika ingin mengganti foto yang tersimpan.</small></div>
                    </section>

                    <div class="profile-form-actions">
                        <a href="01_formulir.php" class="btn grade-action-secondary"><i class="fa fa-arrow-left" aria-hidden="true"></i> Batal</a>
                        <button type="reset" class="btn grade-action-secondary"><i class="fa fa-undo" aria-hidden="true"></i> Hapus Perubahan</button>
                        <button type="submit" name="submit" value="Simpan" class="btn btn-success"><i class="fa fa-save" aria-hidden="true"></i> Simpan Perubahan</button>
                    </div>
                </form>
            </section>
        <?php } ?>
    </div>
</div>
