<?php
error_reporting(0);
include __DIR__ . '/session.php';
require_once __DIR__ . '/../config/koneksi.php';

$semesterPhotoColumn = isset($semesterPhotoColumn) ? $semesterPhotoColumn : '';
$allowedPhotoColumns = ['photo1', 'photo2', 'photo3', 'photo4', 'photo5'];
$redirectUrl = '03_upload_nilai.php';

function uploadNilaiFinish($message, $redirectUrl, $status = 'error')
{
    $query = http_build_query([
        'upload_status' => $status,
        'upload_message' => $message,
    ]);
    header('Location: ' . $redirectUrl . '?' . $query);
    exit;
}

if (!in_array($semesterPhotoColumn, $allowedPhotoColumns, true)) {
    uploadNilaiFinish('Permintaan upload tidak valid.', $redirectUrl);
}

$formId = isset($_POST['id_formulir']) ? (int) $_POST['id_formulir'] : 0;
$username = (string) ($_SESSION['username'] ?? '');
if ($formId < 1 || $username === '') {
    uploadNilaiFinish('Data pendaftar tidak valid. Silakan coba kembali dari halaman Upload Nilai.', $redirectUrl);
}

$date = date('Y-m-d');
$upload = $_FILES['gambar'] ?? null;
$uploadError = $upload['error'] ?? UPLOAD_ERR_NO_FILE;

// Tidak memilih berkas berarti data dokumen tetap dipertahankan.
if ($uploadError === UPLOAD_ERR_NO_FILE) {
    $statement = mysqli_prepare($kon, 'UPDATE tb_formulir3 SET tanggal_login = ? WHERE id_formulir = ? AND username = ?');
    if ($statement) {
        mysqli_stmt_bind_param($statement, 'sis', $date, $formId, $username);
        $saved = mysqli_stmt_execute($statement);
        mysqli_stmt_close($statement);
    } else {
        $saved = false;
    }

    uploadNilaiFinish(
        $saved ? 'Data berhasil diperbarui tanpa mengganti dokumen.' : 'Data gagal diperbarui. Silakan coba kembali.',
        $redirectUrl,
        $saved ? 'success' : 'error'
    );
}

if ($uploadError !== UPLOAD_ERR_OK) {
    $message = $uploadError === UPLOAD_ERR_INI_SIZE || $uploadError === UPLOAD_ERR_FORM_SIZE
        ? 'Ukuran file melebihi batas upload server.'
        : 'File gagal diterima server. Silakan pilih ulang file dan coba kembali.';
    uploadNilaiFinish($message, $redirectUrl);
}

if (($upload['size'] ?? 0) > 500000) {
    uploadNilaiFinish('Ukuran file tidak boleh melebihi 500 KB.', $redirectUrl);
}

$extension = strtolower(pathinfo((string) ($upload['name'] ?? ''), PATHINFO_EXTENSION));
$allowedExtensions = ['jpg', 'jpeg', 'png', 'pdf'];
if (!in_array($extension, $allowedExtensions, true)) {
    uploadNilaiFinish('Format file yang diperbolehkan: JPG, JPEG, PNG, atau PDF.', $redirectUrl);
}

$temporaryPath = (string) ($upload['tmp_name'] ?? '');
$mimeType = $temporaryPath !== '' && is_file($temporaryPath) ? mime_content_type($temporaryPath) : false;
$allowedMimeTypes = [
    'jpg' => ['image/jpeg'],
    'jpeg' => ['image/jpeg'],
    'png' => ['image/png'],
    'pdf' => ['application/pdf'],
];
if (!$mimeType || !in_array($mimeType, $allowedMimeTypes[$extension], true)) {
    uploadNilaiFinish('Isi file tidak sesuai dengan format yang dipilih. Gunakan JPG, JPEG, PNG, atau PDF.', $redirectUrl);
}

$uploadDirectory = __DIR__ . '/../assets/img';
if (!is_dir($uploadDirectory) && !mkdir($uploadDirectory, 0775, true) && !is_dir($uploadDirectory)) {
    uploadNilaiFinish('Folder penyimpanan dokumen tidak dapat dibuat. Hubungi administrator.', $redirectUrl);
}
if (!is_writable($uploadDirectory)) {
    uploadNilaiFinish('Folder penyimpanan dokumen tidak dapat ditulis. Hubungi administrator.', $redirectUrl);
}

$safeUsername = preg_replace('/[^a-zA-Z0-9_-]/', '', $username);
$storedFilename = $safeUsername . '-' . bin2hex(random_bytes(12)) . '.' . $extension;
$destination = $uploadDirectory . DIRECTORY_SEPARATOR . $storedFilename;
if (!move_uploaded_file($temporaryPath, $destination)) {
    uploadNilaiFinish('File gagal disimpan. Periksa izin folder penyimpanan lalu coba kembali.', $redirectUrl);
}

$updateSql = 'UPDATE tb_formulir3 SET ' . $semesterPhotoColumn . ' = ?, tanggal_login = ? WHERE id_formulir = ? AND username = ?';
$statement = mysqli_prepare($kon, $updateSql);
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

uploadNilaiFinish(
    $saved ? 'Dokumen nilai berhasil diperbarui.' : 'Dokumen gagal diperbarui. Silakan coba kembali.',
    $redirectUrl,
    $saved ? 'success' : 'error'
);
?>
