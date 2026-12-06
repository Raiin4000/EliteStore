<?php
require_once __DIR__ . '/includes/auth.php';

$action = $_POST['action'] ?? $_GET['action'] ?? '';
$redirect = $_POST['redirect'] ?? $_SERVER['HTTP_REFERER'] ?? 'carrinho.php';
$cartKey = getCartStorageKey();

if ($action === 'add_pokemon') {
    $added = addPokemonToCart($_POST['poke_id'] ?? '', (int) ($_POST['evo_idx'] ?? 0));
    $_SESSION['flash_message'] = $added ? "{$added} adicionado ao carrinho." : 'Pokémon não encontrado.';
} elseif ($action === 'add_flash') {
    [, $flashMsg] = addFlashToCart($_POST['leg_id'] ?? '');
    $_SESSION['flash_message'] = $flashMsg;
    $redirect = $_POST['redirect'] ?? 'relampago.php';
} elseif ($action === 'add_item') {
    $added = addItemToCart($_POST['item_id'] ?? '');
    $_SESSION['flash_message'] = $added ? "{$added} adicionado ao carrinho." : 'Item não encontrado.';
} elseif ($action === 'apply_bundle') {
    $_SESSION['flash_message'] = applyStoreBundle($_POST['bundle_key'] ?? '');
    $redirect = 'carrinho.php';
} elseif ($action === 'change_qty') {
    $key = $_POST['key'] ?? '';
    $delta = (int) ($_POST['delta'] ?? 0);
    $cart =& $_SESSION['carts'][$cartKey];
    foreach ($cart as $idx => &$entry) {
        if ($entry['key'] === $key) {
            $entry['qty'] += $delta;
            if (!empty($entry['flash']) && $entry['qty'] > 0) {
                // Oferta relâmpago: nunca ultrapassa o estoque restante da hora
                $fi = findFlashItem((string) ($entry['pokeId'] ?? ''));
                $max = ($fi && $fi['slotKey'] === ($entry['flashSlot'] ?? '')) ? flashRemaining($fi) : 0;
                if ($entry['qty'] > $max) {
                    $entry['qty'] = $max;
                    $_SESSION['flash_message'] = $max > 0
                        ? "Estoque relâmpago limitado: restam apenas {$max} unidade(s) nesta hora."
                        : 'Esta oferta relâmpago já se encerrou ou esgotou.';
                }
            }
            if ($entry['qty'] <= 0) {
                array_splice($cart, $idx, 1);
            }
            break;
        }
    }
    unset($entry);
    $redirect = 'carrinho.php';
} elseif ($action === 'clear') {
    $_SESSION['carts'][$cartKey] = [];
    $_SESSION['flash_message'] = 'Carrinho esvaziado.';
    $redirect = 'carrinho.php';
}

header("Location: {$redirect}");
exit;
