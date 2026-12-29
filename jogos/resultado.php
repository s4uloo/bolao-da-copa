<?php
// jogos/resultado.php
require_once __DIR__ . '/../guard.php';
require_once __DIR__ . '/../conexao.php';

$pdo = conectar();
$id  = (int)($_GET['id'] ?? 0);
$s   = $pdo->prepare('SELECT * FROM jogos WHERE id = ?');
$s->execute([$id]);
$jogo = $s->fetch();
if (!$jogo) { header('Location: listar.php'); exit; }

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $gc = (int)$_POST['gols_casa'];
    $gf = (int)$_POST['gols_fora'];
    $stmt = $pdo->prepare(
        "UPDATE jogos SET gols_casa=?, gols_fora=?, status='finalizado' WHERE id=?"
    );
    $stmt->execute([$gc, $gf, $id]);
    flash('ok', 'Resultado registrado! Ranking atualizado.');
    header('Location: listar.php');
    exit;
}
$paginaAtiva = 'jogos';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Registrar Resultado – Bolão Copa 2026</title>
<link rel="stylesheet" href="/projeto-bolao-copa/assets/css/style.css">
</head>
<body class="app-body">
<?php require_once __DIR__ . '/../_nav.php'; ?>

<main class="content">
  <header class="page-header">
    <div>
      <h2>Registrar Resultado</h2>
      <a href="listar.php" class="page-back">← Voltar</a>
    </div>
  </header>

  <div class="form-card">
    <div class="resultado-titulo">
      <strong><?= htmlspecialchars($jogo['selecao_casa']) ?></strong>
      <span>vs</span>
      <strong><?= htmlspecialchars($jogo['selecao_fora']) ?></strong>
    </div>
    <p style="text-align:center;color:#888;margin-bottom:24px">
      <?= date('d/m/Y H:i', strtotime($jogo['data_jogo'])) ?>
    </p>

    <form method="POST">
      <div class="form-row resultado-row">
        <div class="form-group">
          <label><?= htmlspecialchars($jogo['selecao_casa']) ?> (Gols)</label>
          <input type="number" name="gols_casa" min="0" max="30"
                 value="<?= $jogo['gols_casa'] ?? 0 ?>" required>
        </div>
        <div class="form-group">
          <label><?= htmlspecialchars($jogo['selecao_fora']) ?> (Gols)</label>
          <input type="number" name="gols_fora" min="0" max="30"
                 value="<?= $jogo['gols_fora'] ?? 0 ?>" required>
        </div>
      </div>
      <div class="form-actions">
        <button type="submit" class="btn btn-primary">Salvar Resultado</button>
        <a href="listar.php" class="btn btn-outline">Cancelar</a>
      </div>
    </form>
  </div>
</main>
</body>
</html>
