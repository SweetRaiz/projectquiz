<?php
session_start();
$resp = $_POST['resposta'];
$_SESSION['placar'] = $_SESSION['placar'] + $resp;
echo "Parabéns " . $_SESSION['usuario'] . "! Seu placar é: " . $_SESSION['placar'];
$_SESSION['placar'] = 0;
?>
<html>
<head>
    <meta charset="UTF-8">
    <title>Resultado Final</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="quiz-container">
        <form action="index.html" method="post">
            <button type="submit">Voltar ao início</button>
        </form>
    </div>
</body>
</html>