<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Desafio 07</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <main>
        <?php
        $salario = $_GET['salario'] ?? 0;
        $salarioMinimo = 1621;
        ?>
        <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="get">
            <h1>Informe seu Sálario</h1>
            <label for="salario">Salário(R$)</label>
            <input type="number" name="salario" id="idsalario" value="<?= $salario ?>">
            <br>
            <label for="info">Salário mínimo atualmente é de R$ 1.621,00</label>
            <br>
            <button type="submit">Calcular Salário</button>
        </form>
    </main>
    <section>
        <h2>Resultado</h2>
        <?php

        if ($salario > $salarioMinimo) {
            
            $quantidade = intdiv($salario, $salarioMinimo);
            $sobra = $salario % $salarioMinimo;

            echo "<p>Quem recebe um salário de <strong>R$$salario</strong>, recebe <strong> $quantidade salários mínimos <strong> + R$$sobra\n</p>";
        } else {

            echo "<p>Quem ganha <strong> R$$salario </strong> recebe menos que um salário mínimo.</p>";
        }
        ?>
</body>

</html>