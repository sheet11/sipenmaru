<?php
include "01_nav.php";
include "../assets/js/date.php";
error_reporting(0);

require_once "../config/koneksi.php";
$query = mysqli_query($kon, "SELECT * FROM tb_nilai WHERE id_nilai='$_GET[id_nilai]'");
$a = $query ? mysqli_fetch_array($query) : [];

$subjects = [
    'peng_agama' => ['Pendidikan Agama', 'grade-edit-agama'],
    'peng_kewarganegaraan' => ['Kewarganegaraan', 'grade-edit-kewarganegaraan'],
    'peng_bahasa_indonesia' => ['Bahasa Indonesia', 'grade-edit-bahasa-indonesia'],
    'peng_bahasa_inggris' => ['Bahasa Inggris', 'grade-edit-bahasa-inggris'],
    'peng_matematika' => ['Matematika Wajib', 'grade-edit-matematika'],
    'peng_fisika' => ['Fisika', 'grade-edit-fisika'],
    'peng_biologi' => ['Biologi', 'grade-edit-biologi'],
    'peng_kimia' => ['Kimia', 'grade-edit-kimia'],
    'peng_sejarah' => ['Sejarah', 'grade-edit-sejarah'],
    'peng_geografi' => ['Geografi', 'grade-edit-geografi'],
    'peng_ekonomi' => ['Ekonomi', 'grade-edit-ekonomi'],
    'peng_sosiologi' => ['Sosiologi', 'grade-edit-sosiologi'],
    'peng_senibudaya' => ['Seni Budaya', 'grade-edit-seni'],
    'peng_pend_jasmani' => ['Pendidikan Jasmani', 'grade-edit-jasmani'],
    'peng_teknologi_informasi' => ['Teknologi Informasi', 'grade-edit-ti'],
    'peng_keterampilan' => ['Keterampilan / Bhs Asing', 'grade-edit-keterampilan'],
    'peng_mulok' => ['Muatan Lokal', 'grade-edit-mulok'],
];
?>

<div id="page-wrapper">
    <div id="page-inner" class="grade-input-card">
        <div class="container-fluid grade-input-form-container">
            <form method="post" action="02_prosesedit_nilai.php" enctype="multipart/form-data" class="grade-input-form">
                <input type="hidden" name="id_nilai" value="<?php echo htmlspecialchars((string) ($a['id_nilai'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>">

                <header class="grade-input-heading">
                    <div>
                        <span class="grade-input-eyebrow">Formulir nilai</span>
                        <h2>Edit Nilai</h2>
                        <p>Perbarui nilai pengetahuan untuk semester yang dipilih.</p>
                    </div>
                    <div class="grade-input-semester">
                        <label for="grade-edit-semester">Semester</label>
                        <select id="grade-edit-semester" name="semester" class="form-control" required>
                            <?php for ($semester = 1; $semester <= 5; $semester++) { ?>
                                <option value="<?php echo $semester; ?>" <?php echo (string) ($a['semester'] ?? '') === (string) $semester ? 'selected' : ''; ?>>Semester <?php echo $semester; ?></option>
                            <?php } ?>
                        </select>
                    </div>
                </header>

                <div class="grade-input-section-heading">
                    <div><h3>Nilai Pengetahuan</h3></div>
                    <span class="grade-input-count">17 mata pelajaran</span>
                </div>

                <div class="grade-subject-grid">
                    <?php foreach ($subjects as $field => $subject) { ?>
                        <div class="grade-subject-card">
                            <label for="<?php echo $subject[1]; ?>"><?php echo htmlspecialchars($subject[0], ENT_QUOTES, 'UTF-8'); ?></label>
                            <div class="grade-score-control">
                                <input id="<?php echo $subject[1]; ?>" type="number" name="<?php echo $field; ?>" class="form-control nilai-edit" value="<?php echo htmlspecialchars((string) ($a[$field] ?? ''), ENT_QUOTES, 'UTF-8'); ?>" min="0" max="100" step="1" inputmode="numeric" required>
                                <span>/ 100</span>
                            </div>
                        </div>
                    <?php } ?>
                </div>

                <div class="grade-input-actions">
                    <a href="02_lihat_nilai.php" class="btn grade-action-secondary"><i class="fa fa-arrow-left" aria-hidden="true"></i> Kembali</a>
                    <button type="submit" name="submit" class="btn btn-success"><i class="fa fa-save" aria-hidden="true"></i> Simpan Nilai</button>
                </div>
            </form>
</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
(function() {
    var form = document.querySelector('.grade-input-form');
    var scoreInputs = document.querySelectorAll('.nilai-edit');
    var validationMessage = 'Nilai tidak boleh di bawah 75, kecuali 0 jika mata pelajaran tidak ada di rapor.';

    function validateScore(input, showMessage) {
        var value = input.value.trim();
        input.setCustomValidity('');
        if (value === '' || value === '0') return true;

        var score = Number(value);
        if (!Number.isInteger(score) || score < 75 || score > 100) {
            input.setCustomValidity(validationMessage);
            if (showMessage) input.reportValidity();
            return false;
        }
        return true;
    }

    scoreInputs.forEach(function(input) {
        input.addEventListener('input', function() {
            validateScore(input, input.value.trim() !== '');
        });
    });

    form.addEventListener('submit', function(event) {
        var firstInvalid = null;
        scoreInputs.forEach(function(input) {
            if (!validateScore(input, false) && !firstInvalid) firstInvalid = input;
        });
        if (firstInvalid) {
            event.preventDefault();
            firstInvalid.reportValidity();
            firstInvalid.focus();
        }
    });

    var status = new URLSearchParams(window.location.search).get('status');
    if (status === 'invalid_grade') {
        Swal.fire({
            icon: 'warning',
            title: 'Nilai belum sesuai',
            text: validationMessage,
            confirmButtonText: 'Mengerti'
        });
        window.history.replaceState({}, document.title, window.location.pathname + '?id_nilai=' + encodeURIComponent(new URLSearchParams(window.location.search).get('id_nilai') || ''));
    }
})();
</script>
