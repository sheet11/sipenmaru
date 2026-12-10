<?php
include "../config/koneksi.php";

function excelText($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function excelRataSemester($nilai)
{
    $mataPelajaran = array(
        'agama', 'kewarganegaraan', 'bahasa_indonesia', 'bahasa_inggris',
        'matematika', 'fisika', 'biologi', 'kimia', 'sejarah', 'geografi',
        'ekonomi', 'sosiologi', 'senibudaya', 'pend_jasmani',
        'teknologi_informasi', 'keterampilan', 'mulok'
    );
    $total = 0;
    $jumlah = 0;
    foreach ($mataPelajaran as $mata) {
        $kolom = 'peng_' . $mata;
        $nilaiPeng = isset($nilai[$kolom]) ? $nilai[$kolom] : 0;
        $total += (float) $nilaiPeng;

        if (!empty($nilaiPeng)) {
            $jumlah++;
        }
    }
    return $jumlah ? (float) number_format($total / $jumlah, 1, '.', '') : 0;
}

function excelRata($nilai)
{
    $nilaiValid = array();
    foreach ($nilai as $angka) {
        if ($angka !== '' && $angka !== null && is_numeric($angka)) {
            $nilaiValid[] = (float) $angka;
        }
    }
    return count($nilaiValid) ? array_sum($nilaiValid) / count($nilaiValid) : 0;
}

function excelSkorPrestasi($prestasi)
{
    $akademik = 0;
    $nonAkademik = 0;
    $bahasaTahfiz = 0;
    $rincian = array();
    $skorJuara = array('Juara Umum' => 40, 'Juara 1' => 30, 'Juara 2' => 20, 'Juara 3' => 10);
    $skorTingkat = array(1 => 35, 2 => 20, 3 => 17.5, 4 => 12.5, 5 => 10, 7 => 5);

    foreach ($prestasi as $p) {
        $jenis = (string) $p['jenis_prestasi'];
        $nilai = 0;
        if ($jenis === 'Prestasi Akademik (Juara Kelas)') {
            $nilai = isset($skorJuara[$p['ket']]) ? $skorJuara[$p['ket']] : 0;
            $akademik += $nilai;
        } elseif ($jenis === 'Prestasi Non Akademik') {
            $tingkat = (int) $p['tingkat'];
            $nilai = isset($skorTingkat[$tingkat]) ? $skorTingkat[$tingkat] : 0;
            $nonAkademik += $nilai;
        } elseif ($jenis === 'Kemampuan Berbahasa Asing') {
            $level = strtoupper(trim((string) $p['ket']));
            if ($p['bahasa'] === 'Inggris') {
                $toefl = (int) $level;
                $nilai = $toefl > 500 ? 50 : ($toefl >= 451 ? 30 : ($toefl >= 400 ? 20 : 0));
            } elseif ($p['bahasa'] === 'Jerman') {
                $nilai = in_array($level, array('C1', 'C2')) ? 50 : (in_array($level, array('B1', 'B2')) ? 30 : (in_array($level, array('A1', 'A2')) ? 20 : 0));
            } elseif ($p['bahasa'] === 'Jepang') {
                $nilai = $level === 'N1' ? 50 : (in_array($level, array('N2', 'N3')) ? 30 : (in_array($level, array('N4', 'N5')) ? 20 : 0));
            }
            $bahasaTahfiz += $nilai;
        } elseif ($jenis === 'Tahfiz') {
            $juz = trim((string) $p['juz']);
            $nilai = $juz === '>5 Juz' ? 50 : ($juz === '5 Juz' ? 30 : ($juz === '1-3 Juz' ? 20 : 0));
            $bahasaTahfiz += $nilai;
        }
        $rincian[] = $jenis . ($p['ket'] !== '' ? ' (' . $p['ket'] . ')' : '') . ' = ' . $nilai;
    }
    return array($akademik, $nonAkademik, $bahasaTahfiz, implode('; ', $rincian));
}

$query = mysqli_query(
    $kon,
    "SELECT username, password, nama_lengkap, no_hp, nama_sekolah, pilihan_prodi, akreditasi
     FROM tb_formulir3 WHERE status = 'Sudah Membayar' ORDER BY username ASC"
);
$calonSemua = array();
$nilaiPerUser = array();
$prestasiPerUser = array();
$userSql = array();
while ($barisCalon = mysqli_fetch_assoc($query)) {
    $calonSemua[] = $barisCalon;
    $userSql[] = "'" . mysqli_real_escape_string($kon, $barisCalon['username']) . "'";
}

if (!empty($userSql)) {
    $daftarUser = implode(',', $userSql);
    $nilaiQuery = mysqli_query(
        $kon,
        "SELECT username, semester, peng_agama, peng_kewarganegaraan, peng_bahasa_indonesia,
                peng_bahasa_inggris, peng_matematika, peng_fisika, peng_biologi, peng_kimia,
                peng_sejarah, peng_geografi, peng_ekonomi, peng_sosiologi, peng_senibudaya,
                peng_pend_jasmani, peng_teknologi_informasi, peng_keterampilan, peng_mulok
         FROM tb_nilai WHERE username IN ($daftarUser) AND semester IN (1, 2, 3, 4, 5)"
    );
    while ($nilai = $nilaiQuery ? mysqli_fetch_assoc($nilaiQuery) : null) {
        $username = $nilai['username'];
        $semester = (int) $nilai['semester'];
        if (!isset($nilaiPerUser[$username][$semester])) {
            $nilaiPerUser[$username][$semester] = $nilai;
        }
    }

    $prestasiQuery = mysqli_query(
        $kon,
        "SELECT username, jenis_prestasi, tingkat, ket, bahasa, juz
         FROM tb_prestasi WHERE username IN ($daftarUser)"
    );
    while ($prestasi = $prestasiQuery ? mysqli_fetch_assoc($prestasiQuery) : null) {
        $prestasiPerUser[$prestasi['username']][] = $prestasi;
    }
}

header("Content-Type: application/vnd.ms-excel; charset=utf-8");
header("Content-Disposition: attachment; filename=Penilaian_SPMB_Prestasi_2027.xls");
?>
<html>
<head><meta charset="utf-8"><style>
    table { border-collapse: collapse; font-family: Arial, sans-serif; font-size: 10pt; }
    th, td { border: 1px solid #555; padding: 4px; white-space: nowrap; }
    th { background: #d9eaf7; text-align: center; }
    .akhir { background: #d9ead3; font-weight: bold; }
</style></head>
<body>
<h2>Penilaian SPMB Jalur Prestasi 2027</h2>
<table>
<tr>
    <th>No.</th><th>ID</th><th>Password</th><th>Nama</th><th>No. HP</th><th>Nama Sekolah</th><th>Program Studi</th>
    <th>Rapor Smt I</th><th>Rapor Smt II</th><th>Rapor Smt III</th><th>Rapor Smt IV</th><th>Rapor Smt V</th>
    <th>Jumlah Rapor</th><th>Rerata Rapor</th><th>Bobot Rapor 15%</th>
    <th>Matematika Smt I</th><th>Matematika Smt II</th><th>Matematika Smt III</th><th>Matematika Smt IV</th><th>Matematika Smt V</th>
    <th>Rerata Matematika</th><th>Bobot Matematika 10%</th>
    <th>B. Indonesia Smt I</th><th>B. Indonesia Smt II</th><th>B. Indonesia Smt III</th><th>B. Indonesia Smt IV</th><th>B. Indonesia Smt V</th>
    <th>Rerata B. Indonesia</th><th>Bobot B. Indonesia 10%</th>
    <th>B. Inggris Smt I</th><th>B. Inggris Smt II</th><th>B. Inggris Smt III</th><th>B. Inggris Smt IV</th><th>B. Inggris Smt V</th>
    <th>Rerata B. Inggris</th><th>Bobot B. Inggris 10%</th>
    <th>Akreditasi</th><th>Skor Akreditasi</th><th>Bobot Akreditasi 10%</th>
    <th>Prestasi Akademik</th><th>Bobot Akademik 10%</th>
    <th>Prestasi Non Akademik</th><th>Bobot Non Akademik 25%</th>
    <th>Bahasa Asing &amp; Tahfiz</th><th>Bobot Bahasa &amp; Tahfiz 10%</th>
    <th>Rincian Prestasi</th><th class="akhir">Bobot Akhir</th><th class="akhir">Skor Akhir</th>
</tr>
<?php
$nomor = 1;
foreach ($calonSemua as $calon) {
    $nilaiSemester = array();
    for ($semester = 1; $semester <= 5; $semester++) {
        $nilaiSemester[$semester] = isset($nilaiPerUser[$calon['username']][$semester])
            ? $nilaiPerUser[$calon['username']][$semester]
            : array();
    }
    $rataSemester = array();
    foreach ($nilaiSemester as $nilai) {
        $rataSemester[] = excelRataSemester($nilai);
    }
    $rerataRapor = excelRata($rataSemester);
    $nilaiMatematikaSemester = array_values(array_map(function ($n) { return isset($n['peng_matematika']) ? $n['peng_matematika'] : ''; }, $nilaiSemester));
    $nilaiIndonesiaSemester = array_values(array_map(function ($n) { return isset($n['peng_bahasa_indonesia']) ? $n['peng_bahasa_indonesia'] : ''; }, $nilaiSemester));
    $nilaiInggrisSemester = array_values(array_map(function ($n) { return isset($n['peng_bahasa_inggris']) ? $n['peng_bahasa_inggris'] : ''; }, $nilaiSemester));
    $matematika = excelRata($nilaiMatematikaSemester);
    $indonesia = excelRata($nilaiIndonesiaSemester);
    $inggris = excelRata($nilaiInggrisSemester);
    $akreditasi = $calon['akreditasi'] === 'A' ? 100 : ($calon['akreditasi'] === 'B' ? 50 : ($calon['akreditasi'] === 'C' ? 25 : 0));
    $prestasi = isset($prestasiPerUser[$calon['username']]) ? $prestasiPerUser[$calon['username']] : array();
    list($skorAkademik, $skorNonAkademik, $skorBahasa, $rincian) = excelSkorPrestasi($prestasi);
    $bobotAkhir = (min(100, $rerataRapor) * .15) + (min(100, $matematika) * .10)
        + (min(100, $indonesia) * .10) + (min(100, $inggris) * .10)
        + (min(100, $akreditasi) * .10) + (min(100, $skorAkademik) * .10)
        + (min(100, $skorNonAkademik) * .25) + (min(100, $skorBahasa) * .10);
    $skorAkhir = $rerataRapor + $matematika + $indonesia + $inggris + $akreditasi + $skorAkademik + $skorNonAkademik + $skorBahasa;
    $cells = array(
        $nomor++, $calon['username'], $calon['password'], $calon['nama_lengkap'], $calon['no_hp'], $calon['nama_sekolah'], $calon['pilihan_prodi'],
        $rataSemester[0], $rataSemester[1], $rataSemester[2], $rataSemester[3], $rataSemester[4], array_sum($rataSemester), $rerataRapor, $rerataRapor * .15,
        $nilaiMatematikaSemester[0], $nilaiMatematikaSemester[1], $nilaiMatematikaSemester[2], $nilaiMatematikaSemester[3], $nilaiMatematikaSemester[4], $matematika, $matematika * .10,
        $nilaiIndonesiaSemester[0], $nilaiIndonesiaSemester[1], $nilaiIndonesiaSemester[2], $nilaiIndonesiaSemester[3], $nilaiIndonesiaSemester[4], $indonesia, $indonesia * .10,
        $nilaiInggrisSemester[0], $nilaiInggrisSemester[1], $nilaiInggrisSemester[2], $nilaiInggrisSemester[3], $nilaiInggrisSemester[4], $inggris, $inggris * .10,
        $calon['akreditasi'], $akreditasi, $akreditasi * .10, $skorAkademik, $skorAkademik * .10,
        $skorNonAkademik, $skorNonAkademik * .25, $skorBahasa, $skorBahasa * .10, $rincian, $bobotAkhir, $skorAkhir
    );
    echo '<tr>';
    foreach ($cells as $index => $cell) {
        echo '<td' . ($index >= 46 ? ' class="akhir"' : '') . '>' . excelText(is_numeric($cell) ? round($cell, 2) : $cell) . '</td>';
    }
    echo '</tr>';
}
?>
</table>
</body>
</html>
