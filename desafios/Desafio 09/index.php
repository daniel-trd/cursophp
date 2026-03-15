<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Desafio 09</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <main>
        <?php
        $valor1 = $_GET['valor1'] ?? 0;
        $peso1 = $_GET['peso1'] ?? 0;
        $valor2 = $_GET['valor2'] ?? 0;
        $peso2 = $_GET['peso2'] ?? 0;
        ?>
        <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="get">
            <h1>Médias Aritiméticas</h1>
            <label for="valor1">1º Valor</label>
            <input type="number" name="valor1" id="idv1" value="<?= $valor1 ?>">
            <label for="numero">1º Peso</label>
            <input type="number" name="peso1" id="idp1" value="<?= $peso1 ?>">
            <label for="numero">2º Valor</label>
            <input type="number" name="valor2" id="idv2" value="<?= $valor2 ?>">
            <label for="numero">2º Peso</label>
            <input type="number" name="peso2" id="idp2" value="<?= $peso2 ?>">
            <br>
            <button type="submit">Calcular</button>
        </form>
    </main>
    <section>
        <h2>Calculo da Média</h2>
        <?php

        if ($peso1 + $peso2 == 0) {

            echo "<p>Os pesos não podem ser ambos zero. Por favor, insira pelo menos um peso diferente de zero.</p>";
        } else {

            $mediaSimples = ($valor1 + $valor2) / 2;
            $mediaPonderada = (($valor1 * $peso1) + ($valor2 * $peso2)) / ($peso1 + $peso2);

            echo "<p>Analisando valores de: $valor1 e $valor2</p>";
            echo "<p><strong>Média Aritmética Simples:</strong> dos valores é " . number_format($mediaSimples, 2, ",", ".") . "</p>";
            echo "<p><strong>Média Aritmética Ponderada:</strong> dos valores é " . number_format($mediaPonderada, 2, ",", ".") . "</p>";
        }
        ?>
</body>

</html>