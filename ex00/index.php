<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DADOS DO SERVIDOR</title>
</head>
<body>
    <h1>Dados do Servidor</h1>
    <?php 
        date_default_timezone_set("America/Sao_Paulo");
        echo "Hoje é dia " . date("d/M/Y");
        echo "e a hora atual é " . date("G:i:s T");
    ?>
    <h2> estando o php</h2>
</body>
</html>