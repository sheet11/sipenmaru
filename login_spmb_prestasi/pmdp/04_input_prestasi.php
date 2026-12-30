<?php
include "01_nav.php";
error_reporting(0);
include "../config/koneksi.php";
?>

<!-- TAMBAHKAN SWEETALERT2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function prestigeAlertClasses(confirmButton) {
    var classes = {
        popup: 'portal-swal-popup',
        title: 'portal-swal-title',
        htmlContainer: 'portal-swal-content'
    };
    if (confirmButton) classes.confirmButton = confirmButton;
    return classes;
}
</script>

<!-- NOTIFIKASI SETELAH SIMPAN -->
<?php if (isset($_GET['status'])): ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    <?php if ($_GET['status'] == 'success'): ?>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil Disimpan!',
            iconColor: '#176b57',
            html: '<div class="upload-warning-content"><p>Data prestasi berhasil ditambahkan.</p><p>Pilih tombol di bawah untuk melihat daftar prestasi Anda.</p></div>',
            confirmButtonText: '<i class="fa fa-check"></i> Lihat Daftar Prestasi',
            allowOutsideClick: false,
            allowEscapeKey: false,
            customClass: prestigeAlertClasses('portal-swal-confirm'),
            buttonsStyling: false
        }).then(() => {
            window.location.href = '04_upload_prestasi.php';
        });
    <?php elseif ($_GET['status'] == 'upload_error'): ?>
        Swal.fire({
            icon: 'error',
            title: 'Gagal Upload File!',
            iconColor: '#b7424c',
            text: 'Data gagal disimpan karena error saat upload file. Silakan coba lagi.',
            confirmButtonText: 'Mengerti',
            customClass: prestigeAlertClasses('portal-swal-danger'),
            buttonsStyling: false
        }).then(() => {
            window.history.replaceState({}, document.title, '04_input_prestasi.php');
        });
    <?php endif; ?>
});
</script>
<?php endif; ?>

<div id="page-wrapper">
    <div id="page-inner">
        <h2>Tambah Data Prestasi</h2>
        <h5>Lengkapi informasi prestasi dan unggah bukti pendukung.</h5>
        <hr>
        <section class="prestasi-form-card">
            <form method="post" enctype="multipart/form-data" action="04_proses_input_prestasi.php" id="formPrestasi" class="prestasi-entry-form">

                <!-- KATEGORI PRESTASI -->
                <div class="form-group col-md-6">
                    <label>Jenis Prestasi <span class="text-danger">*</span></label>
                    <select class="form-control" id="prestasi" name="prestasi" onchange="ubahForm()" required>
                        <option value="" disabled selected>-- Pilih --</option>
                        <option value="akademik">Prestasi Akademik (Juara Kelas)</option>
                        <option value="non_akademik">Prestasi Non Akademik (bidang seni, olahraga, ilmiah, dan kepramukaan)</option>
                        <option value="penghargaan">Penghargaan Non Akademik (Keagamaan, Paskibraka, dan Kepengurusan Organisasi Siswa)</option>
                    </select>
                </div>

                <div class="form-group col-md-6" id="subjenisContainer" style="display:none;">
                    <label>Jenis Penghargaan <span class="text-danger">*</span></label>
                    <select class="form-control" id="subjenis" name="subjenis" onchange="ubahForm()">
                        <option value="" disabled selected>-- Pilih Jenis Penghargaan --</option>
                        <option value="Tahfiz">Tahfidz</option>
                        <option value="Paskibraka">Paskibraka</option>
                        <option value="Pengurus Organisasi">Pengurus Organisasi Siswa</option>
                    </select>
                </div>

                <div class="form-group col-md-6" id="bidangContainer" style="display:none;">
                    <label>Bidang <span class="text-danger">*</span></label>
                    <select class="form-control" id="bidang" name="bidang">
                        <option value="" disabled selected>-- Pilih Bidang --</option>
                        <option value="Bidang Seni">Bidang Seni</option>
                        <option value="Bidang Olahraga">Bidang Olahraga</option>
                        <option value="Bidang Ilmiah">Bidang Ilmiah</option>
                        <option value="Bidang Kepramukaan">Bidang Kepramukaan</option>
                    </select>
                </div>

                <!-- KETERANGAN -->
                <div class="form-group col-md-6" id="containerKeterangan" style="display:none;">
                    <label>Keterangan <span class="text-danger">*</span></label>
                    <select class="form-control" name="ket" id="ketSelect"></select>
                </div>

                <!-- NAMA PRESTASI (hanya Akademik & Non Akademik) -->
                <div class="form-group col-md-6" id="namaPrestasiContainer" style="display:none;">
                    <label><span id="namaPrestasiLabel">Nama Prestasi</span> <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="nama" id="namaPrestasiInput" placeholder="Contoh: Lomba Matematika">
                </div>

                <!-- TINGKAT PRESTASI -->
                <div class="form-group col-md-6" id="tingkatContainer" style="display:none;">
    <label><span id="tingkatLabel">Tingkat Prestasi</span> <span class="text-danger">*</span></label>
                    <select class="form-control" name="tingkat" id="tingkatSelect">
        <option value="" disabled selected hidden>Tingkat Prestasi</option>
        <option value="4">Kabupaten/Kota</option>
        <option value="3">Regional/Provinsi</option>
        <option value="2">Nasional</option>
        <option value="1">Internasional</option>
        <option value="6">Kecamatan</option>
        <option value="7">Sekolah</option>
    </select>
</div>

                <!-- BUKTI -->
                <div class="form-group col-md-6" id="buktiContainer" style="display:none;">
                    <label><span id="buktiLabel">Bukti Prestasi</span> <span class="text-danger">*</span></label>
                    <input type="file" name="bukti" id="fileBukti" class="form-control" accept="image/*">
                    <small class="text-danger">Ukuran Gambar tidak boleh melebihi 500kb dan Format (.jpg/.png/.jpeg)</small>
                </div>

                <!-- TANGGAL -->
                <div class="form-group col-md-6" id="tanggalContainer" style="display:none;">
                    <label>Tanggal Sertifikat <span class="text-danger">*</span></label>
                    <input type="date" name="tgl" id="tanggalSertifikat" class="form-control">
                </div>

                <!-- TOMBOL (DITENGAHKAN) -->
                <div class="form-group col-md-12 prestasi-form-actions">
                    <button class="btn btn-lg btn-success" name="simpan" type="submit">
                        <i class="fa fa-save"></i> Simpan
                    </button>
                    <a href="04_upload_prestasi.php" class="btn grade-action-secondary"><i class="fa fa-arrow-left" aria-hidden="true"></i> Kembali</a>
                </div>

            </form>
        </section>
    </div>
</div>

<!-- SCRIPT DINAMIS -->
<script>
function ubahFormLegacy() {
    const prestasi = document.getElementById("prestasi").value;

    const ketContainer = document.getElementById("containerKeterangan");
    const namaContainer = document.getElementById("namaPrestasiContainer");
    const tingkatContainer = document.getElementById("tingkatContainer");
    const bahasaContainer = document.getElementById("bahasaContainer");
    const levelBahasaContainer = document.getElementById("levelBahasaContainer");

    const namaInput = document.getElementById("namaPrestasiInput");
    const tingkatSelect = document.getElementById("tingkatSelect");
    document.getElementById("namaPrestasiLabel").textContent = prestasi === "Pengurus Organisasi" ? "Nama Organisasi" : "Nama Prestasi";
    document.getElementById("namaPrestasiInput").placeholder = prestasi === "Pengurus Organisasi" ? "Contoh: OSIS, BEM, atau organisasi lainnya" : "Contoh: Lomba Matematika";
    document.getElementById("buktiLabel").textContent = prestasi === "Pengurus Organisasi" ? "Bukti" : "Bukti Prestasi";
    document.getElementById("tingkatLabel").textContent = prestasi === "Pengurus Organisasi" ? "Tingkat" : "Tingkat Prestasi";

    // Prestasi non akademik hanya memakai tingkat kabupaten/kota sampai internasional.
    const semuaTingkat = [
        ["1", "Internasional"],
        ["2", "Nasional"],
        ["3", "Regional"],
        ["4", "Provinsi"],
        ["5", "Kabupaten/Kota"],
        ["6", "Kecamatan"],
        ["7", "Sekolah"]
    ];
    const tingkatPengurusOrganisasi = [
        ["7", "Sekolah"],
        ["5", "Kabupaten/Kota"],
        ["4", "Provinsi"],
        ["2", "Nasional"]
    ];
    const tingkatPaskibraka = [
        ["5", "Kab/Kota"],
        ["4", "Provinsi"],
        ["2", "Nasional"]
    ];
    const tingkatTersedia = prestasi === "Prestasi Non Akademik"
        ? semuaTingkat.slice(0, 5)
        : (prestasi === "Pengurus Organisasi"
            ? tingkatPengurusOrganisasi
            : (prestasi === "Paskibraka" ? tingkatPaskibraka : semuaTingkat));
    tingkatSelect.innerHTML = '<option value="" disabled selected>Tingkat Prestasi</option>' + tingkatTersedia
        .map(([value, label]) => `<option value="${value}">${label}</option>`)
        .join("");

    // Reset semua container bahasa
    bahasaContainer.style.display = "none";
    bahasaContainer.innerHTML = "";
    levelBahasaContainer.style.display = "none";
    levelBahasaContainer.innerHTML = "";

    // Default state
    namaContainer.style.display = "none";
    tingkatContainer.style.display = "block";
    tingkatSelect.required = true;
    if (namaInput) namaInput.required = false;

    // PENTING: Reset keterangan container dengan innerHTML kosong dulu
    ketContainer.innerHTML = "";
    ketContainer.style.display = "block";

    // Kemudian isi dengan konten baru
    if (prestasi === "Paskibraka") {
        // Paskibraka: SEMBUNYIKAN keterangan, tampilkan tingkat
        ketContainer.style.display = "none";
        namaContainer.style.display = "none";
        tingkatContainer.style.display = "block";
        tingkatSelect.required = true;
    }
    else if (prestasi === "Tahfiz") {
        // Tahfiz: pilih jumlah Juz
        ketContainer.style.display = "block";
        ketContainer.innerHTML = `
            <label>Juz <span class="text-danger">*</span></label>
            <select class="form-control" name="ket" id="ketJuz" required>
                <option value="" disabled selected>-- Pilih Jumlah Juz --</option>
                <option value="1 juz">1 Juz</option>
                <option value="2 juz">2 Juz</option>
                <option value="3-5 juz">3-5 Juz</option>
                <option value=">5 juz">&gt;5 juz</option>
            </select>
        `;
        namaContainer.style.display = "none";
        tingkatContainer.style.display = "none";
        tingkatSelect.required = false;
    }
    else if (prestasi === "Prestasi Akademik (Juara Kelas)") {
        // Juara Kelas
        ketContainer.style.display = "block";
        ketContainer.innerHTML = `
            <label>Keterangan <span class="text-danger">*</span></label>
            <select class="form-control" name="ket" id="ketJuaraKelas" required>
                <option value="" disabled selected>Pilih Juara</option>
                <option value="Juara 1">Juara 1</option>
                <option value="Juara 2">Juara 2</option>
                <option value="Juara 3">Juara 3</option>
                <option value="Juara Umum">Juara Umum</option>
            </select>
        `;
        namaContainer.style.display = "none";
        tingkatContainer.style.display = "none";
        tingkatSelect.required = false;
    }
    else if (prestasi === "Prestasi Akademik" || prestasi === "Prestasi Non Akademik" || prestasi === "Pengurus Organisasi") {
        // Prestasi akademik, non akademik, dan pengurus organisasi
        ketContainer.style.display = "block";
        ketContainer.innerHTML = prestasi === "Pengurus Organisasi" ? `
            <label>Keterangan <span class="text-danger">*</span></label>
            <select class="form-control" name="ket" id="ketOrganisasi" required>
                <option value="" disabled selected>Pilih Jabatan</option>
                <option value="Ketua">Ketua</option>
                <option value="Wakil Ketua">Wakil Ketua</option>
                <option value="Sekretaris">Sekretaris</option>
                <option value="Bendahara">Bendahara</option>
            </select>
        ` : `
            <label>Keterangan <span class="text-danger">*</span></label>
            <select class="form-control" name="ket" id="ketDefault" required>
                <option value="" disabled selected>Pilih Juara</option>
                <option value="Juara 1">Juara 1</option>
                <option value="Juara 2">Juara 2</option>
                <option value="Juara 3">Juara 3</option>
            </select>
        `;
        namaContainer.style.display = "block";
        tingkatContainer.style.display = "block";
        tingkatSelect.required = true;
        if (namaInput) namaInput.required = true;
    }
    else if (prestasi === "Kemampuan Berbahasa Asing") {
        // Bahasa Asing: SEMBUNYIKAN keterangan default
        ketContainer.style.display = "none";
        namaContainer.style.display = "none";
        tingkatContainer.style.display = "none";
        tingkatSelect.required = false;

        // Tampilkan pilihan bahasa
        bahasaContainer.style.display = "block";
        bahasaContainer.innerHTML = `
            <label>Pilih Bahasa <span class="text-danger">*</span></label>
            <select class="form-control" id="bahasa" name="bahasa" onchange="ubahLevelBahasa()" required>
                <option value="" disabled selected>-- Pilih Bahasa --</option>
                <option value="Inggris">Inggris</option>
                <option value="Jerman">Jerman</option>
                <option value="Jepang">Jepang</option>
            </select>
        `;
    }
    else {
        // Default: tampilkan keterangan juara
        ketContainer.style.display = "block";
        ketContainer.innerHTML = `
            <label>Keterangan <span class="text-danger">*</span></label>
            <select class="form-control" name="ket" id="ketDefault" required>
                <option value="" disabled selected>Pilih Juara</option>
                <option value="Juara 1">Juara 1</option>
                <option value="Juara 2">Juara 2</option>
                <option value="Juara 3">Juara 3</option>
            </select>
        `;
    }
}

function ubahLevelBahasa() {
    const bahasaSel = document.getElementById("bahasa");
    const bahasa = bahasaSel ? bahasaSel.value : "";
    const levelContainer = document.getElementById("levelBahasaContainer");

    // Reset
    levelContainer.style.display = "none";
    levelContainer.innerHTML = "";

    if (!bahasa) return;

    levelContainer.style.display = "block";

    if (bahasa === "Inggris") {
        levelContainer.innerHTML = `
            <label>Nilai TOEFL <span class="text-danger">*</span></label>
            <input type="number" class="form-control" name="ket" placeholder="Masukkan skor TOEFL" required min="0">
            <small class="text-danger">Contoh: 450 untuk KI minimal skor 400</small>
        `;
    }
    else if (bahasa === "Jerman") {
        levelContainer.innerHTML = `
            <label>Level Bahasa Jerman <span class="text-danger">*</span></label>
            <select class="form-control" name="ket" required>
                <option value="" disabled selected>-- Pilih Level --</option>
                <option value="A1">A1</option>
                <option value="A2">A2</option>
                <option value="B1">B1</option>
                <option value="B2">B2</option>
                <option value="C1">C1</option>
                <option value="C2">C2</option>
            </select>
        `;
    }
    else if (bahasa === "Jepang") {
        levelContainer.innerHTML = `
            <label>Level Bahasa Jepang <span class="text-danger">*</span></label>
            <select class="form-control" name="ket" required>
                <option value="" disabled selected>-- Pilih Level --</option>
                <option value="N5">N5</option>
                <option value="N4">N4</option>
                <option value="N3">N3</option>
                <option value="N2">N2</option>
                <option value="N1">N1</option>
            </select>
        `;
    }
}

function ubahForm() {
    const kategori = document.getElementById('prestasi').value;
    const subjenis = document.getElementById('subjenis').value;
    const isPenghargaan = kategori === 'penghargaan';
    const isNonAkademik = kategori === 'non_akademik';
    const isAkademik = kategori === 'akademik';
    const jenisPenghargaan = isPenghargaan ? subjenis : '';
    const isOrganisasi = jenisPenghargaan === 'Pengurus Organisasi';
    const isTahfiz = jenisPenghargaan === 'Tahfiz';
    const isPaskibraka = jenisPenghargaan === 'Paskibraka';
    const subjenisContainer = document.getElementById('subjenisContainer');
    const bidangContainer = document.getElementById('bidangContainer');
    const ketContainer = document.getElementById('containerKeterangan');
    const namaContainer = document.getElementById('namaPrestasiContainer');
    const tingkatContainer = document.getElementById('tingkatContainer');
    const buktiContainer = document.getElementById('buktiContainer');
    const tanggalContainer = document.getElementById('tanggalContainer');
    const ketSelect = document.getElementById('ketSelect');
    const bidangSelect = document.getElementById('bidang');
    const namaInput = document.getElementById('namaPrestasiInput');
    const tingkatSelect = document.getElementById('tingkatSelect');
    const fileInput = document.getElementById('fileBukti');
    const tanggalInput = document.getElementById('tanggalSertifikat');
    const showDetails = isAkademik || isNonAkademik || (isPenghargaan && !!subjenis);

    subjenisContainer.style.display = isPenghargaan ? '' : 'none';
    document.getElementById('subjenis').required = isPenghargaan;
    bidangContainer.style.display = isNonAkademik ? '' : 'none';
    bidangSelect.required = isNonAkademik;
    ketContainer.style.display = 'none';
    namaContainer.style.display = 'none';
    tingkatContainer.style.display = 'none';
    buktiContainer.style.display = showDetails ? '' : 'none';
    tanggalContainer.style.display = showDetails ? '' : 'none';
    ketSelect.required = false;
    namaInput.required = false;
    tingkatSelect.required = false;
    fileInput.required = showDetails;
    tanggalInput.required = showDetails;
    ketContainer.querySelector('label').innerHTML = 'Keterangan <span class="text-danger">*</span>';

    document.getElementById('namaPrestasiLabel').textContent = isOrganisasi ? 'Nama Organisasi' : 'Nama Prestasi';
    document.getElementById('namaPrestasiInput').placeholder = isOrganisasi ? 'Contoh: OSIS, BEM, atau organisasi lainnya' : 'Contoh: Nama lomba/prestasi';
    document.getElementById('buktiLabel').textContent = isOrganisasi ? 'Bukti' : 'Bukti Prestasi';
    document.getElementById('tingkatLabel').textContent = isOrganisasi ? 'Tingkat' : 'Tingkat Prestasi';

    if (isAkademik) {
        ketContainer.style.display = '';
        ketSelect.innerHTML = '<option value="" disabled selected>Pilih Juara</option>' +
            '<option value="Juara 1">Juara I</option>' +
            '<option value="Juara 2">Juara II</option>' +
            '<option value="Juara 3">Juara III</option>' +
            '<option value="Juara Umum">Juara Umum</option>';
        ketSelect.required = true;
    } else if (isNonAkademik) {
        ketContainer.style.display = '';
        ketSelect.innerHTML = '<option value="" disabled selected>Pilih Juara</option>' +
            '<option value="Juara 1">Juara I</option>' +
            '<option value="Juara 2">Juara II</option>' +
            '<option value="Juara 3">Juara III</option>';
        namaContainer.style.display = '';
        namaInput.required = true;
        tingkatContainer.style.display = '';
        tingkatSelect.innerHTML = '<option value="" disabled selected>Pilih Tingkat</option>' +
            '<option value="4">Kabupaten/Kota</option>' +
            '<option value="3">Regional/Provinsi</option>' +
            '<option value="2">Nasional</option>' +
            '<option value="1">Internasional</option>';
        tingkatSelect.required = true;
        ketSelect.required = true;
    } else if (isTahfiz) {
        ketContainer.style.display = '';
        ketContainer.querySelector('label').innerHTML = 'Juz <span class="text-danger">*</span>';
        ketSelect.innerHTML = '<option value="" disabled selected>Pilih Jumlah Juz</option>' +
            '<option value="1 juz">1 Juz</option><option value="2 juz">2 Juz</option>' +
            '<option value="3-5 juz">3-5 Juz</option>' +
            '<option value=">5 juz">&gt;5 juz</option>';
        ketSelect.required = true;
    } else if (isPaskibraka) {
        tingkatContainer.style.display = '';
        tingkatSelect.innerHTML = '<option value="" disabled selected>Pilih Tingkat</option>' +
            '<option value="7">Sekolah</option><option value="5">Kabupaten/Kota</option>' +
            '<option value="4">Provinsi</option><option value="2">Nasional</option>';
        tingkatSelect.required = true;
    } else if (isOrganisasi) {
        ketContainer.style.display = '';
        ketContainer.querySelector('label').innerHTML = 'Jabatan <span class="text-danger">*</span>';
        ketSelect.innerHTML = '<option value="" disabled selected>Pilih Jabatan</option>' +
            '<option value="Ketua">Ketua</option><option value="Wakil Ketua">Wakil Ketua</option>' +
            '<option value="Sekretaris">Sekretaris</option><option value="Bendahara">Bendahara</option>';
        ketSelect.required = true;
        namaContainer.style.display = '';
        namaInput.required = true;
        tingkatContainer.style.display = '';
        tingkatSelect.innerHTML = '<option value="" disabled selected>Pilih Tingkat</option>' +
            '<option value="7">Sekolah</option><option value="5">Kabupaten/Kota</option>' +
            '<option value="4">Provinsi</option><option value="2">Nasional</option>';
        tingkatSelect.required = true;
    } else {
    }
}

ubahForm();

// VALIDASI FILE SEBELUM SUBMIT
document.getElementById('formPrestasi').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const fileInput = document.getElementById('fileBukti');
    const file = fileInput.files[0];
    
    if (!file) {
        Swal.fire({
            icon: 'error',
            iconColor: '#b7424c',
            title: 'File Tidak Dipilih!',
            text: 'Silakan pilih file bukti prestasi',
            confirmButtonText: 'Mengerti',
            customClass: prestigeAlertClasses('portal-swal-danger'),
            buttonsStyling: false
        });
        return false;
    }
    
    // Validasi ukuran file (500KB = 512000 bytes)
    const maxSize = 512000;
    if (file.size > maxSize) {
        const fileSizeKB = (file.size / 1024).toFixed(2);
        Swal.fire({
            icon: 'error',
            iconColor: '#b7424c',
            title: 'Ukuran File Terlalu Besar!',
            html: `<div class="upload-warning-content"><p>Ukuran file yang dipilih: <strong>${fileSizeKB} KB</strong></p><p>Batas maksimal ukuran file adalah <strong>500 KB</strong>.</p><p>Kompres gambar terlebih dahulu atau pilih file lain.</p></div>`,
            confirmButtonText: 'Mengerti',
            customClass: prestigeAlertClasses('portal-swal-danger'),
            buttonsStyling: false
        });
        fileInput.value = ''; // Reset file input
        return false;
    }
    
    // Validasi format file
    const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png'];
    if (!allowedTypes.includes(file.type)) {
        Swal.fire({
            icon: 'error',
            iconColor: '#b7424c',
            title: 'Format File Tidak Valid!',
            html: `<div class="upload-warning-content"><p>Format file yang dipilih tidak didukung.</p><p>Gunakan file <strong>JPG, JPEG, atau PNG</strong>.</p></div>`,
            confirmButtonText: 'Mengerti',
            customClass: prestigeAlertClasses('portal-swal-danger'),
            buttonsStyling: false
        });
        fileInput.value = ''; // Reset file input
        return false;
    }
    
    // Jika semua validasi OK, tampilkan loading dan submit
    Swal.fire({
        title: 'Menyimpan Data...',
        html: '<div class="upload-warning-content"><p>Mohon tunggu, prestasi Anda sedang disimpan.</p></div>',
        allowOutsideClick: false,
        allowEscapeKey: false,
        customClass: prestigeAlertClasses(),
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    // Submit form
    this.submit();
});

// Jalankan saat load
window.addEventListener('load', function() {
    ubahForm();
});
</script>

</body>
</html>
