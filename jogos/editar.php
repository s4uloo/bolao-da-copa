<?php
// jogos/editar.php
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
    $casa   = trim($_POST['selecao_casa'] ?? '');
    $fora   = trim($_POST['selecao_fora'] ?? '');
    $data   = trim($_POST['data_jogo']    ?? '');
    $status = $_POST['status'] ?? 'agendado';

    if ($casa === '' || $fora === '' || $data === '') {
        $erro = 'Seleções e data são obrigatórios.';
    } else {
        $stmt = $pdo->prepare(
            'UPDATE jogos SET selecao_casa=?, selecao_fora=?, data_jogo=?, status=? WHERE id=?'
        );
        $stmt->execute([$casa, $fora, $data, $status, $id]);
        flash('ok', 'Jogo atualizado!');
        header('Location: listar.php');
        exit;
    }
    $jogo = array_merge($jogo, $_POST);
}
$dtFmt = date('Y-m-d\TH:i', strtotime($jogo['data_jogo']));
$paginaAtiva = 'jogos';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Editar Jogo – Bolão Copa 2026</title>
<link rel="stylesheet" href="/projeto-bolao-copa/assets/css/style.css">
</head>
<body class="app-body">
<?php require_once __DIR__ . '/../_nav.php'; ?>

<main class="content">
  <header class="page-header">
    <div>
      <h2>Editar Jogo</h2>
      <a href="listar.php" class="page-back">← Voltar</a>
    </div>
  </header>

  <?php if ($erro): ?><div class="alert alert-danger"><?= htmlspecialchars($erro) ?></div><?php endif; ?>

  <div class="form-card">
    <form method="POST">
      <div class="form-row">
        <div class="form-group">
          <label>Seleção Casa *</label>
          <input type="text" name="selecao_casa"
                 value="<?= htmlspecialchars($jogo['selecao_casa']) ?>" required>
        </div>
        <div class="form-group">
          <label>Seleção Fora *</label>
          <input type="text" name="selecao_fora"
                 value="<?= htmlspecialchars($jogo['selecao_fora']) ?>" required>
        </div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label>Data e Hora *</label>
          <input type="datetime-local" name="data_jogo" value="<?= $dtFmt ?>" required>
        </div>
        <div class="form-group">
          <label>Status</label>
          <select name="status">
            <option value="agendado"     <?= $jogo['status']==='agendado'     ?'selected':'' ?>>Agendado</option>
            <option value="em_andamento" <?= $jogo['status']==='em_andamento' ?'selected':'' ?>>Em Andamento</option>
            <option value="finalizado"   <?= $jogo['status']==='finalizado'   ?'selected':'' ?>>Finalizado</option>
          </select>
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
