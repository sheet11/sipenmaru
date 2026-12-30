<?php
include "session.php";
include "../config/koneksi.php";
include("library.php");

$username = isset($_SESSION['username']) ? mysqli_real_escape_string($kon, $_SESSION['username']) : '';
$query = mysqli_query($kon, "SELECT * FROM tb_formulir3 WHERE username='$username' LIMIT 1");
$a = $query ? mysqli_fetch_assoc($query) : null;

if (!$a) {
  http_response_code(404);
  exit('Data formulir tidak ditemukan.');
}

$tanggalLahirRaw = substr(trim((string) $a['tanggal_lahir']), 0, 10);
$tanggalLahir = DateTime::createFromFormat('!Y-m-d', $tanggalLahirRaw);
if (!$tanggalLahir || $tanggalLahir->format('Y-m-d') !== $tanggalLahirRaw) {
  $tanggalLahir = DateTime::createFromFormat('!d/m/Y', $tanggalLahirRaw);
  if (!$tanggalLahir || $tanggalLahir->format('d/m/Y') !== $tanggalLahirRaw) {
    $tanggalLahir = DateTime::createFromFormat('!m/d/Y', $tanggalLahirRaw);
    if (!$tanggalLahir || $tanggalLahir->format('m/d/Y') !== $tanggalLahirRaw) {
      $tanggalLahir = false;
    }
  }
}
$namaBulan = array(
  1 => 'Januari',
  2 => 'Februari',
  3 => 'Maret',
  4 => 'April',
  5 => 'Mei',
  6 => 'Juni',
  7 => 'Juli',
  8 => 'Agustus',
  9 => 'September',
  10 => 'Oktober',
  11 => 'November',
  12 => 'Desember'
);
$tanggal = $tanggalLahir
  ? $tanggalLahir->format('d') . ' ' . $namaBulan[(int) $tanggalLahir->format('n')] . ' ' . $tanggalLahir->format('Y')
  : ($tanggalLahirRaw !== '' ? $tanggalLahirRaw : '—');
$tahunAkademik = date('Y') . '/' . (date('Y') + 1);
$namaFoto = basename((string) $a['nama_foto']);
$fotoPath = __DIR__ . '/../assets/img/' . $namaFoto;
$foto = $namaFoto !== '' && is_file($fotoPath)
  ? '../assets/img/' . rawurlencode($namaFoto)
  : '';
$field = function ($key) use ($a) {
  return htmlspecialchars(isset($a[$key]) ? (string) $a[$key] : '', ENT_QUOTES, 'UTF-8');
};
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Formulir SPMB Prestasi - <?php echo $field('nama_lengkap'); ?></title>
  <style>
    * {
      box-sizing: border-box;
    }

    body {
      margin: 0;
      padding: 28px;
      background: #eef2f5;
      color: #1f2937;
      font: 14px/1.5 Arial, Helvetica, sans-serif;
    }

    .page {
      width: 100%;
      max-width: 800px;
      margin: 0 auto;
      padding: 38px 44px;
      background: #fff;
      box-shadow: 0 4px 20px rgba(15, 23, 42, .12);
    }

    .print-button {
      display: block;
      margin: 0 auto 18px;
      padding: 10px 18px;
      border: 0;
      border-radius: 6px;
      background: #087e69;
      color: #fff;
      cursor: pointer;
      font: inherit;
      font-weight: 700;
    }

    .masthead {
      display: grid;
      grid-template-columns: 150px 1fr 150px;
      align-items: center;
      gap: 14px;
      padding-bottom: 20px;
      border-bottom: 2px solid #087e69;
      text-align: center;
    }

    .logo {
      display: block;
      width: 145px;
      height: 76px;
      object-fit: contain;
    }

    .heading {
      margin: 0;
      color: #183b35;
      font-size: 15px;
      font-weight: 700;
      line-height: 1.45;
    }

    .heading span {
      display: block;
    }

    .form-title {
      margin: 22px 0 18px;
      text-align: center;
    }

    .form-title h1 {
      margin: 0 0 5px;
      font-size: 19px;
      letter-spacing: .04em;
    }

    .form-title p {
      margin: 0;
      color: #64748b;
      font-size: 13px;
    }

    .identity {
      display: grid;
      grid-template-columns: 150px 1fr;
      align-items: start;
      gap: 24px;
    }

    .photo-frame {
      width: 150px;
      height: 175px;
      overflow: hidden;
      border: 1px solid #cbd5e1;
      border-radius: 4px;
      background: #f8fafc;
    }

    .photo-frame img {
      display: block;
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .photo-placeholder {
      display: flex;
      width: 100%;
      height: 100%;
      align-items: center;
      justify-content: center;
      padding: 12px;
      color: #64748b;
      font-size: 12px;
      text-align: center;
    }

    .details {
      display: grid;
      grid-template-columns: 1fr;
      margin: 0;
    }

    .detail {
      display: grid;
      grid-template-columns: minmax(145px, 34%) 1fr;
      align-items: start;
      gap: 12px;
      min-height: 39px;
      padding: 8px 0;
      border-bottom: 1px solid #e8edf1;
    }

    .detail dt {
      color: #64748b;
      font-weight: 600;
    }

    .detail dd {
      min-width: 0;
      margin: 0;
      overflow-wrap: anywhere;
      font-weight: 600;
      white-space: normal;
    }

    .detail dd::before {
      content: ": ";
      font-weight: 400;
    }

    .notice {
      margin-top: 30px;
      padding: 15px 18px;
      border: 1px solid #f2d18a;
      border-left: 4px solid #d59b23;
      border-radius: 4px;
      background: #fff9e9;
    }

    .notice h2 {
      margin: 0 0 6px;
      color: #694c12;
      font-size: 14px;
    }

    .notice p {
      margin: 0;
    }

    .notice strong {
      color: #8a3c20;
    }

    @media (max-width: 640px) {
      body {
        padding: 12px;
      }

      .page {
        padding: 24px 18px;
      }

      .masthead {
        grid-template-columns: 92px 1fr;
        gap: 10px;
      }

      .logo {
        width: 90px;
        height: 60px;
      }

      .masthead-spacer {
        display: none;
      }

      .heading {
        font-size: 12px;
      }

      .identity {
        grid-template-columns: 1fr;
        justify-items: center;
        gap: 16px;
      }

      .details {
        width: 100%;
        grid-template-columns: 1fr;
      }
    }

    @page {
      size: A4 portrait;
      margin: 16mm;
    }

    @media print {
      body {
        padding: 0;
        background: #fff;
        color: #111827;
        font-size: 11pt;
      }

      .page {
        max-width: none;
        margin: 0;
        padding: 0;
        box-shadow: none;
      }

      .print-button {
        display: none;
      }

      .masthead,
      .identity,
      .notice {
        break-inside: avoid;
      }

      .detail {
        min-height: 34px;
        padding: 6px 0;
      }

      .notice {
        margin-top: 22px;
        print-color-adjust: exact;
        -webkit-print-color-adjust: exact;
      }
    }
  </style>
</head>

<body>
  <button class="print-button" type="button" onclick="window.print()">Cetak formulir</button>
  <main class="page">
    <header class="masthead">
      <img class="logo" src="../assets/img_app/logo-kemenkes.png" alt="Logo Kementerian Kesehatan">
      <h2 class="heading">
        <span>SELEKSI PENERIMAAN MAHASISWA BARU</span>
        <span>(SPMB) JALUR PRESTASI</span>
        <span>POLTEKKES KEMENKES BENGKULU</span>
        <span>TAHUN AKADEMIK <?php echo htmlspecialchars($tahunAkademik, ENT_QUOTES, 'UTF-8'); ?></span>
      </h2>
      <div class="masthead-spacer" aria-hidden="true"></div>
    </header>

    <section class="form-title">
      <h1>FORMULIR PENDAFTARAN</h1>
      <p>Data calon mahasiswa baru jalur prestasi</p>
    </section>

    <section class="identity" aria-label="Data pendaftar">
      <div class="photo-frame">
        <?php if ($foto !== '') { ?>
          <img src="<?php echo htmlspecialchars($foto, ENT_QUOTES, 'UTF-8'); ?>" alt="Pas foto <?php echo $field('nama_lengkap'); ?>">
        <?php } else { ?>
          <span class="photo-placeholder">Foto tidak tersedia</span>
        <?php } ?>
      </div>

      <dl class="details">
        <div class="detail">
          <dt>Jalur</dt><dd>SPMB Prestasi</dd>
        </div>
        <div class="detail">
          <dt>ID / Kartu Ujian</dt><dd><?php echo $field('username'); ?></dd>
        </div>
        <div class="detail">
          <dt>Nama</dt><dd><?php echo $field('nama_lengkap'); ?></dd>
        </div>
        <div class="detail">
          <dt>Jenis Kelamin</dt><dd><?php echo $field('jenis_kelamin'); ?></dd>
        </div>
        <div class="detail">
          <dt>Agama</dt><dd><?php echo $field('agama'); ?></dd>
        </div>
        <div class="detail">
          <dt>No. Handphone</dt><dd><?php echo $field('no_hp'); ?></dd>
        </div>
        <div class="detail">
          <dt>Tempat Lahir</dt><dd><?php echo $field('tempat_lahir'); ?></dd>
        </div>
        <div class="detail">
          <dt>Tanggal Lahir</dt><dd><?php echo htmlspecialchars($tanggal, ENT_QUOTES, 'UTF-8'); ?></dd>
        </div>
        <div class="detail">
          <dt>Pilihan Prodi</dt><dd><?php echo $field('pilihan_prodi'); ?></dd>
        </div>
        <div class="detail">
          <dt>Asal Sekolah</dt><dd><?php echo $field('asal_sekolah'); ?></dd>
        </div>
        <div class="detail">
          <dt>Alamat</dt><dd><?php echo $field('alamat'); ?></dd>
        </div>
        <div class="detail">
          <dt>Daerah Asal</dt><dd><?php echo $field('daerah_asal'); ?></dd>
        </div>
      </dl>
    </section>

    <aside class="notice">
      <h2>Hal-hal yang harus diperhatikan</h2>
      <p>Jangan percaya kepada pihak yang menjanjikan kelulusan dengan imbalan uang atau bentuk lainnya.
        <strong>Kelulusan murni berdasarkan prestasi dan kompetensi.</strong></p>
    </aside>
  </main>
  <script>
    window.addEventListener('load', function () {
      window.print();
    });
  </script>
</body>

</html>
