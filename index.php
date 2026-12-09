<?php
session_start();

$errors = $_SESSION["errors"] ?? [];
$old = $_SESSION["old"] ?? [];

unset($_SESSION["errors"], $_SESSION["old"]);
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

    <div class="d-flex justify-content-end gap-2 mb-4">
        <button type="button" class="btn btn-primary">Session</button>
        <button type="button" class="btn btn-success">Cookies</button>
        <button type="button" class="btn btn-warning">MySQL</button>
    </div>

    <h1 class="text-center mb-4">Borang Permohonan Cuti Sakit</h1>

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
        value="<?= htmlspecialchars($old["nama"] ?? "") ?>"
    >

    <?php if (isset($errors["nama"])): ?>
        <div class="text-danger">
            <?= htmlspecialchars($errors["nama"]) ?>
        </div>
    <?php endif; ?>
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
        value="<?= htmlspecialchars($old["no_kp"] ?? "") ?>"
    >
    <?php if (isset($errors["no_kp"])): ?>
        <div class="text-danger">
            <?= htmlspecialchars($errors["no_kp"]) ?>
        </div>
    <?php endif; ?>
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
        value="<?= htmlspecialchars($old["email"] ?? "") ?>"
    >
    <?php if (isset($errors["email"])): ?>
        <div class="text-danger">
            <?= htmlspecialchars($errors["email"]) ?>
        </div>
    <?php endif; ?>
</div>

        <div class="mb-3">
            <label for="matrik" class="form-label">No. Matrik</label>
            <input
                type="text"
                class="form-control"
                id="matrik"
                name="matrik"
                value="<?= htmlspecialchars($old["matrik"] ?? "") ?>"
            >
            <?php if (isset($errors["matrik"])): ?>
                <div class="text-danger">
                    <?= htmlspecialchars($errors["matrik"]) ?>
                </div>
            <?php endif; ?>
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
        value="<?= htmlspecialchars($old["program"] ?? "") ?>"
    >
    <?php if (isset($errors["program"])): ?>
        <div class="text-danger">
            <?= htmlspecialchars($errors["program"]) ?>
        </div>
    <?php endif; ?>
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
        value="<?= htmlspecialchars($old["tarikh"] ?? "") ?>"
    >
    <?php if (isset($errors["tarikh"])): ?>
        <div class="text-danger">
            <?= htmlspecialchars($errors["tarikh"]) ?>
        </div>
    <?php endif; ?>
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
    ><?= htmlspecialchars($old["tujuan"] ?? "") ?></textarea>
    <?php if (isset($errors["tujuan"])): ?>
        <div class="text-danger">
            <?= htmlspecialchars($errors["tujuan"]) ?>
        </div>
    <?php endif; ?>
</div>  

        <button type="submit" class="btn btn-primary">Hantar</button>
    </form>

</body>
</html>