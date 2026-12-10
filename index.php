
<?php
session_start();

// 1. SEMAK STATUS PERMOHONAN
$berjaya = ($_GET["status"] ?? "") === "berjaya";

// 2. AMBIL DATA SESSION UNTUK OUTPUT
$dataBerjaya = $_SESSION["form_data"] ?? [];

// 3. AMBIL SUMBER DATA
$sumber = $_GET["sumber"] ?? "";

$dataPapar = [];

// 4. PAPAR DATA SESSION
if ($sumber === "session") {
    $dataPapar = $_SESSION["form_data"] ?? [];
}

// 5. PAPAR DATA COOKIES
elseif ($sumber === "cookies") {

    foreach (
        ["nama", "no_kp", "email", "matrik", "program", "tarikh", "tujuan"]
        as $key
    ) {
        $cookieName = "permohonan_" . $key;

        if (isset($_COOKIE[$cookieName])) {
            $dataPapar[$key] = $_COOKIE[$cookieName];
        }
    }
}

// 6. PAPAR DATA MYSQL
elseif ($sumber === "mysql") {

    $conn = new mysqli(
        "localhost",
        "root",
        "",
        "permohonan_db"
    );

    if (!$conn->connect_error) {

        $conn->set_charset("utf8mb4");

        $result = $conn->query(
            "SELECT * FROM permohonan WHERE id = 1"
        );

        if ($result && $result->num_rows > 0) {
            $dataPapar = $result->fetch_assoc();
        }

        $conn->close();
    }
}

// 7. AMBIL DATA RALAT
$ralat = $_SESSION["errors"] ?? [];
$old = $_SESSION["old"] ?? [];

// 8. GABUNGKAN DATA
$nilai = array_merge($dataPapar, $old);

// 9. PADAM DATA RALAT LAMA
unset($_SESSION["errors"]);
unset($_SESSION["old"]);
?>

