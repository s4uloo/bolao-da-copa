<?php
// jogos/cadastrar.php
require_once __DIR__ . '/../guard.php';
require_once __DIR__ . '/../conexao.php';

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $casa   = trim($_POST['selecao_casa'] ?? '');
    $fora   = trim($_POST['selecao_fora'] ?? '');
    $data   = trim($_POST['data_jogo']    ?? '');

    if ($casa === '' || $fora === '' || $data === '') {
        $erro = 'Seleções e data são obrigatórios.';
    } else {
        $pdo  = conectar();
        $stmt = $pdo->prepare(
            'INSERT INTO jogos (selecao_casa, selecao_fora, data_jogo) VALUES (?, ?, ?)'
        );
        $stmt->execute([$casa, $fora, $data]);
        flash('ok', 'Jogo cadastrado com sucesso!');
        header('Location: listar.php');
        exit;
    }
}
$paginaAtiva = 'jogos';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Novo Jogo – Bolão Copa 2026</title>
<link rel="stylesheet" href="/projeto-bolao-copa/assets/css/style.css">
</head>
<body class="app-body">
<?php require_once __DIR__ . '/../_nav.php'; ?>

<main class="content">
  <header class="page-header">
    <div>
      <h2>Novo Jogo</h2>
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
                 value="<?= htmlspecialchars($_POST['selecao_casa'] ?? '') ?>"
                 placeholder="Brasil" required>
        </div>
        <div class="form-group">
          <label>Seleção Fora *</label>
          <input type="text" name="selecao_fora"
                 value="<?= htmlspecialchars($_POST['selecao_fora'] ?? '') ?>"
                 placeholder="Argentina" required>
        </div>
      </div>
      <div class="form-group">
        <label>Data e Hora *</label>
        <input type="datetime-local" name="data_jogo"
               value="<?= htmlspecialchars($_POST['data_jogo'] ?? '') ?>" required>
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
