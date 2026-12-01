<?php
include "01_nav.php";
error_reporting(0);
include "../config/koneksi.php";
?>

<div id="page-wrapper">
	<div id="page-inner">
		<h2>Selamat Datang</h2>
		<h5>Di Halaman Sistem Informasi Pendaftaran Mahasiswa Baru Online</h5>
		<hr>
		</hr>
		<div class="formulir-summary-list">
			<?php
			$username = mysqli_real_escape_string($kon, $_SESSION['username']);
			$query = mysqli_query($kon, "SELECT * FROM tb_formulir3 WHERE username='$username'");
			$hasFormulir = false;
			while ($a = mysqli_fetch_array($query)) {
				$hasFormulir = true;
				$formId = (int) $a['id_formulir'];
				$formUsername = htmlspecialchars($a['username'], ENT_QUOTES, 'UTF-8');
				$fullName = htmlspecialchars($a['nama_lengkap'], ENT_QUOTES, 'UTF-8');
				$program = htmlspecialchars($a['pilihan_prodi'], ENT_QUOTES, 'UTF-8');
			?>
				<section class="formulir-summary-card">
					<div class="formulir-summary-details">
						<div class="formulir-summary-item">
							<span>ID Pendaftar</span>
							<strong><?php echo $formUsername; ?></strong>
						</div>
						<div class="formulir-summary-item">
							<span>Nama Lengkap</span>
							<strong><?php echo $fullName; ?></strong>
						</div>
						<div class="formulir-summary-item">
							<span>Program Studi</span>
							<strong><?php echo $program; ?></strong>
						</div>
					</div>
					<div class="formulir-summary-actions">
						<a href="01_edit_formulir.php?id_formulir=<?php echo $formId; ?>" class="btn btn-success"><i class="fa fa-pencil" aria-hidden="true"></i> Edit Formulir</a>
						<a href="01_lihat_formulir.php?id_formulir=<?php echo $formId; ?>" class="btn grade-action-secondary"><i class="fa fa-eye" aria-hidden="true"></i> Lihat Formulir</a>
					</div>
				</section>
			<?php
			}
			if (!$hasFormulir) {
				echo '<div class="grade-semester-empty">Data formulir belum tersedia.</div>';
			}
			?>

			<aside class="portal-note">
				<strong><i class="fa fa-info-circle" aria-hidden="true"></i> Catatan</strong>
				<p>Klik <strong>Edit Formulir</strong> untuk melengkapi atau memperbarui data pendaftaran.</p>
			</aside>
		</div>
	</div>
</div>
