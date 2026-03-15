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
            <label for="numero">Separador</label>
            <label for="numero">Separação da parte inteira da parte decimal</label><br>
            <input type="real" name="numero" id="idnumero">
            <br>
            <?php
            if ($_SERVER["REQUEST_METHOD"] == "POST") {

                $numero = $_POST["numero"];

                $parteInteira = floor($numero);

                $parteDecimal = $numero - $parteInteira;

                echo sprintf("<li><center>O número digitado foi: %.2f</center></li>", $numero);
                echo sprintf("<li><center>A parte inteira é: %d</center></li>", $parteInteira);
                echo sprintf("<li><center>A parte decimal é: %.2f</center></li>", $parteDecimal);
            }
            ?>
            <input type="submit" value="Gerar">
        </form>
    </section>
</body>

</html>