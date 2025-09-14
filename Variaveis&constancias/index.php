<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Variaveis & Constancias</title>
</head>
<body>
    <h1>Variaveis & Constancias</h1>
    <p> Estudo de variaveis e constancias no PHP</p>
        
        <h2>VARIAVEL</h2>
        
        <p>apos voce reservar um espaço na menoria, este dado pode ser uma variavel ou uma constante, tudo vai demender do tipo de dado usado.</p>
        <p>Se este dado mudar de valor e é uma VARIAVEL, entao se este dado puder mudar ele é VARIAVEL</p>
        <p>exemple:</p>
        <p> $nome = "leonardo"; </p>
        <?php 
            $nome = "Leonardo";
            $sobrenome = "Jose";
             echo "Muito prazer, $nome $sobrenome !!";
        ?>
        <p>Se voce mudar a Variaveis o valor dela vai ser sempre a ultima alteração </p>
        <img src="" alt="">


        <h2>CONSTANCIA</h2>
        
        <p>A constancia voce define um nome para ela, e o valor.</p>
        <p>para voce chamar a constancia, basta colocar o nome dela.</p>
        <p>exemplo:</p>
        <p> $const PAIS = "Brasil"; </p>
        <?php
            const PAIS = "Brasil";
                echo "$nome $sobrenome mora no " . PAIS; 
        ?>
        <img src="" alt="">
</body>
</html>