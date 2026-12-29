<?php
// ranking/ranking.php
require_once __DIR__ . '/../guard.php';
require_once __DIR__ . '/../conexao.php';

$pdo = conectar();

$ranking = $pdo->query("
    SELECT
        p.id,
        p.nome,
        COUNT(pal.id) AS total_palpites,
        SUM(
            CASE
                WHEN j.status = 'finalizado'
                  AND pal.palpite_casa = j.gols_casa
                  AND pal.palpite_fora = j.gols_fora
                THEN 3
                ELSE 0
            END
        ) AS pts_exatos,
        SUM(
            CASE
                WHEN j.status = 'finalizado'
                  AND NOT (pal.palpite_casa = j.gols_casa AND pal.palpite_fora = j.gols_fora)
                  AND (
                    (pal.palpite_casa > pal.palpite_fora AND j.gols_casa > j.gols_fora) OR
                    (pal.palpite_casa < pal.palpite_fora AND j.gols_casa < j.gols_fora) OR
                    (pal.palpite_casa = pal.palpite_fora AND j.gols_casa = j.gols_fora)
                  )
                THEN 1
                ELSE 0
            END
        ) AS pts_vencedor,
        SUM(
            CASE
                WHEN j.status = 'finalizado'
                THEN (
                    CASE
                        WHEN pal.palpite_casa = j.gols_casa AND pal.palpite_fora = j.gols_fora THEN 3
                        WHEN (pal.palpite_casa > pal.palpite_fora AND j.gols_casa > j.gols_fora)
                          OR (pal.palpite_casa < pal.palpite_fora AND j.gols_casa < j.gols_fora)
                          OR (pal.palpite_casa = pal.palpite_fora AND j.gols_casa = j.gols_fora) THEN 1
                        ELSE 0
                    END
                )
                ELSE 0
            END
        ) AS total_pontos
    FROM participantes p
    LEFT JOIN palpites pal ON pal.participante_id = p.id
    LEFT JOIN jogos j      ON j.id = pal.jogo_id
    GROUP BY p.id, p.nome
    ORDER BY total_pontos DESC, p.nome ASC
")->fetchAll();

$paginaAtiva = 'ranking';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Ranking – Bolão Copa 2026</title>
<link rel="stylesheet" href="/projeto-bolao-copa/assets/css/style.css">
</head>
<body class="app-body">
<?php require_once __DIR__ . '/../_nav.php'; ?>

<main class="content">
  <header class="page-header">
    <h2>🏆 Ranking</h2>
    <span class="page-sub">Pontuação automática</span>
  </header>

  <div class="pontuacao-legenda">
    <span class="leg leg-ouro">⭐ Placar exato = 3 pts</span>
    <span class="leg leg-prata">✅ Vencedor correto = 1 pt</span>
    <span class="leg leg-cinza">❌ Erro = 0 pts</span>
  </div>

  <div class="table-wrap">
    <table class="data-table ranking-table">
      <thead>
        <tr>
          <th>Pos.</th>
          <th>Participante</th>
          <th>Palpites</th>
          <th>Exatos ⭐</th>
          <th>Vencedores ✅</th>
          <th>Total</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($ranking as $i => $r): ?>
          <tr class="<?= $i === 0 ? 'rank-1' : ($i === 1 ? 'rank-2' : ($i === 2 ? 'rank-3' : '')) ?>">
            <td class="pos">
              <?php
              $medals = ['🥇', '🥈', '🥉'];
              echo $medals[$i] ?? ($i + 1) . 'º';
              ?>
            </td>
            <td><strong><?= htmlspecialchars($r['nome']) ?></strong></td>
            <td><?= $r['total_palpites'] ?></td>
            <td><?= $r['pts_exatos'] / 3 ?> (<?= $r['pts_exatos'] ?> pts)</td>
            <td><?= $r['pts_vencedor'] ?> (<?= $r['pts_vencedor'] ?> pt)</td>
            <td class="total-pts"><strong><?= $r['total_pontos'] ?></strong></td>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($ranking)): ?>
          <tr><td colspan="6" class="empty">Nenhum dado disponível.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</main>
</body>
</html>
