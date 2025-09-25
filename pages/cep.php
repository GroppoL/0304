<?php
$mensagem = "";
$paises = filter_input(INPUT_GET, "paisBuscado", FILTER_SANITIZE_STRING);

if (empty($paises)) {
    $mensagem = "Informe um país válido";
} else {

    // ?fullText=true ajuda a buscar nomes exatos tipo Brazil
    $url = "https://restcountries.com/v3.1/name/{$paises}?fullText=true";
    // configuracoes é um array
    $configuracoes = [
        "http" => [
            "method" => "GET",
            "header" => "Content-Type: application/json"
        ]
    ];
    $context = stream_context_create($configuracoes);
    $response = file_get_contents($url, false, $context);

    if ($response == false) {
        $mensagem = "Erro ao encontrar o país.";
    } else {
        $dados = json_decode($response, true);

        if (isset($dados['erro']) === true) {
            $mensagem = "País não encontrado.";
        }
    }
};

?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cartão de País</title>
    <link rel="stylesheet" href="./../css/style.css">
</head>

<body>
    <div id="pais-buscado">
        <span id="error"><?= $mensagem ?></span>
        <div class="result">
            <label>Nome: </label>
            <input type="text" value="<?= $dados[0]["name"]["official"] ?>" disabled>
        </div>
        <div class="result">
            <label>Capital: </label>
            <input type="text" value="<?= $dados[0]["capital"][0] ?>" disabled>
        </div>
        <div class="result">
            <label>População:</label>
            <input type="text" value="<?= number_format($dados[0]["population"], 0, ",", ".") ?>" disabled>
        </div>
        <div class="result">
            <label>Idiomas: </label>
            <input type="text" value="<?= implode(", ", $dados[0]["languages"]) ?>" disabled>
        </div>
        <div class="result">
            <?php $moeda = reset($dados[0]["currencies"]); ?>
            <label>Moeda: </label>
            <input type="text" value="<?= $moeda["name"] ?> (<?= $moeda["symbol"] ?>)" disabled>
        </div>
        <div  id="bandeiras" class="result">
            <label>Bandeira: </label><br>
            <img src="<?= $dados[0]["flags"]["png"] ?>" alt="Bandeira" id="bandeira">
        </div>
</body>

</html>