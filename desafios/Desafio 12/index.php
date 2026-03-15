<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Desafio 10</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <main>
        <?php
        $totalSegundos  = $_GET['segundos'] ?? 0;
        ?>
        <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="get">
            <h1>Calculadora de Tempo</h1>
            <label for="segundos">Total de Segundos</label>
            <input type="number" name="segundos" id="segundos" value="<?= $totalSegundos ?>">
            <br>
            <button type="submit">Calcular Tempo</button>
        </form>
    </main>
    <section>
        <h2>Resultado</h2>
        <?php

        $segundosPorMinuto = 60;
        $segundosPorHora   = 60 * $segundosPorMinuto; // 3600
        $segundosPorDia    = 24 * $segundosPorHora;   // 86400
        $segundosPorSemana = 7 * $segundosPorDia;     // 604800

        $semanas = intdiv($totalSegundos, $segundosPorSemana);
        $restoSegundos = $totalSegundos % $segundosPorSemana;   
        $dias = intdiv($restoSegundos, $segundosPorDia);
        $restoSegundos = $restoSegundos % $segundosPorDia;
        $horas = intdiv($restoSegundos, $segundosPorHora);
        $restoSegundos = $restoSegundos % $segundosPorHora;
        $minutos = intdiv($restoSegundos, $segundosPorMinuto);
        $restoSegundos = $restoSegundos % $segundosPorMinuto;

        echo "<p>O total de segundos informado corresponde a <strong>$semanas semanas, $dias dias, $horas horas, $minutos minutos e $restoSegundos segundos</strong>.</p>";

        ?>
</body>

</html>