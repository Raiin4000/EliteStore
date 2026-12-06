<?php
require_once __DIR__ . '/includes/auth.php';

if (!isLoggedIn()) {
    $_SESSION['flash_message'] = 'Entre ou crie uma conta para concluir o pedido.';
    header('Location: login.php');
    exit;
}

$accKey = $_SESSION['active_account'];

// Ofertas relâmpago que expiraram, esgotaram ou excedem o estoque da hora saem do carrinho
$flashNotes = pruneFlashCart();
if (!empty($flashNotes)) {
    $_SESSION['flash_message'] = 'Seu carrinho foi atualizado — ' . implode('; ', $flashNotes) . '. Revise e finalize novamente.';
    header('Location: carrinho.php');
    exit;
}

$cart = $_SESSION['carts'][$accKey] ?? [];
if (empty($cart)) {
    $_SESSION['flash_message'] = 'Seu carrinho está vazio.';
    header('Location: carrinho.php');
    exit;
}

$shippingMethod = $_POST['shipping_method'] ?? 'express';
$acc =& $_SESSION['accounts'][$accKey];
$summary = calculateCartBreakdown($cart, $acc, $shippingMethod);

// Parcelamento sem juros (até 6x): a 1ª parcela é paga agora; as demais em "Meus Pedidos"
$installmentOptions = getInstallmentOptions($summary['total']);
$installments = (int) ($_POST['installments'] ?? 1);
if (!isset($installmentOptions[$installments])) {
    $installments = 1;
}
$installmentValues = $installmentOptions[$installments];

if ($acc['balance'] < $installmentValues[0]) {
    $_SESSION['flash_message'] = $installments > 1
        ? 'Saldo insuficiente para pagar a 1ª parcela (' . formatPoke($installmentValues[0]) . ') na conta atual.'
        : 'Saldo insuficiente na conta atual para concluir o pedido.';
    header('Location: carrinho.php');
    exit;
}

$acc['balance'] -= $installmentValues[0];

// Baixa o estoque relâmpago da hora
foreach ($cart as $line) {
    if (!empty($line['flash'])) {
        $_SESSION['flash_sold'][$line['flashSlot']][$line['pokeId']] = flashSold($line['flashSlot'], $line['pokeId']) + (int) $line['qty'];
    }
}
$orderId = 'ORD-' . random_int(1000, 9999);
$orderRecord = [
    'id' => $orderId,
    'accountKey' => $accKey,
    'customerName' => $acc['name'],
    'trainerId' => $acc['trainerId'],
    'date' => date('d/m/Y H:i'),
    'destination' => "{$acc['city']}, {$acc['region']} — {$acc['address']}",
    'shipping' => $summary['shippingText'],
    'subtotal' => $summary['subtotal'],
    'discount' => $summary['discount'],
    'total' => $summary['total'],
    'status' => 'Confirmado',
    'items' => array_values($cart),
    'installments' => [
        'count' => $installments,
        'values' => $installmentValues,
        'paid' => 1,
    ],
];
array_unshift($acc['orders'], $orderRecord);
$_SESSION['carts'][$accKey] = [];
$_SESSION['last_order'] = $orderRecord;
unset($acc);

header('Location: pedido_confirmado.php');
exit;
