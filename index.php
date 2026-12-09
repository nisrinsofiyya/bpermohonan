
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

<label for="nama" class="form-label">
    Nama <span class="text-danger">*</span>
</label>
        <input type="text" id="nama" name="nama" class="form-control">

        <br>

        <label for="no_kp" class="form-label">
    No. Kad Pengenalan <span class="text-danger">*</span>
</label>
        <input type="text" id="no_kp" name="no_kp" class="form-control">

        <br>

        <label for="email" class="form-label">
    Email <span class="text-danger">*</span>
</label>
        <input type="email" id="email" name="email" class="form-control">

        <br>

        <label for="matrik" class="form-label">No. Matrik</label>
        <input type="text" id="matrik" name="matrik" class="form-control">

        <br>

        <label for="program" class="form-label">
    Program <span class="text-danger">*</span>
</label>
        <input type="text" id="program" name="program" class="form-control">

        <br>

        <label for="tarikh" class="form-label">
    Tarikh <span class="text-danger">*</span>
</label>
        <input type="date" id="tarikh" name="tarikh" class="form-control">

        <br>

        <label for="tujuan" class="form-label">
    Tujuan <span class="text-danger">*</span>
</label>
        <textarea id="tujuan" name="tujuan" class="form-control"></textarea>

        <br>

        <button type="submit" class="btn btn-primary">
            Hantar
        </button>

    </form>

</div>

</body>
</html>
