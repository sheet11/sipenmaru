<?php
session_start();
require_once '../config/koneksi.php';

if (!isset($_SESSION['level']) || $_SESSION['level'] !== 'administrator') {
    http_response_code(403);
    exit('Sesi administrator tidak ditemukan.');
}

mysqli_query($kon, "CREATE TABLE IF NOT EXISTS tb_kuota_prestasi_2027 (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    pilihan_prodi VARCHAR(255) NOT NULL UNIQUE,
    kuota INT UNSIGNED NOT NULL DEFAULT 0,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
mysqli_query($kon, "CREATE TABLE IF NOT EXISTS tb_ranking_prestasi_2027 (
    id TINYINT UNSIGNED NOT NULL PRIMARY KEY,
    terkunci TINYINT(1) NOT NULL DEFAULT 0,
    snapshot LONGTEXT NULL,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
mysqli_query($kon, "INSERT IGNORE INTO tb_ranking_prestasi_2027 (id, terkunci) VALUES (1, 0)");

if (isset($_GET['action']) && $_GET['action'] === 'kuota') {
    header('Content-Type: application/json; charset=utf-8');
    $method = $_SERVER['REQUEST_METHOD'];
    if ($method === 'POST') {
        $statusKunci = mysqli_fetch_assoc(mysqli_query($kon, "SELECT terkunci FROM tb_ranking_prestasi_2027 WHERE id=1"));
        if (!empty($statusKunci['terkunci'])) {
            echo json_encode(array('success' => false, 'message' => 'Ranking sedang dikunci.'));
            exit;
        }
        $prodi = trim((string) ($_POST['prodi'] ?? ''));
        $kuota = max(0, (int) ($_POST['kuota'] ?? 0));
        if ($prodi === '') {
            echo json_encode(array('success' => false, 'message' => 'Program studi wajib diisi.'));
            exit;
        }
        $prodiSql = mysqli_real_escape_string($kon, $prodi);
        $ok = mysqli_query($kon, "INSERT INTO tb_kuota_prestasi_2027 (pilihan_prodi, kuota)
            VALUES ('$prodiSql', $kuota)
            ON DUPLICATE KEY UPDATE kuota = VALUES(kuota)");
        echo json_encode(array('success' => (bool) $ok, 'message' => $ok ? 'Kuota tersimpan.' : 'Kuota gagal disimpan.'));
        exit;
    }

    $kuota = array();
    $hasil = mysqli_query($kon, "SELECT pilihan_prodi, kuota FROM tb_kuota_prestasi_2027");
    while ($hasil && $baris = mysqli_fetch_assoc($hasil)) {
        $kuota[$baris['pilihan_prodi']] = (int) $baris['kuota'];
    }
    echo json_encode($kuota);
    exit;
}

if (isset($_GET['action']) && $_GET['action'] === 'lock') {
    header('Content-Type: application/json; charset=utf-8');
    $status = mysqli_fetch_assoc(mysqli_query($kon, "SELECT terkunci, snapshot, updated_at FROM tb_ranking_prestasi_2027 WHERE id=1"));
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        echo json_encode(array(
            'locked' => !empty($status['terkunci']),
            'snapshot' => !empty($status['snapshot']) ? json_decode($status['snapshot'], true) : array(),
            'updated_at' => $status['updated_at'] ?? null
        ));
        exit;
    }
    $mode = $_POST['mode'] ?? '';
    if ($mode === 'lock') {
        $snapshot = $_POST['snapshot'] ?? '';
        json_decode($snapshot, true);
        if ($snapshot === '' || json_last_error() !== JSON_ERROR_NONE) {
            echo json_encode(array('success' => false, 'message' => 'Snapshot ranking tidak valid.'));
            exit;
        }
        $snapshotSql = mysqli_real_escape_string($kon, $snapshot);
        $ok = mysqli_query($kon, "INSERT INTO tb_ranking_prestasi_2027 (id, terkunci, snapshot)
            VALUES (1, 1, '$snapshotSql')
            ON DUPLICATE KEY UPDATE terkunci=1, snapshot=VALUES(snapshot)");
        echo json_encode(array('success' => (bool) $ok, 'message' => $ok ? 'Ranking berhasil dikunci.' : 'Ranking gagal dikunci.'));
    } elseif ($mode === 'unlock') {
        $ok = mysqli_query($kon, "UPDATE tb_ranking_prestasi_2027 SET terkunci=0 WHERE id=1");
        echo json_encode(array('success' => (bool) $ok, 'message' => $ok ? 'Ranking berhasil dibuka.' : 'Ranking gagal dibuka.'));
    } else {
        echo json_encode(array('success' => false, 'message' => 'Perintah tidak dikenal.'));
    }
    exit;
}

include '01_nav.php';
$prodiResult = mysqli_query($kon, "SELECT DISTINCT pilihan_prodi FROM tb_formulir3
    WHERE status='Sudah Membayar' AND pilihan_prodi IS NOT NULL AND pilihan_prodi != ''
    ORDER BY pilihan_prodi ASC");
?>
<link rel="stylesheet" href="../assets/css/dataTables.bootstrap.css">
<style>
    #ranking-table th, #ranking-table td { white-space: nowrap; vertical-align: middle; }
    .status-lulus { color: #257a25; font-weight: bold; }
    .status-cadangan { color: #a66a00; font-weight: bold; }
    .status-tidak { color: #a22; font-weight: bold; }
    .status-validasi { color: #a66a00; font-weight: bold; }
    .kuota-row { margin-bottom: 8px; }
</style>
<aside class="right-side">
    <section class="content-header"><h1>Ranking SPMB Prestasi <small>2027</small></h1></section>
    <section class="content">
        <div class="box box-primary">
            <div class="box-header with-border"><h3 class="box-title">Perangkingan otomatis per program studi</h3></div>
            <div class="box-body">
                <div class="alert alert-info">
                    Ranking diurutkan berdasarkan <strong>Skor Akhir</strong> terbesar.
                    Status LULUS ditentukan dari kuota program studi.
                </div>
                <div id="kuota-form" class="row"></div>
                <button id="simpan-kuota" class="btn btn-primary">
                    <i class="fa fa-save"></i> Simpan Kuota
                </button>
                <button id="muat-ranking" class="btn btn-success">
                    <i class="fa fa-refresh"></i> Muat Ranking
                </button>
                <button id="export-ranking" class="btn btn-info">
                    <i class="fa fa-file-excel-o"></i> Export Ranking
                </button>
                <button id="export-ranking-prodi" class="btn btn-primary">
                    <i class="fa fa-files-o"></i> Export per Prodi
                </button>
                <button id="kunci-ranking" class="btn btn-warning">
                    <i class="fa fa-lock"></i> Kunci Ranking
                </button>
                <button id="buka-ranking" class="btn btn-default" style="display:none;">
                    <i class="fa fa-unlock"></i> Buka Kunci
                </button>
                <span id="status-kunci" class="label label-default" style="margin-left:8px;">Belum dikunci</span>
                <div class="form-group" style="margin-top:15px; max-width:420px;">
                    <label for="filter-prodi-ranking">Filter Program Studi</label>
                    <select id="filter-prodi-ranking" class="form-control">
                        <option value="">Semua Program Studi</option>
                    </select>
                </div>
                <hr>
                <div id="ranking-pesan"></div>
                <table id="ranking-table" class="table table-bordered table-striped table-hover" style="width:100%">
                    <thead><tr>
                        <th>Ranking</th><th>ID</th><th>Nama</th><th>Program Studi</th>
                        <th>Skor Akhir</th><th>Bobot Akhir</th><th>Kuota</th><th>Validasi Data</th><th>Status</th>
                    </tr></thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </section>
</aside>
<script src="../assets/js/jquery.dataTables.min.js"></script>
<script src="../assets/js/dataTables.bootstrap.js"></script>
<script>
(function () {
    var $ = jQuery;
    var quota = {};
    var locked = false;
    var table = $('#ranking-table').DataTable({
        data: [],
        pageLength: 25,
        order: [[3, 'asc'], [4, 'desc']],
        columns: [
            { data: 'ranking' }, { data: 'username' }, { data: 'nama_lengkap' },
            { data: 'pilihan_prodi' }, { data: 'skor_akhir' }, { data: 'bobot_akhir' },
            { data: 'kuota' }, { data: 'validasi_status' }, { data: 'status' }
        ],
        columnDefs: [{
            targets: [4, 5],
            render: function (data) { return Number(data || 0).toFixed(2); }
        }, {
            targets: 7,
            createdCell: function (td, cellData, rowData) {
                $(td).attr('title', rowData.validasi_detail || '');
                if (cellData !== 'LENGKAP') $(td).addClass('status-validasi');
            }
        }, {
            targets: 8,
            createdCell: function (td, cellData) {
                $(td).addClass(cellData === 'LULUS' ? 'status-lulus' :
                    (cellData === 'CADANGAN' ? 'status-cadangan' : 'status-tidak'));
            }
        }],
        language: {
            emptyTable: 'Belum ada data ranking.',
            search: 'Cari:',
            lengthMenu: 'Tampilkan _MENU_ data',
            info: 'Menampilkan _START_-_END_ dari _TOTAL_ data',
            paginate: { first: 'Awal', last: 'Akhir', next: 'Berikutnya', previous: 'Sebelumnya' }
        }
    });

    function pesan(text, type) {
        $('#ranking-pesan').html('<div class="alert alert-' + type + '">' + text + '</div>');
    }

    function tampilkanKuota() {
        var html = '';
        $('#kuota-form').empty();
        Object.keys(window.daftarProdi).forEach(function (prodi, index) {
            var id = 'kuota-' + index;
            html += '<div class="col-md-4 kuota-row"><label for="' + id + '">' +
                prodi + '</label><input id="' + id + '" class="form-control input-kuota" ' +
                'data-prodi="' + $('<div>').text(prodi).html() + '" type="number" min="0" value="' +
                (quota[prodi] || 0) + '"></div>';
        });
        $('#kuota-form').html(html);
    }

function loadQuota() {
        $.getJSON('09_ranking_pmdp_prestasi_2027.php?action=kuota', function (data) {
            quota = data || {};
            tampilkanKuota();
        }).fail(function () {
            pesan('Kuota gagal dimuat. Periksa koneksi database.', 'danger');
        });
    }

    function loadRanking() {
        pesan('Memuat ranking...', 'info');
        if (locked) {
            $.getJSON('09_ranking_pmdp_prestasi_2027.php?action=lock', function (response) {
                var rows = response.snapshot || [];
                table.clear().rows.add(rows).draw();
                pesan('Menampilkan snapshot ranking yang sudah dikunci.', 'warning');
            }).fail(function () {
                pesan('Status kunci ranking gagal dibaca.', 'danger');
            });
            return;
        }
        $.getJSON('09_daftar_nilai_pmdp_prestasi_2027.php?ajax=datatable&ranking=1&start=0&length=5000&order[0][column]=27&order[0][dir]=desc',
            function (response) {
                var grouped = {};
                (response.data || []).forEach(function (item) {
                    (grouped[item.pilihan_prodi] = grouped[item.pilihan_prodi] || []).push(item);
                });
                var rows = [];
                Object.keys(grouped).sort().forEach(function (prodi) {
                    var validRows = grouped[prodi].filter(function (item) {
                        return item.data_lengkap;
                    });
                    var invalidRows = grouped[prodi].filter(function (item) {
                        return !item.data_lengkap;
                    });
                    validRows.sort(function (a, b) {
                        return Number(b.skor_akhir) - Number(a.skor_akhir) ||
                            Number(b.bobot_akhir) - Number(a.bobot_akhir) ||
                            String(a.username).localeCompare(String(b.username));
                    });
                    var batas = Number(quota[prodi] || 0);
                    validRows.forEach(function (item, index) {
                        item.ranking = index + 1;
                        item.kuota = batas;
                        item.status = batas > 0 && index < batas ? 'LULUS' :
                            (batas > 0 && index < batas + 3 ? 'CADANGAN' : 'TIDAK LULUS');
                        rows.push(item);
                    });
                    invalidRows.forEach(function (item) {
                        item.ranking = '-';
                        item.kuota = batas;
                        item.status = 'DATA TIDAK LENGKAP';
                        rows.push(item);
                    });
                });
                table.clear().rows.add(rows).draw();
                pesan('Ranking berhasil dimuat. Periksa kuota sebelum menetapkan hasil resmi.', 'success');
            }).fail(function () { pesan('Ranking gagal dimuat.', 'danger'); });
    }

    window.daftarProdi = <?php
    $prodi = array();
    while ($prodiResult && $baris = mysqli_fetch_assoc($prodiResult)) {
        $prodi[] = $baris['pilihan_prodi'];
    }
    echo json_encode($prodi);
    ?>;
    window.daftarProdi = window.daftarProdi.reduce(function (hasil, nama) {
        hasil[nama] = true; return hasil;
    }, {});
    Object.keys(window.daftarProdi).sort().forEach(function (prodi) {
        $('#filter-prodi-ranking').append(
            $('<option>', { value: prodi, text: prodi })
        );
    });
    function updateLockUi() {
        $('#status-kunci').text(locked ? 'Ranking terkunci' : 'Belum dikunci')
            .toggleClass('label-danger', locked).toggleClass('label-default', !locked);
        $('#kunci-ranking').toggle(!locked);
        $('#buka-ranking').toggle(locked);
        $('#simpan-kuota').prop('disabled', locked);
    }
    function loadLockStatus() {
        $.getJSON('09_ranking_pmdp_prestasi_2027.php?action=lock', function (response) {
            locked = !!response.locked;
            updateLockUi();
            loadRanking();
        }).fail(function () {
            locked = false;
            updateLockUi();
            pesan('Status kunci belum tersedia. Ranking tetap dapat dimuat.', 'warning');
            loadRanking();
        });
    }
    loadQuota();
    loadLockStatus();
    $('#simpan-kuota').on('click', function () {
        if (locked) return;
        var requests = [];
        $('.input-kuota').each(function () {
            requests.push($.post('09_ranking_pmdp_prestasi_2027.php?action=kuota', {
                prodi: $(this).data('prodi'), kuota: $(this).val()
            }));
        });
        $.when.apply($, requests).done(function () { loadQuota(); loadRanking(); });
    });
    $('#muat-ranking').on('click', loadRanking);
    $('#export-ranking').on('click', function () {
        var rows = table.rows({ search: 'applied' }).data().toArray();
        if (!rows.length) {
            pesan('Belum ada data ranking untuk diekspor.', 'warning');
            return;
        }
        var headers = ['Ranking', 'ID', 'Nama', 'Program Studi', 'Skor Akhir',
            'Bobot Akhir', 'Kuota', 'Validasi Data', 'Status'];
        var html = '<html><head><meta charset="utf-8"></head><body><table border="1"><tr>';
        headers.forEach(function (header) { html += '<th>' + header + '</th>'; });
        html += '</tr>';
        rows.forEach(function (row) {
            html += '<tr><td>' + row.ranking + '</td><td>' + row.username +
                '</td><td>' + row.nama_lengkap + '</td><td>' + row.pilihan_prodi +
                '</td><td>' + Number(row.skor_akhir || 0).toFixed(2) +
                '</td><td>' + Number(row.bobot_akhir || 0).toFixed(2) +
                '</td><td>' + row.kuota + '</td><td>' + row.validasi_status +
                '</td><td>' + row.status + '</td></tr>';
        });
        html += '</table></body></html>';
        var blob = new Blob(['\ufeff', html], { type: 'application/vnd.ms-excel' });
        var link = document.createElement('a');
        link.href = URL.createObjectURL(blob);
        link.download = 'Ranking_SPMB_Prestasi_2027.xls';
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        setTimeout(function () { URL.revokeObjectURL(link.href); }, 1000);
    });
    $('#export-ranking-prodi').on('click', function () {
        var rows = table.rows({ search: 'applied' }).data().toArray();
        if (!rows.length) {
            pesan('Belum ada data ranking untuk diekspor.', 'warning');
            return;
        }
        var headers = ['Ranking', 'ID', 'Nama', 'Program Studi', 'Skor Akhir',
            'Bobot Akhir', 'Kuota', 'Validasi Data', 'Status'];
        var groups = {};
        rows.forEach(function (row) {
            (groups[row.pilihan_prodi || 'Belum Memilih Prodi'] =
                groups[row.pilihan_prodi || 'Belum Memilih Prodi'] || []).push(row);
        });
        function xml(value) {
            var plain = $('<div>').html(String(value == null ? '' : value)).text();
            return plain.replace(/&/g, '&amp;').replace(/</g, '&lt;')
                .replace(/>/g, '&gt;').replace(/"/g, '&quot;').replace(/'/g, '&apos;');
        }
        function sheetName(name, used) {
            var clean = name.replace(/[\\\/\?\*\[\]\:]/g, ' ').substring(0, 31) || 'Prodi';
            var base = clean, index = 2;
            while (used[clean]) clean = (base.substring(0, 28) + ' ' + index++).substring(0, 31);
            used[clean] = true;
            return clean;
        }
        function bytes(value) { return new TextEncoder().encode(value); }
        function numberBytes(value, size) {
            var result = new Uint8Array(size);
            var view = new DataView(result.buffer);
            if (size === 2) view.setUint16(0, value, true);
            else view.setUint32(0, value >>> 0, true);
            return result;
        }
        function joinBytes(parts) {
            var size = parts.reduce(function (total, part) { return total + part.length; }, 0);
            var result = new Uint8Array(size), offset = 0;
            parts.forEach(function (part) {
                result.set(part, offset);
                offset += part.length;
            });
            return result;
        }
        function crc32(data) {
            var table = [];
            for (var n = 0; n < 256; n++) {
                var c = n;
                for (var k = 0; k < 8; k++) c = (c & 1) ? (0xedb88320 ^ (c >>> 1)) : (c >>> 1);
                table[n] = c >>> 0;
            }
            var crc = 0xffffffff;
            for (var i = 0; i < data.length; i++) crc = table[(crc ^ data[i]) & 255] ^ (crc >>> 8);
            return (crc ^ 0xffffffff) >>> 0;
        }
        function makeZip(files) {
            var local = [], central = [], offset = 0;
            files.forEach(function (file) {
                var name = bytes(file.name), data = bytes(file.content), crc = crc32(data);
                var header = joinBytes([
                    new Uint8Array([80, 75, 3, 4]), numberBytes(20, 2), numberBytes(0, 2),
                    numberBytes(0, 2), numberBytes(0, 2), numberBytes(0, 2),
                    numberBytes(crc, 4), numberBytes(data.length, 4), numberBytes(data.length, 4),
                    numberBytes(name.length, 2), numberBytes(0, 2)
                ]);
                local.push(joinBytes([header, name, data]));
                var directory = joinBytes([
                    new Uint8Array([80, 75, 1, 2]), numberBytes(20, 2), numberBytes(20, 2),
                    numberBytes(0, 2), numberBytes(0, 2), numberBytes(0, 2), numberBytes(0, 2),
                    numberBytes(crc, 4), numberBytes(data.length, 4), numberBytes(data.length, 4),
                    numberBytes(name.length, 2), numberBytes(0, 2), numberBytes(0, 2),
                    numberBytes(0, 2), numberBytes(0, 2), numberBytes(0, 4), numberBytes(offset, 4)
                ]);
                central.push(joinBytes([directory, name]));
                offset += header.length + name.length + data.length;
            });
            var centralData = joinBytes(central);
            var end = joinBytes([
                new Uint8Array([80, 75, 5, 6]), numberBytes(0, 2), numberBytes(0, 2),
                numberBytes(files.length, 2), numberBytes(files.length, 2),
                numberBytes(centralData.length, 4), numberBytes(offset, 4), numberBytes(0, 2)
            ]);
            return joinBytes(local.concat([centralData, end]));
        }
        var usedNames = {};
        var sheets = [], relationships = '', sheetList = '', sheetNumber = 0;
        Object.keys(groups).sort().forEach(function (prodi) {
            sheetNumber++;
            var sheetRows = '<row r="1">' + headers.map(function (header, index) {
                return '<c r="' + String.fromCharCode(65 + index) + '1" t="inlineStr"><is><t>' +
                    xml(header) + '</t></is></c>';
            }).join('') + '</Row>';
            sheetRows = sheetRows.replace('</Row>', '</row>');
            groups[prodi].forEach(function (row) {
                var values = [row.ranking, row.username, row.nama_lengkap, row.pilihan_prodi,
                    Number(row.skor_akhir || 0).toFixed(2), Number(row.bobot_akhir || 0).toFixed(2),
                    row.kuota, row.validasi_status, row.status];
                var rowNumber = groups[prodi].indexOf(row) + 2;
                sheetRows += '<row r="' + rowNumber + '">' + values.map(function (value, index) {
                    return '<c r="' + String.fromCharCode(65 + index) + rowNumber +
                        '" t="inlineStr"><is><t>' + xml(value) + '</t></is></c>';
                }).join('') + '</row>';
            });
            sheets.push({
                name: 'xl/worksheets/sheet' + sheetNumber + '.xml',
                content: '<?xml version="1.0" encoding="UTF-8"?>' +
                    '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><sheetData>' +
                    sheetRows + '</sheetData></worksheet>'
            });
            var safeSheetName = xml(sheetName(prodi, usedNames));
            sheetList += '<sheet name="' + safeSheetName + '" sheetId="' + sheetNumber +
                '" r:id="rId' + sheetNumber + '"/>';
            relationships += '<Relationship Id="rId' + sheetNumber +
                '" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" ' +
                'Target="worksheets/sheet' + sheetNumber + '.xml"/>';
        });
        var workbook = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' +
            '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" ' +
            'xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"><sheets>' +
            sheetList + '</sheets></workbook>';
        var files = [
            { name: '[Content_Types].xml', content: '<?xml version="1.0" encoding="UTF-8"?>' +
                '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">' +
                '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>' +
                '<Default Extension="xml" ContentType="application/xml"/>' +
                '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>' +
                '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>' +
                sheets.map(function (sheet) {
                    return '<Override PartName="/' + sheet.name + '" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>';
                }).join('') + '</Types>' },
            { name: '_rels/.rels', content: '<?xml version="1.0" encoding="UTF-8"?>' +
                '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">' +
                '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/></Relationships>' },
            { name: 'xl/workbook.xml', content: workbook },
            { name: 'xl/_rels/workbook.xml.rels', content: '<?xml version="1.0" encoding="UTF-8"?>' +
                '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">' +
                relationships + '<Relationship Id="rId' + (sheetNumber + 1) +
                '" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/></Relationships>' },
            { name: 'xl/styles.xml', content: '<?xml version="1.0" encoding="UTF-8"?>' +
                '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><fonts count="1"><font><sz val="11"/><name val="Arial"/></font></fonts><fills count="1"><fill><patternFill patternType="none"/></fill></fills><borders count="1"><border/></borders><cellStyleXfs count="1"><xf/></cellStyleXfs><cellXfs count="1"><xf/></cellXfs></styleSheet>' }
        ].concat(sheets);
        var blob = new Blob([makeZip(files)], { type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' });
        var link = document.createElement('a');
        link.href = URL.createObjectURL(blob);
        link.download = 'Ranking_SPMB_Prestasi_2027_per_Prodi.xlsx';
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        setTimeout(function () { URL.revokeObjectURL(link.href); }, 1000);
    });
    $('#kunci-ranking').on('click', function () {
        var jumlahData = table.rows().data().toArray().length;
        if (!jumlahData) {
            pesan('Muat ranking terlebih dahulu.', 'warning');
            return;
        }
        if (!confirm('Kunci hasil ranking saat ini?')) return;
        $.post('09_ranking_pmdp_prestasi_2027.php?action=lock', {
            mode: 'lock',
            snapshot: JSON.stringify(table.rows().data().toArray())
        }, function (response) {
            if (response.success) {
                locked = true;
                updateLockUi();
                pesan(response.message, 'success');
            } else {
                pesan(response.message, 'danger');
            }
        }, 'json').fail(function (xhr) {
            pesan('Kunci ranking gagal diproses. HTTP ' + xhr.status + '.', 'danger');
        });
    });
    $('#buka-ranking').on('click', function () {
        if (!confirm('Buka kunci ranking? Hasil dapat berubah setelah kuota disimpan ulang.')) return;
        $.post('09_ranking_pmdp_prestasi_2027.php?action=lock', { mode: 'unlock' }, function (response) {
            if (response.success) {
                locked = false;
                updateLockUi();
                pesan(response.message, 'success');
                loadRanking();
            } else {
                pesan(response.message, 'danger');
            }
        }, 'json').fail(function (xhr) {
            pesan('Buka kunci gagal diproses. HTTP ' + xhr.status + '.', 'danger');
        });
    });
    $('#filter-prodi-ranking').on('change', function () {
        table.column(3).search(this.value).draw();
    });
})();
</script>
