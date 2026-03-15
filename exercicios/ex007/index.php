<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Exercício 7</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main>
        <?php
            $v1 = $_GET['v1'] ?? 0;
            $v2 = $_GET['v2'] ?? 0;
        ?>
        <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="get">
            <label for="v1">Valor 1</label>
            <input type="number" name="v1" id="v1" value="<?= $v1 ?>">
            <br>
            <label for="v2">Valor 2</label>
            <input type="number" name="v2" id="v2" value="<?= $v2 ?>">
            <br>
            <button type="submit">Somar</button>
        </form>
    </main>
    <section>
        <h2>Resultado</h2>
        <?php
            $resultado = $v1 + $v2;
            echo "<p>A soma entre $v1 e $v2 é igual a $resultado.</p>";
        ?>
</body>
</html>