<?php
// participantes/listar.php
require_once __DIR__ . '/../guard.php';
require_once __DIR__ . '/../conexao.php';

$pdo  = conectar();
$lista = $pdo->query('SELECT * FROM participantes ORDER BY nome')->fetchAll();
$ok   = flash('ok');
$paginaAtiva = 'participantes';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Participantes – Bolão Copa 2026</title>
<link rel="stylesheet" href="/projeto-bolao-copa/assets/css/style.css">
</head>
<body class="app-body">
<?php require_once __DIR__ . '/../_nav.php'; ?>

<main class="content">
  <header class="page-header">
    <div>
      <h2>Participantes</h2>
      <span class="page-sub"><?= count($lista) ?> cadastrado(s)</span>
    </div>
    <a href="cadastrar.php" class="btn btn-primary">+ Novo</a>
  </header>

  <?php if ($ok): ?><div class="alert alert-success"><?= htmlspecialchars($ok) ?></div><?php endif; ?>

  <div class="table-wrap">
    <table class="data-table">
      <thead>
        <tr><th>#</th><th>Nome</th><th>E-mail</th><th>Telefone</th><th>Ações</th></tr>
      </thead>
      <tbody>
        <?php if (empty($lista)): ?>
          <tr><td colspan="5" class="empty">Nenhum participante cadastrado.</td></tr>
        <?php endif; ?>
        <?php foreach ($lista as $p): ?>
          <tr>
            <td><?= $p['id'] ?></td>
            <td><?= htmlspecialchars($p['nome']) ?></td>
            <td><?= htmlspecialchars($p['email']) ?></td>
            <td><?= htmlspecialchars($p['telefone'] ?? '—') ?></td>
            <td class="actions">
              <a href="editar.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-outline">Editar</a>
              <a href="excluir.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-danger"
                 onclick="return confirm('Excluir <?= htmlspecialchars($p['nome']) ?>?')">Excluir</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</main>
</body>
</html>
