<?php
error_reporting(0);
include "session.php";
require_once "../config/koneksi.php";

function accreditationUploadFinish($message, $status = 'error')
{
    $query = http_build_query([
        'upload_status' => $status,
        'upload_message' => $message,
    ]);
    header('Location: 07_upload_akreditasi.php?' . $query);
    exit;
}

$date = date('Y-m-d');
$username = (string) ($_SESSION['username'] ?? '');
$formId = isset($_POST['id_formulir']) ? (int) $_POST['id_formulir'] : 0;
$file = $_FILES['gambar'] ?? null;
$filename = isset($file['name']) ? basename((string) $file['name']) : '';

if ($formId < 1 || $username === '') {
    accreditationUploadFinish('Data pendaftar tidak valid. Silakan coba kembali.');
}

if ($filename === '' || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
    $statement = mysqli_prepare($kon, 'UPDATE tb_formulir3 SET tanggal_login = ? WHERE id_formulir = ? AND username = ?');
    if ($statement) {
        mysqli_stmt_bind_param($statement, 'sis', $date, $formId, $username);
        $saved = mysqli_stmt_execute($statement);
        mysqli_stmt_close($statement);
    } else {
        $saved = false;
    }

    accreditationUploadFinish(
        $saved ? 'Data berhasil diperbarui tanpa mengganti sertifikat.' : 'Data gagal diperbarui. Silakan coba kembali.',
        $saved ? 'success' : 'error'
    );
}

if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
    accreditationUploadFinish('File gagal diterima server. Silakan pilih ulang file dan coba kembali.');
}
if (($file['size'] ?? 0) > 500000) {
    accreditationUploadFinish('Ukuran file tidak boleh melebihi 500 KB.');
}

$extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
$allowedExtensions = ['jpg', 'jpeg', 'png', 'pdf'];
$temporaryPath = (string) ($file['tmp_name'] ?? '');
$mimeType = $temporaryPath !== '' && is_file($temporaryPath) ? mime_content_type($temporaryPath) : false;
$allowedMimeTypes = [
    'jpg' => ['image/jpeg'],
    'jpeg' => ['image/jpeg'],
    'png' => ['image/png'],
    'pdf' => ['application/pdf'],
];
if (!in_array($extension, $allowedExtensions, true) || !$mimeType || !in_array($mimeType, $allowedMimeTypes[$extension] ?? [], true)) {
    accreditationUploadFinish('Format file yang diperbolehkan: JPG, JPEG, PNG, atau PDF.');
}

$uploadDirectory = __DIR__ . '/surat';
if (!is_dir($uploadDirectory) && !mkdir($uploadDirectory, 0775, true) && !is_dir($uploadDirectory)) {
    accreditationUploadFinish('Folder penyimpanan sertifikat tidak dapat dibuat. Hubungi administrator.');
}
if (!is_writable($uploadDirectory)) {
    accreditationUploadFinish('Folder penyimpanan sertifikat tidak dapat ditulis. Hubungi administrator.');
}

$safeUsername = preg_replace('/[^a-zA-Z0-9_-]/', '', $username);
$storedFilename = $safeUsername . '-' . bin2hex(random_bytes(12)) . '.' . $extension;
$destination = $uploadDirectory . DIRECTORY_SEPARATOR . $storedFilename;
if (!move_uploaded_file($temporaryPath, $destination)) {
    accreditationUploadFinish('File gagal diunggah. Periksa izin folder penyimpanan lalu coba kembali.');
}

$statement = mysqli_prepare($kon, 'UPDATE tb_formulir3 SET sertifikat_akreditasi = ?, tanggal_login = ? WHERE id_formulir = ? AND username = ?');
if ($statement) {
    mysqli_stmt_bind_param($statement, 'ssis', $storedFilename, $date, $formId, $username);
    $saved = mysqli_stmt_execute($statement);
    mysqli_stmt_close($statement);
} else {
    $saved = false;
}

if (!$saved && is_file($destination)) {
    unlink($destination);
}

accreditationUploadFinish(
    $saved ? 'Sertifikat akreditasi berhasil diperbarui.' : 'Sertifikat akreditasi gagal diperbarui. Silakan coba kembali.',
    $saved ? 'success' : 'error'
);
?>
