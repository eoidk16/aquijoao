<?php
require "config/conexao.php";
session_start();

// Exclusão só via POST (evita apagar registros por um simples link)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $stmt = $pdo->prepare("DELETE FROM contatos WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $_SESSION['msg'] = $stmt->rowCount()
        ? ['tipo' => 'sucesso', 'texto' => 'Contato excluído com sucesso!']
        : ['tipo' => 'erro', 'texto' => 'Contato não encontrado.'];
}
header("Location: index.php");
exit;
