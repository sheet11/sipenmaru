<?php
error_reporting(0);
include "session.php";
require_once "../config/koneksi.php";

$user = (string) $_SESSION['username'];
$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
if ($id < 1) {
    header("Location: 04_upload_prestasi.php?status=edit_error");
    exit;
}

$lookup = mysqli_prepare($kon, "SELECT jenis_prestasi, bukti_n FROM tb_prestasi WHERE id=? AND username=? LIMIT 1");
mysqli_stmt_bind_param($lookup, "is", $id, $user);
mysqli_stmt_execute($lookup);
$result = mysqli_stmt_get_result($lookup);
$existing = $result ? mysqli_fetch_assoc($result) : null;
mysqli_stmt_close($lookup);

if (!$existing) {
    header("Location: 04_upload_prestasi.php?status=edit_error");
    exit;
}

$jenis = (string) $existing['jenis_prestasi'];
$nama = isset($_POST['nama']) ? trim($_POST['nama']) : '';
$tingkat = isset($_POST['tingkat']) ? trim($_POST['tingkat']) : '';
$ket = isset($_POST['ket']) ? trim($_POST['ket']) : '';
$juz = null;
$bahasa = isset($_POST['bahasa']) ? trim($_POST['bahasa']) : null;

if (in_array($jenis, ['Prestasi Akademik', 'Prestasi Non Akademik', 'Pengurus Organisasi'], true)) {
    $validTingkat = $jenis === 'Prestasi Non Akademik'
        ? ['1', '2', '3', '4']
        : ($jenis === 'Pengurus Organisasi' ? ['2', '4', '5', '7'] : ['1', '2', '3', '4', '5', '6', '7']);
    if ($nama === '' || !in_array($tingkat, $validTingkat, true) || $ket === '') {
        header("Location: 04_upload_prestasi.php?status=edit_error");
        exit;
    }
    if ($jenis === 'Prestasi Non Akademik' && !in_array($ket, ['Juara 1', 'Juara 2', 'Juara 3'], true)) {
        header("Location: 04_upload_prestasi.php?status=edit_error");
        exit;
    }
    if ($jenis === 'Prestasi Non Akademik' && !in_array($bahasa, ['Bidang Seni', 'Bidang Olahraga', 'Bidang Ilmiah', 'Bidang Kepramukaan'], true)) {
        header("Location: 04_upload_prestasi.php?status=edit_error");
        exit;
    }
    if ($jenis !== 'Prestasi Non Akademik') $bahasa = null;
    if ($jenis === 'Pengurus Organisasi' &&
        (!in_array($tingkat, ['2', '4', '5', '7'], true) || !in_array($ket, ['Ketua', 'Wakil Ketua', 'Sekretaris', 'Bendahara'], true))) {
        header("Location: 04_upload_prestasi.php?status=edit_error");
        exit;
    }
} elseif ($jenis === 'Prestasi Akademik (Juara Kelas)') {
    $nama = 'Juara Kelas';
    $tingkat = '7';
    if (!in_array($ket, ['Juara 1', 'Juara 2', 'Juara 3', 'Juara Umum'], true)) {
        header("Location: 04_upload_prestasi.php?status=edit_error");
        exit;
    }
} elseif ($jenis === 'Paskibraka') {
    $nama = 'Paskibraka';
    $ket = null;
    if (!in_array($tingkat, ['2', '4', '5', '7'], true)) {
        header("Location: 04_upload_prestasi.php?status=edit_error");
        exit;
    }
} elseif ($jenis === 'Tahfiz') {
    $nama = null;
    $tingkat = null;
    $ket = null;
    $juz = isset($_POST['juz']) ? trim($_POST['juz']) : '';
    if (!in_array($juz, ['1 juz', '2 juz', '3-5 juz', '>5 juz', '3 juz', '5juz'], true)) {
        header("Location: 04_upload_prestasi.php?status=edit_error");
        exit;
    }
} elseif ($jenis === 'Kemampuan Berbahasa Asing') {
    $bahasa = isset($_POST['bahasa']) ? trim($_POST['bahasa']) : '';
    if (!in_array($bahasa, ['Inggris', 'Jerman', 'Jepang'], true) || $ket === '') {
        header("Location: 04_upload_prestasi.php?status=edit_error");
        exit;
    }
    $nama = 'Kemampuan Berbahasa ' . $bahasa;
    $tingkat = null;
} else {
    header("Location: 04_upload_prestasi.php?status=edit_error");
    exit;
}

$tanggal = isset($_POST['tgl']) ? $_POST['tgl'] : '';
$date = DateTime::createFromFormat('Y-m-d', $tanggal);
if (!$date || $date->format('Y-m-d') !== $tanggal) {
    header("Location: 04_upload_prestasi.php?status=edit_error");
    exit;
}

$bukti = $existing['bukti_n'];
$newFilePath = null;
if (isset($_FILES['bukti']) && $_FILES['bukti']['error'] !== UPLOAD_ERR_NO_FILE) {
    if ($_FILES['bukti']['error'] !== UPLOAD_ERR_OK || $_FILES['bukti']['size'] > 512000) {
        header("Location: 04_upload_prestasi.php?status=edit_error");
        exit;
    }
    $extension = strtolower(pathinfo($_FILES['bukti']['name'], PATHINFO_EXTENSION));
    if (!in_array($extension, ['jpg', 'jpeg', 'png'], true)) {
        header("Location: 04_upload_prestasi.php?status=edit_error");
        exit;
    }
    $safeUser = preg_replace('/[^a-zA-Z0-9_-]/', '', $user);
    $fileName = $safeUser . '-' . bin2hex(random_bytes(8)) . '.' . $extension;
    $uploadDirectory = __DIR__ . '/prestasi';
    if (!is_dir($uploadDirectory) && !mkdir($uploadDirectory, 0775, true)) {
        header("Location: 04_upload_prestasi.php?status=edit_error");
        exit;
    }
    $newFilePath = $uploadDirectory . '/' . $fileName;
    if (!move_uploaded_file($_FILES['bukti']['tmp_name'], $newFilePath)) {
        header("Location: 04_upload_prestasi.php?status=edit_error");
        exit;
    }
    $bukti = $fileName;
}

$update = mysqli_prepare($kon, "UPDATE tb_prestasi SET nama=?, jenis_prestasi=?, ket=?, juz=?, tingkat=?, bahasa=?, bukti_n=?, tgl=? WHERE id=? AND username=?");
if (!$update) {
    if ($newFilePath && file_exists($newFilePath)) unlink($newFilePath);
    header("Location: 04_upload_prestasi.php?status=edit_error");
    exit;
}
mysqli_stmt_bind_param($update, "ssssssssis", $nama, $jenis, $ket, $juz, $tingkat, $bahasa, $bukti, $tanggal, $id, $user);
$updated = mysqli_stmt_execute($update);
mysqli_stmt_close($update);

if (!$updated && $newFilePath && file_exists($newFilePath)) {
    unlink($newFilePath);
}

header("Location: 04_upload_prestasi.php?status=" . ($updated ? 'edit_success' : 'edit_error'));
exit;
?>
