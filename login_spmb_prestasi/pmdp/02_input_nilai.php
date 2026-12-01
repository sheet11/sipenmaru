<?php
include "01_nav.php";
include "../assets/js/date.php";
error_reporting(0);
?>

<!-- PERINGATAN -->
<div id="modalPeringatan" class="grade-entry-warning" role="presentation">
    <section class="grade-entry-warning-card" role="dialog" aria-modal="true" aria-labelledby="grade-entry-warning-title" aria-describedby="grade-entry-warning-description">
        <div class="grade-entry-warning-heading">
            <span class="grade-entry-warning-icon"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i></span>
            <div>
                <span>Informasi penting</span>
                <h3 id="grade-entry-warning-title">Sebelum Mengisi Nilai</h3>
            </div>
        </div>
        <p id="grade-entry-warning-description" class="grade-entry-warning-intro">Harap perhatikan panduan berikut sebelum melanjutkan:</p>
        <ol class="grade-entry-warning-list">
            <li>Konversikan nilai skala 1–4 ke skala 1–100.</li>
            <li>Nilai semester <strong>Kurikulum 2013 (K13)</strong> harus dikonversi menjadi nilai tunggal.</li>
            <li>Apabila terdapat mata pelajaran yang tidak tercantum atau tidak tersedia pada semester tertentu, kolom nilai diisi dengan angka <strong>0 (nol)</strong>.</li>
            <li>Khusus bagi calon mahasiswa yang pada semester 5 hanya memiliki nilai sumatif, seluruh mata pelajaran diisi menggunakan nilai yang sama sesuai dengan nilai sumatif yang tercantum pada rapor.</li>
            <li>Pastikan tidak ada semester yang terduplikasi.</li>
            <li><strong>Raport asli dibawa</strong> saat mengumpulkan berkas.</li>
            <li><strong>Periksa kembali</strong> semua nilai sebelum menekan tombol Simpan.</li>
        </ol>
        <div class="grade-entry-warning-actions">
            <button type="button" onclick="tutupModal()" class="btn btn-success btn-lg">
                <i class="fa fa-check" aria-hidden="true"></i> Saya Mengerti, Lanjutkan
            </button>
        </div>
    </section>
</div>

<div id="page-wrapper" class="grade-input-page-blocked">
	<div id="page-inner" class="grade-input-card">
	<div class="container-fluid grade-input-form-container">
		<form method="post" action="" class="grade-input-form">
			<header class="grade-input-heading">
				<div>
					<span class="grade-input-eyebrow">Formulir nilai</span>
					<h2>Tambah Data Nilai</h2>
					<p>Isi nilai pengetahuan untuk setiap mata pelajaran.</p>
				</div>
				<div class="grade-input-semester">
					<label for="grade-semester">Semester</label>
					<select id="grade-semester" name="semester" class="form-control" required="yes">
						<option value="">Pilih semester</option>
						<option value="1">Semester 1</option>
						<option value="2">Semester 2</option>
						<option value="3">Semester 3</option>
						<option value="4">Semester 4</option>
						<option value="5">Semester 5</option>
					</select>
				</div>
			</header>

			<div class="grade-input-section-heading">
				<div><h3>Nilai Pengetahuan</h3></div>
				<span class="grade-input-count">17 mata pelajaran</span>
			</div>
			<div class="grade-subject-grid">
				<div class="grade-subject-card"><label for="grade-agama">Pendidikan Agama</label><div class="grade-score-control"><input id="grade-agama" type="number" name="peng_agama" required="yes" class="form-control nilai60" min="0" max="100" step="1" inputmode="numeric" required><span>/ 100</span></div></div>
				<div class="grade-subject-card"><label for="grade-kewarganegaraan">Kewarganegaraan</label><div class="grade-score-control"><input id="grade-kewarganegaraan" type="number" name="peng_kewarganegaraan" required="yes" class="form-control nilai60" min="0" max="100" step="1" inputmode="numeric" required><span>/ 100</span></div></div>
				<div class="grade-subject-card"><label for="grade-bahasa-indonesia">Bahasa Indonesia</label><div class="grade-score-control"><input id="grade-bahasa-indonesia" type="number" name="peng_bahasa_indonesia" required="yes" class="form-control nilai60" min="0" max="100" step="1" inputmode="numeric" required><span>/ 100</span></div></div>
				<div class="grade-subject-card"><label for="grade-bahasa-inggris">Bahasa Inggris</label><div class="grade-score-control"><input id="grade-bahasa-inggris" type="number" name="peng_bahasa_inggris" required="yes" class="form-control nilai60" min="0" max="100" step="1" inputmode="numeric" required><span>/ 100</span></div></div>
				<div class="grade-subject-card"><label for="grade-matematika">Matematika Wajib</label><div class="grade-score-control"><input id="grade-matematika" type="number" name="peng_matematika" required="yes" class="form-control nilai60" min="0" max="100" step="1" inputmode="numeric" required><span>/ 100</span></div></div>
				<div class="grade-subject-card"><label for="grade-fisika">Fisika</label><div class="grade-score-control"><input id="grade-fisika" type="number" name="peng_fisika" required="yes" class="form-control nilai60" min="0" max="100" step="1" inputmode="numeric" required><span>/ 100</span></div></div>
				<div class="grade-subject-card"><label for="grade-biologi">Biologi</label><div class="grade-score-control"><input id="grade-biologi" type="number" name="peng_biologi" required="yes" class="form-control nilai60" min="0" max="100" step="1" inputmode="numeric" required><span>/ 100</span></div></div>
				<div class="grade-subject-card"><label for="grade-kimia">Kimia</label><div class="grade-score-control"><input id="grade-kimia" type="number" name="peng_kimia" required="yes" class="form-control nilai60" min="0" max="100" step="1" inputmode="numeric" required><span>/ 100</span></div></div>
				<div class="grade-subject-card"><label for="grade-sejarah">Sejarah</label><div class="grade-score-control"><input id="grade-sejarah" type="number" name="peng_sejarah" required="yes" class="form-control nilai60" min="0" max="100" step="1" inputmode="numeric" required><span>/ 100</span></div></div>
				<div class="grade-subject-card"><label for="grade-geografi">Geografi</label><div class="grade-score-control"><input id="grade-geografi" type="number" name="peng_geografi" required="yes" class="form-control nilai60" min="0" max="100" step="1" inputmode="numeric" required><span>/ 100</span></div></div>
				<div class="grade-subject-card"><label for="grade-ekonomi">Ekonomi</label><div class="grade-score-control"><input id="grade-ekonomi" type="number" name="peng_ekonomi" required="yes" class="form-control nilai60" min="0" max="100" step="1" inputmode="numeric" required><span>/ 100</span></div></div>
				<div class="grade-subject-card"><label for="grade-sosiologi">Sosiologi</label><div class="grade-score-control"><input id="grade-sosiologi" type="number" name="peng_sosiologi" required="yes" class="form-control nilai60" min="0" max="100" step="1" inputmode="numeric" required><span>/ 100</span></div></div>
				<div class="grade-subject-card"><label for="grade-seni">Seni Budaya</label><div class="grade-score-control"><input id="grade-seni" type="number" name="peng_senibudaya" required="yes" class="form-control nilai60" min="0" max="100" step="1" inputmode="numeric" required><span>/ 100</span></div></div>
				<div class="grade-subject-card"><label for="grade-jasmani">Pendidikan Jasmani</label><div class="grade-score-control"><input id="grade-jasmani" type="number" name="peng_pend_jasmani" required="yes" class="form-control nilai60" min="0" max="100" step="1" inputmode="numeric" required><span>/ 100</span></div></div>
				<div class="grade-subject-card"><label for="grade-ti">Teknologi Informasi</label><div class="grade-score-control"><input id="grade-ti" type="number" name="peng_teknologi_informasi" required="yes" class="form-control nilai60" min="0" max="100" step="1" inputmode="numeric" required><span>/ 100</span></div></div>
				<div class="grade-subject-card"><label for="grade-keterampilan">Keterampilan / Bhs Asing</label><div class="grade-score-control"><input id="grade-keterampilan" type="number" name="peng_keterampilan" required="yes" class="form-control nilai60" min="0" max="100" step="1" inputmode="numeric" required><span>/ 100</span></div></div>
				<div class="grade-subject-card"><label for="grade-mulok">Muatan Lokal</label><div class="grade-score-control"><input id="grade-mulok" type="number" name="peng_mulok" required="yes" class="form-control nilai60" min="0" max="100" step="1" inputmode="numeric" required><span>/ 100</span></div></div>
			</div>
			<div class="grade-input-actions">
				<a href="02_lihat_nilai.php" class="btn grade-action-secondary"><i class="fa fa-arrow-left" aria-hidden="true"></i> Kembali</a>
				<button type="submit" name="submit" class="btn btn-success"><i class="fa fa-save" aria-hidden="true"></i> Simpan Nilai</button>
			</div>
		</form>

	</div>
	</div>
</div>

<?php
include "../config/koneksi.php";

if (isset($_POST['submit'])) {
	$query = mysqli_query($kon, "insert into tb_nilai(semester, peng_agama, peng_kewarganegaraan, peng_bahasa_indonesia, peng_bahasa_inggris, peng_matematika, peng_fisika, peng_biologi, peng_kimia, peng_sejarah, peng_geografi, peng_ekonomi, peng_sosiologi, peng_senibudaya, peng_pend_jasmani, peng_teknologi_informasi, peng_keterampilan, peng_mulok, prak_agama, prak_kewarganegaraan, prak_bahasa_indonesia, prak_bahasa_inggris, prak_matematika, prak_fisika, prak_biologi, prak_kimia, prak_sejarah, prak_geografi, prak_ekonomi, prak_sosiologi, prak_senibudaya, prak_pend_jasmani, prak_teknologi_informasi, prak_keterampilan, prak_mulok, username)
									values('$_POST[semester]','$_POST[peng_agama]','$_POST[peng_kewarganegaraan]','$_POST[peng_bahasa_indonesia]','$_POST[peng_bahasa_inggris]','$_POST[peng_matematika]','$_POST[peng_fisika]','$_POST[peng_biologi]','$_POST[peng_kimia]','$_POST[peng_sejarah]','$_POST[peng_geografi]','$_POST[peng_ekonomi]','$_POST[peng_sosiologi]','$_POST[peng_senibudaya]','$_POST[peng_pend_jasmani]','$_POST[peng_teknologi_informasi]','$_POST[peng_keterampilan]','$_POST[peng_mulok]','$_POST[prak_agama]','$_POST[prak_kewarganegaraan]','$_POST[prak_bahasa_indonesia]','$_POST[prak_bahasa_inggris]','$_POST[prak_matematika]','$_POST[prak_fisika]','$_POST[prak_biologi]','$_POST[prak_kimia]','$_POST[prak_sejarah]','$_POST[prak_geografi]','$_POST[prak_ekonomi]','$_POST[prak_sosiologi]','$_POST[prak_senibudaya]','$_POST[prak_pend_jasmani]','$_POST[prak_teknologi_informasi]','$_POST[prak_keterampilan]','$_POST[prak_mulok]','$_SESSION[username]')");
	if ($query) {
		echo "<script>alert('Data Berhasil di Simpan');window.location='02_lihat_nilai.php'</script>";
	} else {
		echo "<script>alert('Data Gagal di Simpan');window.location='02_lihat_nilai.php'</script>";
	}
}
?>

<script>
// Fungsi untuk menutup modal
function tutupModal() {
    const modal = document.getElementById('modalPeringatan');
    const pageWrapper = document.getElementById('page-wrapper');
    
    // Sembunyikan modal dengan animasi
    modal.classList.add('is-closing');
    
    setTimeout(function() {
        modal.style.display = 'none';
        
        // Aktifkan form
        pageWrapper.classList.remove('grade-input-page-blocked');
    }, 300);
}

// Validasi nilai input
const nilaiInputs = document.querySelectorAll('input.nilai60');

nilaiInputs.forEach(function(input) {
    input.addEventListener('input', function() {
        const str = this.value; // nilai dalam bentuk string
        const val = parseFloat(str); // nilai dalam bentuk angka

        // Jika kosong, jangan beri error dulu
        if (str === '') {
            this.setCustomValidity('');
            return;
        }

        // 00, 000, dst: tidak boleh
        if (/^0{2,}$/.test(str)) {
            this.setCustomValidity('Format tidak valid. Gunakan 0 (satu digit) jika mata pelajaran tidak ada di rapor.');
            this.reportValidity();
            return;
        }

        // 0 (satu digit) diperbolehkan
        if (str === '0') {
            this.setCustomValidity('');
            return;
        }

        // 1–74 tidak boleh
        if (!isNaN(val) && val < 75) {
            this.setCustomValidity('Nilai tidak boleh di bawah 75, kecuali 0 jika mata pelajaran tidak ada di rapor.');
            this.reportValidity();
        } else {
            // 75 ke atas aman
            this.setCustomValidity('');
        }
    });
});
</script>

</body>

</html>
