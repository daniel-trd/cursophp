<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Desafio 06</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <main>
        <?php
        $dividendo = $_GET['dividendo'] ?? 0;
        $divisor = $_GET['divisor'] ?? 0;
        ?>
        <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="get">
            <h1>Anatomia de uma divisão</h1>
            <label for="dividendo">Dividendo</label>
            <input type="number" name="dividendo" id="dividendo" value="<?= $dividendo ?>">
            <br>
            <label for="divisor">Divisor</label>
            <input type="number" name="divisor" id="divisor" value="<?= $divisor ?>">
            <br>
            <button type="submit">Calcular Divisão</button>
        </form>
    </main>
    <section>
        <h2>Resultado</h2>
        <?php

        if ($divisor == 0) {

            echo "<p>Não é possível dividir por zero. Por favor, insira um divisor diferente de zero.</p>";
            
        } else {

            $quoeficiente = intdiv($dividendo, $divisor);
            $resto = $dividendo % $divisor;

            echo "<p>Dividendo: $dividendo \n</p>";
            echo "<p>Divisor: $divisor \n</p>";
            echo "<p>Quociente: $quoeficiente \n</p>";
            echo "<p>Resto: $resto \n</p>";
        }
        ?>
</body>

</html>