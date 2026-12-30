<?php
include "01_nav.php";
error_reporting(0);
include "../config/koneksi.php";

$tingkatText = [
    1 => "Internasional",
    2 => "Nasional",
    3 => "Regional",
    4 => "Provinsi",
    5 => "Kabupaten/Kota",
    6 => "Kecamatan",
    7 => "Sekolah"
];

function portalPrestasiEditPayload($row) {
    $payload = [
        'id' => (int) ($row['id'] ?? 0),
        'jenis' => (string) ($row['jenis_prestasi'] ?? ''),
        'nama' => (string) ($row['nama'] ?? ''),
        'tingkat' => (string) ($row['tingkat'] ?? ''),
        'ket' => (string) ($row['ket'] ?? ''),
        'juz' => (string) ($row['juz'] ?? ''),
        'bahasa' => (string) ($row['bahasa'] ?? ''),
        'tanggal' => (string) ($row['tgl'] ?? '')
    ];
    return htmlspecialchars(json_encode($payload, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_HEX_TAG), ENT_QUOTES, 'UTF-8');
}

function portalPrestasiTingkatText($jenis, $tingkat, $fallback) {
    $tingkat = (string) $tingkat;
    if ($jenis === 'Prestasi Non Akademik') {
        $labels = ['1' => 'Internasional', '2' => 'Nasional', '3' => 'Regional/Provinsi', '4' => 'Kabupaten/Kota'];
        return $labels[$tingkat] ?? '-';
    }
    if (in_array($jenis, ['Paskibraka', 'Pengurus Organisasi', 'Organisasi', 'Prestasi Organisasi'], true)) {
        $labels = ['7' => 'Sekolah', '5' => 'Kabupaten/Kota', '4' => 'Provinsi', '2' => 'Nasional'];
        return $labels[$tingkat] ?? '-';
    }
    return $fallback[$tingkat] ?? '-';
}

function portalPrestasiProof($filename) {
    $safeFilename = basename((string) $filename);
    if ($safeFilename === '') {
        return '<span class="prestasi-proof-missing">Bukti tidak tersedia</span>';
    }

    $url = 'prestasi/' . rawurlencode($safeFilename);
    $escapedUrl = htmlspecialchars($url, ENT_QUOTES, 'UTF-8');
    $escapedName = htmlspecialchars($safeFilename, ENT_QUOTES, 'UTF-8');
    return '<a class="prestasi-proof-link" href="' . $escapedUrl . '" target="_blank" rel="noopener" aria-label="Buka bukti prestasi ' . $escapedName . '"><img src="' . $escapedUrl . '" alt="Bukti prestasi ' . $escapedName . '" loading="lazy"></a>';
}
?>

<!-- TAMBAHKAN SWEETALERT2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function prestigeAlertClasses(confirmButton) {
    var classes = {
        popup: 'portal-swal-popup',
        title: 'portal-swal-title',
        htmlContainer: 'portal-swal-content'
    };
    if (confirmButton) classes.confirmButton = confirmButton;
    return classes;
}
</script>

<!-- NOTIFIKASI SETELAH HAPUS -->
<?php if (isset($_GET['status'])): ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    <?php if ($_GET['status'] == 'success' || $_GET['status'] == 'edit_success'): ?>
        Swal.fire({
            icon: 'success',
            iconColor: '#176b57',
            title: '<?= $_GET['status'] == 'edit_success' ? 'Berhasil Diperbarui!' : 'Berhasil Dihapus!'; ?>',
            text: '<?= $_GET['status'] == 'edit_success' ? 'Data prestasi berhasil diperbarui.' : 'Data prestasi berhasil dihapus dari sistem'; ?>',
            confirmButtonText: '<i class="fa fa-check"></i> OK',
            customClass: prestigeAlertClasses('portal-swal-confirm'),
            buttonsStyling: false
        }).then(() => {
            // Hapus parameter status dari URL
            window.history.replaceState({}, document.title, '04_upload_prestasi.php');
        });
    <?php elseif ($_GET['status'] == 'error' || $_GET['status'] == 'edit_error'): ?>
        Swal.fire({
            icon: 'error',
            iconColor: '#b7424c',
            title: '<?= $_GET['status'] == 'edit_error' ? 'Gagal Memperbarui!' : 'Gagal Menghapus!'; ?>',
            text: '<?= $_GET['status'] == 'edit_error' ? 'Data prestasi gagal diperbarui. Silakan periksa kembali data dan berkas.' : 'Data prestasi gagal dihapus. Silakan coba lagi.'; ?>',
            confirmButtonText: '<i class="fa fa-times"></i> OK',
            customClass: prestigeAlertClasses('portal-swal-danger'),
            buttonsStyling: false
        }).then(() => {
            // Hapus parameter status dari URL
            window.history.replaceState({}, document.title, '04_upload_prestasi.php');
        });
    <?php endif; ?>
});
</script>
<?php endif; ?>

<div id="page-wrapper">
  <div id="page-inner">
    <h2>Data Prestasi</h2>
    <h5>Kelola dan pantau prestasi yang Anda ajukan.</h5>
    <div>
      <hr>
      <a id="add-prestasi-button" class="btn btn-success btn-sm" href="04_input_prestasi.php"><i class="fa fa-plus"></i> Tambah Prestasi</a>
      <script>
      document.addEventListener('DOMContentLoaded', function() {
          var addPrestasiButton = document.getElementById('add-prestasi-button');
          if (!addPrestasiButton) return;

          addPrestasiButton.addEventListener('click', function(event) {
              event.preventDefault();
              var targetUrl = this.href;
              var notificationPoints = [
                  'Prestasi yang dapat diinput adalah prestasi yang diperoleh selama menempuh pendidikan di jenjang SMA/SMK/MA sederajat.',
                  'Prestasi akademik dan nonakademik yang diakui adalah prestasi dari kompetisi yang diselenggarakan oleh lembaga kredibel dan akuntabel, baik secara daring maupun luring, dengan mekanisme seleksi, penilaian, dan pemeringkatan yang jelas.',
                  'Pembobotan mempertimbangkan tingkat kompetisi, jumlah peserta, serta distribusi penghargaan. Kompetisi dengan pemberian penghargaan massal tanpa seleksi yang jelas tidak diperhitungkan.'
              ];
              var message = notificationPoints.map(function(point, index) {
                  return (index + 1) + '. ' + point;
              }).join('\n\n');
              var pointsHtml = '<ol style="margin:0; padding-left:1.4em; text-align:left;">' +
                  notificationPoints.map(function(point) {
                      return '<li style="margin-bottom:10px;">' + point + '</li>';
                  }).join('') + '</ol>';

              if (window.Swal) {
                  Swal.fire({
                      icon: 'info',
                      title: 'Informasi Prestasi',
                      html: pointsHtml,
                      width: '640px',
                      confirmButtonText: 'Mengerti',
                      customClass: prestigeAlertClasses('portal-swal-confirm'),
                      buttonsStyling: false
                  }).then(function() {
                      window.location.assign(targetUrl);
                  });
              } else {
                  window.alert(message);
                  window.location.assign(targetUrl);
              }
          });
      });
      </script>
      <hr>

<?php
$qt = mysqli_query($kon, "
  SELECT * FROM tb_prestasi
  WHERE username = '$_SESSION[username]'
  AND (
        jenis_prestasi = 'Prestasi Akademik'
        OR jenis_prestasi = 'Prestasi Non Akademik'
      )
  ORDER BY tgl DESC
");

if (mysqli_num_rows($qt) > 0) {
?>
<h2 class="prestasi-section-title">Prestasi Akademik & Non Akademik</h2>
<div class="prestasi-table-scroll">
<table class="table table-bordered prestasi-data-table prestasi-table-standard">
  <colgroup><col style="width:5%"><col style="width:16%"><col style="width:13%"><col style="width:12%"><col style="width:14%"><col style="width:16%"><col style="width:16%"><col style="width:8%"></colgroup>
  <thead>
    <tr>
      <th>No</th>
      <th>Nama</th>
      <th>Bidang</th>
      <th>Tingkat</th>
      <th>Tanggal</th>
      <th>Bukti</th>
      <th>Keterangan</th>
      <th>Aksi</th>
    </tr>
  </thead>
  <?php $no=1; while($r=mysqli_fetch_assoc($qt)){ $editPayload = portalPrestasiEditPayload($r); ?>
  <tr>
    <td><?= $no++; ?></td>
    <td><?= htmlspecialchars($r['nama']); ?></td>
    <td><?= $r['jenis_prestasi'] === 'Prestasi Non Akademik' ? htmlspecialchars($r['bahasa'] ?? '-') : '-'; ?></td>
    <td><?= portalPrestasiTingkatText($r['jenis_prestasi'], $r['tingkat'], $tingkatText); ?></td>
    <td><?= $r['tgl']; ?></td>
    <td class="prestasi-proof-cell"><?= portalPrestasiProof($r['bukti_n']); ?></td>
    <td><?= htmlspecialchars($r['ket']); ?></td>
    <td>
      <button type="button" class="btn btn-success btn-sm prestasi-edit-btn" data-prestasi="<?= $editPayload; ?>" onclick="bukaEditPrestasi(this)">
        <i class="fa fa-pencil"></i> Edit
      </button>
      <button type="button" onclick="konfirmasiHapus(this.getAttribute('data-prestasi-id'), this.getAttribute('data-prestasi-name'))" data-prestasi-id="<?= (int) $r['id']; ?>" data-prestasi-name="<?= htmlspecialchars($r['nama'], ENT_QUOTES, 'UTF-8'); ?>" class="btn btn-danger btn-sm prestasi-delete-btn">
        <i class="fa fa-trash"></i> Hapus
      </button>
    </td>
  </tr>
  <?php } ?>
</table>
</div>
<?php } ?>

<?php
$qt = mysqli_query($kon, "
  SELECT * FROM tb_prestasi
  WHERE username = '$_SESSION[username]'
    AND jenis_prestasi = 'Pengurus Organisasi'
  ORDER BY tgl DESC
");

if (mysqli_num_rows($qt) > 0) {
?>
<h2 class="prestasi-section-title">Pengurus Organisasi</h2>
<div class="prestasi-table-scroll">
<table class="table table-bordered prestasi-data-table prestasi-table-standard">
  <colgroup><col style="width:6%"><col style="width:20%"><col style="width:14%"><col style="width:14%"><col style="width:14%"><col style="width:16%"><col style="width:16%"></colgroup>
  <thead>
    <tr>
      <th>No</th>
      <th>Nama Organisasi</th>
      <th>Tingkat</th>
      <th>Tanggal</th>
      <th>Jabatan</th>
      <th>Bukti</th>
      <th>Aksi</th>
    </tr>
  </thead>
  <?php $no=1; while($r=mysqli_fetch_assoc($qt)){ $editPayload = portalPrestasiEditPayload($r); ?>
  <tr>
    <td><?= $no++; ?></td>
    <td><?= htmlspecialchars($r['nama'] ?? ''); ?></td>
    <td><?= portalPrestasiTingkatText($r['jenis_prestasi'], $r['tingkat'], $tingkatText); ?></td>
    <td><?= htmlspecialchars($r['tgl'] ?? ''); ?></td>
    <td><?= htmlspecialchars($r['ket'] ?? ''); ?></td>
    <td class="prestasi-proof-cell"><?= portalPrestasiProof($r['bukti_n']); ?></td>
    <td>
      <button type="button" class="btn btn-success btn-sm prestasi-edit-btn" data-prestasi="<?= $editPayload; ?>" onclick="bukaEditPrestasi(this)">
        <i class="fa fa-pencil"></i> Edit
      </button>
      <button type="button" onclick="konfirmasiHapus(this.getAttribute('data-prestasi-id'), this.getAttribute('data-prestasi-name'))" data-prestasi-id="<?= (int) $r['id']; ?>" data-prestasi-name="<?= htmlspecialchars($r['nama'] ?? 'Pengurus Organisasi', ENT_QUOTES, 'UTF-8'); ?>" class="btn btn-danger btn-sm prestasi-delete-btn">
        <i class="fa fa-trash"></i> Hapus
      </button>
    </td>
  </tr>
  <?php } ?>
</table>
</div>
<?php } ?>

<?php
$qt = mysqli_query($kon, "
  SELECT * FROM tb_prestasi 
  WHERE username='$_SESSION[username]' 
  AND jenis_prestasi = 'Prestasi Akademik (Juara Kelas)'
  ORDER BY tgl DESC
");

if (mysqli_num_rows($qt) > 0) {
?>
<h2 class="prestasi-section-title">Prestasi Juara Kelas</h2>

<div class="prestasi-table-scroll">
<table class="table table-bordered prestasi-data-table prestasi-table-standard">
  <colgroup><col style="width:6%"><col style="width:18%"><col style="width:13%"><col style="width:14%"><col style="width:16%"><col style="width:16%"><col style="width:17%"></colgroup>
  <thead>
    <tr>
      <th>No</th>
      <th>Nama</th>
      <th>Tingkat</th>
      <th>Tanggal</th>
      <th>Bukti</th>
      <th>Keterangan</th>
      <th>Aksi</th>
    </tr>
  </thead>

  <?php $no=1; while($r=mysqli_fetch_assoc($qt)){ $editPayload = portalPrestasiEditPayload($r); ?>
  <tr>
    <td><?= $no++; ?></td>
    <td><?= htmlspecialchars($r['nama'] ?? 'Juara Kelas / Sekolah'); ?></td>
    <td><?= portalPrestasiTingkatText($r['jenis_prestasi'], $r['tingkat'], $tingkatText); ?></td>
    <td><?= $r['tgl']; ?></td>
    <td class="prestasi-proof-cell"><?= portalPrestasiProof($r['bukti_n']); ?></td>
    <td><?= htmlspecialchars($r['ket']); ?></td>
    <td>
      <button type="button" class="btn btn-success btn-sm prestasi-edit-btn" data-prestasi="<?= $editPayload; ?>" onclick="bukaEditPrestasi(this)">
        <i class="fa fa-pencil"></i> Edit
      </button>
      <button type="button" onclick="konfirmasiHapus(this.getAttribute('data-prestasi-id'), this.getAttribute('data-prestasi-name'))" data-prestasi-id="<?= (int) $r['id']; ?>" data-prestasi-name="Juara Kelas" class="btn btn-danger btn-sm prestasi-delete-btn">
        <i class="fa fa-trash"></i> Hapus
      </button>
    </td>
  </tr>
  <?php } ?>

</table>
</div>
<?php } ?>

<?php
// Tahfiz
$qt = mysqli_query($kon, "
  SELECT * FROM tb_prestasi
  WHERE username='$_SESSION[username]' AND jenis_prestasi='Tahfiz' AND juz IS NOT NULL AND juz<>'' ORDER BY tgl DESC
");
if (mysqli_num_rows($qt)>0) {
?>
<h2 class="prestasi-section-title">Prestasi Tahfiz</h2>
<div class="prestasi-table-scroll">
<table class="table table-bordered prestasi-data-table prestasi-table-tahfiz">
  <colgroup><col style="width:6%"><col style="width:15%"><col style="width:27%"><col style="width:18%"><col style="width:34%"></colgroup>
  <thead>
  <tr>
    <th>No</th>
    <!-- <th>Tingkat</th> -->
    <th>Tanggal</th>
    <th>Bukti</th>
    <th>Juz</th>
    <th>Aksi</th>
  </tr>
</thead>
<?php $no=1; while($r=mysqli_fetch_assoc($qt)){ $editPayload = portalPrestasiEditPayload($r); ?>
<tr>
  <td><?= $no++; ?></td>
  <!-- <td><?= $tingkatText[$r['tingkat']] ?? '-'; ?></td> -->
  <td><?= $r['tgl']; ?></td>
  <td class="prestasi-proof-cell"><?= portalPrestasiProof($r['bukti_n']); ?></td>
  <td><?= htmlspecialchars($r['juz']); ?></td>
  <td>
    <button type="button" class="btn btn-success btn-sm prestasi-edit-btn" data-prestasi="<?= $editPayload; ?>" onclick="bukaEditPrestasi(this)">
      <i class="fa fa-pencil"></i> Edit
    </button>
    <button type="button" onclick="konfirmasiHapus(this.getAttribute('data-prestasi-id'), this.getAttribute('data-prestasi-name'))" data-prestasi-id="<?= (int) $r['id']; ?>" data-prestasi-name="Tahfiz <?= htmlspecialchars($r['juz'], ENT_QUOTES, 'UTF-8'); ?>" class="btn btn-danger btn-sm prestasi-delete-btn">
      <i class="fa fa-trash"></i> Hapus
    </button>
  </td>
</tr>
<?php } ?>
</table>
</div>
<?php } ?>

<?php
// Paskibraka
$qt = mysqli_query($kon, "SELECT * FROM tb_prestasi WHERE username='$_SESSION[username]' AND jenis_prestasi='Paskibraka' ORDER BY tgl DESC");
if (mysqli_num_rows($qt)>0) {
?>
<h2 class="prestasi-section-title">Paskibraka</h2>
<div class="prestasi-table-scroll">
<table class="table table-bordered prestasi-data-table prestasi-table-paskibraka">
  <colgroup><col style="width:6%"><col style="width:18%"><col style="width:16%"><col style="width:24%"><col style="width:36%"></colgroup>
  <thead>
    <tr>
      <th>No</th>
      <th>Tingkat</th>
      <th>Tanggal</th>
      <th>Bukti</th>
      <th>Aksi</th>
    </tr>
  </thead>
<?php $no=1; while($r=mysqli_fetch_assoc($qt)){ $editPayload = portalPrestasiEditPayload($r); ?>
<tr>
  <td><?= $no++; ?></td>
  <td><?= portalPrestasiTingkatText($r['jenis_prestasi'], $r['tingkat'], $tingkatText); ?></td>
  <td><?= $r['tgl']; ?></td>
  <td class="prestasi-proof-cell"><?= portalPrestasiProof($r['bukti_n']); ?></td>
  <td>
    <button type="button" class="btn btn-success btn-sm prestasi-edit-btn" data-prestasi="<?= $editPayload; ?>" onclick="bukaEditPrestasi(this)">
      <i class="fa fa-pencil"></i> Edit
    </button>
    <button type="button" onclick="konfirmasiHapus(this.getAttribute('data-prestasi-id'), this.getAttribute('data-prestasi-name'))" data-prestasi-id="<?= (int) $r['id']; ?>" data-prestasi-name="Paskibraka" class="btn btn-danger btn-sm prestasi-delete-btn">
      <i class="fa fa-trash"></i> Hapus
    </button>
  </td>
</tr>
<?php } ?>
</table>
</div>
<?php } ?>

<?php
// Kemampuan Berbahasa Asing
$qt = mysqli_query($kon, "SELECT * FROM tb_prestasi WHERE username='$_SESSION[username]' AND jenis_prestasi='Kemampuan Berbahasa Asing' ORDER BY tgl DESC");
if (mysqli_num_rows($qt)>0) {
?>
<h2 class="prestasi-section-title">Kemampuan Bahasa Asing</h2>
<div class="prestasi-table-scroll">
<table class="table table-bordered prestasi-data-table prestasi-table-language">
  <colgroup><col style="width:6%"><col style="width:18%"><col style="width:16%"><col style="width:14%"><col style="width:22%"><col style="width:24%"></colgroup>
  <thead>
    <tr>
      <th>No</th>
      <th>Bahasa</th>
      <th>Level/Nilai</th>
      <th>Tanggal</th>
      <th>Bukti</th>
      <th>Aksi</th>
    </tr>
  </thead>
<?php $no=1; while($r=mysqli_fetch_assoc($qt)){ $editPayload = portalPrestasiEditPayload($r); ?>
<tr>
  <td><?= $no++; ?></td>
  <td><?= htmlspecialchars($r['bahasa']); ?></td>
  <td><?= htmlspecialchars($r['ket']); ?></td>
  <td><?= $r['tgl']; ?></td>
  <td class="prestasi-proof-cell"><?= portalPrestasiProof($r['bukti_n']); ?></td>
  <td>
    <button type="button" class="btn btn-success btn-sm prestasi-edit-btn" data-prestasi="<?= $editPayload; ?>" onclick="bukaEditPrestasi(this)">
      <i class="fa fa-pencil"></i> Edit
    </button>
    <button type="button" onclick="konfirmasiHapus(this.getAttribute('data-prestasi-id'), this.getAttribute('data-prestasi-name'))" data-prestasi-id="<?= (int) $r['id']; ?>" data-prestasi-name="Bahasa <?= htmlspecialchars($r['bahasa'], ENT_QUOTES, 'UTF-8'); ?>" class="btn btn-danger btn-sm prestasi-delete-btn">
      <i class="fa fa-trash"></i> Hapus
    </button>
  </td>
</tr>
<?php } ?>
</table>
</div>
<?php } ?>

    </div>
  </div>
</div>

<div class="modal fade" id="modalEditPrestasi" tabindex="-1" role="dialog" aria-labelledby="modalEditPrestasiTitle" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content prestasi-edit-modal">
      <form method="post" action="04_proses_edit_prestasi.php" enctype="multipart/form-data" id="formEditPrestasi">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Tutup"><span aria-hidden="true">&times;</span></button>
          <span class="prestasi-edit-eyebrow">Perbarui data</span>
          <h3 class="modal-title" id="modalEditPrestasiTitle">Edit Prestasi</h3>
          <p id="editPrestasiJenisLabel"></p>
        </div>
        <div class="modal-body">
          <input type="hidden" name="id" id="editPrestasiId">
          <input type="hidden" name="jenis_prestasi" id="editPrestasiJenis">
          <div class="prestasi-edit-grid">
            <div class="form-group" id="editPrestasiNamaGroup">
              <label for="editPrestasiNama">Nama Prestasi</label>
              <input type="text" class="form-control" name="nama" id="editPrestasiNama">
            </div>
            <div class="form-group" id="editPrestasiTingkatGroup">
              <label for="editPrestasiTingkat">Tingkat</label>
              <select class="form-control" name="tingkat" id="editPrestasiTingkat">
                <option value="" disabled selected>Pilih tingkat</option>
                <option value="1">Internasional</option>
                <option value="2">Nasional</option>
                <option value="3">Regional</option>
                <option value="4">Provinsi</option>
                <option value="5">Kabupaten/Kota</option>
                <option value="6">Kecamatan</option>
                <option value="7">Sekolah</option>
              </select>
            </div>
            <div class="form-group" id="editPrestasiKetGroup">
              <label for="editPrestasiKet">Keterangan / Nilai</label>
              <input type="text" class="form-control" name="ket" id="editPrestasiKet">
            </div>
            <div class="form-group" id="editPrestasiJuzGroup">
              <label for="editPrestasiJuz">Jumlah Juz</label>
              <select class="form-control" name="juz" id="editPrestasiJuz">
                <option value="" disabled selected>Pilih jumlah juz</option>
                <option value="1 juz">1 Juz</option>
                <option value="2 juz">2 Juz</option>
                <option value="3-5 juz">3-5 Juz</option>
                <option value=">5 juz">&gt;5 juz</option>
              </select>
            </div>
            <div class="form-group" id="editPrestasiBahasaGroup">
              <label for="editPrestasiBahasa">Bahasa</label>
              <select class="form-control" name="bahasa" id="editPrestasiBahasa">
                <option value="" disabled selected>Pilih bahasa</option>
                <option value="Inggris">Inggris</option>
                <option value="Jerman">Jerman</option>
                <option value="Jepang">Jepang</option>
              </select>
            </div>
            <div class="form-group">
              <label for="editPrestasiTanggal">Tanggal Sertifikat</label>
              <input type="date" class="form-control" name="tgl" id="editPrestasiTanggal" required>
            </div>
            <div class="form-group prestasi-edit-file-group">
              <label for="editPrestasiBukti">Ganti Bukti Prestasi <span class="prestasi-edit-optional">(opsional)</span></label>
              <input type="file" class="form-control" name="bukti" id="editPrestasiBukti" accept=".jpg,.jpeg,.png">
              <small>Biarkan kosong untuk tetap menggunakan bukti yang sudah diunggah. Maksimal 500 KB, format JPG/JPEG/PNG.</small>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn grade-action-secondary" data-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-success"><i class="fa fa-save" aria-hidden="true"></i> Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- SCRIPT SWEETALERT2 UNTUK KONFIRMASI HAPUS -->
<script>
function bukaEditPrestasi(button) {
    var item = JSON.parse(button.getAttribute('data-prestasi'));
    var jenis = item.jenis || '';
    var isAkademik = jenis === 'Prestasi Akademik' || jenis === 'Prestasi Non Akademik';
    var isNonAkademik = jenis === 'Prestasi Non Akademik';
    var isOrganisasi = jenis === 'Pengurus Organisasi';
    var isJuara = jenis === 'Prestasi Akademik (Juara Kelas)';
    var isPaskibraka = jenis === 'Paskibraka';
    var isTahfiz = jenis === 'Tahfiz';
    var isBahasa = jenis === 'Kemampuan Berbahasa Asing';

    document.getElementById('editPrestasiId').value = item.id || '';
    document.getElementById('editPrestasiJenis').value = jenis;
    document.getElementById('editPrestasiJenisLabel').textContent = jenis;
    document.getElementById('editPrestasiNama').value = item.nama || '';
    document.getElementById('editPrestasiTingkat').value = item.tingkat || '';
    document.getElementById('editPrestasiKet').value = item.ket || '';
    document.getElementById('editPrestasiJuz').value = item.juz || '';
    var detailPrestasiSelect = document.getElementById('editPrestasiBahasa');
    if (isNonAkademik) {
        detailPrestasiSelect.innerHTML = '<option value="" disabled selected>Pilih bidang</option>' +
            '<option value="Bidang Seni">Bidang Seni</option>' +
            '<option value="Bidang Olahraga">Bidang Olahraga</option>' +
            '<option value="Bidang Ilmiah">Bidang Ilmiah</option>' +
            '<option value="Bidang Kepramukaan">Bidang Kepramukaan</option>';
        document.querySelector('#editPrestasiBahasaGroup label').textContent = 'Bidang';
    } else {
        detailPrestasiSelect.innerHTML = '<option value="" disabled selected>Pilih bahasa</option>' +
            '<option value="Inggris">Inggris</option><option value="Jerman">Jerman</option><option value="Jepang">Jepang</option>';
        document.querySelector('#editPrestasiBahasaGroup label').textContent = 'Bahasa';
    }
    detailPrestasiSelect.value = item.bahasa || '';
    document.getElementById('editPrestasiTanggal').value = item.tanggal || '';

    document.getElementById('editPrestasiNamaGroup').style.display = (isAkademik || isOrganisasi) ? '' : 'none';
    document.getElementById('editPrestasiTingkatGroup').style.display = (isAkademik || isOrganisasi || isPaskibraka) ? '' : 'none';
    document.getElementById('editPrestasiKetGroup').style.display = (isAkademik || isOrganisasi || isJuara || isBahasa) ? '' : 'none';

    var tingkatSelect = document.getElementById('editPrestasiTingkat');
    if (isOrganisasi) {
        tingkatSelect.innerHTML = '<option value="" disabled selected>Pilih tingkat</option>' +
            '<option value="7">Sekolah</option>' +
            '<option value="5">Kabupaten/Kota</option>' +
            '<option value="4">Provinsi</option>' +
            '<option value="2">Nasional</option>';
    } else if (isNonAkademik) {
        tingkatSelect.innerHTML = '<option value="" disabled selected>Pilih tingkat</option>' +
            '<option value="4">Kabupaten/Kota</option>' +
            '<option value="3">Regional/Provinsi</option>' +
            '<option value="2">Nasional</option>' +
            '<option value="1">Internasional</option>';
    } else if (isPaskibraka) {
        tingkatSelect.innerHTML = '<option value="" disabled selected>Pilih tingkat</option>' +
            '<option value="7">Sekolah</option>' +
            '<option value="5">Kabupaten/Kota</option>' +
            '<option value="4">Provinsi</option>' +
            '<option value="2">Nasional</option>';
    } else {
        tingkatSelect.innerHTML = '<option value="" disabled selected>Pilih tingkat</option>' +
            '<option value="1">Internasional</option>' +
            '<option value="2">Nasional</option>' +
            '<option value="3">Regional</option>' +
            '<option value="4">Provinsi</option>' +
            '<option value="5">Kabupaten/Kota</option>' +
            '<option value="6">Kecamatan</option>' +
            '<option value="7">Sekolah</option>';
    }
    tingkatSelect.value = item.tingkat || '';
    document.getElementById('editPrestasiNamaGroup').querySelector('label').textContent = isOrganisasi ? 'Nama Organisasi' : 'Nama Prestasi';
    document.getElementById('editPrestasiKetGroup').querySelector('label').textContent = isOrganisasi ? 'Jabatan' : 'Keterangan / Nilai';
    document.getElementById('editPrestasiJuzGroup').style.display = isTahfiz ? '' : 'none';
    document.getElementById('editPrestasiBahasaGroup').style.display = (isBahasa || isNonAkademik) ? '' : 'none';

    if (isJuara) document.getElementById('editPrestasiTingkat').value = '7';
    $('#modalEditPrestasi').modal('show');
}

function konfirmasiHapus(id, nama) {
    Swal.fire({
        title: 'Hapus Data Prestasi?',
        html: `Apakah Anda yakin ingin menghapus:<br><strong>${nama}</strong>`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: '<i class="fa fa-trash"></i> Ya, Hapus!',
        cancelButtonText: '<i class="fa fa-times"></i> Batal',
        reverseButtons: true,
        focusCancel: true,
        customClass: {
            popup: 'portal-swal-popup',
            title: 'portal-swal-title',
            htmlContainer: 'portal-swal-content',
            confirmButton: 'portal-swal-danger',
            cancelButton: 'portal-swal-cancel'
        },
        buttonsStyling: false,
        allowOutsideClick: false,
        allowEscapeKey: true
    }).then((result) => {
        if (result.isConfirmed) {
            // Tampilkan loading saat proses hapus
            Swal.fire({
                title: 'Menghapus...',
                html: '<div class="upload-warning-content"><p>Mohon tunggu, data prestasi sedang dihapus.</p></div>',
                allowOutsideClick: false,
                allowEscapeKey: false,
                customClass: prestigeAlertClasses(),
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            // Redirect ke halaman delete
            window.location.href = '04_delete_prestasi.php?id=' + id;
        }
    });
}
</script>

</body>
</html>
