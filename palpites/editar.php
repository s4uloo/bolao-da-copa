<?php
// palpites/editar.php
require_once __DIR__ . '/../guard.php';
require_once __DIR__ . '/../conexao.php';

$pdo = conectar();
$id  = (int)($_GET['id'] ?? 0);
$s   = $pdo->prepare('SELECT * FROM palpites WHERE id = ?');
$s->execute([$id]);
$pal = $s->fetch();
if (!$pal) { header('Location: listar.php'); exit; }

$participantes = $pdo->query('SELECT id, nome FROM participantes ORDER BY nome')->fetchAll();
$jogos         = $pdo->query("SELECT id, selecao_casa, selecao_fora, data_jogo FROM jogos ORDER BY data_jogo")->fetchAll();

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pid = (int)$_POST['participante_id'];
    $jid = (int)$_POST['jogo_id'];
    $pc  = (int)$_POST['palpite_casa'];
    $pf  = (int)$_POST['palpite_fora'];

    try {
        $stmt = $pdo->prepare(
            'UPDATE palpites SET participante_id=?, jogo_id=?, palpite_casa=?, palpite_fora=? WHERE id=?'
        );
        $stmt->execute([$pid, $jid, $pc, $pf, $id]);
        flash('ok', 'Palpite atualizado!');
        header('Location: listar.php');
        exit;
    } catch (PDOException $e) {
        $erro = str_contains($e->getMessage(), 'Duplicate')
            ? 'Este participante já tem palpite neste jogo.'
            : 'Erro: ' . $e->getMessage();
    }
    $pal = array_merge($pal, $_POST);
}
$paginaAtiva = 'palpites';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Editar Palpite – Bolão Copa 2026</title>
<link rel="stylesheet" href="/projeto-bolao-copa/assets/css/style.css">
</head>
<body class="app-body">
<?php require_once __DIR__ . '/../_nav.php'; ?>

<main class="content">
  <header class="page-header">
    <div>
      <h2>Editar Palpite</h2>
      <a href="listar.php" class="page-back">← Voltar</a>
    </div>
  </header>

  <?php if ($erro): ?><div class="alert alert-danger"><?= htmlspecialchars($erro) ?></div><?php endif; ?>

  <div class="form-card">
    <form method="POST">
      <div class="form-group">
        <label>Participante *</label>
        <select name="participante_id" required>
          <?php foreach ($participantes as $p): ?>
            <option value="<?= $p['id'] ?>"
              <?= $pal['participante_id'] == $p['id'] ? 'selected' : '' ?>>
              <?= htmlspecialchars($p['nome']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label>Jogo *</label>
        <select name="jogo_id" required>
          <?php foreach ($jogos as $j): ?>
            <option value="<?= $j['id'] ?>"
              <?= $pal['jogo_id'] == $j['id'] ? 'selected' : '' ?>>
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
                 value="<?= (int)$pal['palpite_casa'] ?>" required>
        </div>
        <div class="form-group">
          <label>Gols Fora</label>
          <input type="number" name="palpite_fora" min="0" max="30"
                 value="<?= (int)$pal['palpite_fora'] ?>" required>
        </div>
      </div>
      <div class="form-actions">
        <button type="submit" class="btn btn-primary">Atualizar</button>
        <a href="listar.php" class="btn btn-outline">Cancelar</a>
      </div>
    </form>
  </div>
</main>
</body>
</html>
