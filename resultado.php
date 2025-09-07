<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado da Avaliação</title>
</head>
<body>
    <h1>Resultado da Avaliação</h1>
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nome = htmlspecialchars($_POST['nome']);
        $matricula = htmlspecialchars($_POST['matricula']);
        $nota1 = floatval($_POST['nota1']);
        $nota2 = floatval($_POST['nota2']);

        $media = ($nota1 + $nota2) / 2;

        if ($media >= 7) {
            $status = "Aprovado";
        } elseif ($media >= 4 && $media < 7) {
            $status = "Prova Final";
        } else {
            $status = "Reprovado";
        }

        echo "<p><b>Nome:</b> $nome</p>";
        echo "<p><b>Matrícula:</b> $matricula</p>";
        echo "<p><b>Média:</b> " . number_format($media, 2) . "</p>";
        echo "<p><b>Status:</b> <strong>$status</strong></p>";
    } else {
        echo "<p>Nenhum dado recebido. Por favor, preencha o formulário.</p>";
    }
    ?>
    <hr>
    <a href="formulario.html">Voltar ao Formulário</a>
</body>
</html>