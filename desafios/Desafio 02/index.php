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
            <label for="num">Número Aleatório</label>
            <br>
            <?php
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                echo "<center>";
                echo rand(1, 100);
                echo "</center><br>";
            }
            ?>
            <input type="submit" value="Gerar">
        </form>
    </section>
</body>

</html>