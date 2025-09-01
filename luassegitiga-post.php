<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Luas Segitiga - POST</title>
</head>
<body>
    <h2>Hitung Luas Segitiga (POST)</h2>
    <form action="" method="post">
        <label>Alas:</label>
        <input type="number" name="alas" required><br><br>
        <label>Tinggi:</label>
        <input type="number" name="tinggi" required><br><br>
        <button type="submit">Hitung</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $alas   = $_POST['alas'];
        $tinggi = $_POST['tinggi'];
        $luas   = 0.5 * $alas * $tinggi;
        echo "<h3>Hasil: Luas Segitiga = $luas</h3>";
    }
    ?>
</body>
</html>
