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
            <label for="nama" class="form-label">Nama</label>
            <input type="text" class="form-control" id="nama" name="nama">
        </div>

        <div class="mb-3">
            <label for="no_kp" class="form-label">No. Kad Pengenalan</label>
            <input type="text" class="form-control" id="no_kp" name="no_kp">
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email">
        </div>

        <div class="mb-3">
            <label for="matrik" class="form-label">No. Matrik</label>
            <input type="text" class="form-control" id="matrik" name="matrik">
        </div>

        <div class="mb-3">
            <label for="program" class="form-label">Program</label>
            <input type="text" class="form-control" id="program" name="program">
        </div>

        <div class="mb-3">
            <label for="tarikh" class="form-label">Tarikh</label>
            <input type="date" class="form-control" id="tarikh" name="tarikh">
        </div>

        <div class="mb-3">
            <label for="tujuan" class="form-label">Tujuan</label>
            <textarea class="form-control" id="tujuan" name="tujuan" rows="3"></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Submit</button>

    </form>


</body>
</html>