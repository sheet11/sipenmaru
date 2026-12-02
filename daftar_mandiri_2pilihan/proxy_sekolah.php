<?php
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: public, max-age=180');

$nama = isset($_GET['nama']) ? trim($_GET['nama']) : '';
$bentukPendidikan = isset($_GET['bentuk_pendidikan']) ? strtoupper(trim($_GET['bentuk_pendidikan'])) : '';
$allowedTypes = ['SMA', 'MA', 'SMK'];

if (strlen($nama) < 3) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Nama sekolah minimal 3 karakter.']);
    exit;
}

if (!in_array($bentukPendidikan, $allowedTypes, true)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Jenis sekolah tidak valid.']);
    exit;
}

$url = 'https://sekolah.devapi.id/sekolah?' . http_build_query([
    'nama' => $nama,
    'bentuk_pendidikan' => $bentukPendidikan,
    'limit' => 20,
]);

$ch = curl_init($url);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_CONNECTTIMEOUT => 5,
    CURLOPT_TIMEOUT => 12,
    CURLOPT_HTTPHEADER => ['Accept: application/json'],
    CURLOPT_USERAGENT => 'SipenmaruMandiri2Pilihan/1.0',
]);

$response = curl_exec($ch);
$httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlError = curl_error($ch);
curl_close($ch);

if ($response === false || $httpCode < 200 || $httpCode >= 300) {
    http_response_code(502);
    echo json_encode([
        'success' => false,
        'message' => 'Data sekolah sementara tidak dapat dimuat.',
        'detail' => $curlError ?: 'API sekolah merespons HTTP ' . $httpCode,
    ]);
    exit;
}

echo $response;
