<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ex10</title>
</head>
<body>
    <form method="get">
        ano: <input type="number" name="N1" required>
        <input type="submit" value="calcular">
    </form>
    <?php
    if (isset($_GET['N1'])) {
        $ano = $_GET['N1'];
        $idade = 2026 - $ano;
        echo "A idade é: $idade";
    }
    ?>
</body>
</html>