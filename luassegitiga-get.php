<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Luas Segitiga - GET</title>
</head>
<body>
    <h2>Hitung Luas Segitiga (GET)</h2>
    <form action="" method="get">
        <label>Alas:</label>
        <input type="number" name="alas" required><br><br>
        <label>Tinggi:</label>
        <input type="number" name="tinggi" required><br><br>
        <button type="submit">Hitung</button>
    </form>

    <?php
    if (isset($_GET['alas']) && isset($_GET['tinggi'])) {
        $alas   = $_GET['alas'];
        $tinggi = $_GET['tinggi'];
        $luas   = 0.5 * $alas * $tinggi;
        echo "<h3>Hasil: Luas Segitiga = $luas</h3>";
    }
    ?>
</body>
</html>
