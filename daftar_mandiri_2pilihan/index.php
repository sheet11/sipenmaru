<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>SPMB Jalur Mandiri 2 Pilihan</title>
	<!-- CSS -->
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
	<link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css">
	<link rel="stylesheet" href="wizard.css?v=20261202-age-limit">
</head>
<style>
	.custom-badge {
		background-color: #E1306C;
		/* warna Instagram */
		color: white;
	}
</style>
<?php
include "koneksi.php";

// Pastikan tabel reservasi ada (idempotent)
$reservation_table_check = mysqli_query($kon, "SHOW TABLES LIKE 'tb_form_reservation'");
if (!$reservation_table_check || mysqli_num_rows($reservation_table_check) == 0) {
	$create_table_sql = "
        CREATE TABLE IF NOT EXISTS tb_form_reservation (
            id INT AUTO_INCREMENT PRIMARY KEY,
            id_formulir INT NOT NULL UNIQUE,
            reservation_token VARCHAR(64) NOT NULL UNIQUE,
            reserved_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            expires_at TIMESTAMP NOT NULL,
            client_ip VARCHAR(45),
            user_agent VARCHAR(255),
            attempts INT DEFAULT 0,
            status ENUM('active', 'used', 'expired') DEFAULT 'active',
            INDEX idx_token (reservation_token),
            INDEX idx_expires (expires_at),
            INDEX idx_id_formulir (id_formulir),
            FOREIGN KEY (id_formulir) REFERENCES tb_formulir4(id_formulir) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ";
	@mysqli_query($kon, $create_table_sql);
}

// Cleanup expired reservations (lightweight)
@mysqli_query($kon, "DELETE FROM tb_form_reservation WHERE expires_at < NOW()");

// Buat token
try {
	$token = bin2hex(random_bytes(32));
} catch (Exception $e) {
	$token = bin2hex(openssl_random_pseudo_bytes(32));
}
$expires_at = date('Y-m-d H:i:s', time() + 15 * 60); // 15 menit
$client_ip = $_SERVER['REMOTE_ADDR'] ?? null;
$user_agent = $_SERVER['HTTP_USER_AGENT'] ?? null;
$ambil = null;

try {
	mysqli_begin_transaction($kon, MYSQLI_TRANS_START_READ_WRITE);

	// Ambil formulir yg belum dipesan (tidak punya active reservation)
	$sel_sql = "SELECT f.id_formulir, f.username, f.password
                FROM tb_formulir4 f
                LEFT JOIN tb_form_reservation r ON f.id_formulir = r.id_formulir AND r.status = 'active' AND r.expires_at > NOW()
                WHERE f.status = 'Belum Lengkap' AND r.id IS NULL
                ORDER BY f.id_formulir ASC
                LIMIT 1 FOR UPDATE";

	$sel = mysqli_query($kon, $sel_sql);
	if ($sel && mysqli_num_rows($sel) > 0) {
		$row = mysqli_fetch_assoc($sel);
		$id_formulir = $row['id_formulir'];

		// Buat reservasi baru
		$stmt = mysqli_prepare($kon, "INSERT INTO tb_form_reservation (id_formulir, reservation_token, expires_at, client_ip, user_agent) VALUES (?, ?, ?, ?, ?)");
		if (!$stmt) {
			mysqli_rollback($kon);
			throw new Exception('Gagal menyiapkan reservasi: ' . mysqli_error($kon));
		}

		mysqli_stmt_bind_param($stmt, "issss", $id_formulir, $token, $expires_at, $client_ip, $user_agent);
		if (mysqli_stmt_execute($stmt)) {
			mysqli_commit($kon);
			$row['reservation_token'] = $token;
			$row['reservation_expires'] = $expires_at;
			$ambil = $row;
		} else {
			mysqli_rollback($kon);
		}
	} else {
		mysqli_rollback($kon);
	}
} catch (Exception $e) {
	mysqli_rollback($kon);
}

// Fallback (jika tidak berhasil membuat reservasi) — ambil formulir tanpa reservasi
if (!$ambil) {
	$ambil = mysqli_fetch_array(mysqli_query($kon, "SELECT id_formulir, username, password FROM tb_formulir4 WHERE status='Belum Lengkap' and tahun_pendaftaran = YEAR(CURDATE()) ORDER BY id_formulir ASC LIMIT 1"));
}
?>
<style></style>
<?php
$date = date("Y-m-d");
$date = date('Y-m-d', strtotime($date));
//echo $paymentDate; // echos today! 
$query = mysqli_query($kon, "SELECT * FROM periode WHERE nama_periode='SPMB 2 Pilihan'");

if ($query) {
	$a = mysqli_fetch_array($query);
}
$id_periode = $a['id_periode'];
$nama_periode = $a['nama_periode'];
$buka = $a['tanggal_buka'];
$tutup = $a['tanggal_tutup'];
$status = $a['status_periode'];
if ($status == "Buka") {
	if (($date >= $buka) && ($date <= $tutup)) { ?>

		<body style="text-align: center;">
			<div class="container">
				<div class="row">
					<div class="col-md-10 col-md-offset-1">
						<form action="proses_daftar.php" method="post" enctype="multipart/form-data" class="f1" novalidate>
							<input type="hidden" name="id" value="<?php echo $ambil['id_formulir']; ?>">
							<input type="hidden" name="username" value="<?php echo $ambil['username']; ?>">
							<h3>Pendaftaran SPMB Jalur Mandiri 2 Pilihan</h3>
							<p>Poltekkes Kemenkes Bengkulu</p>
							<p class="f1-eligibility-note"><i class="fa fa-info-circle" aria-hidden="true"></i> *Pendaftar minimal lulusan SMA/MA/SMK/Sederajat</p>
							<div id="age-limit-notice" class="f1-age-limit-notice" role="alert" aria-live="assertive" hidden></div>
							<div class="f1-steps">
								<div class="f1-progress">
									<div class="f1-progress-line" data-now-value="25" data-number-of-steps="4"
										style="width: 25%;"></div>
								</div>
								<div class="f1-step active">
									<div class="f1-step-icon"><i class="fa fa-graduation-cap"></i></div>
									<p>Program Studi</p>
								</div>
								<div class="f1-step">
									<div class="f1-step-icon"><i class="fa fa-user"></i></div>
									<p>Biodata</p>
								</div>
								<div class="f1-step">
									<div class="f1-step-icon"><i class="fa fa-home"></i></div>
									<p>Alamat</p>
								</div>
								<div class="f1-step">
									<div class="f1-step-icon"><i class="fa fa-address-book"></i></div>
									<p>Sosial</p>
								</div>
							</div>
							<!-- step 1: Program Studi -->
							<fieldset>
								<h4>Pilih Program Studi</h4>
								<div class="form-group">
									<label for="asal_sekolah">Jenis Sekolah</label>
									<select id="asal_sekolah" name="asal_sekolah" class="form-control required">
										<option value="">-- Pilih Jenis Sekolah --</option>
										<option value="sma">SMA/MA</option>
										<option value="smk">SMK</option>
									</select>
								</div>
								<div class="form-group">
									<label for="nama_sekolah">Nama Sekolah</label>
									<div class="school-search-wrap">
										<input type="text" id="nama_sekolah" name="nama_sekolah" placeholder="Pilih jenis sekolah, lalu ketik minimal 3 huruf" class="form-control required" autocomplete="off" role="combobox" aria-autocomplete="list" aria-expanded="false" aria-controls="school-suggestions">
										<div id="school-suggestions" class="school-suggestions" role="listbox" hidden></div>
									</div>
									<span id="school-search-status" class="help-block" role="status">Pilih jenis sekolah, lalu ketik minimal 3 karakter. Jika tidak ada di hasil, pilih “Lainnya” di daftar.</span>
								</div>
								<div class="form-group">
									<label>Akreditasi Sekolah</label>
									<select name="akreditasi" class="form-control required">
										<option value="">-- Pilih Akreditasi Sekolah --</option>
										<option value="A">Unggul (A)</option>
										<option value="B">Baik Sekali (B)</option>
										<option value="C">Baik (C)</option>
									</select>
								</div>
								<div class="form-group">
									<label>Tahun Lulus</label>
									<select name="tahun_lulus" id="" class="form-control required">
										<option value="">-- Pilih Tahun Lulus --</option>
										    <?php
                                                $year = date("Y");
                                                for ($i = 0; $i <= 7; $i++) {
                                                $tahun = $year - $i;
                                                echo "<option value='$tahun'>$tahun</option>";
                                                }
                                                ?>

									</select>
								</div>
								<div class="form-group">
									<label>Keterangan Sekolah</label>
									<select name="keterangan_sekolah" class="form-control required">
										<option value="">-- Pilih Keterangan Sekolah --</option>
										<option value="Dalam Kota Bengkulu">Dalam Kota Bengkulu</option>
										<option value="Luar Kota Bengkulu">Luar Kota Bengkulu</option>
										<option value="Luar Provinsi Bengkulu">Luar Provinsi Bengkulu</option>
									</select>
								</div>
								<div class="form-group" id="sma-jenis-group" style="display:none;">
									<label>Jurusan Sekolah</label>
									<select name="jurusan_sekolah" class="form-control required">
										<option value="">-- Pilih Jurusan Sekolah --</option>
										<option value="IPA">IPA</option>
										<option value="IPS">IPS</option>
										<option value="Kurikulum Merdeka">Kurikulum Merdeka</option>
										<option value="Lainnya">Lainnya</option>
									</select>
								</div>
								<div class="form-group" id="smk-jenis-group" style="display:none;">
									<label>Jenis SMK</label>
									<select id="smk_jenis" name="smk_jenis" class="form-control">
										<option value="">-- Pilih Jenis SMK --</option>
										<option value="smk_kesehatan">SMK Kesehatan</option>
										<option value="smk_farmasi">SMK Farmasi</option>
										<option value="smk_kimia">SMK Kimia</option>
										<option value="smk_analis">Sekolah Menengah Analis Kesehatan</option>
										<option value="smk_teknik">SMA Teknik / Teknik Industri</option>
										<option value="smk_tataboga">SMK Tataboga</option>
										<option value="smk_pariwisata">SMK Pariwisata</option>
										<option value="smk_pertanian">SMK Pertanian</option>
										<option value="smk_semua">SMK (Semua Jurusan / Lainnya)</option>
									</select>
								</div>
								<div class="form-group" id="smk-jurusan-lainnya-group" style="display:none;">
									<label>Sebutkan Jurusan SMK Anda <span class="text-danger" style="font-size: large;">*</span></label>
									<input type="text" id="smk_jurusan_lainnya" name="smk_jurusan_lainnya" placeholder="Masukkan Jurusan SMK Anda" class="form-control">
								</div>
								<div class="form-group">
									<label>Program Studi 1</label>
									<select id="program_studi_1" name="program_studi" class="form-control" required>
										<option value="">-- Pilih Program Studi 1 --</option>
									</select>
								</div>
								<div class="form-group">
									<label>Program Studi 2</label>
									<select id="program_studi_2" name="program_studi2" class="form-control" required>
										<option value="">-- Pilih Program Studi 2 --</option>
									</select>
								</div>
								<div class="f1-buttons">
									<button type="button" class="btn btn-primary btn-next">Selanjutnya <i
											class="fa fa-arrow-right"></i></button>
								</div>
							</fieldset>
							<!-- step 2: Biodata -->
							<fieldset>
								<h4>Identitas Pribadi</h4>
								<div class="form-group">
									<label>Nama Lengkap<span class="text-danger" style="font-size: large;">*</span></label>
									<input type="text" name="nama_lengkap" placeholder="Nama Lengkap" class="form-control">
								</div>
								<div class="row">
									<div class="col-md-6">
										<div class="form-group">
											<label>Jenis Kelamin <span class="text-danger"
													style="font-size: large;">*</span></label>
											<select name="jenis_kelamin" class="form-control">
												<option value="">-- Pilih Jenis Kelamin --</option>
												<option value="laki-laki">Laki-laki</option>
												<option value="perempuan">Perempuan</option>
											</select>
										</div>
									</div>
									<div class="col-md-6">
										<div class="form-group">
											<label>Agama <span class="text-danger" style="font-size: large;">*</span></label>
											<select name="agama" id="" class="form-control">
												<option value="">-- Pilih Agama --</option>
												<option value="islam">Islam</option>
												<option value="kristen">Kristen</option>
												<option value="katolik">Katolik</option>
												<option value="hindu">Hindu</option>
												<option value="budha">Budha</option>
												<option value="konghucu">Konghucu</option>
											</select>
										</div>
									</div>
								</div>
								<div class="row">
									<div class="col-md-6">
										<div class="form-group">
											<label>Tempat Lahir <span class="text-danger"
												style="font-size: large;">*</span></label>
											<input type="text" name="tempat_lahir" placeholder="Input Tempat Lahir"
												class="form-control">
										</div>
									</div>
									<div class="col-md-6">
										<div class="form-group">
											<label>Tanggal Lahir <span class="text-danger"
													style="font-size: large;">*</span></label>
											<input type="date" id="tanggal_lahir" name="tanggal_lahir" placeholder="Input Tanggal Lahir"
												class="form-control">
										</div>
									</div>
								</div>
								<div class="row">
									<div class="col-md-6">
										<div class="form-group">
											<label for="umur">Umur</label>
											<input type="text" id="umur" name="umur" class="form-control" readonly aria-describedby="umur-help">
											<span id="umur-help" class="help-block">Dihitung otomatis dari tanggal lahir.</span>
										</div>
									</div>
									<div class="col-md-6">
										<div class="age-guidance" role="note">
											<i class="fa fa-info-circle" aria-hidden="true"></i>
											<span><strong>Batas usia pendaftar</strong><small>Maksimal 25 tahun.</small></span>
										</div>
									</div>
								</div>
								<div class="row">
									<div class="col-md-6">
										<div class="form-group">
											<label>Berat Badan <span class="text-danger"
													style="font-size: large;">*</span></label>
											<input type="number" name="berat_badan" placeholder="Input Berat Badan"
												class="form-control">
										</div>
									</div>
									<div class="col-md-6">
										<div class="form-group">
											<label>Tinggi Badan <span class="text-danger"
													style="font-size: large;">*</span></label>
											<input type="number" name="tinggi_badan" placeholder="Input Tinggi Badan"
												class="form-control">
										</div>
									</div>
								</div>
								<div class="form-group">
									<label>Golongan Darah <span class="text-danger" style="font-size: large;">*</span></label>
									<select name="golongan_darah" id="" class="form-control">
										<option value="">-- Pilih Golongan Darah --</option>
										<option value="A">A</option>
										<option value="B">B</option>
										<option value="AB">AB</option>
										<option value="O">O</option>
									</select>
								</div>
								<div class="form-group">
									<label>Nomor Induk Keluarga(NIK) <span class="text-danger"
											style="font-size: large;">*</span></label>
									<input type="text" name="nik" placeholder="NIK Harus 16 Digit angka" maxlength="16" inputmode="numeric" pattern="[0-9]{16}"
										class="form-control" required>
								</div>
								<div class="row">
									<div class="col-md-6">
										<div class="form-group">
											<label>Nama Ayah<span class="text-danger" style="font-size: large;">*</span></label>
											<input type="text" name="nama_orang_tua" placeholder="Input Nama Orang Tua"
												class="form-control">
										</div>
									</div>
									<div class="col-md-6">
										<div class="form-group">
											<label>Pekerjaan Ayah <span class="text-danger"
													style="font-size: large;">*</span></label>
											<select name="pekerjaan_orang_tua" class="form-control">
												<option value="">-- Pilih Pekerjaan Orang Tua --</option>
												<option value="PNS">PNS</option>
												<option value="TNI/Polri">TNI/Polri</option>
												<option value="Swasta">Swasta</option>
												<option value="Wiraswasta">Wiraswasta</option>
												<option value="Petani">Petani</option>
												<option value="Buruh">Buruh</option>
												<option value="Nelayan">Nelayan</option>
												<option value="Pensiunan">Pensiunan</option>
												<option value="Lainnya">Lainnya</option>
											</select>
										</div>
									</div>
								</div>
								<div class="row">
									<div class="col-md-6">
										<div class="form-group">
											<label>Nama Ibu<span class="text-danger" style="font-size: large;">*</span></label>
											<input type="text" name="nama_orang_tua_ibu" placeholder="Input Nama Orang Tua"
												class="form-control">
										</div>
									</div>
									<div class="col-md-6">
										<div class="form-group">
											<label>Pekerjaan Ibu <span class="text-danger"
													style="font-size: large;">*</span></label>
											<select name="pekerjaan_orang_tua_ibu" class="form-control">
												<option value="">-- Pilih Pekerjaan Orang Tua --</option>
												<option value="PNS">PNS</option>
												<option value="TNI/Polri">TNI/Polri</option>
												<option value="Swasta">Swasta</option>
												<option value="Wiraswasta">Wiraswasta</option>
												<option value="Petani">Petani</option>
												<option value="Buruh">Buruh</option>
												<option value="Nelayan">Nelayan</option>
												<option value="Pensiunan">Pensiunan</option>
												<option value="Lainnya">Lainnya</option>
											</select>
										</div>
									</div>
								</div>
								<div class="form-group">
									<label>Penghasilan Orang Tua Ayah + Ibu (per bulan) <span class="text-danger"
											style="font-size: large;">*</span></label>
									<select name='penghasilan_orang_tua' class='form-control'>
										<option>-- Pilih Penghasilan Orang Tua --</option>
										<?php include "koneksi.php";
										$query = mysqli_query($kon, "SELECT * FROM tb_penghasilan_orangtua");
										while ($row = mysqli_fetch_array($query)) {
										?>
											<option value='<?php echo $row["jumlah_penghasilan_orangtua"]; ?>'>
												<?php echo $row["keterangan"]; ?></option>
										<?php
										}
										?>
									</select>
								</div>
								<div class="form-group">
									<label>Nomor Kartu BPJS</label>
									<input type="number" name="kartu_bpjs" placeholder="Input Nomor Kartu BPJS"
										class="form-control">
								</div>
								<div class="form-group">
									<label>Pas Foto<span class="text-danger" style="font-size: large;">*</span></label>
									<input type="file" name="pas_foto" accept="image/*" class="form-control" required>
									<span class="help-block">Format: JPG, PNG. Ukuran maksimal: 1 MB. Pas Foto Formal Dengan
										Ukuran 3x4</span>
								</div>
								<div class="f1-buttons">
									<button type="button" class="btn btn-warning btn-previous"><i class="fa fa-arrow-left"></i>
										Sebelumnya</button>
									<button type="button" class="btn btn-primary btn-next">Selanjutnya <i
											class="fa fa-arrow-right"></i></button>
								</div>
							</fieldset>
							<!-- step 3: Alamat -->
							<fieldset>
								<!-- 1. Asal daerah: dalam / luar Bengkulu -->
								<div class="form-group">
									<label for="asal">Asal daerah<span class="text-danger" style="font-size: large;">*</span></label>
									<select id="asal" name="asal" class="form-control">
										<option value="">-- Pilih Asal Daerah --</option>
										<option value="dalam">Dalam Provinsi Bengkulu</option>
										<option value="luar">Luar Provinsi Bengkulu</option>
									</select>
								</div>

								<!-- 2a. Jika DALAM Bengkulu -->
								<div id="group-dalam" class="group" style="display:none;">
									<h4>Alamat dalam Provinsi Bengkulu</h4>

									<div class="form-group">
										<label for="kab_bkl">Kabupaten / Kota</label>
										<select id="kab_bkl" name="kab_bkl" class="form-control">
											<option value="">-- Pilih Kab/Kota --</option>
										</select>
									</div>

									<div class="form-group">
										<label for="kec_bkl">Kecamatan</label>
										<select id="kec_bkl" name="kec_bkl" class="form-control">
											<option value="">-- Pilih Kecamatan --</option>
										</select>
									</div>
								</div>

								<!-- 2b. Jika LUAR Bengkulu -->
								<div id="group-luar" class="group" style="display:none;">
									<h4>Alamat di Luar Provinsi Bengkulu</h4>

									<div class="form-group">
										<label for="prov_luar">Provinsi</label>
										<select id="prov_luar" name="prov_luar" class="form-control">
											<option value="">-- Pilih Provinsi --</option>
										</select>
									</div>

									<div class="form-group">
										<label for="kab_luar">Kabupaten / Kota</label>
										<select id="kab_luar" name="kab_luar" class="form-control" disabled>
											<option value="">-- Pilih Kab/Kota --</option>
										</select>
									</div>

									<div class="form-group">
										<label for="kec_luar">Kecamatan</label>
										<select id="kec_luar" name="kec_luar" class="form-control" disabled>
											<option value="">-- Pilih Kecamatan --</option>
										</select>
									</div>
								</div>
								<div class="form-group">
									<label>Alamat Rumah</label>
									<input type="text" name="alamat_rumah" placeholder="Alamat Rumah" class="form-control">
								</div>
								<div class="form-group">
									<label>Daerah Asal<span class="text-danger" style="font-size: large;">*</span></label>
									<input type="text" id="daerah_asal" name="daerah_asal"
										placeholder="Nama Daerah/Kelurahan Asal" class="form-control" readonly>
									<span class="help-block">Nilai ini akan otomatis diisi berdasarkan pilihan wilayah
										(kabupaten/kecamatan).</span>
								</div>
								<div class="f1-buttons">
									<button type="button" class="btn btn-warning btn-previous"><i class="fa fa-arrow-left"></i>
										Sebelumnya</button>
									<button type="button" class="btn btn-primary btn-next">Selanjutnya <i
											class="fa fa-arrow-right"></i></button>
								</div>
							</fieldset>
							<!-- Akun step removed -->
							<!-- step 5: Sosial -->
							<fieldset>
								<h4>Info Kontak</h4>
								<div class="form-group">
									<label>Email<span class="text-danger" style="font-size: large;">*</span></label>
									<input type="email" name="email" placeholder="nama@email.com" class="form-control" autocomplete="email" inputmode="email" maxlength="254" required>
									<span class="help-block">Masukkan alamat email dengan format yang benar.</span>
								</div>
								<div class="form-group">
									<label>Nomor HP Aktif(WA)<span class="text-danger" style="font-size: large;">*</span></label>
									<input type="tel" name="no_hp" placeholder="Contoh: 081234567890" class="form-control" autocomplete="tel" inputmode="numeric" pattern="[0-9]{10,15}" minlength="10" maxlength="15" data-digits-only required>
									<span class="help-block">Masukkan 10–15 digit angka tanpa spasi atau tanda baca.</span>
								</div>
								<div class="form-group">
									<label>Nomor HP Orang Tua/Wali yang bisa dihubungi<span class="text-danger" style="font-size: large;">*</span></label>
									<input type="tel" name="no_hp_ortu" placeholder="Contoh: 081234567890" class="form-control" inputmode="numeric" pattern="[0-9]{10,15}" minlength="10" maxlength="15" data-digits-only required>
									<span class="help-block">Masukkan 10–15 digit angka tanpa spasi atau tanda baca.</span>
								</div>
								<div class="f1-buttons">
									<button type="button" class="btn btn-warning btn-previous"><i class="fa fa-arrow-left"></i>
										Sebelumnya</button>
									<button type="submit" class="btn btn-primary btn-submit is-blocked" aria-disabled="true" disabled><i class="fa fa-save"></i>
										Submit</button>
								</div>
							</fieldset>
						</form>
					</div>
				</div>
			</div>
		<?php } else { ?>
			<div class="container" style="max-width:720px; margin-top:40px;">
				<div class="panel panel-default" style="border-radius:10px; overflow:hidden;">
					<div class="panel-heading" style="padding:18px 20px;">
						<h3 class="panel-title" style="font-size:18px; font-weight:600;">
							Pendaftaran Belum Dibuka
						</h3>
					</div>

					<div class="panel-body" style="padding:20px;">
						<p style="margin:0 0 10px;">
							Saat ini <strong>periode pendaftaran belum dibuka</strong>.
						</p>

						<div class="alert alert-info" style="margin:15px 0;">
							<strong>Catatan:</strong> Silakan cek kembali pada jadwal yang ditetapkan. Informasi resmi akan
							diumumkan melalui kanal institusi atau instagram poltekkes <a href="https://www.instagram.com/polkesbengkulu/" target="_blank"><i class="fab fa-instagram badge badge-danger">polkesbengkulu</i></a>.
						</div>

						<p style="margin:0;">
							Jika Anda memerlukan bantuan, hubungi panitia/Helpdesk.
						</p>

						<hr style="margin:18px 0;">

						<a href="/" class="btn btn-default">Kembali ke Beranda</a>
						<!-- <a href="/pengumuman" class="btn btn-primary">Lihat Pengumuman</a> -->
					</div>
				</div>
			</div>

		<?php }
} else { ?>
		<div class="container" style="max-width:720px; margin-top:40px;">
			<div class="panel panel-default" style="border-radius:10px; overflow:hidden;">
				<div class="panel-heading" style="padding:18px 20px;">
					<h3 class="panel-title" style="font-size:18px; font-weight:600;">
						Pendaftaran Sudah ditutup
					</h3>
				</div>

				<div class="panel-body" style="padding:20px;">
					<p style="margin:0 0 10px;">
						Saat ini <strong>periode pendaftaran sudah ditutup</strong>.
					</p>

					<div class="alert alert-info" style="margin:15px 0;">
						<strong>Catatan:</strong> Silakan cek kembali pada jadwal yang ditetapkan. Informasi resmi akan
						diumumkan melalui kanal institusi atau instagram poltekkes <a href="https://www.instagram.com/polkesbengkulu/" target="_blank"><i class="fab fa-instagram badge badge-danger">polkesbengkulu</i></a>.
					</div>

					<p style="margin:0;">
						Jika Anda memerlukan bantuan, hubungi panitia/Helpdesk.
					</p>

					<hr style="margin:18px 0;">

					<a href="/" class="btn btn-default">Kembali ke Beranda</a>
					<!-- <a href="/pengumuman" class="btn btn-primary">Lihat Pengumuman</a> -->
				</div>
			</div>
		</div>

	<?php } ?>
	<!-- Javascript -->
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
	<script src="wizard.js?v=20261202-age-limit"></script>
	<script>
		// ========================================
		// PROGRAM STUDI SELECTION LOGIC
		// ========================================
		if (document.querySelector('.f1')) {
		const asalSekolahSelect = document.getElementById('asal_sekolah');
		const smkJenisGroup = document.getElementById('smk-jenis-group');
		const smaJenisGroup = document.getElementById('sma-jenis-group');
		const smkJenisSelect = document.getElementById('smk_jenis');
		const programStudi1Select = document.getElementById('program_studi_1');
		const programStudi2Select = document.getElementById('program_studi_2');
		const schoolNameInput = document.getElementById('nama_sekolah');
		const schoolSuggestions = document.getElementById('school-suggestions');
		const schoolSearchStatus = document.getElementById('school-search-status');
		const accreditationSelect = document.querySelector('select[name="akreditasi"]');
		let schoolSearchTimer;
		let schoolSearchRequest = 0;
		let selectingApiSchool = false;
		let manualSchoolEntry = false;

		function closeSchoolSuggestions() {
			schoolSuggestions.hidden = true;
			schoolNameInput.setAttribute('aria-expanded', 'false');
		}

		function renderSchoolSuggestions(schools) {
			schoolSuggestions.innerHTML = '';
			schools.forEach(function(school, index) {
				const option = document.createElement('button');
				const name = document.createElement('span');
				const details = document.createElement('small');
				const address = school.alamat || {};
				const schoolType = (school.bentukPendidikan || '').toUpperCase();
				option.type = 'button';
				option.className = 'school-suggestion-option';
				option.setAttribute('role', 'option');
				option.id = 'school-option-' + index;
				name.className = 'school-suggestion-name';
				name.textContent = school.nama || 'Nama sekolah tidak tersedia';
				details.className = 'school-suggestion-details';
				details.textContent = [schoolType, school.npsn ? 'NPSN ' + school.npsn : '', address.nama_kabupaten || address.nama_provinsi || ''].filter(Boolean).join(' · ');
				option.appendChild(name);
				option.appendChild(details);
				option.addEventListener('click', function() {
					manualSchoolEntry = false;
					schoolNameInput.value = school.nama || '';
					schoolNameInput.placeholder = 'Pilih jenis sekolah, lalu ketik minimal 3 huruf';
					selectingApiSchool = true;
					asalSekolahSelect.value = schoolType === 'SMK' ? 'smk' : 'sma';
					asalSekolahSelect.dispatchEvent(new Event('change', { bubbles: true }));
					selectingApiSchool = false;

					const apiAccreditation = (school.akreditasi || '').toUpperCase();
					accreditationSelect.value = '';
					if (['A', 'B', 'C'].indexOf(apiAccreditation) !== -1) accreditationSelect.value = apiAccreditation;
					accreditationSelect.dispatchEvent(new Event('change', { bubbles: true }));
					schoolSearchStatus.textContent = 'Sekolah dipilih' + (school.npsn ? ' · NPSN ' + school.npsn : '') + '. Pastikan datanya sudah benar.';
					closeSchoolSuggestions();
					schoolNameInput.dispatchEvent(new Event('change', { bubbles: true }));
					schoolNameInput.focus();
				});
				schoolSuggestions.appendChild(option);
			});

			const manualOption = document.createElement('button');
			const manualName = document.createElement('span');
			const manualDetails = document.createElement('small');
			manualOption.type = 'button';
			manualOption.className = 'school-suggestion-option school-manual-option';
			manualOption.setAttribute('role', 'option');
			manualName.className = 'school-suggestion-name';
			manualName.textContent = 'Lainnya — nama sekolah tidak ada di daftar';
			manualDetails.className = 'school-suggestion-details';
			manualDetails.textContent = 'Pilih untuk mengetik nama sekolah secara manual.';
			manualOption.appendChild(manualName);
			manualOption.appendChild(manualDetails);
			manualOption.addEventListener('click', function() {
				manualSchoolEntry = true;
				schoolNameInput.placeholder = 'Ketik nama SMA/SMK Anda';
				schoolSearchStatus.textContent = 'Mode Lainnya dipilih. Lengkapi nama sekolah secara manual.';
				closeSchoolSuggestions();
				schoolNameInput.focus();
				schoolNameInput.setSelectionRange(schoolNameInput.value.length, schoolNameInput.value.length);
			});
			schoolSuggestions.appendChild(manualOption);
			schoolSuggestions.hidden = false;
			schoolNameInput.setAttribute('aria-expanded', 'true');
			schoolSearchStatus.textContent = schools.length
				? 'Pilih sekolah yang sesuai atau pilih “Lainnya” jika tidak ada di daftar.'
				: 'Sekolah tidak ditemukan. Pilih “Lainnya” untuk mengisi nama secara manual.';
		}

		function searchSchools(query, schoolKind) {
			const types = schoolKind === 'sma' ? ['SMA', 'MA'] : ['SMK'];
			const requestId = ++schoolSearchRequest;
			const requests = types.map(function(type) {
				const params = new URLSearchParams({ nama: query, bentuk_pendidikan: type });
				return fetch('proxy_sekolah.php?' + params.toString()).then(function(response) {
					if (!response.ok) throw new Error('HTTP ' + response.status);
					return response.json();
				}).then(function(result) { return result.data || []; });
			});
			Promise.all(requests).then(function(resultSets) {
				if (requestId !== schoolSearchRequest) return;
				const seen = {};
				const uniqueSchools = [];
				resultSets.reduce(function(all, items) { return all.concat(items); }, []).forEach(function(school) {
					const type = (school.bentukPendidikan || '').toUpperCase();
					const name = (school.nama || '').trim();
					const isSmkName = /^(?:SMK|SMKN|SMKS)(?=[\s\d]|$)/i.test(name);
					const isSmaName = /^(?:SMA|SMAN|SMAS|MA|MAN|MAS)(?=[\s\d]|$)/i.test(name);
					const matchesType = schoolKind === 'smk'
						? type === 'SMK' && !isSmaName
						: ['SMA', 'MA'].indexOf(type) !== -1 && !isSmkName;
					const key = school.npsn || name;
					if (!matchesType || !key || seen[key]) return;
					seen[key] = true;
					uniqueSchools.push(school);
				});
				renderSchoolSuggestions(uniqueSchools);
			}).catch(function(error) {
				if (requestId !== schoolSearchRequest) return;
				console.error('Gagal memuat data sekolah:', error);
				renderSchoolSuggestions([]);
				schoolSearchStatus.textContent = 'Data API tidak tersedia. Pilih “Lainnya” untuk mengisi nama secara manual.';
			});
		}

		schoolNameInput.addEventListener('input', function() {
			const query = this.value.trim();
			window.clearTimeout(schoolSearchTimer);
			schoolSearchRequest++;
			closeSchoolSuggestions();
			if (manualSchoolEntry) {
				if (!query) {
					manualSchoolEntry = false;
					schoolNameInput.placeholder = 'Pilih jenis sekolah, lalu ketik minimal 3 huruf';
					schoolSearchStatus.textContent = asalSekolahSelect.value ? 'Ketik minimal 3 karakter untuk mencari sekolah dari API.' : 'Pilih jenis sekolah, lalu ketik minimal 3 karakter.';
					return;
				}
				schoolSearchStatus.textContent = 'Mode isi manual aktif. Masukkan nama sekolah sesuai data Anda.';
				return;
			}
			if (query.length < 3) {
				schoolSearchStatus.textContent = query ? 'Ketik minimal 3 karakter untuk mencari sekolah.' : 'Pilih jenis sekolah, lalu ketik minimal 3 karakter.';
				return;
			}
			if (!asalSekolahSelect.value) {
				schoolSearchStatus.textContent = 'Pilih jenis sekolah terlebih dahulu untuk mencari.';
				return;
			}
			schoolSearchStatus.textContent = 'Memuat pilihan sekolah...';
			schoolSearchTimer = window.setTimeout(function() { searchSchools(query, asalSekolahSelect.value); }, 350);
		});
		schoolNameInput.addEventListener('keydown', function(event) {
			if (event.key === 'Escape') closeSchoolSuggestions();
		});
		document.addEventListener('click', function(event) {
			if (!event.target.closest('.school-search-wrap')) closeSchoolSuggestions();
		});
		asalSekolahSelect.addEventListener('change', function() {
			if (selectingApiSchool) return;
			if (!manualSchoolEntry) schoolNameInput.value = '';
			schoolSearchStatus.textContent = manualSchoolEntry
				? 'Mode isi manual aktif. Masukkan nama sekolah sesuai data Anda.'
				: (this.value ? 'Ketik minimal 3 karakter untuk mencari sekolah sesuai jenis yang dipilih.' : 'Pilih jenis sekolah terlebih dahulu untuk mencari.');
			closeSchoolSuggestions();
		});

		document.querySelectorAll('[data-digits-only]').forEach(function(input) {
			input.addEventListener('input', function() {
				const cursor = this.selectionStart;
				const digitsOnly = this.value.replace(/\D/g, '').slice(0, 15);
				if (this.value !== digitsOnly) {
					this.value = digitsOnly;
					const nextCursor = Math.min(cursor === null ? digitsOnly.length : cursor, digitsOnly.length);
					this.setSelectionRange(nextCursor, nextCursor);
				}
			});
		});

		// Daftar program studi berdasarkan jenis sekolah / jurusan SMK
		const programStudiList = {
			// SMA: umumnya bisa memilih program non-kejuruan tertentu (biarkan semua tersedia)
			sma: [{
					value: 'Sarjana Terapan Keperawatan dan Pendidikan Profesi Ners (Kelas Internasional)',
					text: 'Sarjana Terapan Keperawatan dan Pendidikan Profesi Ners (Kelas Internasional)'
				},
				{
					value: 'Sarjana Terapan Keperawatan dan Pendidikan Profesi Ners',
					text: 'Sarjana Terapan Keperawatan dan Pendidikan Profesi Ners'
				},
				{
					value: 'Sarjana Terapan Kebidanan dan Pendidikan Profesi Bidan',
					text: 'Sarjana Terapan Kebidanan dan Pendidikan Profesi Bidan'
				},
				{
					value: 'Sarjana Terapan promosi Kesehatan',
					text: 'Sarjana Terapan Promosi Kesehatan (Promkes)'
				},
				{
					value: 'Sarjana Terapan Gizi',
					text: 'Sarjana Terapan Gizi'
				},
				{
					value: 'D3 Keperawatan Bengkulu',
					text: 'D3 Keperawatan Bengkulu'
				},
				{
					value: 'D3 kebidanan Bengkulu',
					text: 'D3 Kebidanan Bengkulu'
				},
				{
					value: 'D3 keperawatan Curup',
					text: 'D3 Keperawatan Curup'
				},
				{
					value: 'D3 kebidanan Curup',
					text: 'D3 Kebidanan Curup'
				},
				{
					value: 'D3 Farmasi',
					text: 'D3 Farmasi'
				},
				{
					value: 'D3 Teknologi Laboratorium Medis',
					text: 'D3 Teknologi Laboratorium Medis (TLM)'
				},
				{
					value: 'D3 Sanitasi',
					text: 'D3 Sanitasi'
				},
				{
					value: 'D3 Gizi',
					text: 'D3 Gizi'
				}
			],

			// SMK Kesehatan: akses penuh ke program kesehatan
			smk_kesehatan: [{
					value: 'Sarjana Terapan Keperawatan dan Pendidikan Profesi Ners(Kelas Internasional)',
					text: 'Sarjana Terapan Keperawatan dan Pendidikan Profesi Ners(Kelas Internasional)'
				},
				{
					value: 'Sarjana Terapan Keperawatan dan Pendidikan Profesi Ners',
					text: 'Sarjana Terapan Keperawatan dan Pendidikan Profesi Ners'
				},
				{
					value: 'Sarjana Terapan Kebidanan dan Pendidikan Profesi Bidan',
					text: 'Sarjana Terapan Kebidanan dan Pendidikan Profesi Bidan'
				},
				{
					value: 'Sarjana Terapan promosi Kesehatan',
					text: 'Sarjana Terapan Promosi Kesehatan (Promkes)'
				},
				{
					value: 'Sarjana Terapan Gizi',
					text: 'Sarjana Terapan Gizi'
				},
				{
					value: 'D3 keperawatan Curup',
					text: 'D3 Keperawatan Curup'
				},
				{
					value: 'D3 kebidanan Curup',
					text: 'D3 Kebidanan Curup'
				},
				{
					value: 'D3 Keperawatan Bengkulu',
					text: 'D3 Keperawatan Bengkulu'
				},
				{
					value: 'D3 kebidanan Bengkulu',
					text: 'D3 Kebidanan Bengkulu'
				},
				{
					value: 'D3 Farmasi',
					text: 'D3 Farmasi'
				},
				{
					value: 'D3 Teknologi Laboratorium Medis',
					text: 'D3 Teknologi Laboratorium Medis (TLM)'
				},
				{
					value: 'D3 Sanitasi',
					text: 'D3 Sanitasi'
				},
				{
					value: 'D3 Gizi',
					text: 'D3 Gizi'
				}
			],

			// SMK Farmasi: khusus Farmasi (sesuai tabel)
			smk_farmasi: [{
					value: 'Sarjana Terapan Keperawatan dan Pendidikan Profesi Ners(Kelas Internasional)',
					text: 'Sarjana Terapan Keperawatan dan Pendidikan Profesi Ners(Kelas Internasional)'
				},
				{
					value: 'Sarjana Terapan Keperawatan dan Pendidikan Profesi Ners',
					text: 'Sarjana Terapan Keperawatan dan Pendidikan Profesi Ners'
				},
				{
					value: 'Sarjana Terapan Kebidanan dan Pendidikan Profesi Bidan',
					text: 'Sarjana Terapan Kebidanan dan Pendidikan Profesi Bidan'
				},
				{
					value: 'Sarjana Terapan promosi Kesehatan',
					text: 'Sarjana Terapan Promosi Kesehatan (Promkes)'
				},
				{
					value: 'Sarjana Terapan Gizi',
					text: 'Sarjana Terapan Gizi'
				},
				{
					value: 'D3 keperawatan Curup',
					text: 'D3 Keperawatan Curup'
				},
				{
					value: 'D3 kebidanan Curup',
					text: 'D3 Kebidanan Curup'
				},
				{
					value: 'D3 Keperawatan Bengkulu',
					text: 'D3 Keperawatan Bengkulu'
				},
				{
					value: 'D3 kebidanan Bengkulu',
					text: 'D3 Kebidanan Bengkulu'
				},
				{
					value: 'D3 Farmasi',
					text: 'D3 Farmasi'
				},
				{
					value: 'D3 Teknologi Laboratorium Medis',
					text: 'D3 Teknologi Laboratorium Medis (TLM)'
				},
				{
					value: 'D3 Sanitasi',
					text: 'D3 Sanitasi'
				},
				{
					value: 'D3 Gizi',
					text: 'D3 Gizi'
				}
			],

			// SMK Kimia: cocok untuk TLM dan Kesling
			smk_kimia: [{
					value: 'D3 Teknologi Laboratorium Medis',
					text: 'D3 Teknologi Laboratorium Medis (TLM)'
				},
				{
					value: 'D3 Sanitasi',
					text: 'D3 Sanitasi'
				}
			],

			// Sekolah Menengah Analis Kesehatan: pilihan TLM / analis
			smk_analis: [{
					value: 'Sarjana Terapan Keperawatan dan Pendidikan Profesi Ners(Kelas Internasional)',
					text: 'Sarjana Terapan Keperawatan dan Pendidikan Profesi Ners(Kelas Internasional)'
				},
				{
					value: 'Sarjana Terapan Keperawatan dan Pendidikan Profesi Ners',
					text: 'Sarjana Terapan Keperawatan dan Pendidikan Profesi Ners'
				},
				{
					value: 'Sarjana Terapan Kebidanan dan Pendidikan Profesi Bidan',
					text: 'Sarjana Terapan Kebidanan dan Pendidikan Profesi Bidan'
				},
				{
					value: 'Sarjana Terapan promosi Kesehatan',
					text: 'Sarjana Terapan Promosi Kesehatan (Promkes)'
				},
				{
					value: 'Sarjana Terapan Gizi',
					text: 'Sarjana Terapan Gizi'
				},
				{
					value: 'D3 keperawatan Curup',
					text: 'D3 Keperawatan Curup'
				},
				{
					value: 'D3 kebidanan Curup',
					text: 'D3 Kebidanan Curup'
				},
				{
					value: 'D3 Keperawatan Bengkulu',
					text: 'D3 Keperawatan Bengkulu'
				},
				{
					value: 'D3 kebidanan Bengkulu',
					text: 'D3 Kebidanan Bengkulu'
				},
				{
					value: 'D3 Farmasi',
					text: 'D3 Farmasi'
				},
				{
					value: 'D3 Teknologi Laboratorium Medis',
					text: 'D3 Teknologi Laboratorium Medis (TLM)'
				},
				{
					value: 'D3 Sanitasi',
					text: 'D3 Sanitasi'
				},
				{
					value: 'D3 Gizi',
					text: 'D3 Gizi'
				}
			],

			// SMK Teknik / Teknik Industri: beberapa program teknis seperti TLM atau Kesling
			smk_teknik: [{
					value: 'D3 Teknologi Laboratorium Medis',
					text: 'D3 Teknologi Laboratorium Medis (TLM)'
				},
				{
					value: 'D3 Sanitasi',
					text: 'D3 Sanitasi'
				}
			],

			// SMK Tataboga / Pariwisata / Pertanian: cocok untuk Gizi
			smk_tataboga: [{
					value: 'Sarjana Terapan Gizi',
					text: 'Sarjana Terapan Gizi'
				},
				{
					value: 'D3 Gizi',
					text: 'D3 Gizi'
				}
			],
			smk_pariwisata: [{
					value: 'Sarjana Terapan Gizi',
					text: 'Sarjana Terapan Gizi'
				},
				{
					value: 'D3 Gizi',
					text: 'D3 Gizi'
				}
			],
			smk_pertanian: [{
					value: 'Sarjana Terapan Gizi',
					text: 'Sarjana Terapan Gizi'
				},
				{
					value: 'D3 Gizi',
					text: 'D3 Gizi'
				}
			],

			// SMK semua jurusan / lainnya: paling fleksibel — set beberapa program yang umum
			smk_semua: [{
				value: 'Sarjana Terapan promosi Kesehatan',
				text: 'Sarjana Terapan Promosi Kesehatan (Promkes)'
			}, {
				value: 'D3 Sanitasi',
				text: 'D3 Sanitasi'
			}],

			// Fallback untuk SMK jenis lain
			smk_lainnya: [{
				value: 'Sarjana Terapan promosi Kesehatan',
				text: 'Sarjana Terapan Promosi Kesehatan (Promkes)'
			}, {
				value: 'D3 Sanitasi',
				text: 'D3 Sanitasi'
			}]
		};

		// Helper untuk update program studi options untuk dua dropdown
		function updateProgramStudiDouble(programList) {
			// Untuk Program Studi 1
			programStudi1Select.innerHTML = '';
			let defaultOpt1 = document.createElement('option');
			defaultOpt1.value = '';
			defaultOpt1.textContent = '-- Pilih Program Studi 1 --';
			programStudi1Select.appendChild(defaultOpt1);
			// Untuk Program Studi 2
			programStudi2Select.innerHTML = '';
			let defaultOpt2 = document.createElement('option');
			defaultOpt2.value = '';
			defaultOpt2.textContent = '-- Pilih Program Studi 2 --';
			programStudi2Select.appendChild(defaultOpt2);

			if (programList) {
				programList.forEach(prog => {
					let opt1 = document.createElement('option');
					opt1.value = prog.value;
					opt1.textContent = prog.text;
					programStudi1Select.appendChild(opt1);

					let opt2 = document.createElement('option');
					opt2.value = prog.value;
					opt2.textContent = prog.text;
					programStudi2Select.appendChild(opt2);
				});
			}
			// Reset selection
			programStudi1Select.value = '';
			programStudi2Select.value = '';
		}

		// Event listener untuk asal sekolah
		asalSekolahSelect.addEventListener('change', function() {
			const selectedValue = this.value;
			smkJenisSelect.value = '';
			smaJenisGroup.value = '';

			const smkJurusanLainnyaGroup = document.getElementById('smk-jurusan-lainnya-group');
			const smkJurusanLainnyaInput = document.getElementById('smk_jurusan_lainnya');
			if (smkJurusanLainnyaGroup) smkJurusanLainnyaGroup.style.display = 'none';
			if (smkJurusanLainnyaInput) {
				smkJurusanLainnyaInput.removeAttribute('required');
				smkJurusanLainnyaInput.value = '';
			}

			if (selectedValue === 'sma') {
				smkJenisGroup.style.display = 'none';
				smaJenisGroup.style.display = 'block';
				updateProgramStudiDouble(programStudiList.sma);
			} else if (selectedValue === 'smk') {
				smkJenisGroup.style.display = 'block';
				smaJenisGroup.style.display = 'none';
				updateProgramStudiDouble(null);
			} else {
				smkJenisGroup.style.display = 'none';
				smaJenisGroup.style.display = 'none';
				updateProgramStudiDouble(null);
			}
		});

		// Event listener untuk jenis SMK — gunakan mapping yang sudah didefinisikan di programStudiList
		smkJenisSelect.addEventListener('change', function() {
			const selectedValue = this.value;
			const list = programStudiList[selectedValue] || null;
			updateProgramStudiDouble(list);

			const smkJurusanLainnyaGroup = document.getElementById('smk-jurusan-lainnya-group');
			const smkJurusanLainnyaInput = document.getElementById('smk_jurusan_lainnya');
			if (selectedValue === 'smk_semua') {
				if (smkJurusanLainnyaGroup) smkJurusanLainnyaGroup.style.display = 'block';
				if (smkJurusanLainnyaInput) smkJurusanLainnyaInput.setAttribute('required', 'required');
			} else {
				if (smkJurusanLainnyaGroup) smkJurusanLainnyaGroup.style.display = 'none';
				if (smkJurusanLainnyaInput) {
					smkJurusanLainnyaInput.removeAttribute('required');
					smkJurusanLainnyaInput.value = '';
				}
			}
		});

		// Logic agar Program Studi 2 tidak bisa sama dengan Program Studi 1
		function syncProdi2Options() {
			const selected1 = programStudi1Select.value;
			for (let i = 0; i < programStudi2Select.options.length; i++) {
				let opt = programStudi2Select.options[i];
				if (opt.value !== '') {
					opt.disabled = (opt.value === selected1);
				}
			}
			// Jika prodi 2 yang dipilih sama dengan prodi 1, reset
			if (programStudi2Select.value === selected1) {
				programStudi2Select.value = '';
			}
		}

		function syncProdi1Options() {
			const selected2 = programStudi2Select.value;
			for (let i = 0; i < programStudi1Select.options.length; i++) {
				let opt = programStudi1Select.options[i];
				if (opt.value !== '') {
					opt.disabled = (opt.value === selected2);
				}
			}
			// Jika prodi 1 yang dipilih sama dengan prodi 2, reset
			if (programStudi1Select.value === selected2) {
				programStudi1Select.value = '';
			}
		}
		programStudi1Select.addEventListener('change', syncProdi2Options);
		programStudi2Select.addEventListener('change', syncProdi1Options);
		//batas pilih prodi
		// ========================================

		const API_URL = '../proxy_province.php'; // path ke PHP proxy
		const BENGKULU_CODE = '17'; // kode provinsi Bengkulu (di data wilayah.id)

		// Element form
		const asalSelect = document.getElementById('asal');

		const groupDalam = document.getElementById('group-dalam');
		const kabBklSelect = document.getElementById('kab_bkl');
		const kecBklSelect = document.getElementById('kec_bkl');

		const groupLuar = document.getElementById('group-luar');
		const provLuarSelect = document.getElementById('prov_luar');
		const kabLuarSelect = document.getElementById('kab_luar');
		const kecLuarSelect = document.getElementById('kec_luar');

		// Helper: kosongkan dropdown & isi opsi default
		function resetSelect(select, placeholder) {
			select.innerHTML = '';
			const opt = document.createElement('option');
			opt.value = '';
			opt.textContent = placeholder || '-- Pilih --';
			select.appendChild(opt);
		}

		// Helper: fetch JSON dari proxy wilayah.php
		function fetchWilayah(params) {
			const url = API_URL + '?' + new URLSearchParams(params).toString();
			return fetch(url).then(res => {
				if (!res.ok) {
					throw new Error('HTTP ' + res.status);
				}
				return res.json();
			});
		}

		// Event: asal daerah diubah
		asalSelect.addEventListener('change', () => {
			const value = asalSelect.value;

			if (value === 'dalam') {
				groupDalam.style.display = 'block';
				groupLuar.style.display = 'none';

				loadKabupatenBengkulu();
			} else if (value === 'luar') {
				groupDalam.style.display = 'none';
				groupLuar.style.display = 'block';

				loadProvincesLuarBengkulu();
			} else {
				groupDalam.style.display = 'none';
				groupLuar.style.display = 'none';
			}
		});

		// ======================
		// D A L A M  B E N G K U L U
		// ======================

		function loadKabupatenBengkulu() {
			resetSelect(kabBklSelect, '-- Pilih Kab/Kota --');
			resetSelect(kecBklSelect, '-- Pilih Kecamatan --');

			fetchWilayah({
					type: 'regencies',
					code: BENGKULU_CODE
				})
				.then(json => {
					if (!json.data) return;
					json.data.forEach(reg => {
						const opt = document.createElement('option');
						opt.value = reg.code; // misal "17.01"
						opt.textContent = reg.name;
						kabBklSelect.appendChild(opt);
					});
				})
				.catch(err => {
					console.error('Error load kabupaten Bengkulu:', err);
				});
		}

		kabBklSelect.addEventListener('change', () => {
			const regencyCode = kabBklSelect.value;
			resetSelect(kecBklSelect, '-- Pilih Kecamatan --');

			if (!regencyCode) return;

			fetchWilayah({
					type: 'districts',
					code: regencyCode
				})
				.then(json => {
					if (!json.data) return;
					json.data.forEach(dist => {
						const opt = document.createElement('option');
						opt.value = dist.code; // misal "17.01.01"
						opt.textContent = dist.name;
						kecBklSelect.appendChild(opt);
					});
				})
				.catch(err => {
					console.error('Error load kecamatan Bengkulu:', err);
				});
		});

		// ======================
		// L U A R  B E N G K U L U
		// ======================

		function loadProvincesLuarBengkulu() {
			resetSelect(provLuarSelect, '-- Pilih Provinsi --');
			resetSelect(kabLuarSelect, '-- Pilih Kab/Kota --');
			resetSelect(kecLuarSelect, '-- Pilih Kecamatan --');
			kabLuarSelect.disabled = true;
			kecLuarSelect.disabled = true;

			fetchWilayah({
					type: 'provinces'
				})
				.then(json => {
					if (!json.data) return;

					json.data
						.filter(p => p.code !== BENGKULU_CODE) // exclude Bengkulu
						.forEach(prov => {
							const opt = document.createElement('option');
							opt.value = prov.code; // misal "32"
							opt.textContent = prov.name;
							provLuarSelect.appendChild(opt);
						});
				})
				.catch(err => {
					console.error('Error load provinsi luar Bengkulu:', err);
				});
		}

		// Provinsi luar dipilih → load kab/kota
		provLuarSelect.addEventListener('change', () => {
			const provCode = provLuarSelect.value;
			resetSelect(kabLuarSelect, '-- Pilih Kab/Kota --');
			resetSelect(kecLuarSelect, '-- Pilih Kecamatan --');
			kabLuarSelect.disabled = true;
			kecLuarSelect.disabled = true;

			if (!provCode) return;

			fetchWilayah({
					type: 'regencies',
					code: provCode
				})
				.then(json => {
					if (!json.data) return;
					json.data.forEach(reg => {
						const opt = document.createElement('option');
						opt.value = reg.code; // misal "32.01"
						opt.textContent = reg.name;
						kabLuarSelect.appendChild(opt);
					});
					kabLuarSelect.disabled = false;
				})
				.catch(err => {
					console.error('Error load kabupaten luar:', err);
				});
		});

		// Kab/kota luar dipilih → load kecamatan
		kabLuarSelect.addEventListener('change', () => {
			const regencyCode = kabLuarSelect.value;
			resetSelect(kecLuarSelect, '-- Pilih Kecamatan --');
			kecLuarSelect.disabled = true;

			if (!regencyCode) return;

			fetchWilayah({
					type: 'districts',
					code: regencyCode
				})
				.then(json => {
					if (!json.data) return;
					json.data.forEach(dist => {
						const opt = document.createElement('option');
						opt.value = dist.code;
						opt.textContent = dist.name;
						kecLuarSelect.appendChild(opt);
					});
					kecLuarSelect.disabled = false;
				})
				.catch(err => {
					console.error('Error load kecamatan luar:', err);
				});
		});

		// -----------------------------------------------------------------
		// Gabungkan pilihan wilayah ke `daerah_asal` (read-only) sesuai
		// - jika 'dalam' : gabungkan kec + kab + "- Bengkulu"
		// - jika 'luar'   : gabungkan kec + kab + prov
		// -----------------------------------------------------------------
		const daerahAsalInput = document.getElementById('daerah_asal');

		function setDaerahAsal(text) {
			if (daerahAsalInput) daerahAsalInput.value = text || '';
		}

		function updateDaerahDalam() {
			const kabText = kabBklSelect.options[kabBklSelect.selectedIndex] ?
				kabBklSelect.options[kabBklSelect.selectedIndex].text :
				'';
			const kecText = kecBklSelect.options[kecBklSelect.selectedIndex] ?
				kecBklSelect.options[kecBklSelect.selectedIndex].text :
				'';

			if (kecText && kabText) {
				setDaerahAsal(kecText + ', ' + kabText + ' - Bengkulu');
			} else if (kabText) {
				setDaerahAsal(kabText + ' - Bengkulu');
			} else {
				setDaerahAsal('');
			}
		}

		function updateDaerahLuar() {
			const provText = provLuarSelect.options[provLuarSelect.selectedIndex] ?
				provLuarSelect.options[provLuarSelect.selectedIndex].text :
				'';
			const kabText = kabLuarSelect.options[kabLuarSelect.selectedIndex] ?
				kabLuarSelect.options[kabLuarSelect.selectedIndex].text :
				'';
			const kecText = kecLuarSelect.options[kecLuarSelect.selectedIndex] ?
				kecLuarSelect.options[kecLuarSelect.selectedIndex].text :
				'';

			if (kecText && kabText && provText) {
				setDaerahAsal(kecText + ', ' + kabText + ', ' + provText);
			} else if (kabText && provText) {
				setDaerahAsal(kabText + ', ' + provText);
			} else if (provText) {
				setDaerahAsal(provText);
			} else {
				setDaerahAsal('');
			}
		}

		// Wire listeners
		kabBklSelect.addEventListener('change', () => {
			updateDaerahDalam();
		});
		kecBklSelect.addEventListener('change', () => {
			updateDaerahDalam();
		});

		provLuarSelect.addEventListener('change', () => {
			// reset dependent selects when province changes
			updateDaerahLuar();
		});
		kabLuarSelect.addEventListener('change', () => {
			updateDaerahLuar();
		});
		kecLuarSelect.addEventListener('change', () => {
			updateDaerahLuar();
		});

		// Clear daerah_asal when asal selection changes
		asalSelect.addEventListener('change', () => {
			setDaerahAsal('');
		});
		
		// Hitung umur otomatis dan kunci seluruh formulir jika melewati batas usia.
		const birthDateInput = document.getElementById('tanggal_lahir');
		const ageOutput = document.getElementById('umur');
		const ageLimitNotice = document.getElementById('age-limit-notice');
		const registrationForm = document.querySelector('.f1');

		function setAgeLimitBlocked(blocked, age) {
			registrationForm.classList.toggle('age-limit-exceeded', blocked);
			registrationForm.setAttribute('aria-disabled', blocked ? 'true' : 'false');
			ageLimitNotice.hidden = !blocked;
			ageLimitNotice.textContent = blocked
				? 'Usia Anda ' + age + ' tahun. Batas usia pendaftar maksimal 25 tahun, sehingga seluruh formulir dinonaktifkan.'
				: '';
			registrationForm.querySelectorAll('fieldset').forEach(function(fieldset) {
				fieldset.disabled = blocked;
			});
			registrationForm.querySelectorAll('.f1-step').forEach(function(step) {
				step.setAttribute('aria-disabled', blocked ? 'true' : 'false');
				step.setAttribute('tabindex', blocked ? '-1' : '0');
			});
			if (blocked) closeSchoolSuggestions();
		}

		function updateAgeEligibility() {
			if (!birthDateInput.value) {
				ageOutput.value = '';
				setAgeLimitBlocked(false, 0);
				return;
			}

			const birthDate = new Date(birthDateInput.value + 'T00:00:00');
			const today = new Date();
			today.setHours(0, 0, 0, 0);
			if (Number.isNaN(birthDate.getTime()) || birthDate > today) {
				ageOutput.value = '';
				setAgeLimitBlocked(false, 0);
				return;
			}

			let age = today.getFullYear() - birthDate.getFullYear();
			const monthDifference = today.getMonth() - birthDate.getMonth();
			if (monthDifference < 0 || (monthDifference === 0 && today.getDate() < birthDate.getDate())) age--;
			ageOutput.value = age + ' tahun';
			setAgeLimitBlocked(age > 25, age);
		}

		birthDateInput.addEventListener('input', updateAgeEligibility);
		birthDateInput.addEventListener('change', updateAgeEligibility);
		}
	</script>
		</body>

</html>
