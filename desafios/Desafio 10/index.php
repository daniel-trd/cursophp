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
            $anoUser = $_GET['v1'] ?? 0;
            $anoAtual = $_GET['v2'] ?? $_SERVER['REQUEST_TIME_YEAR'] ?? date('Y');
        ?>
        <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="get">
            <h1>Calculadora de Idade</h1>
            <label for="v1">Ano de Nascimento</label>
            <input type="number" name="v1" id="v1" value="<?= $anoUser ?>">
            <br>
            <label for="v2">Ano Atual</label>
            <input type="number" name="v2" id="v2" value="<?= $anoAtual ?>">
            <br>
            <button type="submit">Qual será a minha idade?</button>
        </form>
    </main>
    <section>
        <h2>Resultado</h2>
        <?php
            $resultado = $anoAtual - $anoUser;
            echo "<p>Quem nasceu em $anoUser terá <strong>$resultado anos </strong>em $anoAtual.</p>";
        ?>
</body>
</html>