<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borang Permohonan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <?php if ($berjaya): ?>

        <div class="card shadow mx-auto" style="max-width: 650px;">
            <div class="card-body p-4 text-center">

                <h2 class="text-success fw-bold">Permohonan Berjaya!</h2>

                <p>Terima kasih kerana membuat permohonan.</p>

                <hr>

                <?php foreach ($data as $key => $value): ?>
                    <p>
                        <strong><?= papar(ucwords(str_replace('_', ' ', $key))) ?>:</strong>
                        <?= papar($value) ?>
                    </p>
                <?php endforeach; ?>

                <a href="index.php" class="btn btn-primary">
                    Kembali ke Borang
                </a>

            </div>
        </div>

    <?php else: ?>

        <?php
        $ralat = $_SESSION['errors'] ?? [];
        $old = $_SESSION['old'] ?? [];
        ?>

        <div class="d-flex justify-content-end gap-2 mb-4">
            <a href="index.php?sumber=session" class="btn btn-primary">Session</a>
            <a href="index.php?sumber=cookies" class="btn btn-secondary">Cookies</a>
            <a href="index.php?sumber=mysql" class="btn btn-success">MySQL</a>
        </div>

        <div class="card shadow mx-auto" style="max-width: 650px;">
            <div class="card-body p-4">

                <h2 class="text-center mb-4">Borang Permohonan</h2>

                <form action="proses.php" method="POST">

                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" name="nama" class="form-control"
                        value="<?= papar($old['nama'] ?? '') ?>" required>
                        <?php if (isset($ralat['nama'])): ?>
                            <div class="text-danger"><?= papar($ralat['nama']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">No. Kad Pengenalan</label>
                        <input type="text" name="no_kp" class="form-control"
                        value="<?= papar($old['no_kp'] ?? '') ?>" required>
                        <?php if (isset($ralat['no_kp'])): ?>
                            <div class="text-danger"><?= papar($ralat['no_kp']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control"
                        value="<?= papar($old['email'] ?? '') ?>" required>
                        <?php if (isset($ralat['email'])): ?>
                            <div class="text-danger"><?= papar($ralat['email']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">No. Matrik</label>
                        <input type="text" name="matrik" class="form-control"
                        value="<?= papar($old['matrik'] ?? '') ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Program</label>
                        <input type="text" name="program" class="form-control"
                        value="<?= papar($old['program'] ?? '') ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tarikh</label>
                        <input type="date" name="tarikh" class="form-control"
                        value="<?= papar($old['tarikh'] ?? '') ?>" required>
                    </div>
<div class="mb-3">
                        <label class="form-label">Tujuan</label>
                        <textarea name="tujuan" class="form-control"
                        rows="3" required><?= papar($old['tujuan'] ?? '') ?></textarea>
                        <?php if (isset($ralat['tujuan'])): ?>
                            <div class="text-danger"><?= papar($ralat['tujuan']) ?></div>
                        <?php endif; ?>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        Hantar Permohonan
                    </button>

                </form>

            </div>
        </div>

        <?php
        unset($_SESSION['errors'], $_SESSION['old']);
        ?>

    <?php endif; ?>

</div>

</body>
</html>