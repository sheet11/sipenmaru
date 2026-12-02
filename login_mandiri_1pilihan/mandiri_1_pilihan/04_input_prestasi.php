<?php
include "01_nav.php";
error_reporting(0);
include "../config/koneksi.php";
?>

<div id="page-wrapper">
    <div id="page-inner">
        <h2>Tambah Prestasi</h2>
        <h5>Isi informasi prestasi dan unggah bukti pendukung.</h5>
        <hr>

        <section class="prestasi-form-card">
            <form method="post" enctype="multipart/form-data" action="04_proses_input_prestasi.php" class="prestasi-entry-form">
                <div class="form-group col-md-6">
                    <label for="mandiri-prestasi-nama">Nama Prestasi</label>
                    <input id="mandiri-prestasi-nama" type="text" name="nama" class="form-control" required>
                </div>
                <div class="form-group col-md-6">
                    <label for="mandiri-prestasi-keterangan">Keterangan</label>
                    <input id="mandiri-prestasi-keterangan" type="text" name="ket" class="form-control" required placeholder="Contoh: Juara 1">
                </div>
                <div class="form-group col-md-6">
                    <label for="mandiri-prestasi-tingkat">Tingkat Prestasi</label>
                    <select id="mandiri-prestasi-tingkat" class="form-control" name="tingkat" required>
                        <option value="">Pilih tingkat</option>
                        <option value="1">Internasional</option>
                        <option value="2">Nasional</option>
                        <option value="3">Regional</option>
                        <option value="4">Provinsi</option>
                        <option value="5">Kabupaten/Kota</option>
                        <option value="6">Kecamatan</option>
                    </select>
                </div>
                <div class="form-group col-md-6">
                    <label for="mandiri-prestasi-bukti">Bukti Prestasi</label>
                    <input id="mandiri-prestasi-bukti" type="file" name="bukti" class="form-control" accept=".jpg,.jpeg,.png" required>
                    <small>Format gambar yang diterima: JPG, JPEG, atau PNG.</small>
                </div>
                <div class="form-group col-md-6">
                    <label for="mandiri-prestasi-tanggal">Tanggal Sertifikat</label>
                    <input id="mandiri-prestasi-tanggal" type="date" name="tgl" class="form-control" required>
                </div>
                <div class="prestasi-form-actions">
                    <a href="04_upload_prestasi.php" class="btn grade-action-secondary"><i class="fa fa-arrow-left" aria-hidden="true"></i> Kembali</a>
                    <button type="submit" name="simpan" class="btn btn-success"><i class="fa fa-save" aria-hidden="true"></i> Simpan Prestasi</button>
                </div>
            </form>
        </section>
    </div>
</div>
