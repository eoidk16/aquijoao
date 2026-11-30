<?php
require "config/conexao.php";
require "includes/validacao.php";
session_start();

$contato = [];
$erros = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$contato, $erros] = validarContato($_POST);
    if (!$erros) {
        $stmt = $pdo->prepare("INSERT INTO contatos (nome, email, telefone, cidade) VALUES (:nome, :email, :telefone, :cidade)");
        $stmt->execute($contato);
        $_SESSION['msg'] = ['tipo' => 'sucesso', 'texto' => 'Contato cadastrado com sucesso!'];
        header("Location: index.php");
        exit;
    }
}

include "includes/cabecalho.php";
$acao = "criar.php";
?>
<h2>Novo contato</h2>
<?php include "includes/formulario.php"; ?>
<?php include "includes/rodape.php"; ?>
