<?php
require_once __DIR__ . '/includes/auth.php';

if (!isLoggedIn()) {
    $_SESSION['flash_message'] = 'Entre ou crie uma conta para puxar o Gachapon.';
    header('Location: login.php');
    exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: gacha.php');
    exit;
}

$pulls = ((int) ($_POST['pulls'] ?? 1)) === 10 ? 10 : 1;
$cost = $pulls * getGachaPullCost();
$accKey = $_SESSION['active_account'];
$acc =& $_SESSION['accounts'][$accKey];

if ($acc['balance'] < $cost) {
    $_SESSION['flash_message'] = 'Saldo insuficiente: ' . ($pulls === 1 ? 'a puxada custa ' : 'as 10 puxadas custam ') . formatPoke($cost) . '.';
    unset($acc);
    header('Location: gacha.php');
    exit;
}

$pool = getGachaPool();
$results = [];
$now = date('d/m/Y H:i');
for ($i = 0; $i < $pulls; $i++) {
    $prize = gachaPickPrize($pool);
    if ($prize === null) {
        break;
    }
    $prize['date'] = $now;
    $results[] = $prize;
}

if (empty($results)) {
    $_SESSION['flash_message'] = 'O Gachapon está sem prêmios no momento.';
    unset($acc);
    header('Location: gacha.php');
    exit;
}

// Só cobra pelas puxadas efetivamente realizadas
$cost = count($results) * getGachaPullCost();
$acc['balance'] -= $cost;

if (!isset($acc['box']) || !is_array($acc['box'])) {
    $acc['box'] = [];
}
if (!isset($acc['orders']) || !is_array($acc['orders'])) {
    $acc['orders'] = [];
}

$items = [];
foreach ($results as $r) {
    $acc['box'][] = $r;
    $items[] = [
        'kind'  => 'pokemon',
        'img'   => $r['img'],
        'name'  => "Gachapon: {$r['name']} ({$r['stage']})",
        'qty'   => 1,
        'price' => 0, // Pokémon entregue sem custo adicional: o valor é cobrado na puxada
    ];
}

array_unshift($acc['orders'], [
    'id'           => 'GCH-' . random_int(1000, 9999),
    'accountKey'   => $accKey,
    'customerName' => $acc['name'],
    'trainerId'    => $acc['trainerId'],
    'date'         => $now,
    'destination'  => 'PokéBox — transferência instantânea',
    'shipping'     => 'Grátis (Transferência via PC Box)',
    'subtotal'     => $cost,
    'discount'     => 0,
    'total'        => $cost,
    'status'       => 'Entregue',
    'items'        => $items,
]);

$_SESSION['gacha_result'] = ['pulls' => $results, 'cost' => $cost];
unset($acc);

header('Location: gacha.php');
exit;
