<?php
include "01_nav.php";
$statusDocumentFields = [
    ['label' => 'Formulir Pendaftaran', 'fields' => ['nama_foto']],
    ['label' => 'Akreditasi Program Studi', 'fields' => ['photo1']],
    ['label' => 'Ijazah', 'fields' => ['photo2']],
    ['label' => 'Transkrip Nilai', 'fields' => ['photo3']],
    ['label' => 'Dokumen Pernyataan', 'fields' => ['photo4', 'photo5']],
];
include "_status_cards.php";
?>
