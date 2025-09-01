<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Volume Kubus - GET</title>
</head>
<body>
    <h2>Hitung Volume Kubus (GET)</h2>
    <form action="" method="get">
        <label>Sisi:</label>
        <input type="number" name="sisi" required><br><br>
        <button type="submit">Hitung</button>
    </form>

    <?php
    if (isset($_GET['sisi'])) {
        $sisi   = $_GET['sisi'];
        $volume = pow($sisi, 3);
        echo "<h3>Hasil: Volume Kubus = $volume</h3>";
    }
    ?>
</body>
</html>
