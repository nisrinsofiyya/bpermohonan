
<?php
session_start();

// 1. SEMAK REQUEST POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

// 2. AMBIL DATA DARIPADA BORANG
$nama = trim($_POST["nama"] ?? "");
$no_kp = trim($_POST["no_kp"] ?? "");
$email = trim($_POST["email"] ?? "");
$matrik = trim($_POST["matrik"] ?? "");
$program = trim($_POST["program"] ?? "");
$tarikh = trim($_POST["tarikh"] ?? "");
$tujuan = trim($_POST["tujuan"] ?? "");

// 3. SIMPAN DATA DALAM ARRAY
$data = [
    "nama" => $nama,
    "no_kp" => $no_kp,
    "email" => $email,
    "matrik" => $matrik,
    "program" => $program,
    "tarikh" => $tarikh,
    "tujuan" => $tujuan
];

// 4. SEDIAKAN ARRAY RALAT
$ralat = [];

// 5. VALIDASI NAMA
if (empty($nama)) {
    $ralat["nama"] = "Nama wajib diisi.";
}

// 6. VALIDASI NO KAD PENGENALAN
if (empty($no_kp)) {
    $ralat["no_kp"] = "No. Kad Pengenalan wajib diisi.";
} elseif (!preg_match("/^[0-9]{12}$/", $no_kp)) {
    $ralat["no_kp"] = "No. Kad Pengenalan mesti mempunyai 12 digit.";
}

// 7. VALIDASI EMAIL
if (empty($email)) {
    $ralat["email"] = "Email wajib diisi.";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $ralat["email"] = "Format email tidak sah.";
}

// 8. VALIDASI PROGRAM
if (empty($program)) {
    $ralat["program"] = "Program wajib diisi.";
}

// 9. VALIDASI TARIKH
if (empty($tarikh)) {
    $ralat["tarikh"] = "Tarikh wajib diisi.";
} else {
    $tarikhObj = DateTime::createFromFormat("Y-m-d", $tarikh);

    if (!$tarikhObj || $tarikhObj->format("Y-m-d") !== $tarikh) {
        $ralat["tarikh"] = "Format tarikh tidak sah.";
    }
}

// 10. VALIDASI TUJUAN
if (empty($tujuan)) {
    $ralat["tujuan"] = "Tujuan wajib diisi.";
}

// 11. JIKA ADA RALAT, KEMBALI KE BORANG
if (!empty($ralat)) {
    $_SESSION["errors"] = $ralat;
    $_SESSION["old"] = $data;

    header("Location: index.php");
    exit;
}

// 12. SAMBUNG KE MYSQL
$conn = new mysqli(
    "localhost",
    "root",
    "",
    "permohonan_db"
);

// 13. SEMAK SAMBUNGAN MYSQL
if ($conn->connect_error) {
    die("Sambungan MySQL gagal: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

// 14. SEMAK REKOD DALAM DATABASE
$check = $conn->query(
    "SELECT id FROM permohonan WHERE id = 1"
);

if (!$check) {
    die("Ralat semakan database: " . $conn->error);
}

// 15. UPDATE JIKA REKOD WUJUD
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

    if (!$stmt) {
        die("Ralat SQL UPDATE: " . $conn->error);
    }

    $stmt->bind_param(
        "sssssss",
        $nama,
        $no_kp,
        $email,
        $matrik,
        $program,
        $tarikh,
        $tujuan
    );

}

// 16. INSERT JIKA REKOD BELUM WUJUD
else {

    $stmt = $conn->prepare(
        "INSERT INTO permohonan
        (id, nama, no_kp, email, matrik, program, tarikh, tujuan)
        VALUES (1, ?, ?, ?, ?, ?, ?, ?)"
    );

    if (!$stmt) {
        die("Ralat SQL INSERT: " . $conn->error);
    }

    $stmt->bind_param(
        "sssssss",
        $nama,
        $no_kp,
        $email,
        $matrik,
        $program,
        $tarikh,
        $tujuan
    );

}

// 17. JALANKAN QUERY
if (!$stmt->execute()) {
    die("Gagal menyimpan data: " . $stmt->error);
}

// 18. TUTUP STATEMENT DAN DATABASE
$stmt->close();
$check->close();
$conn->close();

// 19. SIMPAN DATA DALAM SESSION
$_SESSION["form_data"] = $data;

// 20. SIMPAN DATA DALAM COOKIES
foreach ($data as $key => $value) {
    setcookie(
        "permohonan_" . $key,
        $value,
        time() + (86400 * 7),
        "/"
    );
}

// 21. PADAM DATA RALAT LAMA
unset($_SESSION["errors"]);
unset($_SESSION["old"]);

// 22. PAPAR HALAMAN BERJAYA DALAM INDEX
header("Location: index.php?status=berjaya");
exit;

?>
