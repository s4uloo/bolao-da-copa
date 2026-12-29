<?php
// relatorios/relatorios.php
require_once __DIR__ . '/../guard.php';
require_once __DIR__ . '/../conexao.php';

$pdo = conectar();
$tipo = $_GET['tipo'] ?? 'participantes';

$titulo = '';
$dados  = [];
$colunas = [];

switch ($tipo) {
    case 'participantes':
        $titulo  = 'Relatório de Participantes';
        $colunas = ['ID', 'Nome', 'E-mail', 'Telefone', 'Cadastro'];
        $dados   = $pdo->query('SELECT id, nome, email, telefone, criado_em FROM participantes ORDER BY nome')->fetchAll();
        break;

    case 'jogos':
        $titulo  = 'Relatório de Jogos';
        $colunas = ['ID', 'Casa', 'Fora', 'Data', 'Gols Casa', 'Gols Fora', 'Status'];
        $dados   = $pdo->query('SELECT id, selecao_casa, selecao_fora, data_jogo, gols_casa, gols_fora, status FROM jogos ORDER BY data_jogo')->fetchAll();
        break;

    case 'palpites':
        $titulo  = 'Relatório de Palpites';
        $colunas = ['#', 'Participante', 'Jogo', 'Palpite', 'Resultado Real', 'Pontos'];
        $dados   = $pdo->query("
            SELECT pal.id,
                   p.nome AS participante,
                   CONCAT(j.selecao_casa,' × ',j.selecao_fora) AS jogo,
                   CONCAT(pal.palpite_casa,' × ',pal.palpite_fora) AS palpite,
                   CASE WHEN j.status='finalizado' THEN CONCAT(j.gols_casa,' × ',j.gols_fora) ELSE '—' END AS resultado,
                   CASE
                     WHEN j.status<>'finalizado' THEN '?'
                     WHEN pal.palpite_casa=j.gols_casa AND pal.palpite_fora=j.gols_fora THEN '3'
                     WHEN (pal.palpite_casa>pal.palpite_fora AND j.gols_casa>j.gols_fora)
                       OR (pal.palpite_casa<pal.palpite_fora AND j.gols_casa<j.gols_fora)
                       OR (pal.palpite_casa=pal.palpite_fora AND j.gols_casa=j.gols_fora) THEN '1'
                     ELSE '0'
                   END AS pontos
            FROM palpites pal
            JOIN participantes p ON p.id=pal.participante_id
            JOIN jogos j ON j.id=pal.jogo_id
            ORDER BY p.nome, j.data_jogo
        ")->fetchAll();
        break;

    case 'ranking':
        $titulo  = 'Relatório de Ranking';
        $colunas = ['Pos.', 'Participante', 'Palpites', 'Exatos', 'Vencedores', 'Total'];
        $dados   = $pdo->query("
            SELECT ROW_NUMBER() OVER (ORDER BY SUM(CASE WHEN j.status='finalizado' THEN
                CASE WHEN pal.palpite_casa=j.gols_casa AND pal.palpite_fora=j.gols_fora THEN 3
                     WHEN (pal.palpite_casa>pal.palpite_fora AND j.gols_casa>j.gols_fora)
                       OR (pal.palpite_casa<pal.palpite_fora AND j.gols_casa<j.gols_fora)
                       OR (pal.palpite_casa=pal.palpite_fora AND j.gols_casa=j.gols_fora) THEN 1
                     ELSE 0 END ELSE 0 END) DESC) AS posicao,
               p.nome,
               COUNT(pal.id) AS total_palpites,
               SUM(CASE WHEN j.status='finalizado' AND pal.palpite_casa=j.gols_casa AND pal.palpite_fora=j.gols_fora THEN 1 ELSE 0 END) AS exatos,
               SUM(CASE WHEN j.status='finalizado'
                   AND NOT(pal.palpite_casa=j.gols_casa AND pal.palpite_fora=j.gols_fora)
                   AND ((pal.palpite_casa>pal.palpite_fora AND j.gols_casa>j.gols_fora)
                     OR (pal.palpite_casa<pal.palpite_fora AND j.gols_casa<j.gols_fora)
                     OR (pal.palpite_casa=pal.palpite_fora AND j.gols_casa=j.gols_fora)) THEN 1 ELSE 0 END) AS vencedores,
               SUM(CASE WHEN j.status='finalizado' THEN
                   CASE WHEN pal.palpite_casa=j.gols_casa AND pal.palpite_fora=j.gols_fora THEN 3
                        WHEN (pal.palpite_casa>pal.palpite_fora AND j.gols_casa>j.gols_fora)
                          OR (pal.palpite_casa<pal.palpite_fora AND j.gols_casa<j.gols_fora)
                          OR (pal.palpite_casa=pal.palpite_fora AND j.gols_casa=j.gols_fora) THEN 1
                        ELSE 0 END ELSE 0 END) AS total
            FROM participantes p
            LEFT JOIN palpites pal ON pal.participante_id=p.id
            LEFT JOIN jogos j ON j.id=pal.jogo_id
            GROUP BY p.id, p.nome
            ORDER BY total DESC
        ")->fetchAll();
        break;
}

$paginaAtiva = 'relatorios';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Relatórios – Bolão Copa 2026</title>
<link rel="stylesheet" href="/projeto-bolao-copa/assets/css/style.css">
</head>
<body class="app-body">
<?php require_once __DIR__ . '/../_nav.php'; ?>

<main class="content">
  <header class="page-header">
    <h2>📊 Relatórios</h2>
  </header>

  <div class="rel-tabs">
    <a href="?tipo=participantes" class="rel-tab <?= $tipo==='participantes'?'active':'' ?>">👥 Participantes</a>
    <a href="?tipo=jogos"         class="rel-tab <?= $tipo==='jogos'        ?'active':'' ?>">⚽ Jogos</a>
    <a href="?tipo=palpites"      class="rel-tab <?= $tipo==='palpites'     ?'active':'' ?>">🎯 Palpites</a>
    <a href="?tipo=ranking"       class="rel-tab <?= $tipo==='ranking'      ?'active':'' ?>">🏆 Ranking</a>
  </div>

  <div class="rel-header">
    <h3><?= $titulo ?></h3>
    <span><?= count($dados) ?> registro(s)</span>
    <button onclick="imprimirTabela()" class="btn btn-outline btn-sm">🖨️ Imprimir</button>
  </div>

  <div class="table-wrap" id="tabela-rel">
    <table class="data-table">
      <thead>
        <tr>
          <?php foreach ($colunas as $col): ?>
            <th><?= htmlspecialchars($col) ?></th>
          <?php endforeach; ?>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($dados)): ?>
          <tr><td colspan="<?= count($colunas) ?>" class="empty">Nenhum dado.</td></tr>
        <?php endif; ?>
        <?php foreach ($dados as $linha): ?>
          <tr>
            <?php foreach ($linha as $cel): ?>
              <td>
                <?php
                if ($cel === null) echo '—';
                else {
                    // Format datetime fields
                    if (preg_match('/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}$/', $cel)) {
                        echo date('d/m/Y H:i', strtotime($cel));
                    } else {
                        echo htmlspecialchars($cel);
                    }
                }
                ?>
              </td>
            <?php endforeach; ?>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</main>
<script src="/projeto-bolao-copa/assets/js/main.js"></script>
</body>
</html>
