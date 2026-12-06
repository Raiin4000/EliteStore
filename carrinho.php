<?php
$pageTitle = 'Carrinho — EliteStore';
require_once __DIR__ . '/includes/auth.php';

// Remove ofertas relâmpago encerradas/esgotadas antes de montar a página
$flashNotes = pruneFlashCart();
if (!empty($flashNotes)) {
    $_SESSION['flash_message'] = 'Ofertas relâmpago atualizadas — ' . implode('; ', $flashNotes) . '.';
}

require_once __DIR__ . '/includes/header.php';

$cart = getActiveCart();
$profile = getActiveAccount();
$shippingMethod = $_GET['shipping'] ?? $_POST['shipping'] ?? 'express';
$summary = calculateCartBreakdown($cart, $profile, $shippingMethod);
$installmentOptions = getInstallmentOptions($summary['total']);
?>

<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <span class="text-xs font-semibold uppercase tracking-wider text-red-600">Sacola de Compras</span>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-0.5">Seu Carrinho</h1>
        </div>
        <?php if (!empty($cart)): ?>
            <form action="carrinho_acao.php" method="POST">
                <input type="hidden" name="action" value="clear">
                <button type="submit" class="px-3.5 py-2 rounded-xl surface-elevated text-xs font-semibold text-slate-700 hover:text-red-600">
                    Limpar carrinho
                </button>
            </form>
        <?php endif; ?>
    </div>

    <?php if (empty($cart)): ?>
        <div class="surface-card rounded-2xl p-10 text-center space-y-4">
            <p class="text-base font-bold text-slate-900">Seu carrinho está vazio.</p>
            <div class="flex flex-wrap justify-center gap-3">
                <a href="pokemon.php" class="px-4 py-2.5 rounded-xl bg-red-600 text-white text-xs font-semibold">Explorar Pokémon</a>
                <a href="itens.php" class="px-4 py-2.5 rounded-xl surface-elevated text-slate-800 text-xs font-semibold">Ver Itens &amp; Pedras</a>
            </div>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <div class="lg:col-span-7 space-y-3">
                <?php foreach ($cart as $item): ?>
                    <div class="surface-card rounded-2xl p-4 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            <img loading="lazy" decoding="async" src="<?= htmlspecialchars($item['img']) ?>" alt="<?= htmlspecialchars($item['name']) ?>"
                                 onerror="handleSpriteFallback(this)"
                                 class="w-14 h-14 object-contain bg-slate-100 border border-slate-200 rounded-xl p-1.5 shrink-0 <?= $item['kind'] === 'item' ? '[image-rendering:pixelated]' : '' ?>">
                            <div class="min-w-0">
                                <h2 class="text-sm font-bold text-slate-900 truncate"><?= htmlspecialchars($item['name']) ?></h2>
                                <p class="text-xs font-semibold text-slate-500"><?= formatPoke($item['price']) ?> cada</p>
                                <?php if (!empty($item['flash'])): ?>
                                    <span class="inline-block mt-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-yellow-100 text-amber-700 border border-yellow-400">Oferta Relâmpago • estoque limitado</span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <form action="carrinho_acao.php" method="POST" class="flex items-center gap-1.5 shrink-0">
                            <input type="hidden" name="action" value="change_qty">
                            <input type="hidden" name="key" value="<?= htmlspecialchars($item['key']) ?>">
                            <button type="submit" name="delta" value="-1" class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-900 font-bold text-xs">-</button>
                            <span class="w-7 text-center text-xs font-bold text-slate-900"><?= (int) $item['qty'] ?></span>
                            <button type="submit" name="delta" value="1" class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-900 font-bold text-xs">+</button>
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="lg:col-span-5 surface-card rounded-2xl p-6 space-y-4 h-fit">
                <h2 class="text-lg font-extrabold text-slate-900">Resumo e Entrega</h2>

                <form action="finalizar_pedido.php" method="POST" class="space-y-4">
                    <div>
                        <label for="shipping-method" class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1">
                            Modalidade de frete
                        </label>
                        <select id="shipping-method" name="shipping_method" onchange="window.location.href='carrinho.php?shipping=' + encodeURIComponent(this.value)" class="w-full bg-slate-100 border border-slate-300 rounded-xl px-3 py-2.5 text-xs font-medium text-slate-900">
                            <option value="express" <?= $shippingMethod === 'express' ? 'selected' : '' ?>>Rota Expressa (1 a 2 dias) — ₽ 350</option>
                            <option value="pidgeot" <?= $shippingMethod === 'pidgeot' ? 'selected' : '' ?>>Correio Voador Pidgeot (2 a 3 dias) — ₽ 240</option>
                            <option value="standard" <?= $shippingMethod === 'standard' ? 'selected' : '' ?>>Entrega Padrão PokéMart (4 a 6 dias) — ₽ 140</option>
                        </select>
                        <p class="text-[11px] text-slate-500 mt-1"><?= htmlspecialchars($summary['shippingNote']) ?></p>
                    </div>

                    <div class="space-y-2 text-sm border-t border-slate-200 pt-4">
                        <div class="flex justify-between text-slate-600">
                            <span>Subtotal</span>
                            <span><?= formatPoke($summary['subtotal']) ?></span>
                        </div>

                        <?php if ($summary['discount'] > 0): ?>
                            <div class="bg-slate-100 border border-slate-300 rounded-xl p-3 text-xs text-slate-700 space-y-1">
                                <div class="flex justify-between font-bold">
                                    <span>Descontos de bundle</span>
                                    <span>- <?= formatPoke($summary['discount']) ?></span>
                                </div>
                                <ul class="list-disc list-inside text-[11px] text-slate-500">
                                    <?php foreach ($summary['reasons'] as $r): ?>
                                        <li><?= htmlspecialchars($r) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <div class="flex justify-between text-slate-600">
                            <span>Frete</span>
                            <span><?= $summary['shippingCost'] > 0 ? formatPoke($summary['shippingCost']) : 'Grátis' ?></span>
                        </div>

                        <div class="flex justify-between text-lg font-extrabold text-slate-900 pt-2 border-t border-slate-200">
                            <span>Total</span>
                            <span class="text-slate-500"><?= formatPoke($summary['total']) ?></span>
                        </div>
                    </div>

                    <div>
                        <label for="installments" class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1">
                            Parcelamento sem juros (até 6x)
                        </label>
                        <select id="installments" name="installments" class="w-full bg-slate-100 border border-slate-300 rounded-xl px-3 py-2.5 text-xs font-medium text-slate-900">
                            <?php foreach ($installmentOptions as $n => $values): ?>
                                <option value="<?= (int) $n ?>"><?= htmlspecialchars(installmentLabel($values)) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <p class="text-[11px] text-slate-500 mt-1">
                            Sem acréscimo, parcela mínima de <?= formatPoke(getInstallmentMinValue()) ?>. A 1ª parcela é debitada agora; as demais são pagas em Meus Pedidos.
                        </p>
                    </div>

                    <?php if ($profile): ?>
                        <button type="submit" class="w-full py-3 rounded-xl bg-red-600 hover:bg-red-700 text-white font-bold text-sm transition">
                            Finalizar pedido (<?= htmlspecialchars($profile['name']) ?>)
                        </button>
                    <?php else: ?>
                        <a href="login.php" class="block w-full text-center py-3 rounded-xl bg-yellow-100 hover:bg-yellow-200 border border-yellow-400 text-yellow-900 font-bold text-sm transition">
                            Entrar ou criar conta para finalizar pedido
                        </a>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
