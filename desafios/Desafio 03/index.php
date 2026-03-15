<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Curso em Video</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <header>
        <h1>Bem vindo</h1>
    </header>
    <section>
        <form action="index.php" method="post">
            <label for="moeda">Conversor Para Dóllar</label>
            <label for="moeda">Cotação fixa em 5.30</label><br>
            <input type="number" step="0.01" name="moeda" id="idmoeda">
            <br>
            <?php
            if ($_SERVER["REQUEST_METHOD"] == "POST") {

                $real = $_POST["moeda"];
                $cotacao = 5.30;
                $dollar = $real / $cotacao;
                echo sprintf("O valor de R$ %.2f em Dólar: US$ %.2f", $real, $dollar);
            }
            ?>
            <input type="submit" value="Gerar">
        </form>
    </section>
</body>

</html>