<?php
// jogos/listar.php
require_once __DIR__ . '/../guard.php';
require_once __DIR__ . '/../conexao.php';

$pdo   = conectar();
$lista = $pdo->query('SELECT * FROM jogos ORDER BY data_jogo')->fetchAll();
$ok    = flash('ok');
$paginaAtiva = 'jogos';

$statusLabel = ['agendado' => '🕐 Agendado', 'em_andamento' => '🟢 Em Andamento', 'finalizado' => '✅ Finalizado'];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Jogos – Bolão Copa 2026</title>
<link rel="stylesheet" href="/projeto-bolao-copa/assets/css/style.css">
</head>
<body class="app-body">
<?php require_once __DIR__ . '/../_nav.php'; ?>

<main class="content">
  <header class="page-header">
    <div>
      <h2>Jogos</h2>
      <span class="page-sub"><?= count($lista) ?> jogo(s)</span>
    </div>
    <a href="cadastrar.php" class="btn btn-primary">+ Novo</a>
  </header>

  <?php if ($ok): ?><div class="alert alert-success"><?= htmlspecialchars($ok) ?></div><?php endif; ?>

  <div class="table-wrap">
    <table class="data-table">
      <thead>
        <tr><th>#</th><th>Casa</th><th>Placar</th><th>Fora</th><th>Data</th><th>Status</th><th>Ações</th></tr>
      </thead>
      <tbody>
        <?php if (empty($lista)): ?>
          <tr><td colspan="7" class="empty">Nenhum jogo cadastrado.</td></tr>
        <?php endif; ?>
        <?php foreach ($lista as $j): ?>
          <tr>
            <td><?= $j['id'] ?></td>
            <td><strong><?= htmlspecialchars($j['selecao_casa']) ?></strong></td>
            <td class="placar">
              <?php if ($j['status'] === 'finalizado'): ?>
                <span class="badge-placar"><?= $j['gols_casa'] ?> × <?= $j['gols_fora'] ?></span>
              <?php else: ?>
                <span class="badge-placar vs">vs</span>
              <?php endif; ?>
            </td>
            <td><strong><?= htmlspecialchars($j['selecao_fora']) ?></strong></td>
            <td><?= date('d/m/Y H:i', strtotime($j['data_jogo'])) ?></td>
            <td><span class="status-badge status-<?= $j['status'] ?>"><?= $statusLabel[$j['status']] ?></span></td>
            <td class="actions">
              <a href="editar.php?id=<?= $j['id'] ?>" class="btn btn-sm btn-outline">Editar</a>
              <a href="resultado.php?id=<?= $j['id'] ?>" class="btn btn-sm btn-primary">Resultado</a>
              <a href="excluir.php?id=<?= $j['id'] ?>" class="btn btn-sm btn-danger"
                 onclick="return confirm('Excluir este jogo?')">Excluir</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</main>
</body>
</html>
