<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Bem Vindo!!</h1>
    </header>
    <main>
        <?php 
        $usr = "daniel";
        $psw = "123";
        if ($_SERVER["REQUEST_METHOD"] == "GET") {
            $usuario = $_GET["user"];
            $password = $_GET["passw"];

            if ($usr == $usuario && $psw == $password){
                echo "Logado com sucesso";
            } else {
                echo "Credenciais invalidas";
            }

        }
        ?>
        <p><a href="javascript:history.go(-1)">Voltar</a></p>
    </main>
</body>
</html>