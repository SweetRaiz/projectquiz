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
            <h1>GEOGRAFIA</h1>
        </header>
    <div class="quiz-container">
        <h2>Quem foi o primeiro presidente do Brasil?</h2>
        <form action="questao4.php" method="post">
            <label>
                <input type="radio" name="resposta" value=1>
                Marechal Deodoro da Fonseca
            </label><br>
            <label>
                <input type="radio" name="resposta" value=0>
                Getúlio Vargas
            </label><br>
            <label>
                <input type="radio" name="resposta" value=0>
                Juscelino Kubitschek
            </label><br>
            <button type="submit">Responder</button>
        </form>
    </div>
</body>
</html>
