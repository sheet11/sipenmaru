<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
	session_start();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
	header('Location: index.php');
	exit;
}

require_once 'config/koneksi.php';

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
$passwordHash = md5($password);
$row = false;

if ($kon instanceof mysqli) {
	$stmt = mysqli_prepare($kon, 'SELECT username, nama_lengkap, level FROM tb_user WHERE BINARY username = BINARY ? AND password = ? LIMIT 1');
	if ($stmt) {
		mysqli_stmt_bind_param($stmt, 'ss', $username, $passwordHash);
		if (mysqli_stmt_execute($stmt)) {
			$result = mysqli_stmt_get_result($stmt);
			if ($result) {
				$row = mysqli_fetch_assoc($result);
			}
		}
		mysqli_stmt_close($stmt);
	}
}

$destinations = [
	'administrator' => 'administrator/index.php',
	'backoffice' => 'backoffice/index.php',
	'frontoffice' => 'frontoffice/index.php',
	'kepala' => 'kepala/index.php',
];

if ($row && isset($destinations[$row['level']])) {
	session_regenerate_id(true);
	$_SESSION['username'] = $row['username'];
	$_SESSION['nama_lengkap'] = $row['nama_lengkap'];
	$_SESSION['level'] = $row['level'];

	header('Location: ' . $destinations[$row['level']]);
	exit;
}

$_SESSION['login_error'] = 'Username atau password salah. Silakan periksa kembali.';
header('Location: index.php');
exit;
