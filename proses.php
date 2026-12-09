<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

// Ambil data daripada borang
$data = [
    "nama" => trim($_POST["nama"] ?? ""),
    "no_kp" => trim($_POST["no_kp"] ?? ""),
    "email" => trim($_POST["email"] ?? ""),
    "matrik" => trim($_POST["matrik"] ?? ""),
    "program" => trim($_POST["program"] ?? ""),
    "tarikh" => trim($_POST["tarikh"] ?? ""),
    "tujuan" => trim($_POST["tujuan"] ?? "")
];

// Validasi PHP
$errors = [];

if ($data["nama"] === "") {
    $errors["nama"] = "Sila isi nama penuh.";
}

if ($data["no_kp"] === "") {
    $errors["no_kp"] = "Sila isi nombor kad pengenalan.";
} elseif (!ctype_digit($data["no_kp"])) {
    $errors["no_kp"] = "Nombor kad pengenalan mestilah angka semata-mata.";
} elseif (strlen($data["no_kp"]) !== 12) {
    $errors["no_kp"] = "Nombor kad pengenalan mestilah 12 digit.";
}

if ($data["email"] === "") {
    $errors["email"] = "Sila isi e-mel anda.";
} elseif (!filter_var($data["email"], FILTER_VALIDATE_EMAIL)) {
    $errors["email"] = "E-mel anda tidak lengkap atau tidak sah.";
}

if ($data["matrik"] === "") {
    $errors["matrik"] = "Sila isi nombor matrik.";
}

if ($data["program"] === "") {
    $errors["program"] = "Sila isi program.";
}

if ($data["tarikh"] === "") {
    $errors["tarikh"] = "Sila isi tarikh.";
}

if ($data["tujuan"] === "") {
    $errors["tujuan"] = "Sila isi tujuan.";
}

// Jika ada ralat, simpan ralat dan input sementara dalam Session
if (!empty($errors)) {
    $_SESSION["errors"] = $errors;
    $_SESSION["old"] = $data;

    header("Location: index.php");
    exit;
}

// Simpan data ke Session
$_SESSION["form_data"] = $data;

// Simpan data ke Cookies selama 120 saat
foreach ($data as $key => $value) {
    setcookie("permohonan_" . $key, (string) $value, time() + 120, "/");
}

// Sambungan MySQL
$conn = new mysqli("localhost", "root", "", "permohonan_db");

if ($conn->connect_error) {
    die("Sambungan MySQL gagal: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

// Semak sama ada rekod id = 1 sudah wujud
$check = $conn->query("SELECT id FROM permohonan WHERE id = 1");

if (!$check) {
    die("Ralat semakan rekod: " . $conn->error);
}

// Jika rekod wujud, UPDATE
if ($check->num_rows > 0) {
    $stmt = $conn->prepare(
        "UPDATE permohonan SET
            nama = ?,
            no_kp = ?,
            email = ?,
            matrik = ?,
            program = ?,
            tarikh = ?,
            tujuan = ?
        WHERE id = 1"
    );
} else {
    // Jika rekod belum wujud, INSERT
    $stmt = $conn->prepare(
        "INSERT INTO permohonan
            (id, nama, no_kp, email, matrik, program, tarikh, tujuan)
        VALUES (1, ?, ?, ?, ?, ?, ?, ?)"
    );
}

if (!$stmt) {
    die("Ralat menyediakan arahan SQL: " . $conn->error);
}

$stmt->bind_param(
    "sssssss",
    $data["nama"],
    $data["no_kp"],
    $data["email"],
    $data["matrik"],
    $data["program"],
    $data["tarikh"],
    $data["tujuan"]
);

if (!$stmt->execute()) {
    die("Ralat menyimpan data: " . $stmt->error);
}

$stmt->close();
$conn->close();

header("Location: index.php");
exit;