<?php 
	include"01_nav.php";
	error_reporting(0);
	include "../config/koneksi.php"; 
?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
	var status = new URLSearchParams(window.location.search).get('status');
	var notification = null;

	if (status === 'updated') {
		notification = {
			icon: 'success',
			title: 'Berhasil!',
			text: 'Nilai berhasil diperbarui.'
		};
	} else if (status === 'update_error') {
		notification = {
			icon: 'error',
			title: 'Gagal menyimpan',
			text: 'Nilai gagal diperbarui. Silakan coba kembali.'
		};
	}

	if (!notification) return;

	Swal.fire(Object.assign(notification, {
		confirmButtonText: 'Mengerti',
		customClass: {
			popup: 'portal-swal-popup',
			title: 'portal-swal-title',
			htmlContainer: 'portal-swal-content',
			confirmButton: status === 'updated' ? 'portal-swal-confirm' : 'portal-swal-danger'
		},
		buttonsStyling: false
	}));
	window.history.replaceState({}, document.title, window.location.pathname);
});
</script>

<div id="page-wrapper">
	<div id="page-inner">
		<h2>Data Nilai</h2>
	    <h5>Lihat, ubah, atau cetak nilai yang telah Anda masukkan.</h5>
		<hr></hr>
		<div>
            
		<div class="grade-semester-page-actions">
			<a href="02_input_nilai.php" class="btn btn-success">Input Nilai +</a>
			<a href="02_cetak_nilai.php" class="btn grade-action-secondary">Cetak Nilai</a>
		</div>

            <div class="grade-semester-grid">
				<?php
				$query = mysqli_query($kon, "select * from tb_nilai where username='$_SESSION[username]' order by semester asc");
				$hasGrades = false;
				while ($a = mysqli_fetch_array($query)) {
					$hasGrades = true;
					$semester = htmlspecialchars($a['semester'], ENT_QUOTES, 'UTF-8');
					$idNilai = (int) $a['id_nilai'];
					echo "
					<div class='grade-semester-card'>
						<div class='grade-semester-card-heading'>
							<span class='grade-semester-caption'>Data Nilai</span>
							<span class='grade-semester-number'>Semester $semester</span>
						</div>
						<div class='grade-semester-card-actions'>
							<a href='02_edit_nilai.php?id_nilai=$idNilai' class='btn btn-success'><b>Edit</b></a>
							<a href='02_delete_nilai.php?id_nilai=$idNilai' onclick='return confirm(\"Anda yakin akan menghapus semester $semester ?\")' class='btn grade-action-secondary'>Delete</a>
						</div>
					</div>";
				}
				if (!$hasGrades) {
					echo "<div class='grade-semester-empty'>Belum ada data nilai. Klik <strong>Input Nilai +</strong> untuk menambahkan data.</div>";
				}
				?>
			</div>
</div>




