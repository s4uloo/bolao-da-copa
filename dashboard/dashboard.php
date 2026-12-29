<?php
// dashboard/dashboard.php
require_once __DIR__ . '/../guard.php';
require_once __DIR__ . '/../conexao.php';

$pdo = conectar();

$totalParticipantes = $pdo->query('SELECT COUNT(*) FROM participantes')->fetchColumn();
$totalJogos         = $pdo->query('SELECT COUNT(*) FROM jogos')->fetchColumn();
$totalPalpites      = $pdo->query('SELECT COUNT(*) FROM palpites')->fetchColumn();
$jogosFinalizados   = $pdo->query("SELECT COUNT(*) FROM jogos WHERE status = 'finalizado'")->fetchColumn();

// Ranking top 1
$lider = $pdo->query("
    SELECT p.nome,
        SUM(
            CASE
                WHEN pal.palpite_casa = j.gols_casa AND pal.palpite_fora = j.gols_fora THEN 3
                WHEN (pal.palpite_casa > pal.palpite_fora AND j.gols_casa > j.gols_fora)
                  OR (pal.palpite_casa < pal.palpite_fora AND j.gols_casa < j.gols_fora)
                  OR (pal.palpite_casa = pal.palpite_fora AND j.gols_casa = j.gols_fora) THEN 1
                ELSE 0
            END
        ) AS pontos
    FROM palpites pal
    JOIN participantes p ON p.id = pal.participante_id
    JOIN jogos j ON j.id = pal.jogo_id
    WHERE j.status = 'finalizado'
    GROUP BY p.id, p.nome
    ORDER BY pontos DESC
    LIMIT 1
")->fetch();

$paginaAtiva = 'dashboard';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard – Bolão Copa 2026</title>
<link rel="stylesheet" href="/projeto-bolao-copa/assets/css/style.css">
</head>
<body class="app-body">
<?php require_once __DIR__ . '/../_nav.php'; ?>

<main class="content">
  <header class="page-header">
    <h2>Dashboard</h2>
    <span class="page-sub">Visão geral do bolão</span>
  </header>

  <div class="cards-grid">
    <div class="card card-green">
      <div class="card-icon">👥</div>
      <div class="card-info">
        <span class="card-num"><?= $totalParticipantes ?></span>
        <span class="card-label">Participantes</span>
      </div>
    </div>
    <div class="card card-blue">
      <div class="card-icon">⚽</div>
      <div class="card-info">
        <span class="card-num"><?= $totalJogos ?></span>
        <span class="card-label">Jogos</span>
      </div>
    </div>
    <div class="card card-yellow">
      <div class="card-icon">🎯</div>
      <div class="card-info">
        <span class="card-num"><?= $totalPalpites ?></span>
        <span class="card-label">Palpites</span>
      </div>
    </div>
    <div class="card card-red">
      <div class="card-icon">✅</div>
      <div class="card-info">
        <span class="card-num"><?= $jogosFinalizados ?></span>
        <span class="card-label">Jogos Finalizados</span>
      </div>
    </div>
  </div>

  <?php if ($lider): ?>
  <div class="lider-box">
    <span class="lider-trophy">🏆</span>
    <div>
      <p class="lider-label">Líder do Ranking</p>
      <p class="lider-nome"><?= htmlspecialchars($lider['nome']) ?></p>
      <p class="lider-pts"><?= $lider['pontos'] ?> pontos</p>
    </div>
  </div>
  <?php endif; ?>

  <div class="quick-links">
    <a href="/projeto-bolao-copa/participantes/cadastrar.php" class="btn btn-primary">+ Participante</a>
    <a href="/projeto-bolao-copa/jogos/cadastrar.php"         class="btn btn-primary">+ Jogo</a>
    <a href="/projeto-bolao-copa/palpites/cadastrar.php"      class="btn btn-primary">+ Palpite</a>
    <a href="/projeto-bolao-copa/ranking/ranking.php"         class="btn btn-outline">Ver Ranking</a>
  </div>
</main>
</body>
</html>
