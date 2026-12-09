
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <title>Borang Permohonan Cuti Sakit</title>
</head>
<body>

    <h1>Borang Permohonan Cuti Sakit</h1>

    <form action="proses.php" method="POST">

        <label for="nama">Nama</label>
        <input type="text" id="nama" name="nama">

        <br><br>

        <label for="no_kp">No. Kad Pengenalan</label>
        <input type="text" id="no_kp" name="no_kp">

        <br><br>

        <label for="email">Email</label>
        <input type="email" id="email" name="email">

        <br><br>

        <label for="matrik">No. Matrik</label>
        <input type="text" id="matrik" name="matrik">

        <br><br>

        <label for="program">Program</label>
        <input type="text" id="program" name="program">

        <br><br>

        <label for="tarikh">Tarikh</label>
        <input type="date" id="tarikh" name="tarikh">

        <br><br>

        <label for="tujuan">Tujuan</label>
        <textarea id="tujuan" name="tujuan"></textarea>

        <br><br>

        <button type="submit">Hantar</button>

    </form>

</body>
</html>
