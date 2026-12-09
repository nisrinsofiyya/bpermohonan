<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama = trim($_POST["nama"] ?? "");
    $no_kp = trim($_POST["no_kp"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $matrik = trim($_POST["matrik"] ?? "");
    $program = trim($_POST["program"] ?? "");
    $tarikh = trim($_POST["tarikh"] ?? "");
    $tujuan = trim($_POST["tujuan"] ?? "");

    $errors = [];

    if ($nama == "") {
        $errors["nama"] = "Nama wajib diisi.";
    }

    if ($no_kp == "") {
        $errors["no_kp"] = "No. Kad Pengenalan wajib diisi.";
    }

    if ($email == "") {
        $errors["email"] = "Email wajib diisi.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Format email tidak sah.";
    }

    if ($matrik == "") {
        $errors["matrik"] = "No. Matrik wajib diisi.";
    }

    if ($program == "") {
        $errors["program"] = "Program wajib diisi.";
    }

    if ($tarikh == "") {
        $errors["tarikh"] = "Tarikh wajib diisi.";
    }

    if ($tujuan == "") {
        $errors["tujuan"] = "Tujuan wajib diisi.";
    }

    if (!empty($errors)) {
        echo "<h3>Sila betulkan maklumat berikut:</h3>";

        foreach ($errors as $error) {
            echo "<p>" . htmlspecialchars($error) . "</p>";
        }

        echo '<p><a href="index.php">Kembali ke borang</a></p>';
        exit;
    }

    $data = [
    "nama" => $nama,
    "no_kp" => $no_kp,
    "email" => $email,
    "matrik" => $matrik,
    "program" => $program,
    "tarikh" => $tarikh,
    "tujuan" => $tujuan
];

$check = $conn->query("SELECT id FROM permohonan WHERE id = 1");

if (!$check) {
    die("Ralat semakan rekod: " . $conn->error);
}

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

} else {

    $stmt = $conn->prepare(
        "INSERT INTO permohonan
        (id, nama, no_kp, email, matrik, program, tarikh, tujuan)
        VALUES (1, ?, ?, ?, ?, ?, ?, ?)"
    );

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
}

if (!$stmt->execute()) {
    die("Ralat menyimpan data: " . $stmt->error);
}

$stmt->close();
$conn->close();

session_start();
$_SESSION["form_data"] = $data;

$conn = new mysqli("localhost", "root", "", "permohonan_db");

if ($conn->connect_error) {
    die("Sambungan MySQL gagal: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

foreach ($data as $key => $value) {
    setcookie("permohonan_" . $key, (string) $value, time() + 120, "/");
}

header("Location: index.php");
exit;

} else {
    header("Location: index.php");
    exit;
}