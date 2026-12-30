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
    $penghargaan = 0;
    $rincian = array();
    $skorJuara = array('Juara Umum' => 40, 'Juara 1' => 30, 'Juara 2' => 20, 'Juara 3' => 10);
    $skorTingkat = array(1 => 40, 2 => 30, 3 => 20, 4 => 20, 5 => 10);
    $rincianAkademik = array('umum' => 0, 'juara_1' => 0, 'juara_2' => 0, 'juara_3' => 0);
    $rincianNonAkademik = array('internasional' => 0, 'nasional' => 0, 'regional_provinsi' => 0, 'kabupaten_kota' => 0);
    $rincianPenghargaan = array('nasional' => 0, 'provinsi' => 0, 'kabupaten_kota' => 0, 'sekolah' => 0);

    foreach ($prestasi as $p) {
        $jenis = (string) $p['jenis_prestasi'];
        $nilai = 0;
        if ($jenis === 'Prestasi Akademik (Juara Kelas)') {
            $nilai = isset($skorJuara[$p['ket']]) ? $skorJuara[$p['ket']] : 0;
            $akademik += $nilai;
            if ($p['ket'] === 'Juara Umum') $rincianAkademik['umum'] += $nilai;
            if ($p['ket'] === 'Juara 1') $rincianAkademik['juara_1'] += $nilai;
            if ($p['ket'] === 'Juara 2') $rincianAkademik['juara_2'] += $nilai;
            if ($p['ket'] === 'Juara 3') $rincianAkademik['juara_3'] += $nilai;
        } elseif ($jenis === 'Prestasi Non Akademik') {
            $tingkat = (int) $p['tingkat'];
            $nilai = isset($skorTingkat[$tingkat]) ? $skorTingkat[$tingkat] : 0;
            $nonAkademik += $nilai;
            if ($tingkat === 1) $rincianNonAkademik['internasional'] += $nilai;
            if ($tingkat === 2) $rincianNonAkademik['nasional'] += $nilai;
            if ($tingkat === 3 || $tingkat === 4) $rincianNonAkademik['regional_provinsi'] += $nilai;
            if ($tingkat === 5) $rincianNonAkademik['kabupaten_kota'] += $nilai;
        } elseif ($jenis === 'Paskibraka') {
            $tingkat = (int) $p['tingkat'];
            $nilai = $tingkat === 2 ? 40 : ($tingkat === 4 ? 30 : ($tingkat === 5 ? 20 : ($tingkat === 6 ? 10 : 0)));
            $penghargaan += $nilai;
            if ($tingkat === 2) $rincianPenghargaan['nasional'] += $nilai;
            if ($tingkat === 4) $rincianPenghargaan['provinsi'] += $nilai;
            if ($tingkat === 5) $rincianPenghargaan['kabupaten_kota'] += $nilai;
            if ($tingkat === 6) $rincianPenghargaan['sekolah'] += $nilai;
        } elseif ($jenis === 'Pengurus Organisasi' || $jenis === 'Organisasi' || $jenis === 'Prestasi Organisasi') {
            $tingkat = (int) $p['tingkat'];
            $nilai = $tingkat === 2 ? 40 : ($tingkat === 4 ? 30 : ($tingkat === 5 ? 20 : ($tingkat === 6 ? 10 : 0)));
            $penghargaan += $nilai;
            if ($tingkat === 2) $rincianPenghargaan['nasional'] += $nilai;
            if ($tingkat === 4) $rincianPenghargaan['provinsi'] += $nilai;
            if ($tingkat === 5) $rincianPenghargaan['kabupaten_kota'] += $nilai;
            if ($tingkat === 6) $rincianPenghargaan['sekolah'] += $nilai;
        } elseif ($jenis === 'Tahfiz') {
            $juz = trim((string) $p['juz']);
            if ($juz === '>5 Juz') {
                $nilai = 40;
            } elseif ($juz === '3-5 Juz' || $juz === '5 Juz') {
                $nilai = 30;
            } elseif ($juz === '3 Juz' || $juz === '1-3 Juz') {
                $nilai = 20;
            }
            $penghargaan += $nilai;
            if ($nilai === 40) $rincianPenghargaan['nasional'] += $nilai;
            if ($nilai === 30) $rincianPenghargaan['provinsi'] += $nilai;
            if ($nilai === 20) $rincianPenghargaan['kabupaten_kota'] += $nilai;
            if ($nilai === 10) $rincianPenghargaan['sekolah'] += $nilai;
        }
        $rincian[] = $jenis . ($p['ket'] !== '' ? ' (' . $p['ket'] . ')' : '') . ' = ' . $nilai;
    }
    return array(
        $akademik, $nonAkademik, $penghargaan, implode('; ', $rincian),
        'akademik' => $rincianAkademik,
        'non_akademik' => $rincianNonAkademik,
        'penghargaan' => $rincianPenghargaan
    );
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
    <th>Skor Rerata Pengetahuan</th><th>Bobot Rapor 50%</th>
    <th>Matematika Smt I</th><th>Matematika Smt II</th><th>Matematika Smt III</th><th>Matematika Smt IV</th><th>Matematika Smt V</th>
    <th>Rerata Matematika</th><th>Bobot Matematika 5%</th>
    <th>B. Inggris Smt I</th><th>B. Inggris Smt II</th><th>B. Inggris Smt III</th><th>B. Inggris Smt IV</th><th>B. Inggris Smt V</th>
    <th>Rerata B. Inggris</th><th>Bobot B. Inggris 5%</th>
    <th>Juara Umum</th><th>Juara 1</th><th>Juara 2</th><th>Juara 3</th><th>Skor Akademik</th><th>Bobot Akademik 10%</th>
    <th>Internasional</th><th>Nasional</th><th>Reg/Prov</th><th>Kab/Kota</th><th>Skor Non Akademik</th>
    <th>Nasional</th><th>Provinsi</th><th>Kab/Kota</th><th>Sekolah</th><th>Skor Penghargaan</th>
    <th>Total Skor Non Akademik dan Penghargaan</th><th>Bobot Gabungan 30%</th>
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
    $nilaiInggrisSemester = array_values(array_map(function ($n) { return isset($n['peng_bahasa_inggris']) ? $n['peng_bahasa_inggris'] : ''; }, $nilaiSemester));
    $matematika = excelRata($nilaiMatematikaSemester);
    $inggris = excelRata($nilaiInggrisSemester);
    $prestasi = isset($prestasiPerUser[$calon['username']]) ? $prestasiPerUser[$calon['username']] : array();
    $skorData = excelSkorPrestasi($prestasi);
    $skorAkademik = $skorData[0];
    $skorNonAkademik = $skorData[1];
    $skorPenghargaan = $skorData[2];
    $rincian = $skorData[3];
    $totalNonAkademikPenghargaan = $skorNonAkademik + $skorPenghargaan;
    $bobotAkhir = (min(100, $rerataRapor) * .50) + (min(100, $matematika) * .05)
        + (min(100, $inggris) * .05) + (min(100, $skorAkademik) * .10)
        + (min(100, $totalNonAkademikPenghargaan) * .30);
    $skorAkhir = $rerataRapor + $matematika + $inggris + $skorAkademik + $skorNonAkademik + $skorPenghargaan;
    $cells = array(
        $nomor++, $calon['username'], $calon['password'], $calon['nama_lengkap'], $calon['no_hp'], $calon['nama_sekolah'], $calon['pilihan_prodi'],
        $rataSemester[0], $rataSemester[1], $rataSemester[2], $rataSemester[3], $rataSemester[4], $rerataRapor, $rerataRapor * .50,
        $nilaiMatematikaSemester[0], $nilaiMatematikaSemester[1], $nilaiMatematikaSemester[2], $nilaiMatematikaSemester[3], $nilaiMatematikaSemester[4], $matematika, $matematika * .05,
        $nilaiInggrisSemester[0], $nilaiInggrisSemester[1], $nilaiInggrisSemester[2], $nilaiInggrisSemester[3], $nilaiInggrisSemester[4], $inggris, $inggris * .05,
        $skorData['akademik']['umum'], $skorData['akademik']['juara_1'], $skorData['akademik']['juara_2'], $skorData['akademik']['juara_3'],
        $skorAkademik, $skorAkademik * .10,
        $skorData['non_akademik']['internasional'], $skorData['non_akademik']['nasional'],
        $skorData['non_akademik']['regional_provinsi'], $skorData['non_akademik']['kabupaten_kota'], $skorNonAkademik,
        $skorData['penghargaan']['nasional'], $skorData['penghargaan']['provinsi'],
        $skorData['penghargaan']['kabupaten_kota'], $skorData['penghargaan']['sekolah'], $skorPenghargaan,
        $totalNonAkademikPenghargaan, $totalNonAkademikPenghargaan * .30,
        $rincian, $bobotAkhir, $skorAkhir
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
