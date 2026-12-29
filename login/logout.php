<?php
// login/logout.php
if (session_status() === PHP_SESSION_NONE) session_start();
$_SESSION = [];
session_destroy();
header('Location: /projeto-bolao-copa/login/login.php');
exit;
