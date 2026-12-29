<?php
// _nav.php  –  inclua em toda página interna
// Requer que $paginaAtiva esteja definida antes do include
$nome = htmlspecialchars($_SESSION['usuario_nome'] ?? 'Usuário');

$links = [
    'dashboard'    => ['url' => '/projeto-bolao-copa/dashboard/dashboard.php',          'label' => '🏠 Dashboard'],
    'participantes'=> ['url' => '/projeto-bolao-copa/participantes/listar.php',          'label' => '👥 Participantes'],
    'jogos'        => ['url' => '/projeto-bolao-copa/jogos/listar.php',                  'label' => '⚽ Jogos'],
    'palpites'     => ['url' => '/projeto-bolao-copa/palpites/listar.php',               'label' => '🎯 Palpites'],
    'ranking'      => ['url' => '/projeto-bolao-copa/ranking/ranking.php',               'label' => '🏆 Ranking'],
    'relatorios'   => ['url' => '/projeto-bolao-copa/relatorios/relatorios.php',         'label' => '📊 Relatórios'],
];
?>
<nav class="sidebar">
  <div class="sidebar-logo">
    <span class="logo-ball">⚽</span>
    <span>Bolão 2026</span>
  </div>
  <ul class="nav-list">
    <?php foreach ($links as $key => $link): ?>
      <li class="<?= ($paginaAtiva ?? '') === $key ? 'active' : '' ?>">
        <a href="<?= $link['url'] ?>"><?= $link['label'] ?></a>
      </li>
    <?php endforeach; ?>
  </ul>
  <div class="sidebar-footer">
    <span>👤 <?= $nome ?></span>
    <a href="/projeto-bolao-copa/login/logout.php" class="btn-logout">Sair</a>
  </div>
</nav>
