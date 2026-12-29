<?php
// participantes/editar.php
require_once __DIR__ . '/../guard.php';
require_once __DIR__ . '/../conexao.php';

$pdo = conectar();
$id  = (int)($_GET['id'] ?? 0);
$p   = $pdo->prepare('SELECT * FROM participantes WHERE id = ?');
$p->execute([$id]);
$part = $p->fetch();

if (!$part) { header('Location: listar.php'); exit; }

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome     = trim($_POST['nome']     ?? '');
    $email    = trim($_POST['email']    ?? '');
    $telefone = trim($_POST['telefone'] ?? '');

    if ($nome === '' || $email === '') {
        $erro = 'Nome e e-mail são obrigatórios.';
    } else {
        try {
            $stmt = $pdo->prepare(
                'UPDATE participantes SET nome=?, email=?, telefone=? WHERE id=?'
            );
            $stmt->execute([$nome, $email, $telefone ?: null, $id]);
            flash('ok', 'Participante atualizado com sucesso!');
            header('Location: listar.php');
            exit;
        } catch (PDOException $e) {
            $erro = str_contains($e->getMessage(), 'Duplicate')
                ? 'Este e-mail já está em uso.'
                : 'Erro ao salvar: ' . $e->getMessage();
        }
    }
    $part = array_merge($part, $_POST);
}
$paginaAtiva = 'participantes';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Editar Participante – Bolão Copa 2026</title>
<link rel="stylesheet" href="/projeto-bolao-copa/assets/css/style.css">
</head>
<body class="app-body">
<?php require_once __DIR__ . '/../_nav.php'; ?>

<main class="content">
  <header class="page-header">
    <div>
      <h2>Editar Participante</h2>
      <a href="listar.php" class="page-back">← Voltar</a>
    </div>
  </header>

  <?php if ($erro): ?><div class="alert alert-danger"><?= htmlspecialchars($erro) ?></div><?php endif; ?>

  <div class="form-card">
    <form method="POST">
      <div class="form-group">
        <label>Nome *</label>
        <input type="text" name="nome" value="<?= htmlspecialchars($part['nome']) ?>" required>
      </div>
      <div class="form-group">
        <label>E-mail *</label>
        <input type="email" name="email" value="<?= htmlspecialchars($part['email']) ?>" required>
      </div>
      <div class="form-group">
        <label>Telefone</label>
        <input type="text" name="telefone" value="<?= htmlspecialchars($part['telefone'] ?? '') ?>">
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
