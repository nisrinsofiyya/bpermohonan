
<?php
session_start();

$sumber = $_GET["sumber"] ?? "";

$dataPapar = [];

// 1. PAPAR DATA SESSION
if ($sumber === "session") {
    $dataPapar = $_SESSION["form_data"] ?? [];
}

// 2. PAPAR DATA COOKIES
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

// 3. PAPAR DATA MYSQL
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

// 4. AMBIL DATA LAMA JIKA ADA RALAT
$ralat = $_SESSION["errors"] ?? [];
$old = $_SESSION["old"] ?? [];

// 5. GABUNGKAN DATA
$nilai = array_merge($dataPapar, $old);

// 6. PADAM DATA LAMA DARIPADA SESSION
unset($_SESSION["errors"]);
unset($_SESSION["old"]);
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

    <?php if (!empty($ralat)): ?>

        <div class="alert alert-danger">
            <strong>Sila betulkan kesalahan berikut:</strong>

            <ul class="mb-0">
                <?php foreach ($ralat as $mesej): ?>
                    <li><?= htmlspecialchars($mesej) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>

    <?php endif; ?>

    <form action="proses.php" method="POST">

        <!-- NAMA -->
        <div class="mb-3">

            <label for="nama" class="form-label">
                Nama <span class="text-danger">*</span>
            </label>

            <input
                type="text"
                class="form-control <?= isset($ralat['nama']) ? 'is-invalid' : '' ?>"
                id="nama"
                name="nama"
                value="<?= htmlspecialchars($nilai["nama"] ?? "") ?>"
                required
            >

            <?php if (isset($ralat["nama"])): ?>
                <div class="invalid-feedback">
                    <?= htmlspecialchars($ralat["nama"]) ?>
                </div>
            <?php endif; ?>

        </div>

        <!-- NO KP -->
        <div class="mb-3">

            <label for="no_kp" class="form-label">
                No. Kad Pengenalan <span class="text-danger">*</span>
            </label>

            <input
                type="text"
                class="form-control <?= isset($ralat['no_kp']) ? 'is-invalid' : '' ?>"
                id="no_kp"
                name="no_kp"
                maxlength="12"
                value="<?= htmlspecialchars($nilai["no_kp"] ?? "") ?>"
                required
            >

            <?php if (isset($ralat["no_kp"])): ?>
                <div class="invalid-feedback">
                    <?= htmlspecialchars($ralat["no_kp"]) ?>
                </div>
            <?php endif; ?>

        </div>

        <!-- EMAIL -->
        <div class="mb-3">

            <label for="email" class="form-label">
                Email <span class="text-danger">*</span>
            </label>

            <input
                type="email"
                class="form-control <?= isset($ralat['email']) ? 'is-invalid' : '' ?>"
                id="email"
                name="email"
                value="<?= htmlspecialchars($nilai["email"] ?? "") ?>"
                required
            >

            <?php if (isset($ralat["email"])): ?>
                <div class="invalid-feedback">
                    <?= htmlspecialchars($ralat["email"]) ?>
                </div>
            <?php endif; ?>

        </div>

        <!-- MATRIK -->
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

        <!-- PROGRAM -->
        <div class="mb-3">

            <label for="program" class="form-label">
                Program <span class="text-danger">*</span>
            </label>

            <input
                type="text"
                class="form-control <?= isset($ralat['program']) ? 'is-invalid' : '' ?>"
                id="program"
                name="program"
                value="<?= htmlspecialchars($nilai["program"] ?? "") ?>"
                required
            >

            <?php if (isset($ralat["program"])): ?>
                <div class="invalid-feedback">
                    <?= htmlspecialchars($ralat["program"]) ?>
                </div>
            <?php endif; ?>

        </div>

        <!-- TARIKH -->
        <div class="mb-3">

            <label for="tarikh" class="form-label">
                Tarikh <span class="text-danger">*</span>
            </label>

            <input
                type="date"
                class="form-control <?= isset($ralat['tarikh']) ? 'is-invalid' : '' ?>"
                id="tarikh"
                name="tarikh"
                value="<?= htmlspecialchars($nilai["tarikh"] ?? "") ?>"
                required
            >

            <?php if (isset($ralat["tarikh"])): ?>
                <div class="invalid-feedback">
                    <?= htmlspecialchars($ralat["tarikh"]) ?>
                </div>
            <?php endif; ?>

        </div>

        <!-- TUJUAN -->
        <div class="mb-3">

            <label for="tujuan" class="form-label">
                Tujuan <span class="text-danger">*</span>
            </label>

            <textarea
                class="form-control <?= isset($ralat['tujuan']) ? 'is-invalid' : '' ?>"
                id="tujuan"
                name="tujuan"
                rows="3"
                required
            ><?= htmlspecialchars($nilai["tujuan"] ?? "") ?></textarea>

            <?php if (isset($ralat["tujuan"])): ?>
                <div class="invalid-feedback">
                    <?= htmlspecialchars($ralat["tujuan"]) ?>
                </div>
            <?php endif; ?>

        </div>

        <button type="submit" class="btn btn-primary">
            Hantar
        </button>

    </form>

</div>

</body>
</html>
