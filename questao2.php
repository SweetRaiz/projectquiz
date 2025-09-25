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
            <h1>INFORMÁTICA</h1>
        </header>
        <h2>Qual é o sistema operacional mais utilizado em computadores pessoais no mundo?</h2>
        <form action="questao3.php" method="post">
            <label>
                <input type="radio" name="resposta" value=1>
                Windows
            </label><br>
            <label>
                <input type="radio" name="resposta" value=0>
                Linux
            </label><br>
            <label>
                <input type="radio" name="resposta" value=0>
                macOS
            </label><br>
            <button type="submit">Responder</button>
        </form>
    </div>
</body>
</html>