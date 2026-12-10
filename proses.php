<?php
session_start();

// Semak borang dihantar
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

// Ambil data borang
$data = [
    'nama' => trim($_POST['nama'] ?? ''),
    'no_kp' => trim($_POST['no_kp'] ?? ''),
    'email' => trim($_POST['email'] ?? ''),
    'matrik' => trim($_POST['matrik'] ?? ''),
    'program' => trim($_POST['program'] ?? ''),
    'tarikh' => trim($_POST['tarikh'] ?? ''),
    'tujuan' => trim($_POST['tujuan'] ?? '')
];

// Validasi
$ralat = [];

foreach ($data as $key => $value) {
    if ($value === '') {
        $ralat[$key] = 'Ruangan ini wajib diisi.';
    }
}

if (!isset($ralat['no_kp']) && !preg_match('/^[0-9]{12}$/', $data['no_kp'])) {
    $ralat['no_kp'] = 'No. Kad Pengenalan mesti 12 digit.';
}

if (!isset($ralat['email']) && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
    $ralat['email'] = 'Format email tidak sah.';
}

// Jika ada ralat
if (!empty($ralat)) {
    $_SESSION['errors'] = $ralat;
    $_SESSION['old'] = $data;

    header("Location: index.php");
    exit;
}

// Sambungan MySQL
$conn = new mysqli("localhost", "root", "", "permohonan_db");

if ($conn->connect_error) {
    die("Sambungan MySQL gagal: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

// Simpan rekod baharu
$stmt = $conn->prepare(
    "INSERT INTO permohonan
    (nama, no_kp, email, matrik, program, tarikh, tujuan)
    VALUES (?, ?, ?, ?, ?, ?, ?)"
);

$stmt->bind_param(
    "sssssss",
    $data['nama'],
    $data['no_kp'],
    $data['email'],
    $data['matrik'],
    $data['program'],
    $data['tarikh'],
    $data['tujuan']
);

if (!$stmt->execute()) {
    die("Gagal menyimpan data: " . $stmt->error);
}

$stmt->close();
$conn->close();

// Simpan Session
$_SESSION['form_data'] = $data;

// Simpan Cookies selama 7 hari
foreach ($data as $key => $value) {
    setcookie(
        'permohonan_' . $key,
        $value,
        time() + (86400 * 7),
        '/'
    );
}

unset($_SESSION['errors'], $_SESSION['old']);

// Paparan berjaya
header("Location: index.php?status=berjaya");
exit;
?>