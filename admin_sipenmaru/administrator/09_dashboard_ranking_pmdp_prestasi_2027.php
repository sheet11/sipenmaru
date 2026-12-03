<?php
include '01_nav.php';
$prodiResult = mysqli_query($kon, "SELECT DISTINCT pilihan_prodi FROM tb_formulir3
    WHERE status='Sudah Membayar' AND pilihan_prodi IS NOT NULL AND pilihan_prodi != ''
    ORDER BY pilihan_prodi ASC");
$prodi = array();
while ($prodiResult && $baris = mysqli_fetch_assoc($prodiResult)) {
    $prodi[] = $baris['pilihan_prodi'];
}
?>
<style>
    .dashboard-filter { max-width: 420px; margin-bottom: 15px; }
    .dashboard-summary th, .dashboard-summary td { text-align: center; }
    .dashboard-summary th:first-child, .dashboard-summary td:first-child { text-align: left; }
</style>
<aside class="right-side">
    <section class="content-header">
        <h1>Dashboard Ranking <small>SPMB Prestasi 2027</small></h1>
    </section>
    <section class="content">
        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title">Ringkasan hasil seleksi</h3>
                <div class="box-tools pull-right">
                    <span id="dashboard-status" class="label label-default">Memuat...</span>
                </div>
            </div>
            <div class="box-body">
                <div id="dashboard-pesan"></div>
                <div class="dashboard-filter">
                    <label for="dashboard-prodi">Filter Program Studi</label>
                    <select id="dashboard-prodi" class="form-control">
                        <option value="">Semua Program Studi</option>
                        <?php foreach ($prodi as $namaProdi) { ?>
                            <option value="<?php echo htmlspecialchars($namaProdi, ENT_QUOTES, 'UTF-8'); ?>">
                                <?php echo htmlspecialchars($namaProdi, ENT_QUOTES, 'UTF-8'); ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
                <button id="dashboard-refresh" class="btn btn-primary">
                    <i class="fa fa-refresh"></i> Muat Ulang Ringkasan
                </button>
                <hr>
                <div id="dashboard-cards" class="row"></div>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped dashboard-summary">
                        <thead><tr>
                            <th>Program Studi</th><th>Peserta</th><th>Kuota</th>
                            <th>Data Lengkap</th><th>Perlu Dilengkapi</th><th>Lulus</th><th>Cadangan</th>
                        </tr></thead>
                        <tbody id="dashboard-prodi-body"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</aside>
<script>
(function () {
    var $ = jQuery;
    var quota = {};
    var allRows = [];
    var locked = false;

    function showMessage(text, type) {
        $('#dashboard-pesan').html('<div class="alert alert-' + type + '">' + text + '</div>');
    }

    function buildSummary() {
        var filter = $('#dashboard-prodi').val();
        var rows = allRows.filter(function (row) {
            return !filter || row.pilihan_prodi === filter;
        });
        var total = 0, lengkap = 0, belum = 0, lulus = 0, cadangan = 0;
        var perProdi = {};
        rows.forEach(function (row) {
            var prodi = row.pilihan_prodi || 'Belum memilih prodi';
            if (!perProdi[prodi]) perProdi[prodi] = { peserta: 0, lengkap: 0, belum: 0, lulus: 0, cadangan: 0 };
            var item = perProdi[prodi];
            total++; item.peserta++;
            if (row.data_lengkap) { lengkap++; item.lengkap++; }
            else { belum++; item.belum++; }
            if (row.status === 'LULUS') { lulus++; item.lulus++; }
            if (row.status === 'CADANGAN') { cadangan++; item.cadangan++; }
        });
        var cards = [
            ['Total Peserta', total, 'primary'],
            ['Data Lengkap', lengkap, 'success'],
            ['Perlu Dilengkapi', belum, 'warning'],
            ['Lulus', lulus, 'success'],
            ['Cadangan', cadangan, 'info']
        ];
        $('#dashboard-cards').html(cards.map(function (card) {
            return '<div class="col-md-2 col-sm-4 col-xs-6"><div class="small-box bg-' +
                card[2] + '"><div class="inner"><h3>' + card[1] +
                '</h3><p>' + card[0] + '</p></div></div></div>';
        }).join(''));
        var html = '';
        Object.keys(perProdi).sort().forEach(function (prodi) {
            var item = perProdi[prodi];
            html += '<tr><td>' + $('<div>').text(prodi).html() + '</td><td>' + item.peserta +
                '</td><td>' + (quota[prodi] || 0) + '</td><td>' + item.lengkap +
                '</td><td>' + item.belum + '</td><td>' + item.lulus +
                '</td><td>' + item.cadangan + '</td></tr>';
        });
        $('#dashboard-prodi-body').html(html || '<tr><td colspan="7">Belum ada data.</td></tr>');
    }

    function loadRows() {
        showMessage('Memuat ringkasan...', 'info');
        var url = locked ? '09_ranking_pmdp_prestasi_2027.php?action=lock' :
            '09_daftar_nilai_pmdp_prestasi_2027.php?ajax=datatable&ranking=1&start=0&length=5000&order[0][column]=27&order[0][dir]=desc';
        $.getJSON(url, function (response) {
            if (locked) {
                allRows = response.snapshot || [];
            } else {
                var grouped = {};
                (response.data || []).forEach(function (row) {
                    (grouped[row.pilihan_prodi] = grouped[row.pilihan_prodi] || []).push(row);
                });
                allRows = [];
                Object.keys(grouped).sort().forEach(function (prodi) {
                    var valid = grouped[prodi].filter(function (row) { return row.data_lengkap; });
                    var invalid = grouped[prodi].filter(function (row) { return !row.data_lengkap; });
                    valid.sort(function (a, b) {
                        return Number(b.skor_akhir) - Number(a.skor_akhir) ||
                            Number(b.bobot_akhir) - Number(a.bobot_akhir);
                    });
                    var batas = Number(quota[prodi] || 0);
                    valid.forEach(function (row, index) {
                        row.status = batas > 0 && index < batas ? 'LULUS' :
                            (batas > 0 && index < batas + 3 ? 'CADANGAN' : 'TIDAK LULUS');
                        allRows.push(row);
                    });
                    invalid.forEach(function (row) {
                        row.status = 'DATA TIDAK LENGKAP';
                        allRows.push(row);
                    });
                });
            }
            buildSummary();
            showMessage('Ringkasan berhasil dimuat.', 'success');
        }).fail(function () {
            showMessage('Ringkasan gagal dimuat.', 'danger');
        });
    }

    function start() {
        $.getJSON('09_ranking_pmdp_prestasi_2027.php?action=kuota', function (data) {
            quota = data || {};
            $.getJSON('09_ranking_pmdp_prestasi_2027.php?action=lock', function (status) {
                locked = !!status.locked;
                $('#dashboard-status').text(locked ? 'Ranking terkunci' : 'Simulasi');
                loadRows();
            });
        });
    }

    $('#dashboard-prodi').on('change', buildSummary);
    $('#dashboard-refresh').on('click', start);
    start();
})();
</script>
