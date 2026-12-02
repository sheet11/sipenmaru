<?php
include "01_nav.php";
$statusDocumentFields = [
    ['label' => 'Formulir Pendaftaran', 'fields' => ['nama_foto']],
    ['label' => 'Dokumen Pernyataan', 'fields' => ['photo4', 'photo5']],
    ['label' => 'Asesmen 1', 'fields' => ['file_1']],
    ['label' => 'Asesmen 2', 'fields' => ['file_2']],
    ['label' => 'Formulir Pendaftaran RPL', 'fields' => ['file_3']],
];
include "_status_cards.php";
?>
