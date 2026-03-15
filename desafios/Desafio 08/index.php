<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Desafio 08</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <main>
        <?php
        $numero = $_GET['numero'] ?? 0;
        ?>
        <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="get">
            <h1>Informe um Número</h1>
            <label for="numero">Número</label>
            <input type="number" name="numero" id="idnum" value="<?= $numero ?>">
            <br>
            <button type="submit">Calcular</button>
        </form>
    </main>
    <section>
        <h2>Resultado</h2>
        <?php

        $raizQuadrada = sqrt($numero);
        $raizCubica = pow($numero, 1/3);

        echo sprintf(
            "<p>A Raiz Quadrada de <strong>%s</strong> é igual a %s </p>",
            $numero,
            round($raizQuadrada, 2)
        );

        echo sprintf(
            "<p>A Raiz Cubica de <strong>%s</strong> é igual a %s </p>",
            $numero,
            round($raizCubica, 2)
        );
        ?>
</body>

</html>