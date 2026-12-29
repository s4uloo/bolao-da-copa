<?php
// palpites/listar.php
require_once __DIR__ . '/../guard.php';
require_once __DIR__ . '/../conexao.php';

$pdo = conectar();
$lista = $pdo->query("
    SELECT pal.*,
           p.nome  AS participante_nome,
           j.selecao_casa, j.selecao_fora,
           j.gols_casa, j.gols_fora, j.status AS jogo_status,
           CASE
             WHEN j.status <> 'finalizado' THEN 'Aguardando'
             WHEN pal.palpite_casa = j.gols_casa AND pal.palpite_fora = j.gols_fora THEN '⭐ Exato (3 pts)'
             WHEN (pal.palpite_casa > pal.palpite_fora AND j.gols_casa > j.gols_fora)
               OR (pal.palpite_casa < pal.palpite_fora AND j.gols_casa < j.gols_fora)
               OR (pal.palpite_casa = pal.palpite_fora AND j.gols_casa = j.gols_fora) THEN '✅ Vencedor (1 pt)'
             ELSE '❌ Errou (0 pts)'
           END AS resultado
    FROM palpites pal
    JOIN participantes p ON p.id = pal.participante_id
    JOIN jogos j         ON j.id = pal.jogo_id
    ORDER BY p.nome, j.data_jogo
")->fetchAll();

$ok = flash('ok');
$paginaAtiva = 'palpites';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Palpites – Bolão Copa 2026</title>
<link rel="stylesheet" href="/projeto-bolao-copa/assets/css/style.css">
</head>
<body class="app-body">
<?php require_once __DIR__ . '/../_nav.php'; ?>

<main class="content">
  <header class="page-header">
    <div>
      <h2>Palpites</h2>
      <span class="page-sub"><?= count($lista) ?> palpite(s)</span>
    </div>
    <a href="cadastrar.php" class="btn btn-primary">+ Novo</a>
  </header>

  <?php if ($ok): ?><div class="alert alert-success"><?= htmlspecialchars($ok) ?></div><?php endif; ?>

  <div class="table-wrap">
    <table class="data-table">
      <thead>
        <tr><th>#</th><th>Participante</th><th>Jogo</th><th>Palpite</th><th>Resultado Real</th><th>Status</th><th>Ações</th></tr>
      </thead>
      <tbody>
        <?php if (empty($lista)): ?>
          <tr><td colspan="7" class="empty">Nenhum palpite cadastrado.</td></tr>
        <?php endif; ?>
        <?php foreach ($lista as $pal): ?>
          <tr>
            <td><?= $pal['id'] ?></td>
            <td><?= htmlspecialchars($pal['participante_nome']) ?></td>
            <td><?= htmlspecialchars($pal['selecao_casa']) ?> × <?= htmlspecialchars($pal['selecao_fora']) ?></td>
            <td class="placar"><span class="badge-placar"><?= $pal['palpite_casa'] ?> × <?= $pal['palpite_fora'] ?></span></td>
            <td class="placar">
              <?php if ($pal['jogo_status'] === 'finalizado'): ?>
                <span class="badge-placar"><?= $pal['gols_casa'] ?> × <?= $pal['gols_fora'] ?></span>
              <?php else: ?>
                <span style="color:#888">—</span>
              <?php endif; ?>
            </td>
            <td><?= $pal['resultado'] ?></td>
            <td class="actions">
              <a href="editar.php?id=<?= $pal['id'] ?>" class="btn btn-sm btn-outline">Editar</a>
              <a href="excluir.php?id=<?= $pal['id'] ?>" class="btn btn-sm btn-danger"
                 onclick="return confirm('Excluir este palpite?')">Excluir</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</main>
</body>
</html>
