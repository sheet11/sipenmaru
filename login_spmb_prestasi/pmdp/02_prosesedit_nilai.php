<?php
error_reporting(0);
include "session.php";
require_once "../config/koneksi.php";

$idNilai = isset($_POST['id_nilai']) ? (int) $_POST['id_nilai'] : 0;
$gradeFields = array(
    'peng_agama',
    'peng_kewarganegaraan',
    'peng_bahasa_indonesia',
    'peng_bahasa_inggris',
    'peng_matematika',
    'peng_fisika',
    'peng_biologi',
    'peng_kimia',
    'peng_sejarah',
    'peng_geografi',
    'peng_ekonomi',
    'peng_sosiologi',
    'peng_senibudaya',
    'peng_pend_jasmani',
    'peng_teknologi_informasi',
    'peng_keterampilan',
    'peng_mulok',
);

$semester = isset($_POST['semester']) ? (string) $_POST['semester'] : '';
$validGrades = $idNilai > 0
    && ctype_digit($semester)
    && (int) $semester >= 1
    && (int) $semester <= 5;
$gradeValues = array();

foreach ($gradeFields as $field) {
    $value = isset($_POST[$field]) ? (string) $_POST[$field] : '';
    if (!preg_match('/^(?:0|[1-9][0-9]{0,2})$/', $value) || (int) $value > 100 || ($value !== '0' && (int) $value < 75)) {
        $validGrades = false;
    }
    $gradeValues[] = (int) $value;
}

if (!$validGrades) {
    header('Location: 02_edit_nilai.php?id_nilai=' . $idNilai . '&status=invalid_grade');
    exit;
}

$assignments = array_map(function ($field) {
    return '`' . $field . '` = ?';
}, $gradeFields);
$sql = 'UPDATE tb_nilai SET semester = ?, ' . implode(', ', $assignments) . ' WHERE id_nilai = ? AND username = ?';
$stmt = mysqli_prepare($kon, $sql);

if (!$stmt) {
    header('Location: 02_lihat_nilai.php?status=update_error');
    exit;
}

$values = array_merge(array((int) $semester), $gradeValues, array($idNilai, (string) $_SESSION['username']));
$types = str_repeat('i', count($gradeFields) + 2) . 's';
$bindArguments = array($types);
foreach ($values as $index => $value) {
    $bindArguments[] = &$values[$index];
}
call_user_func_array(array($stmt, 'bind_param'), $bindArguments);

if (mysqli_stmt_execute($stmt)) {
    header('Location: 02_lihat_nilai.php?status=updated');
} else {
    header('Location: 02_lihat_nilai.php?status=update_error');
}
exit;
?>
