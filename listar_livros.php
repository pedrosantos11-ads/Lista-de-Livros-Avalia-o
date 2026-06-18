<?php

require_once 'config/conexao.php';
require_once 'class/Livro.php';
require_once 'helpers.php';

$sql = "SELECT codigo, titulo, autor, ano_publicacao, quantidade_disponivel
        FROM Livros
        ORDER BY titulo ASC";

$stmt = $pdo->query($sql);

$livros = [];

while ($linha = $stmt->fetch()) {
    $livros[] = new Livro(
        $linha['titulo'],
        $linha['autor'],
        (int) $linha['codigo'],
        (int) $linha['ano_publicacao'],
        (int) $linha['quantidade_disponivel']
    );
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listagem de Livros</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h1 class="mb-4">Lista de Livros</h1>

    <div class="table-responsive">
        <table class="table table-striped table-bordered table-hover">
            <thead class="table-dark">
            <tr>
                <th>Código</th>
                <th>Título</th>
                <th>Autor</th>
                <th>Ano</th>
                <th>Quantidade disponível</th>
                <th>Situação</th>
                <th>Resumo</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($livros as $livro): ?>
                <tr>
                    <td><?= $livro->getCodigo(); ?></td>
                    <td><?= $livro->getTitulo(); ?></td>
                    <td><?= $livro->getAutor(); ?></td>
                    <td><?= $livro->getAnoPublicacao(); ?></td>
                    <td><?= $livro->getQuantidadeDisponivel(); ?></td>
                    <td><?= statusDisponibilidade($livro->getQuantidadeDisponivel()); ?></td>
                    <td><?= $livro->getResumo(); ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>