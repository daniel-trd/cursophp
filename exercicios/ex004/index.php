<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teste 3</title>
</head>
<body>
    <h1>Teste</h1>

    <?php 
    $nome = "Daniel";
    $sobrenome = "Trindade";
    $apelido = "Caboré";
    $idade = 21;
    $ano = date('Y');
    echo <<< frase

    Meu nome é $nome "$apelido" $sobrenome.<br>
    Tenho $idade, estou estudando PHP.<br>
    E estamos em $ano.

    frase;

    
    
    ?>

</body>
</html>