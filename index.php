<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <title>Borang Permohonan Cuti Sakit</title>
</head>
<body>

    <h1>Borang Permohonan Cuti Sakit</h1>

    <form action="proses.php" method="POST">

        <label>Nama:</label>
        <input type="text" name="nama">
        <br><br>

        <label>No. Kad Pengenalan:</label>
        <input type="text" name="no_kp">
        <br><br>

        <label>Email:</label>
        <input type="email" name="email">
        <br><br>

        <label>No. Matrik:</label>
        <input type="text" name="matrik">
        <br><br>

        <label>Program:</label>
        <input type="text" name="program">
        <br><br>

        <label>Tarikh:</label>
        <input type="date" name="tarikh">
        <br><br>

        <label>Tujuan:</label>
        <textarea name="tujuan"></textarea>
        <br><br>

        <button type="submit">Submit</button>

    </form>

</body>
</html>