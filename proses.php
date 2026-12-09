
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

// 4. SIMPAN DATA DALAM SESSION
$_SESSION["form_data"] = $data;

// 5. SIMPAN DATA DALAM COOKIES
foreach ($data as $key => $value) {

    setcookie(
        "permohonan_" . $key,
        $value,
        time() + (86400 * 7),
        "/"
    );

}

// 6. SAMBUNG KE MYSQL
$conn = new mysqli(
    "localhost",
    "root",
    "",
    "permohonan_db"
);

// 7. SEMAK SAMBUNGAN MYSQL
if ($conn->connect_error) {
    die("Sambungan MySQL gagal: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

// 8. SEMAK REKOD DALAM DATABASE
$check = $conn->query(
    "SELECT id FROM permohonan WHERE id = 1"
);

// 9. UPDATE JIKA REKOD WUJUD
if ($check && $check->num_rows > 0) {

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
        $nama,
        $no_kp,
        $email,
        $matrik,
        $program,
        $tarikh,
        $tujuan
    );

    $stmt->execute();

    $stmt->close();

}

// 10. INSERT JIKA REKOD BELUM WUJUD
else {

    $stmt = $conn->prepare(
        "INSERT INTO permohonan
        (id, nama, no_kp, email, matrik, program, tarikh, tujuan)
        VALUES (1, ?, ?, ?, ?, ?, ?, ?)"
    );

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

    $stmt->execute();

    $stmt->close();

}

// 11. TUTUP SAMBUNGAN MYSQL
$conn->close();

// 12. KEMBALI KE BORANG
header("Location: index.php");
exit;

?>
