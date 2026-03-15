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
        $preco = $_GET['preco'] ?? 0;
        $porcentagem = $_GET['percentual'] ?? 10;
        ?>
        <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="get">
            <h1>Reajustador de Preços</h1>
            <label for="preco">Preço</label>
            <input type="number" name="preco" id="idpreco" value="<?= $preco ?>">
            <br>
            <label for="percentual">Percentual de Aumento</label>
            <input
                type="range"
                name="percentual"
                min="0"
                max="100"
                step="1"
                value="<?= $porcentagem ?>"
                oninput="document.getElementById('valor').innerText = this.value">

            <span id="valor"><?= $porcentagem ?></span> %

            <br><br>
            <button type="submit">Reajustar Preço</button>
        </form>
    </main>
    <section>
        <h2>Resultado</h2>
        <?php

        $aumento = $preco * ($porcentagem / 100);
        $precoFinal = $preco + $aumento;
        echo "<p>O preço reajustado é: R$ " . number_format($precoFinal, 2, ",", ".") . "</p>";

        ?>
</body>

</html>