<?php
function hitungRataSemester($nilai)
{
    $mataPelajaran = array(
        'agama',
        'kewarganegaraan',
        'bahasa_indonesia',
        'bahasa_inggris',
        'matematika',
        'fisika',
        'biologi',
        'kimia',
        'sejarah',
        'geografi',
        'ekonomi',
        'sosiologi',
        'senibudaya',
        'pend_jasmani',
        'teknologi_informasi',
        'keterampilan',
        'mulok'
    );
    $totalPeng = 0;
    $countPeng = 0;

    foreach ($mataPelajaran as $mata) {
        $kolomNilai = 'peng_' . $mata;
        $nilaiPeng = isset($nilai[$kolomNilai]) ? $nilai[$kolomNilai] : 0;
        $totalPeng += (float) $nilaiPeng;

        if (!empty($nilaiPeng)) {
            $countPeng++;
        }
    }

    return $countPeng > 0 ? (float) number_format($totalPeng / $countPeng, 1, '.', '') : 0;
}

function hitungRataNilai($nilai)
{
    $jumlah = 0;
    $jumlahNilai = 0;

    foreach ($nilai as $angka) {
        if ($angka !== null && $angka !== '' && is_numeric($angka)) {
            $jumlah += (float) $angka;
            $jumlahNilai++;
        }
    }

    return $jumlahNilai > 0 ? $jumlah / $jumlahNilai : 0;
}

function hitungSkorPrestasiExcel($daftarPrestasi)
{
    $skorAkademik = array(
        'Juara Umum' => 40,
        'Juara 1' => 30,
        'Juara 2' => 20,
        'Juara 3' => 10
    );
    $skorNonAkademik = array(
        1 => 35,
        2 => 20,
        3 => 17.5,
        4 => 12.5,
        5 => 10,
        7 => 5
    );
    $nilaiAkademik = 0;
    $nilaiNonAkademik = 0;
    $nilaiBahasaTahfiz = 0;

    foreach ($daftarPrestasi as $prestasi) {
        $jenis = $prestasi['jenis_prestasi'];

        if ($jenis === 'Prestasi Akademik (Juara Kelas)') {
            $nilaiAkademik += isset($skorAkademik[$prestasi['ket']]) ? $skorAkademik[$prestasi['ket']] : 0;
        } elseif ($jenis === 'Prestasi Non Akademik') {
            $tingkat = (int) $prestasi['tingkat'];
            $nilaiNonAkademik += isset($skorNonAkademik[$tingkat]) ? $skorNonAkademik[$tingkat] : 0;
        } elseif ($jenis === 'Kemampuan Berbahasa Asing') {
            $bahasa = $prestasi['bahasa'];
            $level = strtoupper(trim((string) $prestasi['ket']));

            if ($bahasa === 'Inggris') {
                $toefl = (int) $level;
                if ($toefl > 500) {
                    $nilaiBahasaTahfiz += 50;
                } elseif ($toefl >= 451) {
                    $nilaiBahasaTahfiz += 30;
                } elseif ($toefl >= 400) {
                    $nilaiBahasaTahfiz += 20;
                }
            } elseif ($bahasa === 'Jerman') {
                if ($level === 'C1' || $level === 'C2') {
                    $nilaiBahasaTahfiz += 50;
                } elseif ($level === 'B1' || $level === 'B2') {
                    $nilaiBahasaTahfiz += 30;
                } elseif ($level === 'A1' || $level === 'A2') {
                    $nilaiBahasaTahfiz += 20;
                }
            } elseif ($bahasa === 'Jepang') {
                if ($level === 'N1') {
                    $nilaiBahasaTahfiz += 50;
                } elseif ($level === 'N3' || $level === 'N2') {
                    $nilaiBahasaTahfiz += 30;
                } elseif ($level === 'N5' || $level === 'N4') {
                    $nilaiBahasaTahfiz += 20;
                }
            }
        } elseif ($jenis === 'Tahfiz') {
            $juz = trim((string) $prestasi['juz']);
            if ($juz === '>5 Juz') {
                $nilaiBahasaTahfiz += 50;
            } elseif ($juz === '5 Juz') {
                $nilaiBahasaTahfiz += 30;
            } elseif ($juz === '1-3 Juz') {
                $nilaiBahasaTahfiz += 20;
            }
        }
    }

    return array(
        'akademik' => $nilaiAkademik,
        'non_akademik' => $nilaiNonAkademik,
        'bahasa_tahfiz' => $nilaiBahasaTahfiz
    );
}

function kirimResponsDataTable($payload, $status = 200)
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload);
    exit;
}

function queryDataTable($kon, $sql, $draw)
{
    $hasil = mysqli_query($kon, $sql);
    if ($hasil === false) {
        error_log('Gagal menjalankan query penilaian PMDP 2027: ' . mysqli_error($kon));
        kirimResponsDataTable(array(
            'draw' => $draw,
            'recordsTotal' => 0,
            'recordsFiltered' => 0,
            'data' => array(),
            'error' => 'Data penilaian gagal dimuat. Silakan coba kembali.'
        ), 500);
    }

    return $hasil;
}

if (isset($_GET['ajax']) && $_GET['ajax'] === 'datatable') {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    error_reporting(0);
    ini_set('display_errors', '0');
    header('Content-Type: application/json; charset=utf-8');

    $request = array_merge($_GET, $_POST);
    $draw = isset($request['draw']) ? (int) $request['draw'] : 0;
    $responseKosong = array(
        'draw' => $draw,
        'recordsTotal' => 0,
        'recordsFiltered' => 0,
        'data' => array()
    );

    if (!isset($_SESSION['level']) || $_SESSION['level'] !== 'administrator') {
        $responseKosong['error'] = 'Sesi administrator tidak ditemukan. Silakan masuk kembali.';
        kirimResponsDataTable($responseKosong, 403);
    }

    ob_start();
    require_once '../config/koneksi.php';
    $outputKoneksi = ob_get_clean();
    error_reporting(0);
    ini_set('display_errors', '0');
    if ($outputKoneksi !== '') {
        error_log('Output saat membuka koneksi PMDP 2027: ' . trim($outputKoneksi));
    }

    if (!isset($kon) || !$kon) {
        error_log('Koneksi basis data PMDP 2027 tidak tersedia.');
        $responseKosong['error'] = 'Koneksi basis data gagal. Silakan coba kembali.';
        kirimResponsDataTable($responseKosong, 500);
    }

    $start = isset($request['start']) ? max(0, (int) $request['start']) : 0;
    $length = isset($request['length']) ? (int) $request['length'] : 10;
    if ($length < 1) {
        $length = 10;
    }
    $length = min($length, isset($request['ranking']) ? 5000 : 100);

    $where = "status = 'Sudah Membayar'";
    $prodi = isset($request['prodi']) ? trim((string) $request['prodi']) : '';
    if ($prodi !== '') {
        $where .= " AND pilihan_prodi = '" . mysqli_real_escape_string($kon, $prodi) . "'";
    }

    $search = '';
    if (isset($request['search']) && is_array($request['search']) && isset($request['search']['value'])) {
        $search = trim(substr((string) $request['search']['value'], 0, 100));
    }
    if ($search !== '') {
        $searchEscaped = mysqli_real_escape_string($kon, $search);
        $where .= " AND (username LIKE '%" . $searchEscaped . "%'"
            . " OR nama_lengkap LIKE '%" . $searchEscaped . "%'"
            . " OR pilihan_prodi LIKE '%" . $searchEscaped . "%')";
    }

    $sortColumns = array(
        1 => 'username',
        2 => 'nama_lengkap',
        3 => 'pilihan_prodi'
    );
    $sortIndex = isset($request['order'][0]['column']) ? (int) $request['order'][0]['column'] : 1;
    $sortColumn = isset($sortColumns[$sortIndex]) ? $sortColumns[$sortIndex] : 'username';
    $sortDirection = isset($request['order'][0]['dir']) && strtolower($request['order'][0]['dir']) === 'desc' ? 'DESC' : 'ASC';
    $sortNilaiAkhir = in_array($sortIndex, array(41, 42), true);

    $jumlahTotalResult = queryDataTable(
        $kon,
        "SELECT COUNT(*) AS jumlah FROM tb_formulir3 WHERE status = 'Sudah Membayar'",
        $draw
    );
    $jumlahTotal = (int) mysqli_fetch_assoc($jumlahTotalResult)['jumlah'];

    $jumlahFilterResult = queryDataTable(
        $kon,
        "SELECT COUNT(*) AS jumlah FROM tb_formulir3 WHERE $where",
        $draw
    );
    $jumlahFilter = (int) mysqli_fetch_assoc($jumlahFilterResult)['jumlah'];

    $calonResult = queryDataTable(
        $kon,
            "SELECT username, nama_lengkap, pilihan_prodi, akreditasi, nama_sekolah, no_hp"
            . " FROM tb_formulir3 WHERE $where"
            . ($sortNilaiAkhir ? '' : " ORDER BY $sortColumn $sortDirection LIMIT $start, $length"),
        $draw
    );
    $calon = array();
    $usernames = array();
    while ($baris = mysqli_fetch_assoc($calonResult)) {
        $calon[] = $baris;
        $usernames[] = $baris['username'];
    }

    $nilaiPerUser = array();
    $prestasiPerUser = array();
    if (!empty($usernames)) {
        $usernameSql = array();
        foreach ($usernames as $username) {
            $usernameSql[] = "'" . mysqli_real_escape_string($kon, $username) . "'";
        }
        $daftarUsername = implode(',', $usernameSql);

        $mataPelajaran = array(
            'agama',
            'kewarganegaraan',
            'bahasa_indonesia',
            'bahasa_inggris',
            'matematika',
            'fisika',
            'biologi',
            'kimia',
            'sejarah',
            'geografi',
            'ekonomi',
            'sosiologi',
            'senibudaya',
            'pend_jasmani',
            'teknologi_informasi',
            'keterampilan',
            'mulok'
        );
        $kolomNilai = array();
        foreach ($mataPelajaran as $mata) {
            $kolomNilai[] = 'peng_' . $mata;
        }

        $nilaiResult = queryDataTable(
            $kon,
            'SELECT username, semester, ' . implode(', ', $kolomNilai)
                . " FROM tb_nilai WHERE username IN ($daftarUsername) AND semester IN (1, 2, 3, 4, 5)",
            $draw
        );
        while ($barisNilai = mysqli_fetch_assoc($nilaiResult)) {
            $username = $barisNilai['username'];
            $semester = (int) $barisNilai['semester'];
            if (!isset($nilaiPerUser[$username][$semester])) {
                $nilaiPerUser[$username][$semester] = $barisNilai;
            }
        }

        $prestasiResult = queryDataTable(
            $kon,
            "SELECT username, jenis_prestasi, tingkat, ket, bahasa, juz"
                . " FROM tb_prestasi WHERE username IN ($daftarUsername)",
            $draw
        );
        while ($barisPrestasi = mysqli_fetch_assoc($prestasiResult)) {
            $prestasiPerUser[$barisPrestasi['username']][] = $barisPrestasi;
        }
    }

    $data = array();
    foreach ($calon as $index => $barisCalon) {
        $username = $barisCalon['username'];
        $nilaiSemester = array();
        $rataSemester = array();
        $semesterKosong = array();

        for ($semester = 1; $semester <= 5; $semester++) {
            $nilai = isset($nilaiPerUser[$username][$semester]) ? $nilaiPerUser[$username][$semester] : array();
            $nilaiSemester[] = $nilai;
            $rataSemester[] = hitungRataSemester($nilai);
            if ($rataSemester[$semester - 1] <= 0) {
                $semesterKosong[] = 'Smt ' . $semester;
            }
        }

        $jumlahRataSemester = array_sum($rataSemester);
        $rerataRapor = hitungRataNilai($rataSemester);
        $bobotRapor = 15 / 100 * min(100, $rerataRapor);

        $nilaiMatematika = array();
        $nilaiIndonesia = array();
        $nilaiInggris = array();
        foreach ($nilaiSemester as $nilai) {
            $nilaiMatematika[] = isset($nilai['peng_matematika']) ? $nilai['peng_matematika'] : null;
            $nilaiIndonesia[] = isset($nilai['peng_bahasa_indonesia']) ? $nilai['peng_bahasa_indonesia'] : null;
            $nilaiInggris[] = isset($nilai['peng_bahasa_inggris']) ? $nilai['peng_bahasa_inggris'] : null;
        }
        $rerataMatematika = hitungRataNilai($nilaiMatematika);
        $bobotMatematika = 10 / 100 * min(100, $rerataMatematika);
        $rerataIndonesia = hitungRataNilai($nilaiIndonesia);
        $bobotIndonesia = 10 / 100 * min(100, $rerataIndonesia);
        $rerataInggris = hitungRataNilai($nilaiInggris);
        $bobotInggris = 10 / 100 * min(100, $rerataInggris);

        if ($barisCalon['akreditasi'] === 'A') {
            $nilaiAkreditasi = 100;
        } elseif ($barisCalon['akreditasi'] === 'B') {
            $nilaiAkreditasi = 50;
        } elseif ($barisCalon['akreditasi'] === 'C') {
            $nilaiAkreditasi = 25;
        } else {
            $nilaiAkreditasi = 0;
        }
        $bobotAkreditasi = 10 / 100 * min(100, $nilaiAkreditasi);

        $prestasi = isset($prestasiPerUser[$username]) ? $prestasiPerUser[$username] : array();
        $skorPrestasi = hitungSkorPrestasiExcel($prestasi);
        $bobotPrestasiAkademik = 10 / 100 * min(100, $skorPrestasi['akademik']);
        $bobotPrestasiNonAkademik = 25 / 100 * min(100, $skorPrestasi['non_akademik']);
        $bobotBahasaTahfiz = 10 / 100 * min(100, $skorPrestasi['bahasa_tahfiz']);

        $bobotAkhir = $bobotRapor + $bobotMatematika + $bobotIndonesia + $bobotInggris
            + $bobotAkreditasi + $bobotPrestasiAkademik + $bobotPrestasiNonAkademik + $bobotBahasaTahfiz;
        $skorAkhir = $rerataRapor + $rerataMatematika + $rerataIndonesia + $rerataInggris
            + $nilaiAkreditasi + $skorPrestasi['akademik'] + $skorPrestasi['non_akademik']
            + $skorPrestasi['bahasa_tahfiz'];

        $validasi = array();
        if (trim((string) $barisCalon['nama_lengkap']) === '') {
            $validasi[] = 'Nama belum diisi';
        }
        if (trim((string) $barisCalon['pilihan_prodi']) === '') {
            $validasi[] = 'Prodi belum dipilih';
        }
        if (trim((string) $barisCalon['nama_sekolah']) === '') {
            $validasi[] = 'Nama sekolah belum diisi';
        }
        if (trim((string) $barisCalon['no_hp']) === '') {
            $validasi[] = 'No. HP belum diisi';
        }
        if (trim((string) $barisCalon['akreditasi']) === '') {
            $validasi[] = 'Akreditasi belum diisi';
        }
        if (!empty($semesterKosong)) {
            $validasi[] = 'Nilai kosong: ' . implode(', ', $semesterKosong);
        }
        if (count(array_filter($nilaiMatematika, 'is_numeric')) === 0 ||
            count(array_filter($nilaiIndonesia, 'is_numeric')) === 0 ||
            count(array_filter($nilaiInggris, 'is_numeric')) === 0) {
            $validasi[] = 'Nilai mata pelajaran utama belum lengkap';
        }
        $dataLengkap = empty($validasi);

        $barisData = array(
            'nomor' => $start + $index + 1,
            'username' => htmlspecialchars((string) $barisCalon['username'], ENT_QUOTES, 'UTF-8'),
            'nama_lengkap' => htmlspecialchars((string) $barisCalon['nama_lengkap'], ENT_QUOTES, 'UTF-8'),
            'pilihan_prodi' => htmlspecialchars((string) $barisCalon['pilihan_prodi'], ENT_QUOTES, 'UTF-8'),
            'semester_1' => $rataSemester[0],
            'semester_2' => $rataSemester[1],
            'semester_3' => $rataSemester[2],
            'semester_4' => $rataSemester[3],
            'semester_5' => $rataSemester[4],
            'jumlah' => $jumlahRataSemester,
            'rerata_rapor' => $rerataRapor,
            'bobot_rapor' => $bobotRapor,
            'rerata_matematika' => $rerataMatematika,
            'bobot_matematika' => $bobotMatematika,
            'rerata_indonesia' => $rerataIndonesia,
            'bobot_indonesia' => $bobotIndonesia,
            'rerata_inggris' => $rerataInggris,
            'bobot_inggris' => $bobotInggris,
            'nilai_akreditasi' => $nilaiAkreditasi,
            'bobot_akreditasi' => $bobotAkreditasi,
            'skor_prestasi_akademik' => $skorPrestasi['akademik'],
            'bobot_prestasi_akademik' => $bobotPrestasiAkademik,
            'skor_prestasi_non_akademik' => $skorPrestasi['non_akademik'],
            'bobot_prestasi_non_akademik' => $bobotPrestasiNonAkademik,
            'skor_bahasa_tahfiz' => $skorPrestasi['bahasa_tahfiz'],
            'bobot_bahasa_tahfiz' => $bobotBahasaTahfiz,
            'bobot_akhir' => $bobotAkhir,
            'skor_akhir' => $skorAkhir,
            'data_lengkap' => $dataLengkap,
            'validasi_status' => $dataLengkap ? 'LENGKAP' : 'PERLU DILENGKAPI',
            'validasi_detail' => $dataLengkap ? 'Data lengkap' : implode('; ', $validasi)
        );

        $nilaiSemesterUtama = array(
            'matematika' => $nilaiMatematika,
            'indonesia' => $nilaiIndonesia,
            'inggris' => $nilaiInggris
        );
        foreach ($nilaiSemesterUtama as $mataPelajaran => $daftarNilaiSemester) {
            foreach ($daftarNilaiSemester as $semesterIndex => $nilaiSemesterUtamaItem) {
                $barisData['nilai_' . $mataPelajaran . '_smt_' . ($semesterIndex + 1)] =
                    ($nilaiSemesterUtamaItem !== null && $nilaiSemesterUtamaItem !== '')
                        ? (float) $nilaiSemesterUtamaItem
                        : null;
            }
        }
        $data[] = $barisData;
    }

    /*
     * Bobot Akhir dan Skor Akhir adalah hasil perhitungan PHP, bukan kolom
     * database. Karena itu, pengurutannya dilakukan setelah semua data
     * terhitung agar hasil order benar-benar sesuai angka yang tampil.
     */
    if ($sortNilaiAkhir) {
        $kolomUrut = $sortIndex === 41 ? 'bobot_akhir' : 'skor_akhir';
        usort($data, function ($a, $b) use ($kolomUrut, $sortDirection) {
            $hasil = (float) $a[$kolomUrut] <=> (float) $b[$kolomUrut];
            return $sortDirection === 'DESC' ? -$hasil : $hasil;
        });

        $data = array_slice($data, $start, $length);
        foreach ($data as $index => &$barisData) {
            $barisData['nomor'] = $start + $index + 1;
        }
        unset($barisData);
    }

    kirimResponsDataTable(array(
        'draw' => $draw,
        'recordsTotal' => $jumlahTotal,
        'recordsFiltered' => $jumlahFilter,
        'data' => $data
    ));
}

include '01_nav.php';

$prodiResult = mysqli_query(
    $kon,
    "SELECT DISTINCT pilihan_prodi FROM tb_formulir3"
        . " WHERE status = 'Sudah Membayar' AND pilihan_prodi IS NOT NULL AND pilihan_prodi != ''"
        . " ORDER BY pilihan_prodi ASC"
);
if ($prodiResult === false) {
    error_log('Gagal memuat daftar prodi PMDP 2027: ' . mysqli_error($kon));
}
?>
<link rel="stylesheet" href="../assets/css/dataTables.bootstrap.css">
<style>
    .pmdp-toolbar {
        align-items: flex-end;
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        margin-bottom: 15px;
    }

    .pmdp-filter {
        max-width: 360px;
        width: 100%;
    }

    #pmdp-table {
        table-layout: auto;
        width: 100%;
    }

    .pmdp-table-container {
        max-width: 100%;
        overflow-x: visible;
        overflow-y: visible;
    }

    #pmdp-table_wrapper .dataTables_scrollBody {
        border-bottom: 1px solid #cbd5e1;
    }

    #pmdp-table thead th {
        font-size: 12px;
        overflow-wrap: anywhere;
        vertical-align: middle;
    }

    #pmdp-table_wrapper .dataTables_scrollHead thead th:nth-child(-n+4),
    #pmdp-table_wrapper .dataTables_scrollBody tbody td:nth-child(-n+4) {
        position: sticky;
        background-color: #fff;
    }

    #pmdp-table_wrapper .dataTables_scrollHead thead th:nth-child(-n+4) {
        z-index: 6;
        background-color: #f2f4f7;
    }

    #pmdp-table_wrapper .dataTables_scrollBody tbody td:nth-child(-n+4) {
        z-index: 3;
    }

    #pmdp-table_wrapper .dataTables_scrollHead thead th:nth-child(4),
    #pmdp-table_wrapper .dataTables_scrollBody tbody td:nth-child(4) {
        box-shadow: 3px 0 5px rgba(40, 55, 70, .14);
        width: 320px;
        min-width: 320px;
    }

    #pmdp-table_wrapper .dataTables_scrollBody tbody tr:nth-child(even) td:nth-child(-n+4) {
        background-color: #f8f9fa;
    }

    .pmdp-prodi-cell {
        display: -webkit-box;
        line-height: 1.3em;
        max-height: 2.6em;
        overflow: hidden;
        white-space: normal;
        overflow-wrap: anywhere;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 2;
    }

    #pmdp-table.pmdp-detail-view {
        min-width: 2200px;
        width: max-content !important;
        table-layout: auto;
    }

    #pmdp-table tbody td {
        font-size: 12px;
        overflow-wrap: anywhere;
        text-align: right;
    }

    #pmdp-table tbody td:nth-child(-n+4) {
        text-align: left;
    }

    #pmdp-table tbody td:nth-child(1) {
        text-align: center;
    }

    #pmdp-table tbody td:nth-last-child(-n+2) {
        background-color: #edf7ed;
        font-weight: bold;
    }

    .pmdp-help {
        color: #777;
        margin: 0;
    }

    .pmdp-legend {
        background: #f7f9fb;
        border-left: 4px solid #3c8dbc;
        color: #555;
        margin: 12px 0 15px;
        padding: 10px 12px;
    }

    .pmdp-legend strong {
        color: #333;
    }

    .pmdp-toolbar-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .pmdp-column-nav {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 6px;
        margin: 0 0 10px;
        padding: 8px 10px;
        background: #f7f9fc;
        border: 1px solid #e1e7ee;
        border-radius: 3px;
    }

    .pmdp-column-nav strong {
        margin-right: 3px;
        color: #526273;
        font-size: 12px;
    }

    .pmdp-column-nav .btn {
        padding: 4px 8px;
        font-size: 11px;
    }

    @media (max-width: 767px) {
        .pmdp-filter {
        margin-bottom: 12px;
        max-width: none;
        }
    }
</style>

<aside class="right-side">
    <section class="content-header">
        <h1>Penilaian PMDP <small>Jalur Prestasi 2027</small></h1>
    </section>

    <section class="content">
        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title">Daftar nilai calon mahasiswa</h3>
                <div class="box-tools pull-right">
                    <a class="btn btn-success btn-sm" href="09_cetak_excel_prestasi_2027.php" target="_blank">
                        <i class="fa fa-file-excel-o"></i> Cetak Excel 2027
                    </a>
                </div>
            </div>
            <div class="box-body">
                <p class="pmdp-help">
                    Nilai ditampilkan untuk pendaftar berstatus Sudah Membayar. Tabel dan perhitungan dimuat bertahap
                    dari server.
                </p>
                <div class="pmdp-legend">
                    <strong>Cara membaca tabel:</strong>
                    <span>Rerata = nilai rata-rata, Bobot = nilai setelah dikalikan persentase,
                        dan <strong>Skor Akhir</strong> adalah total nilai seleksi.</span>
                </div>

                <?php if ($prodiResult === false) { ?>
                <div class="alert alert-danger" role="alert">Daftar program studi gagal dimuat.</div>
                <?php } ?>
                <div id="pmdp-error" class="alert alert-danger" role="alert" style="display:none;"></div>

                <div class="pmdp-toolbar">
                    <div class="pmdp-filter">
                        <label for="filter-prodi">Filter program studi</label>
                        <select id="filter-prodi" class="form-control">
                            <option value="">Semua program studi</option>
                            <?php
                            if ($prodiResult !== false) {
                                while ($prodi = mysqli_fetch_assoc($prodiResult)) {
                                    $namaProdi = htmlspecialchars((string) $prodi['pilihan_prodi'], ENT_QUOTES, 'UTF-8');
                                    echo '<option value="' . $namaProdi . '">' . $namaProdi . '</option>';
                                }
                            }
                            ?>
                        </select>
                    </div>
                    <div class="pmdp-toolbar-actions">
                        <button type="button" class="btn btn-info" id="toggle-detail">
                            <i class="fa fa-list"></i> Tampilkan rincian
                        </button>
                        <button type="button" class="btn btn-success" id="toggle-final">
                            <i class="fa fa-check-circle"></i> Hanya bobot &amp; skor akhir
                        </button>
                        <button type="button" class="btn btn-default" id="reset-filter">
                            <i class="fa fa-refresh"></i> Atur ulang filter
                        </button>
                    </div>
                </div>

                <div class="pmdp-column-nav" aria-label="Navigasi kelompok kolom tabel" style="display:none;">
                    <strong>Lompat ke:</strong>
                    <button type="button" class="btn btn-default btn-xs" data-column-target="4">Rapor</button>
                    <button type="button" class="btn btn-default btn-xs" data-column-target="12">Matematika</button>
                    <button type="button" class="btn btn-default btn-xs" data-column-target="19">B. Indonesia</button>
                    <button type="button" class="btn btn-default btn-xs" data-column-target="26">B. Inggris</button>
                    <button type="button" class="btn btn-default btn-xs" data-column-target="33">Akreditasi</button>
                    <button type="button" class="btn btn-default btn-xs" data-column-target="35">Prestasi</button>
                    <button type="button" class="btn btn-default btn-xs" data-column-target="41">Hasil akhir</button>
                </div>

                <div class="pmdp-table-container">
                    <table id="pmdp-table" class="table table-bordered table-striped table-hover" style="width:100%">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>ID</th>
                                <th>Nama</th>
                                <th>Program Studi</th>
                                <th>Rapor Smt I</th>
                                <th>Rapor Smt II</th>
                                <th>Rapor Smt III</th>
                                <th>Rapor Smt IV</th>
                                <th>Rapor Smt V</th>
                                <th>Jumlah Rapor</th>
                                <th>Rerata Rapor</th>
                                <th>Bobot Rapor 15%</th>
                                <th>Matematika Smt I</th><th>Matematika Smt II</th><th>Matematika Smt III</th><th>Matematika Smt IV</th><th>Matematika Smt V</th>
                                <th>Rerata Matematika</th>
                                <th>Bobot Matematika 10%</th>
                                <th>B. Indonesia Smt I</th><th>B. Indonesia Smt II</th><th>B. Indonesia Smt III</th><th>B. Indonesia Smt IV</th><th>B. Indonesia Smt V</th>
                                <th>Rerata B. Indonesia</th>
                                <th>Bobot B. Indonesia 10%</th>
                                <th>B. Inggris Smt I</th><th>B. Inggris Smt II</th><th>B. Inggris Smt III</th><th>B. Inggris Smt IV</th><th>B. Inggris Smt V</th>
                                <th>Rerata B. Inggris</th>
                                <th>Bobot B. Inggris 10%</th>
                                <th>Skor Akreditasi</th>
                                <th>Bobot Akreditasi 10%</th>
                                <th>Skor Prestasi Akademik</th>
                                <th>Bobot Akademik 10%</th>
                                <th>Skor Prestasi Non Akademik</th>
                                <th>Bobot Non Akademik 25%</th>
                                <th>Skor Bahasa Asing &amp; Tahfiz</th>
                                <th>Bobot Bahasa &amp; Tahfiz 10%</th>
                                <th>Bobot Akhir</th>
                                <th>Skor Akhir</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</aside>

<script src="../assets/js/jquery.dataTables.min.js"></script>
<script src="../assets/js/dataTables.bootstrap.js"></script>
<script>
    (function () {
        if (typeof jQuery === 'undefined' || !jQuery.fn || !jQuery.fn.DataTable || !jQuery.fn.dataTable.ext) {
            var errorElement = document.getElementById('pmdp-error');
            if (errorElement) {
                errorElement.textContent =
                    'Komponen tabel gagal dimuat. Muat ulang halaman atau hubungi administrator.';
                errorElement.style.display = 'block';
            }
            return;
        }

        var $ = jQuery;
        var $table = $('#pmdp-table');
        var $error = $('#pmdp-error');

        $.fn.dataTable.ext.errMode = 'none';

        var table;
        var detailColumns = [
            4, 5, 6, 7, 8, 9, 11,
            12, 13, 14, 15, 16, 18,
            19, 20, 21, 22, 23, 25,
            26, 27, 28, 29, 30, 32,
            34, 36, 38, 40
        ];
        var detailVisible = false;
        var finalOnly = true;
        var defaultColumns = [
            0, 1, 2, 3, 10, 17, 24, 31, 33, 35, 37, 39, 41, 42
        ];
        var finalColumns = [0, 1, 2, 3, 41, 42];

        function syncPinnedIdentityColumns() {
            var $wrapper = $table.closest('.dataTables_wrapper');
            var scrollBody = $wrapper.find('.dataTables_scrollBody').get(0);
            var headerRow = $wrapper.find('.dataTables_scrollHead thead tr:first-child').get(0);
            if (!scrollBody) return;

            var firstBodyRow = scrollBody.querySelector('tbody tr');
            if (!firstBodyRow) return;

            var left = 0;
            for (var columnIndex = 1; columnIndex <= 4; columnIndex++) {
                var bodyCell = firstBodyRow.querySelector('td:nth-child(' + columnIndex + ')');
                if (!bodyCell || bodyCell.offsetWidth === 0) continue;

                var width = bodyCell.getBoundingClientRect().width;
                var leftValue = left + 'px';
                $wrapper.find('.dataTables_scrollBody tbody td:nth-child(' + columnIndex + ')')
                    .css('left', leftValue);
                if (headerRow) {
                    $(headerRow).find('th:nth-child(' + columnIndex + ')').css('left', leftValue);
                }
                left += width;
            }
        }

        try {
            table = $table.DataTable({
                processing: true,
                serverSide: true,
                deferRender: true,
                autoWidth: true,
                scrollX: true,
                scrollCollapse: true,
                pageLength: 10,
                lengthMenu: [10, 25, 50, 100],
                searchDelay: 400,
                drawCallback: function () {
                    syncPinnedIdentityColumns();
                },
                order: [
                    [1, 'asc']
                ],
                ajax: {
                    url: '09_daftar_nilai_pmdp_prestasi_2027.php?ajax=datatable',
                    type: 'POST',
                    data: function (request) {
                        request.prodi = $('#filter-prodi').val();
                    },
                    error: function (xhr) {
                        var message = xhr.status === 403 ?
                            'Sesi administrator berakhir. Silakan masuk kembali.' :
                            'Data gagal dimuat. Periksa koneksi lalu coba kembali.';
                        $error.text(message).show();
                    }
                },
                columnDefs: [{
                    targets: [
                        4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16,
                        17, 18, 19, 20, 21, 22, 23, 24, 25, 26, 27, 28,
                        29, 30, 31, 32, 33, 34, 35, 36, 37, 38, 39, 40, 41, 42
                    ],
                    render: function (data, type) {
                        if (type !== 'display') {
                            return data;
                        }
                        if (data === null || data === '') {
                            return '—';
                        }
                        var value = Number(data);
                        return isFinite(value) ? value.toFixed(2) : data;
                    }
                }, {
                    targets: 3,
                    width: '320px'
                }],
                columns: [{
                        data: 'nomor',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'username'
                    },
                    {
                        data: 'nama_lengkap'
                    },
                    {
                        data: 'pilihan_prodi',
                        render: function (data, type) {
                            if (type !== 'display') {
                                return data;
                            }
                            var text = data || '';
                            var safeText = String(text).replace(/[&<>"']/g, function (character) {
                                return {
                                    '&': '&amp;',
                                    '<': '&lt;',
                                    '>': '&gt;',
                                    '"': '&quot;',
                                    "'": '&#39;'
                                }[character];
                            });
                            return '<span class="pmdp-prodi-cell" title="' + safeText + '">' + safeText + '</span>';
                        }
                    },
                    {
                        data: 'semester_1',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'semester_2',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'semester_3',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'semester_4',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'semester_5',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'jumlah',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'rerata_rapor',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'bobot_rapor',
                        orderable: false,
                        searchable: false
                    },
                    { data: 'nilai_matematika_smt_1', orderable: false, searchable: false },
                    { data: 'nilai_matematika_smt_2', orderable: false, searchable: false },
                    { data: 'nilai_matematika_smt_3', orderable: false, searchable: false },
                    { data: 'nilai_matematika_smt_4', orderable: false, searchable: false },
                    { data: 'nilai_matematika_smt_5', orderable: false, searchable: false },
                    {
                        data: 'rerata_matematika',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'bobot_matematika',
                        orderable: false,
                        searchable: false
                    },
                    { data: 'nilai_indonesia_smt_1', orderable: false, searchable: false },
                    { data: 'nilai_indonesia_smt_2', orderable: false, searchable: false },
                    { data: 'nilai_indonesia_smt_3', orderable: false, searchable: false },
                    { data: 'nilai_indonesia_smt_4', orderable: false, searchable: false },
                    { data: 'nilai_indonesia_smt_5', orderable: false, searchable: false },
                    {
                        data: 'rerata_indonesia',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'bobot_indonesia',
                        orderable: false,
                        searchable: false
                    },
                    { data: 'nilai_inggris_smt_1', orderable: false, searchable: false },
                    { data: 'nilai_inggris_smt_2', orderable: false, searchable: false },
                    { data: 'nilai_inggris_smt_3', orderable: false, searchable: false },
                    { data: 'nilai_inggris_smt_4', orderable: false, searchable: false },
                    { data: 'nilai_inggris_smt_5', orderable: false, searchable: false },
                    {
                        data: 'rerata_inggris',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'bobot_inggris',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'nilai_akreditasi',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'bobot_akreditasi',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'skor_prestasi_akademik',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'bobot_prestasi_akademik',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'skor_prestasi_non_akademik',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'bobot_prestasi_non_akademik',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'skor_bahasa_tahfiz',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'bobot_bahasa_tahfiz',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'bobot_akhir'
                    },
                    {
                        data: 'skor_akhir'
                    }
                ],
                language: {
                    processing: 'Memuat data...',
                    lengthMenu: 'Tampilkan _MENU_ data',
                    zeroRecords: 'Data tidak ditemukan',
                    emptyTable: 'Belum ada data pendaftar.',
                    info: 'Menampilkan _START_-_END_ dari _TOTAL_ pendaftar',
                    infoEmpty: 'Menampilkan 0 pendaftar',
                    infoFiltered: '(disaring dari _MAX_ pendaftar)',
                    search: 'Cari:',
                    paginate: {
                        first: 'Awal',
                        last: 'Akhir',
                        next: 'Berikutnya',
                        previous: 'Sebelumnya'
                    }
                }
            });
            table.columns().visible(false, false);
            table.columns(finalColumns).visible(true, false);
            table.columns.adjust().draw(false);
            syncPinnedIdentityColumns();
            $('#toggle-detail')
                .removeClass('btn-warning')
                .addClass('btn-info')
                .html('<i class="fa fa-list"></i> Tampilkan rincian');
            $('#toggle-final')
                .removeClass('btn-success')
                .addClass('btn-warning')
                .html('<i class="fa fa-columns"></i> Tampilkan semua nilai');
        } catch (error) {
            console.error('Gagal menginisialisasi tabel penilaian PMDP:', error);
            $error.text('Tabel gagal dijalankan: ' + error.message).show();
            return;
        }

        $table.on('xhr.dt', function (event, settings, json) {
            if (json && json.error) {
                $error.text(json.error).show();
            } else if (json) {
                $error.hide();
            }
        });

        $('#filter-prodi').on('change', function () {
            $error.hide();
            table.ajax.reload();
        });

        $(window).on('resize.pmdpPinnedColumns', function () {
            table.columns.adjust();
            syncPinnedIdentityColumns();
        });

        $('.pmdp-column-nav').on('click', '[data-column-target]', function () {
            var targetColumn = parseInt($(this).attr('data-column-target'), 10);
            var scrollBody = $table.closest('.dataTables_wrapper').find('.dataTables_scrollBody').get(0);
            if (!scrollBody || !isFinite(targetColumn)) return;

            var targetCell = scrollBody.querySelector('tbody tr:first-child td:nth-child(' + (targetColumn + 1) + ')');
            if (!targetCell) return;

            var identityWidth = 0;
            var firstBodyRow = scrollBody.querySelector('tbody tr');
            for (var index = 1; firstBodyRow && index <= 4; index++) {
                var identityCell = firstBodyRow.querySelector('td:nth-child(' + index + ')');
                if (identityCell) identityWidth += identityCell.getBoundingClientRect().width;
            }
            var cellLeft = targetCell.getBoundingClientRect().left;
            var scrollLeft = scrollBody.getBoundingClientRect().left;
            var nextScrollLeft = scrollBody.scrollLeft + cellLeft - scrollLeft - identityWidth - 12;
            scrollBody.scrollTo({ left: Math.max(0, nextScrollLeft), behavior: 'smooth' });
        });

        $('#toggle-detail').on('click', function () {
            finalOnly = false;
            detailVisible = !detailVisible;
            $table.toggleClass('pmdp-detail-view', detailVisible);
            table.columns().visible(false, false);
            table.columns(detailVisible ? defaultColumns.concat(detailColumns) : defaultColumns)
                .visible(true, false);
            table.columns.adjust().draw(false);
            $('.pmdp-column-nav').toggle(detailVisible);
            $('#toggle-final')
                .removeClass('btn-warning')
                .addClass('btn-success')
                .html('<i class="fa fa-check-circle"></i> Hanya bobot &amp; skor akhir');
            $(this)
                .toggleClass('btn-info', !detailVisible)
                .toggleClass('btn-warning', detailVisible)
                .html(detailVisible ?
                    '<i class="fa fa-compress"></i> Tampilan ringkas' :
                    '<i class="fa fa-list"></i> Tampilkan rincian');
        });

        $('#toggle-final').on('click', function () {
            finalOnly = !finalOnly;
            detailVisible = false;
            $table.removeClass('pmdp-detail-view');
            table.columns().visible(false, false);
            table.columns(finalOnly ? finalColumns : defaultColumns).visible(true, false);
            table.columns.adjust().draw(false);
            $('.pmdp-column-nav').hide();
            $('#toggle-detail')
                .removeClass('btn-warning')
                .addClass('btn-info')
                .html('<i class="fa fa-list"></i> Tampilkan rincian');
            $(this)
                .toggleClass('btn-success', !finalOnly)
                .toggleClass('btn-warning', finalOnly)
                .html(finalOnly ?
                    '<i class="fa fa-columns"></i> Tampilkan semua nilai' :
                    '<i class="fa fa-check-circle"></i> Hanya bobot &amp; skor akhir');
        });

        $('#reset-filter').on('click', function () {
            $('#filter-prodi').val('');
            table.search('');
            $error.hide();
            table.ajax.reload();
        });
    })();
</script>
