<?php
require "config/conexao.php";

$busca = trim($_GET['busca'] ?? '');
if ($busca !== '') {
    $stmt = $pdo->prepare("SELECT * FROM contatos WHERE nome LIKE :b OR email LIKE :b OR cidade LIKE :b ORDER BY nome");
    $stmt->execute([':b' => "%$busca%"]);
} else {
    $stmt = $pdo->query("SELECT * FROM contatos ORDER BY nome");
}
$contatos = $stmt->fetchAll();

include "includes/cabecalho.php";
?>
<h2>Contatos cadastrados</h2>

<form method="get" class="busca">
    <input type="search" name="busca" placeholder="Buscar por nome, e-mail ou cidade" value="<?= htmlspecialchars($busca) ?>">
    <button type="submit" class="btn">Buscar</button>
    <?php if ($busca !== ''): ?><a href="index.php" class="btn cinza">Limpar</a><?php endif; ?>
</form>

<?php if (!$contatos): ?>
    <p class="vazio">Nenhum contato encontrado.</p>
<?php else: ?>
<div class="tabela-wrap">
<table>
    <thead>
        <tr><th>#</th><th>Nome</th><th>E-mail</th><th>Telefone</th><th>Cidade</th><th>Ações</th></tr>
    </thead>
    <tbody>
    <?php foreach ($contatos as $c): ?>
        <tr>
            <td><?= $c['id'] ?></td>
            <td><?= htmlspecialchars($c['nome']) ?></td>
            <td><?= htmlspecialchars($c['email']) ?></td>
            <td><?= htmlspecialchars($c['telefone'] ?? '') ?></td>
            <td><?= htmlspecialchars($c['cidade'] ?? '') ?></td>
            <td class="acoes">
                <a href="editar.php?id=<?= $c['id'] ?>" class="btn pequeno">Editar</a>
                <form method="post" action="deletar.php" class="form-deletar" data-nome="<?= htmlspecialchars($c['nome']) ?>">
                    <input type="hidden" name="id" value="<?= $c['id'] ?>">
                    <button type="submit" class="btn pequeno perigo">Excluir</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
<p class="total"><?= count($contatos) ?> contato(s)</p>
<?php endif; ?>
<?php include "includes/rodape.php"; ?>
