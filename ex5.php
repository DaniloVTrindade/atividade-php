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
<input type="submit" value="Calcular">
</form>

<?php

if(isset($_GET["n1"])) {
    $n1 = $_GET["n1"];
    
if ($Resultado % 2 == 0) {
    echo "É par";
} else { echo "É ímpar";

}
   }    
    ?>






</body>
</html>