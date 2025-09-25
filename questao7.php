<?php
session_start();
$resp = $_POST['resposta'];
$_SESSION['placar'] = $_SESSION['placar'] + $resp;
echo "Placar: " . $_SESSION['placar'];
?>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>QUIZ CONHECIMENTOS GERAIS</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="quiz-container">
        <header>
            <h1>QUÍMICA</h1>
        </header>
    <div class="quiz-container">
        <h2>Qual é o símbolo químico do elemento ouro?</h2>
        <form action="questao8.php" method="post">
            <label>
                <input type="radio" name="resposta" value=0>
                Ag
            </label><br>
            <label>
                <input type="radio" name="resposta" value=1>
                Au
            </label><br>
            <label>
                <input type="radio" name="resposta" value=0>
                Fe
            </label><br>
            <button type="submit">Responder</button>
        </form>
    </div>
</body>
</html>