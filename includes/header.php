<?php
require_once __DIR__ . '/auth.php';
$activeAcc = getActiveAccount();
$activeCart = getActiveCart();
$cartCount = array_sum(array_column($activeCart, 'qty'));
$currentPage = basename($_SERVER['PHP_SELF'] ?? 'index.php');
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'EliteStore — Loja Pokémon & PokéMart') ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://raw.githubusercontent.com" crossorigin>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="min-h-screen flex flex-col">
<header class="navbar">
    <div class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 navbar-content">
        <a href="index.php" class="brand">
            <svg class="pokeball-icon" viewBox="0 0 100 100" width="32" height="32" aria-hidden="true">
                <circle cx="50" cy="50" r="46" fill="#ffffff" stroke="#1e293b" stroke-width="6"/>
                <path d="M 4 50 A 46 46 0 0 1 96 50 Z" fill="#ef4444" stroke="#1e293b" stroke-width="4"/>
                <rect x="4" y="46" width="92" height="8" fill="#1e293b"/>
                <circle cx="50" cy="50" r="14" fill="#ffffff" stroke="#1e293b" stroke-width="6"/>
                <circle cx="50" cy="50" r="6" fill="#cbd5e1"/>
            </svg>
            <span>
                Elite<strong>Store</strong>
                <span class="brand-sub hidden sm:block">PokéMart &amp; Catálogo PHP</span>
            </span>
        </a>

        <nav class="nav-links" aria-label="Navegação principal">
            <a href="index.php" class="<?= $currentPage === 'index.php' ? 'active' : '' ?>">Home</a>
            <a href="pokemon.php" class="<?= in_array($currentPage, ['pokemon.php', 'pokemon_detalhes.php', 'produto_detalhes.php'], true) ? 'active' : '' ?>">Pokémon</a>
            <a href="itens.php" class="<?= $currentPage === 'itens.php' ? 'active' : '' ?>">Itens</a>
            <a href="relampago.php" class="<?= $currentPage === 'relampago.php' ? 'active' : '' ?>">Relâmpago</a>
            <a href="gacha.php" class="<?= $currentPage === 'gacha.php' ? 'active' : '' ?>">Gachapon</a>
            <?php if (isModerator()): ?>
                <a href="moderacao.php" class="nav-admin <?= $currentPage === 'moderacao.php' ? 'active' : '' ?>">Moderação</a>
            <?php endif; ?>
            <?php if ($activeAcc): ?>
                <a href="meus_pedidos.php" class="<?= $currentPage === 'meus_pedidos.php' ? 'active' : '' ?>">Meus Pedidos</a>
            <?php endif; ?>

            <a href="carrinho.php" class="nav-cart <?= $currentPage === 'carrinho.php' ? 'active' : '' ?>">
                Carrinho
                <span class="badge-cart"><?= $cartCount ?></span>
            </a>

            <?php if ($activeAcc): ?>
                <span class="nav-user">
                    Olá, <strong><?= htmlspecialchars(explode(' ', $activeAcc['name'])[0]) ?></strong>
                    <span class="nav-balance"><?= formatPoke($activeAcc['balance']) ?></span>
                </span>
                <a href="login.php" class="btn-nav-login">Conta</a>
                <a href="logout.php" class="btn-nav-logout">Sair</a>
            <?php else: ?>
                <a href="login.php" class="btn-nav-login">Entrar</a>
                <a href="login.php?tab=cadastro" class="btn-nav-register">Criar conta</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 pt-7 pb-12">
<?php if (!empty($_SESSION['flash_message'])): ?>
    <div class="alert alert-success">
        <?= htmlspecialchars($_SESSION['flash_message']) ?>
    </div>
    <?php unset($_SESSION['flash_message']); ?>
<?php endif; ?>
