<?php
session_start();

$usuario = $_POST['usuario'];
$senha = $_POST['senha'];

if(($usuario =="raissa")&&($senha=="12345")) {
    $_SESSION['usuario'] = $usuario;
    header("Location: questao1.php");
} else {
    header("Location: index.html");
}
?>