
<?php
session_start();

$sumber = $_GET["sumber"] ?? "";

$dataPapar = [];

if ($sumber === "session") {

    $dataPapar = $_SESSION["form_data"] ?? [];

}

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

$nilai = $dataPapar;
?>

<!DOCTYPE html>
<html lang="ms">

<head>
    <meta charset="UTF-8">

    <title>Borang Permohonan Cuti Sakit</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
</head>

<body>

<div class="container mt-4">

    <div class="text-end mb-3">

        <a href="index.php?sumber=session" class="btn btn-primary">
            Session
        </a>

        <a href="index.php?sumber=cookies" class="btn btn-primary">
            Cookies
        </a>

        <a href="index.php?sumber=mysql" class="btn btn-primary">
            MySQL
        </a>

    </div>

    <h1 class="text-center mb-4">
        Borang Permohonan Cuti Sakit
    </h1>

    <form action="proses.php" method="POST">

        <div class="mb-3">

            <label for="nama" class="form-label">
                Nama <span class="text-danger">*</span>
            </label>

            <input
                type="text"
                class="form-control"
                id="nama"
                name="nama"
                value="<?= htmlspecialchars($nilai["nama"] ?? "") ?>"
            >

        </div>

        <div class="mb-3">

            <label for="no_kp" class="form-label">
                No. Kad Pengenalan <span class="text-danger">*</span>
            </label>

            <input
                type="text"
                class="form-control"
                id="no_kp"
                name="no_kp"
                value="<?= htmlspecialchars($nilai["no_kp"] ?? "") ?>"
            >

        </div>

        <div class="mb-3">

            <label for="email" class="form-label">
                Email <span class="text-danger">*</span>
            </label>

            <input
                type="email"
                class="form-control"
                id="email"
                name="email"
                value="<?= htmlspecialchars($nilai["email"] ?? "") ?>"
            >

        </div>

        <div class="mb-3">

            <label for="matrik" class="form-label">
                No. Matrik
            </label>

            <input
                type="text"
                class="form-control"
                id="matrik"
                name="matrik"
                value="<?= htmlspecialchars($nilai["matrik"] ?? "") ?>"
            >

        </div>

        <div class="mb-3">

            <label for="program" class="form-label">
                Program <span class="text-danger">*</span>
            </label>

            <input
                type="text"
                class="form-control"
                id="program"
                name="program"
                value="<?= htmlspecialchars($nilai["program"] ?? "") ?>"
            >

        </div>

        <div class="mb-3">

            <label for="tarikh" class="form-label">
                Tarikh <span class="text-danger">*</span>
            </label>

            <input
                type="date"
                class="form-control"
                id="tarikh"
                name="tarikh"
                value="<?= htmlspecialchars($nilai["tarikh"] ?? "") ?>"
            >

        </div>

        <div class="mb-3">

            <label for="tujuan" class="form-label">
                Tujuan <span class="text-danger">*</span>
            </label>

            <textarea
                class="form-control"
                id="tujuan"
                name="tujuan"
                rows="3"
            ><?= htmlspecialchars($nilai["tujuan"] ?? "") ?></textarea>

        </div>

        <button type="submit" class="btn btn-primary">
            Hantar
        </button>

    </form>

</div>

</body>
</html>
