<?php
require_once __DIR__ . '/includes/auth.php';
// Padrão: sem conta ativa
$_SESSION['active_account'] = null;
if (!isset($_SESSION['carts']['guest'])) {
    $_SESSION['carts']['guest'] = [];
}
$_SESSION['flash_message'] = 'Você saiu da conta. O site voltou ao modo padrão sem conta.';
header('Location: index.php');
exit;
