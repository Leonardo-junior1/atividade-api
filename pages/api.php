<?php
$mensagem = "";
$pais = filter_input(INPUT_GET, "paisBuscado", );

if (!$pais || strlen($pais) < 2) {
    $mensagem = "País inválido";
} else {
    $url = "https://restcountries.com/v3.1/name/{$pais}";

    $configuracoes = [
        "http" => [
            "method" => "GET",
            "header" => "Content-type: application/json"
        ]
    ];

    $contexto = stream_context_create($configuracoes);
    $resposta = file_get_contents($url, false, $contexto);

    if ($resposta === false) {
        $mensagem = "Erro ao acessar a API RESTCountries.";
    } else {
        $dados = json_decode($resposta, true);

        if (isset($dados["status"]) && $dados["status"] == 404) {
            $mensagem = "País não encontrado.";
        } else {
            $paisNome = $dados[0]["name"]["common"] ?? "Não informado";
            $capital = $dados[0]["capital"][0] ?? "Não informado";
            $regiao = $dados[0]["region"] ?? "Não informado";
            $populacao = $dados[0]["population"] ?? "Não informado";
            $bandeira = $dados[0]["flags"]["png"] ?? "";

            echo "<h2>Informações do País</h2>";
            echo "<input type='text' value='{$paisNome}' disabled><br>";
            echo "<input type='text' value='Capital: {$capital}' disabled><br>";
            echo "<input type='text' value='Região: {$regiao}' disabled><br>";
            echo "<input type='text' value='População: {$populacao}' disabled><br>";
            echo "<br><img src='{$bandeira}' alt='Bandeira de {$paisNome}'>";
        }
    }
}

if ($mensagem != "") {
    echo "<p>{$mensagem}</p>";
}
?>
