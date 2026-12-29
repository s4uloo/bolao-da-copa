<?php
// login/login.php
if (session_status() === PHP_SESSION_NONE) session_start();
if (!empty($_SESSION['usuario_id'])) {
    header('Location: /projeto-bolao-copa/dashboard/dashboard.php');
    exit;
}
$erro = '';
if (isset($_GET['erro'])) {
    $map = [
        'cred' => 'E-mail ou senha inválidos.',
        'sess' => 'Sua sessão expirou. Faça login novamente.',
    ];
    $erro = $map[$_GET['erro']] ?? 'Ocorreu um erro.';
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login – Bolão Copa 2026</title>
<link rel="stylesheet" href="/projeto-bolao-copa/assets/css/style.css">
</head>
<body class="login-body">
<div class="login-wrap">
  <div class="login-logo">
    <span class="logo-ball">⚽</span>
    <h1>Bolão Copa 2026</h1>
    <p>Sistema de Palpites</p>
  </div>

  <?php if ($erro): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($erro) ?></div>
  <?php endif; ?>

  <form action="login-back.php" method="POST" class="login-form">
    <div class="form-group">
      <label for="email">E-mail</label>
      <input type="email" id="email" name="email" required
             placeholder="admin@bolao.com" autocomplete="username">
    </div>
    <div class="form-group">
      <label for="senha">Senha</label>
      <input type="password" id="senha" name="senha" required
             placeholder="••••••" autocomplete="current-password">
    </div>
    <button type="submit" class="btn btn-primary btn-block">Entrar</button>
  </form>

  <p class="login-hint">admin@bolao.com / 123456</p>
</div>
</body>
</html>
