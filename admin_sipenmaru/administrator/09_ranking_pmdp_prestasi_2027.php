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

if (isset($_GET['action']) && $_GET['action'] === 'kuota') {
    header('Content-Type: application/json; charset=utf-8');
    $method = $_SERVER['REQUEST_METHOD'];
    if ($method === 'POST') {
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
                        <th>Skor Akhir</th><th>Bobot Akhir</th><th>Kuota</th><th>Status</th>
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
    var table = $('#ranking-table').DataTable({
        data: [],
        pageLength: 25,
        order: [[3, 'asc'], [4, 'desc']],
        columns: [
            { data: 'ranking' }, { data: 'username' }, { data: 'nama_lengkap' },
            { data: 'pilihan_prodi' }, { data: 'skor_akhir' }, { data: 'bobot_akhir' },
            { data: 'kuota' }, { data: 'status' }
        ],
        columnDefs: [{
            targets: [4, 5],
            render: function (data) { return Number(data || 0).toFixed(2); }
        }, {
            targets: 7,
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
        });
    }

    function loadRanking() {
        pesan('Memuat ranking...', 'info');
        $.getJSON('09_daftar_nilai_pmdp_prestasi_2027.php?ajax=datatable&ranking=1&start=0&length=5000&order[0][column]=27&order[0][dir]=desc',
            function (response) {
                var grouped = {};
                (response.data || []).forEach(function (item) {
                    (grouped[item.pilihan_prodi] = grouped[item.pilihan_prodi] || []).push(item);
                });
                var rows = [];
                Object.keys(grouped).sort().forEach(function (prodi) {
                    grouped[prodi].sort(function (a, b) {
                        return Number(b.skor_akhir) - Number(a.skor_akhir) ||
                            Number(b.bobot_akhir) - Number(a.bobot_akhir) ||
                            String(a.username).localeCompare(String(b.username));
                    });
                    var batas = Number(quota[prodi] || 0);
                    grouped[prodi].forEach(function (item, index) {
                        item.ranking = index + 1;
                        item.kuota = batas;
                        item.status = batas > 0 && index < batas ? 'LULUS' :
                            (batas > 0 && index < batas + 3 ? 'CADANGAN' : 'TIDAK LULUS');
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
    loadQuota();
    $('#simpan-kuota').on('click', function () {
        var requests = [];
        $('.input-kuota').each(function () {
            requests.push($.post('09_ranking_pmdp_prestasi_2027.php?action=kuota', {
                prodi: $(this).data('prodi'), kuota: $(this).val()
            }));
        });
        $.when.apply($, requests).done(function () { loadQuota(); loadRanking(); });
    });
    $('#muat-ranking').on('click', loadRanking);
    $('#filter-prodi-ranking').on('change', function () {
        table.column(3).search(this.value).draw();
    });
})();
</script>
