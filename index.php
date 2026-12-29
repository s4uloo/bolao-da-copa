<?php
// index.php — redirect to login or dashboard
if (session_status() === PHP_SESSION_NONE) session_start();
if (!empty($_SESSION['usuario_id'])) {
    header('Location: /projeto-bolao-copa/dashboard/dashboard.php');
} else {
    header('Location: /projeto-bolao-copa/login/login.php');
}
exit;
