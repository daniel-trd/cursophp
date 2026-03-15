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
            <label for="moeda">Cotação sempre atualizada com base na api do Banco Central</label><br>
            <input type="number" step="0.01" name="moeda" id="idmoeda">
            <br>
            <?php
            if ($_SERVER["REQUEST_METHOD"] == "POST") {

                $real = $_POST["moeda"];

                $diaSemana = date('N');
                $data = new DateTime();

                if ($diaSemana == 6) {
                    $data->modify('-1 day');
                } elseif ($diaSemana == 7) {
                    $data->modify('-2 days');
                }

                $dataFormatada = $data->format('m-d-Y');

                $urlApi = "https://olinda.bcb.gov.br/olinda/servico/PTAX/versao/v1/odata/" .
                    "CotacaoDolarDia(dataCotacao=@dataCotacao)?@dataCotacao='$dataFormatada'&\$format=json";

                $json = file_get_contents($urlApi);
                $dados = json_decode($json, true);

                if (!empty($dados["value"])) {

                    $cotacao = $dados["value"][0]["cotacaoCompra"];
                    $dollar = $real / $cotacao;

                    echo sprintf("O valor de R$ %.2f em Dólar: US$ %.2f", $real, $dollar);
                } else {
                    echo "Não foi possível obter a cotação.";
                }
            }
            ?>
            <input type="submit" value="Gerar">
        </form>
    </section>
</body>

</html>