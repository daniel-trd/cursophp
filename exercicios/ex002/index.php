<!DOCTYPE html>
<html lang="pr-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Uhuuull</title>
</head>
<body>
    <h1>Bem vindo!</h1>
    <?php   
        date_default_timezone_set("America/Sao_Paulo");
        echo "Hoje é dia " . date("d/M/y");
        echo ". E são " . date("G:i:s");
        $nome = "Daniel";
        echo ". Dados entregue com sucesso $nome !";
    
    ?>
    
</body>
</html>