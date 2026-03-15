<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Curos em Video</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Bem Vindo!!</h1>
    </header>
    <main>
        <?php 

        if ($_SERVER["REQUEST_METHOD"] == "GET") {
            $numero = $_GET["num"];

        if ($numero) {

            $antecessor = $numero - 1;
            $sucessor = $numero + 1;

            echo "Antecessor: $antecessor <br>";
            echo "Número escolhido: $numero <br>";
            echo "Sucessor: $sucessor <br>";
        }

        }
        ?>
        <p><a href="javascript:history.go(-1)">Voltar</a></p>
    </main>
</body>
</html>