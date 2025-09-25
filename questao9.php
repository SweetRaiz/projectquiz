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
            <h1>SOCIOLOGIA</h1>
        </header>
    <div class="quiz-container">
        <h2>Quem é considerado o fundador da Sociologia?</h2>
        <form action="questao10.php" method="post">
            <label>
                <input type="radio" name="resposta" value=0>
                Émile Durkheim
            </label><br>
            <label>
                <input type="radio" name="resposta" value=0>
                Karl Marx
            </label><br>
            <label>
                <input type="radio" name="resposta" value=1>
                Auguste Comte
            </label><br>
            <button type="submit">Responder</button>
        </form>
    </div>
</body>
</html>