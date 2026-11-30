<?php /* Formulário reutilizado por criar.php e editar.php. Espera $contato (array) e $acao */ ?>
<form method="post" action="<?= $acao ?>" class="form" id="form-contato" novalidate>
    <?php if (!empty($contato['id'])): ?>
        <input type="hidden" name="id" value="<?= (int)$contato['id'] ?>">
    <?php endif; ?>

    <label for="nome">Nome *</label>
    <input type="text" id="nome" name="nome" maxlength="80" required value="<?= htmlspecialchars($contato['nome'] ?? '') ?>">

    <label for="email">E-mail *</label>
    <input type="email" id="email" name="email" maxlength="100" required value="<?= htmlspecialchars($contato['email'] ?? '') ?>">

    <label for="telefone">Telefone</label>
    <input type="text" id="telefone" name="telefone" maxlength="20" placeholder="(11) 91234-5678" value="<?= htmlspecialchars($contato['telefone'] ?? '') ?>">

    <label for="cidade">Cidade</label>
    <input type="text" id="cidade" name="cidade" maxlength="60" value="<?= htmlspecialchars($contato['cidade'] ?? '') ?>">

    <?php if (!empty($erros)): ?>
        <ul class="erros"><?php foreach ($erros as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?></ul>
    <?php endif; ?>

    <div class="acoes-form">
        <button type="submit" class="btn">Salvar</button>
        <a href="index.php" class="btn cinza">Cancelar</a>
    </div>
</form>
