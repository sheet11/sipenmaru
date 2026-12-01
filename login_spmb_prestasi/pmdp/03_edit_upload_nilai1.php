<?php 
	include"01_nav.php";
	include "../assets/js/date.php";
	error_reporting(0); 
?>

<?php
	require_once("../config/koneksi.php");
	$query=mysqli_query($kon,"select * from tb_formulir3 where id_formulir='$_GET[id_formulir]'");
	$a=mysqli_fetch_array($query);
?>
	
<div id="page-wrapper">
	<div id="page-inner">
		<div class="grade-upload-page">
			<div class="grade-upload-page-heading">
				<span class="grade-upload-heading-icon"><i class="fa fa-cloud-upload" aria-hidden="true"></i></span>
				<div>
					<h2>Upload Nilai Semester 1</h2>
					<p>Pilih dokumen nilai yang akan diunggah untuk semester ini.</p>
				</div>
			</div>

			<form method="post" action="03_prosesedit_upload_nilai1.php" enctype="multipart/form-data" class="grade-upload-form">
				<input type="hidden" name="id_formulir" value="<?php echo "$a[id_formulir]"; ?>">
				<div class="grade-upload-field">
					<label class="grade-upload-label" for="grade-upload-file">Dokumen Nilai</label>
					<label class="grade-file-dropzone" for="grade-upload-file">
						<input type="file" id="grade-upload-file" name="gambar" class="grade-upload-file-input" accept=".jpg,.jpeg,.png,.pdf">
						<span class="grade-file-icon"><i class="fa fa-file-image-o" aria-hidden="true"></i></span>
						<strong>Pilih file dari perangkat</strong>
						<span class="grade-selected-file">Belum ada file yang dipilih</span>
					</label>
					<small class="grade-upload-help">Maksimal 500 KB. Format yang diterima: JPG, JPEG, PNG, atau PDF.</small>
				</div>
				<div class="grade-upload-actions">
					<button type="submit" name="submit" class="btn btn-success"><i class="fa fa-save" aria-hidden="true"></i> Simpan File</button>
					<button type="reset" class="btn grade-action-secondary"><i class="fa fa-undo" aria-hidden="true"></i> Reset Pilihan</button>
					<a href="03_upload_nilai.php" class="btn grade-upload-back"><i class="fa fa-arrow-left" aria-hidden="true"></i> Kembali</a>
				</div>
			</form>
		</div>
	</div>
</div>

<script>
(function () {
	var form = document.querySelector('.grade-upload-form');
	if (!form) return;
	var input = form.querySelector('.grade-upload-file-input');
	var filename = form.querySelector('.grade-selected-file');
	function updateFilename() {
		filename.textContent = input.files && input.files.length ? input.files[0].name : 'Belum ada file yang dipilih';
		filename.classList.toggle('has-file', !!(input.files && input.files.length));
	}
	input.addEventListener('change', updateFilename);
	form.addEventListener('reset', function () { window.setTimeout(updateFilename, 0); });
})();
</script>
