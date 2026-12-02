<?php
include "01_nav.php";
$statusDocumentFields = [
    ['label' => 'Formulir Pendaftaran', 'fields' => ['nama_foto']],
    ['label' => 'Dokumen Pernyataan', 'fields' => ['photo4', 'photo5']],
    ['label' => 'Asesmen 1', 'fields' => ['file_1']],
    ['label' => 'Asesmen 2', 'fields' => ['file_2']],
    ['label' => 'Evaluasi 1', 'fields' => ['file_3']],
    ['label' => 'Evaluasi 2', 'fields' => ['file_4']],
    ['label' => 'Rekomendasi', 'fields' => ['file_5']],
    ['label' => 'Rekap Pelayanan', 'fields' => ['file_6']],
];
include "_status_cards.php";
?>
