<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
<form method="get">
Numero 1: <input type="number" name="n1"><br><br>
Numero 2: <input type="number" name="n2"><br><br>
<input type="submit" value="Calcular">
</form>

<?php

if(isset($_GET["n1"]) && isset($_GET["n2"]))    $n1 = $_GET["n1"];
    $n2 = $_GET["n2"];
    
    if ($n1 > $n2) {
    echo "O maior número é $n1";
    echo " e o menor número é $n2";
} else {
    echo "O maior número é $n2";
    echo "O menor número é $n1";
}
    
?>


</body>
</html>