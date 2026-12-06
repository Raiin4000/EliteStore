<?php
require_once __DIR__ . '/includes/auth.php';

if (!isLoggedIn() || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: meus_pedidos.php');
    exit;
}

$orderId = (string) ($_POST['order_id'] ?? '');
$acc =& $_SESSION['accounts'][$_SESSION['active_account']];
$message = 'Pedido ou parcela não encontrado.';

foreach ($acc['orders'] as &$ord) {
    if (($ord['id'] ?? '') !== $orderId || empty($ord['installments'])) {
        continue;
    }
    $inst =& $ord['installments'];
    $paid = (int) $inst['paid'];
    $count = (int) $inst['count'];

    if ($paid >= $count) {
        $message = "O pedido {$orderId} já está quitado.";
    } else {
        $amount = (int) $inst['values'][$paid];
        if ($acc['balance'] < $amount) {
            $message = 'Saldo insuficiente para pagar a parcela de ' . formatPoke($amount) . '.';
        } else {
            $acc['balance'] -= $amount;
            $inst['paid'] = $paid + 1;
            $message = 'Parcela ' . ($paid + 1) . "/{$count} do pedido {$orderId} paga: " . formatPoke($amount)
                . ($paid + 1 >= $count ? ' — pedido quitado!' : '.');
        }
    }
    unset($inst);
    break;
}
unset($ord, $acc);

$_SESSION['flash_message'] = $message;
header('Location: meus_pedidos.php');
exit;
