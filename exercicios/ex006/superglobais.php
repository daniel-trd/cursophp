<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercico</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main>
        <pre>
            <?php
            setcookie("dia", "sabado", time() + 3600);

            $_SESSION["nome"] = "Daniel";
            $_SESSION["email"] = "daniel@example.com";
            $_SESSION["idade"] = 21;

            echo "<h1>Super Global GET: <br></h1>";
            var_dump($_GET);

            echo "<h1>Super Global POST: <br></h1>";
            var_dump($_POST);

            echo "<h1>Super Global Request: <br></h1>";
            var_dump($_REQUEST);

            echo "<h1>Super Global COOKIE: <br></h1>";
            var_dump($_COOKIE);

            echo "<h1>Super Global SESSION: <br></h1>";
            var_dump($_SESSION);

            echo "<h1>Super Global ENV: <br></h1>";
            var_dump($_ENV);

            echo "<h1>Super Global SERVER: <br></h1>";
            var_dump($_SERVER);

            echo "<h1>Super Global GLOBAL: <br></h1>";
            var_dump($GLOBALS);
            ?>
        </pre>
    </main>
    
</body>
</html>