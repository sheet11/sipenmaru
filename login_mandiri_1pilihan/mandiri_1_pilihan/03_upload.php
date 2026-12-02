<?php
include "01_nav.php";
error_reporting(0);
include "../config/koneksi.php";
?>

<div id="page-wrapper">
	<div id="page-inner">
		<form method="post" action="03_proses_upload.php" enctype="multipart/form-data">
			<?php
			$query = mysqli_query($kon, "select * from tb_formulir5 where username='$_SESSION[username]' ");
			$a = mysqli_fetch_array($query);
			?>
			<div class="grade-upload-page">
				<div class="grade-upload-page-heading">
					<span class="grade-upload-heading-icon"><i class="fa fa-upload" aria-hidden="true"></i></span>
					<div><h2>Upload Berkas</h2><p>Unggah dokumen persyaratan pendaftaran dalam format PDF.</p></div>
				</div>
				<div class="grade-upload-field">
					<input type="hidden" name="id_formulir" value="<?php echo "$a[id_formulir]"; ?>">
					<label class="grade-upload-label">Akreditasi Program Studi <small class="text-danger">PDF, maksimal 1 MB</small></label>
					<input type="file" name="akreditasi" class="form-control" accept="application/pdf,.pdf">
				</div>
				<div class="grade-upload-field">
					<label class="grade-upload-label">Ijazah <small class="text-danger">PDF, maksimal 1 MB</small></label>
					<input type="file" name="ijazah" class="form-control" accept="application/pdf,.pdf">
				</div>
				<div class="grade-upload-field">
					<label class="grade-upload-label">Transkrip Nilai <small class="text-danger">PDF, maksimal 1 MB</small></label>
					<input type="file" name="transkrip" class="form-control" accept="application/pdf,.pdf">
				</div>
				<div class="grade-input-actions">
					<a href="03_upload_berkas.php" class="btn grade-action-secondary"><i class="fa fa-arrow-left" aria-hidden="true"></i> Kembali</a>
					<button type="submit" name="submit" value="Simpan" class="btn btn-success"><i class="fa fa-upload" aria-hidden="true"></i> Simpan Berkas</button>
				</div>
			</div>
		</form>
	</div>
