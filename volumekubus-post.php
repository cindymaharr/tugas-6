<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Volume Kubus - POST</title>
</head>
<body>
    <h2>Hitung Volume Kubus (POST)</h2>
    <form action="" method="post">
        <label>Sisi:</label>
        <input type="number" name="sisi" required><br><br>
        <button type="submit">Hitung</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $sisi   = $_POST['sisi'];
        $volume = pow($sisi, 3);
        echo "<h3>Hasil: Volume Kubus = $volume</h3>";
    }
    ?>
</body>
</html>
