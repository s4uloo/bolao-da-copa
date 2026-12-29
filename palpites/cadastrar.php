<?php
// palpites/cadastrar.php
require_once __DIR__ . '/../guard.php';
require_once __DIR__ . '/../conexao.php';

$pdo = conectar();
$participantes = $pdo->query('SELECT id, nome FROM participantes ORDER BY nome')->fetchAll();
$jogos         = $pdo->query("SELECT id, selecao_casa, selecao_fora, data_jogo FROM jogos WHERE status <> 'finalizado' ORDER BY data_jogo")->fetchAll();

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pid  = (int)$_POST['participante_id'];
    $jid  = (int)$_POST['jogo_id'];
    $pc   = (int)$_POST['palpite_casa'];
    $pf   = (int)$_POST['palpite_fora'];

    if (!$pid || !$jid) {
        $erro = 'Selecione participante e jogo.';
    } else {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO palpites (participante_id, jogo_id, palpite_casa, palpite_fora)
                 VALUES (?, ?, ?, ?)'
            );
            $stmt->execute([$pid, $jid, $pc, $pf]);
            flash('ok', 'Palpite cadastrado!');
            header('Location: listar.php');
            exit;
        } catch (PDOException $e) {
            $erro = str_contains($e->getMessage(), 'Duplicate')
                ? 'Este participante já tem palpite neste jogo.'
                : 'Erro: ' . $e->getMessage();
        }
    }
}
$paginaAtiva = 'palpites';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Novo Palpite – Bolão Copa 2026</title>
<link rel="stylesheet" href="/projeto-bolao-copa/assets/css/style.css">
</head>
<body class="app-body">
<?php require_once __DIR__ . '/../_nav.php'; ?>

<main class="content">
  <header class="page-header">
    <div>
      <h2>Novo Palpite</h2>
      <a href="listar.php" class="page-back">← Voltar</a>
    </div>
  </header>

  <?php if ($erro): ?><div class="alert alert-danger"><?= htmlspecialchars($erro) ?></div><?php endif; ?>

  <div class="form-card">
    <form method="POST">
      <div class="form-group">
        <label>Participante *</label>
        <select name="participante_id" required>
          <option value="">Selecione...</option>
          <?php foreach ($participantes as $p): ?>
            <option value="<?= $p['id'] ?>"
              <?= (($_POST['participante_id'] ?? '') == $p['id']) ? 'selected' : '' ?>>
              <?= htmlspecialchars($p['nome']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label>Jogo *</label>
        <select name="jogo_id" required>
          <option value="">Selecione...</option>
          <?php foreach ($jogos as $j): ?>
            <option value="<?= $j['id'] ?>"
              <?= (($_POST['jogo_id'] ?? '') == $j['id']) ? 'selected' : '' ?>>
              <?= htmlspecialchars($j['selecao_casa']) ?> × <?= htmlspecialchars($j['selecao_fora']) ?>
              — <?= date('d/m/Y H:i', strtotime($j['data_jogo'])) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-row resultado-row">
        <div class="form-group">
          <label>Gols Casa</label>
          <input type="number" name="palpite_casa" min="0" max="30"
                 value="<?= (int)($_POST['palpite_casa'] ?? 0) ?>" required>
        </div>
        <div class="form-group">
          <label>Gols Fora</label>
          <input type="number" name="palpite_fora" min="0" max="30"
                 value="<?= (int)($_POST['palpite_fora'] ?? 0) ?>" required>
        </div>
      </div>
      <div class="form-actions">
        <button type="submit" class="btn btn-primary">Salvar</button>
        <a href="listar.php" class="btn btn-outline">Cancelar</a>
      </div>
    </form>
  </div>
</main>
</body>
</html>
