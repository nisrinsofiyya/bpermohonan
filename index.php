<?php
session_start();

// Semak status permohonan
$berjaya = ($_GET['status'] ?? '') === 'berjaya';

// Ambil data Session
$data = $_SESSION['form_data'] ?? [];

// Ambil data Cookies
$sumber = $_GET['sumber'] ?? '';

if ($sumber === 'cookies') {
    foreach (['nama', 'no_kp', 'email', 'matrik', 'program', 'tarikh', 'tujuan'] as $key) {
        $cookie = 'permohonan_' . $key;

        if (isset($_COOKIE[$cookie])) {
            $data[$key] = $_COOKIE[$cookie];
        }
    }
}

// Fungsi keselamatan
function papar($teks) {
    return htmlspecialchars($teks ?? '', ENT_QUOTES, 'UTF-8');
}

require 'borang.view.php';


