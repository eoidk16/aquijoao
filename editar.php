<?php
require "config/conexao.php";
require "includes/validacao.php";
session_start();

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM contatos WHERE id = :id");
$stmt->execute([':id' => $id]);
$contato = $stmt->fetch();

if (!$contato) {
    $_SESSION['msg'] = ['tipo' => 'erro', 'texto' => 'Contato não encontrado.'];
    header("Location: index.php");
    exit;
}

$erros = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$dados, $erros] = validarContato($_POST);
    $contato = array_merge($contato, $dados);
    if (!$erros) {
        $stmt = $pdo->prepare("UPDATE contatos SET nome=:nome, email=:email, telefone=:telefone, cidade=:cidade WHERE id=:id");
        $stmt->execute($dados + ['id' => $id]);
        $_SESSION['msg'] = ['tipo' => 'sucesso', 'texto' => 'Contato atualizado com sucesso!'];
        header("Location: index.php");
        exit;
    }
}

include "includes/cabecalho.php";
$acao = "editar.php";
?>
<h2>Editar contato</h2>
<?php include "includes/formulario.php"; ?>
<?php include "includes/rodape.php"; ?>
