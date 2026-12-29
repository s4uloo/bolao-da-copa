<?php
// participantes/excluir.php
require_once __DIR__ . '/../guard.php';
require_once __DIR__ . '/../conexao.php';

$id  = (int)($_GET['id'] ?? 0);
$pdo = conectar();
$stmt = $pdo->prepare('DELETE FROM participantes WHERE id = ?');
$stmt->execute([$id]);

flash('ok', 'Participante excluído.');
header('Location: listar.php');
exit;
