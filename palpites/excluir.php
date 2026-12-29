<?php
// palpites/excluir.php
require_once __DIR__ . '/../guard.php';
require_once __DIR__ . '/../conexao.php';
$id  = (int)($_GET['id'] ?? 0);
$pdo = conectar();
$pdo->prepare('DELETE FROM palpites WHERE id = ?')->execute([$id]);
flash('ok', 'Palpite excluído.');
header('Location: listar.php');
exit;
