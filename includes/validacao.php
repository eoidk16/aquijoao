<?php
// Lê e valida os dados do formulário. Retorna [$dados, $erros]
function validarContato(array $post): array
{
    $dados = [
        'nome'     => trim($post['nome'] ?? ''),
        'email'    => trim($post['email'] ?? ''),
        'telefone' => trim($post['telefone'] ?? ''),
        'cidade'   => trim($post['cidade'] ?? ''),
    ];
    $erros = [];
    if ($dados['nome'] === '') $erros[] = "Informe o nome.";
    if (!filter_var($dados['email'], FILTER_VALIDATE_EMAIL)) $erros[] = "Informe um e-mail válido.";
    return [$dados, $erros];
}
