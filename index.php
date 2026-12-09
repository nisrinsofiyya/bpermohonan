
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

<!DOCTYPE html>
<html lang="ms">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Borang Permohonan Cuti Sakit</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

</head>

<body class="bg-light">

<div class="container mt-4">

    <?php if ($berjaya && !empty($dataBerjaya)): ?>

        <!-- 10. PAPAR OUTPUT PERMOHONAN BERJAYA -->

        <div class="card shadow mx-auto mt-5"
             style="max-width: 650px;">

            <div class="card-body text-center p-4">

                <h2 class="text-success">
                    Permohonan Berjaya!
                </h2>

                <p>
                    Terima kasih kerana membuat permohonan.
                </p>

                <hr>

                <p>
                    <strong>Nama:</strong>
                    <?= htmlspecialchars($dataBerjaya["nama"] ?? "") ?>
                </p>

                <p>
                    <strong>No. Kad Pengenalan:</strong>
                    <?= htmlspecialchars($dataBerjaya["no_kp"] ?? "") ?>
                </p>

                <p>
                    <strong>Email:</strong>
                    <?= htmlspecialchars($dataBerjaya["email"] ?? "") ?>
                </p>

                <p>
                    <strong>No. Matrik:</strong>
                    <?= htmlspecialchars($dataBerjaya["matrik"] ?? "") ?>
                </p>

                <p>
                    <strong>Program:</strong>
                    <?= htmlspecialchars($dataBerjaya["program"] ?? "") ?>
                </p>

                <p>
                    <strong>Tarikh:</strong>
                    <?= htmlspecialchars($dataBerjaya["tarikh"] ?? "") ?>
                </p>

                <p>
                    <strong>Tujuan:</strong>
                    <?= htmlspecialchars($dataBerjaya["tujuan"] ?? "") ?>
                </p>

                <hr>

                <a href="index.php" class="btn btn-primary">
                    Kembali ke Borang
                </a>

            </div>

        </div>

    <?php else: ?>

        <!-- 11. BUTANG PILIH SUMBER DATA -->

        <div class="text-end mb-3">

            <a href="index.php?sumber=session"
               class="btn btn-primary">
                Session
            </a>

            <a href="index.php?sumber=cookies"
               class="btn btn-primary">
                Cookies
            </a>

            <a href="index.php?sumber=mysql"
               class="btn btn-primary">
                MySQL
            </a>

        </div>

        <!-- 12. TAJUK BORANG -->

        <h1 class="text-center mb-4">
            Borang Permohonan Cuti Sakit
        </h1>

        <!-- 13. PAPAR MESEJ RALAT -->

        <?php if (!empty($ralat)): ?>

            <div class="alert alert-danger">

                <strong>Sila betulkan kesalahan berikut:</strong>

                <ul class="mb-0">

                    <?php foreach ($ralat as $mesej): ?>

                        <li>
                            <?= htmlspecialchars($mesej) ?>
                        </li>

                    <?php endforeach; ?>

                </ul>

            </div>

        <?php endif; ?>

        <!-- 14. BORANG PERMOHONAN -->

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

            <!-- NO KAD PENGENALAN -->

            <div class="mb-3">

                <label for="no_kp" class="form-label">
                    No. Kad Pengenalan
                    <span class="text-danger">*</span>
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

            <!-- NO MATRIK -->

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

            <!-- BUTANG HANTAR -->

            <button type="submit" class="btn btn-primary mb-4">
                Hantar Permohonan
            </button>

        </form>

    <?php endif; ?>

</div>

</body>
</html>
