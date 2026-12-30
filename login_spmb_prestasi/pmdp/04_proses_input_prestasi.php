<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "session.php";
include "../config/koneksi.php";

// =============================
// AMBIL DATA WAJIB
// =============================
$user   = $_SESSION['username'];
$kategori = isset($_POST['prestasi']) ? (string) $_POST['prestasi'] : '';
$subjenis = isset($_POST['subjenis']) ? (string) $_POST['subjenis'] : '';
$jenis = $kategori;
if ($kategori === 'akademik') {
    $jenis = 'Prestasi Akademik (Juara Kelas)';
} elseif ($kategori === 'non_akademik') {
    $jenis = 'Prestasi Non Akademik';
} elseif ($kategori === 'penghargaan') {
    $jenis = $subjenis;
    if (!in_array($jenis, ['Tahfiz', 'Paskibraka', 'Pengurus Organisasi'], true)) {
        echo "<script>alert('❌ Pilih jenis penghargaan yang valid');window.history.back();</script>";
        exit;
    }
} else {
    echo "<script>alert('❌ Pilih jenis prestasi yang valid');window.history.back();</script>";
    exit;
}
$tgl    = $_POST['tgl'];

// =============================
// AMANKAN DATA OPTIONAL
// =============================
$nama    = isset($_POST['nama']) && $_POST['nama'] !== '' ? addslashes($_POST['nama']) : null;
$ket     = isset($_POST['ket']) && $_POST['ket'] !== '' ? addslashes($_POST['ket']) : null;
$tingkat = isset($_POST['tingkat']) && $_POST['tingkat'] !== '' ? addslashes($_POST['tingkat']) : null;
$bahasa  = isset($_POST['bahasa']) && $_POST['bahasa'] !== '' ? addslashes($_POST['bahasa']) : null;
$bidang  = isset($_POST['bidang']) && $_POST['bidang'] !== '' ? addslashes($_POST['bidang']) : null;

// =============================
// INISIALISASI KOLOM JUZ
// =============================
$juz = null;

// =============================
// PENANGANAN KHUSUS PER JENIS PRESTASI
// =============================

// 1. TAHFIZ → MASUK KE KOLOM juz
if ($jenis === "Tahfiz") {
    if (!in_array($ket, ['1 juz', '2 juz', '3-5 juz', '>5 juz'], true)) {
        echo "<script>alert('❌ Pilih jumlah juz Tahfiz yang valid');window.history.back();</script>";
        exit;
    }
    $juz = $ket;
    $ket = null;
}

// 2. PASKIBRAKA → tidak perlu ket, hanya tingkat
elseif ($jenis === "Paskibraka") {
    if (empty($tingkat)) {
        echo "<script>alert('❌ Tingkat wajib diisi untuk Paskibraka');window.history.back();</script>";
        exit;
    }
    if (!in_array((string)$tingkat, ['7', '5', '4', '2'], true)) {
        echo "<script>alert('❌ Tingkat Paskibraka harus Sekolah, Kabupaten/Kota, Provinsi, atau Nasional');window.history.back();</script>";
        exit;
    }
    $nama = "Paskibraka";
    $ket = null;
}

// 3. KEMAMPUAN BERBAHASA ASING → butuh bahasa dan ket (level/nilai)
elseif ($jenis === "Kemampuan Berbahasa Asing") {
    // Debug untuk melihat apa yang diterima
    // echo "DEBUG - Bahasa: '$bahasa', Ket: '$ket'<br>";
    // print_r($_POST);
    // exit;
    
    if (empty($bahasa)) {
        echo "<script>alert('❌ Bahasa wajib dipilih');window.history.back();</script>";
        exit;
    }
    
    // CEK ULANG ket dari POST (bukan dari variabel yang sudah diproses)
    if (!isset($_POST['ket']) || $_POST['ket'] === '') {
        echo "<script>alert('❌ Level/Nilai bahasa wajib diisi');window.history.back();</script>";
        exit;
    }
    
    // Pastikan ket terisi dari POST
    $ket = addslashes($_POST['ket']);
    
    $nama = "Kemampuan Berbahasa " . $bahasa;
    $tingkat = null;
}

// 4. PRESTASI AKADEMIK (JUARA KELAS)
elseif ($jenis === "Prestasi Akademik (Juara Kelas)") {
    if (!in_array($ket, ['Juara 1', 'Juara 2', 'Juara 3', 'Juara Umum'], true)) {
        echo "<script>alert('❌ Keterangan juara wajib diisi');window.history.back();</script>";
        exit;
    }
    $nama = "Juara Kelas";
    $tingkat = 7;
}

// 5. PRESTASI AKADEMIK & NON AKADEMIK
elseif ($jenis === "Prestasi Non Akademik" || $jenis === "Pengurus Organisasi") {
    if (empty($nama)) {
        echo "<script>alert('❌ Nama prestasi wajib diisi');window.history.back();</script>";
        exit;
    }
    if (empty($tingkat)) {
        echo "<script>alert('❌ Tingkat prestasi wajib diisi');window.history.back();</script>";
        exit;
    }
    if ($jenis === "Prestasi Non Akademik" && !in_array((string)$tingkat, ['1', '2', '3', '4'], true)) {
        echo "<script>alert('❌ Tingkat prestasi non akademik harus Kabupaten/Kota, Regional/Provinsi, Nasional, atau Internasional');window.history.back();</script>";
        exit;
    }
    if ($jenis === "Prestasi Non Akademik") {
        if (!in_array($bidang, ['Bidang Seni', 'Bidang Olahraga', 'Bidang Ilmiah', 'Bidang Kepramukaan'], true)) {
            echo "<script>alert('❌ Pilih bidang prestasi non akademik yang valid');window.history.back();</script>";
            exit;
        }
        if (!in_array($ket, ['Juara 1', 'Juara 2', 'Juara 3'], true)) {
            echo "<script>alert('❌ Prestasi non akademik hanya menerima Juara 1, 2, atau 3');window.history.back();</script>";
            exit;
        }
        // Kolom bahasa digunakan sebagai kolom detail untuk menyimpan bidang.
        $bahasa = $bidang;
    }
    if ($jenis === "Pengurus Organisasi" && !in_array((string)$tingkat, ['7', '5', '4', '2'], true)) {
        echo "<script>alert('❌ Tingkat Pengurus Organisasi harus Sekolah, Kabupaten/Kota, Provinsi, atau Nasional');window.history.back();</script>";
        exit;
    }
    if ($jenis === "Pengurus Organisasi" && !in_array($ket, ['Ketua', 'Wakil Ketua', 'Sekretaris', 'Bendahara'], true)) {
        echo "<script>alert('❌ Keterangan Pengurus Organisasi harus Ketua, Wakil Ketua, Sekretaris, atau Bendahara');window.history.back();</script>";
        exit;
    }
    if (empty($ket)) {
        echo "<script>alert('❌ Keterangan juara wajib diisi');window.history.back();</script>";
        exit;
    }
}

// =============================
// UPLOAD FILE
// =============================
$bukti_n = $_FILES['bukti']['name'];
$bukti_t = $_FILES['bukti']['tmp_name'];

if (empty($bukti_n)) {
    echo "<script>alert('❌ Bukti wajib diupload');window.history.back();</script>";
    exit;
}

// Validasi ukuran file (max 500KB = 512000 bytes)
if ($_FILES['bukti']['size'] > 512000) {
    echo "<script>alert('❌ Ukuran file maksimal 500KB');window.history.back();</script>";
    exit;
}

// Validasi ekstensi file
$allowed_ext = ['jpg', 'jpeg', 'png'];
$file_ext = strtolower(pathinfo($bukti_n, PATHINFO_EXTENSION));

if (!in_array($file_ext, $allowed_ext)) {
    echo "<script>alert('❌ Format file harus .jpg, .jpeg, atau .png');window.history.back();</script>";
    exit;
}

$namaFix = $user . "-" . time() . "." . $file_ext;

// =============================
// SIMPAN KE DATABASE
// =============================
$simpan = mysqli_query($kon, "
    INSERT INTO tb_prestasi 
    (username, nama, jenis_prestasi, ket, juz, tingkat, bahasa, bukti_n, tgl)
    VALUES 
    (
        '$user',
        " . ($nama ? "'$nama'" : "NULL") . ",
        '$jenis',
        " . ($ket ? "'$ket'" : "NULL") . ",
        " . ($juz ? "'$juz'" : "NULL") . ",
        " . ($tingkat ? "'$tingkat'" : "NULL") . ",
        " . ($bahasa ? "'$bahasa'" : "NULL") . ",
        '$namaFix',
        '$tgl'
    )
");

// =============================
// CEK ERROR MYSQL
// =============================
if (!$simpan) {
    die("❌ Gagal simpan ke database: " . mysqli_error($kon));
}

// =============================
// PINDAHKAN FILE
// =============================
// Cek/buat folder prestasi jika belum ada
if (!file_exists('prestasi')) {
    mkdir('prestasi', 0777, true);
}

if (!move_uploaded_file($bukti_t, "prestasi/$namaFix")) {
    // Rollback database jika upload gagal
    mysqli_query($kon, "DELETE FROM tb_prestasi WHERE username='$user' AND bukti_n='$namaFix'");
    
    // Redirect dengan status error
    header("Location: 04_input_prestasi.php?status=upload_error");
    exit;
}

// Redirect dengan status sukses
header("Location: 04_input_prestasi.php?status=success");
exit;
?>
