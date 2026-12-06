<?php
require_once __DIR__ . '/includes/auth.php';
if (!isLoggedIn()) {
    $_SESSION['flash_message'] = 'Entre ou crie uma conta para visualizar seus pedidos.';
    header('Location: login.php');
    exit;
}

$pageTitle = 'Meus Pedidos — EliteStore';
require_once __DIR__ . '/includes/header.php';

$acc = getActiveAccount();
$orders = $acc['orders'] ?? [];
$totalSpent = array_sum(array_column($orders, 'total'));
?>

<div class="space-y-6">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-5 surface-card rounded-2xl p-6 space-y-5">
            <div>
                <span class="text-xs font-semibold uppercase tracking-wider text-red-600">Conta Conectada</span>
                <h1 class="text-2xl font-extrabold text-slate-900 mt-0.5"><?= htmlspecialchars($acc['name']) ?></h1>
                <p class="text-xs text-slate-500 font-mono"><?= htmlspecialchars($acc['trainerId']) ?> • <?= htmlspecialchars($acc['email']) ?></p>
            </div>

            <div class="grid grid-cols-3 gap-3">
                <div class="surface-elevated rounded-xl p-3">
                    <span class="block text-[11px] text-slate-500">Pedidos</span>
                    <strong class="text-lg font-extrabold text-slate-900"><?= count($orders) ?></strong>
                </div>
                <div class="surface-elevated rounded-xl p-3">
                    <span class="block text-[11px] text-slate-500">Total Gasto</span>
                    <strong class="text-sm font-extrabold text-slate-700"><?= formatPoke($totalSpent) ?></strong>
                </div>
                <div class="surface-elevated rounded-xl p-3">
                    <span class="block text-[11px] text-slate-500">Saldo</span>
                    <strong class="text-sm font-extrabold text-slate-500"><?= formatPoke($acc['balance']) ?></strong>
                </div>
            </div>

            <form action="login.php" method="POST" class="space-y-3 pt-2 border-t border-slate-200">
                <input type="hidden" name="action" value="update_profile">
                <div>
                    <label for="prof-nome" class="block text-xs text-slate-600 mb-1">Nome</label>
                    <input type="text" id="prof-nome" name="nome" value="<?= htmlspecialchars($acc['name']) ?>" required class="w-full bg-slate-100 border border-slate-300 rounded-xl px-3 py-2 text-xs text-slate-900">
                </div>
                <div class="grid grid-cols-2 gap-2.5">
                    <div>
                        <label for="prof-cidade" class="block text-xs text-slate-600 mb-1">Cidade</label>
                        <input type="text" id="prof-cidade" name="cidade" value="<?= htmlspecialchars($acc['city']) ?>" required class="w-full bg-slate-100 border border-slate-300 rounded-xl px-3 py-2 text-xs text-slate-900">
                    </div>
                    <div>
                        <label for="prof-regiao" class="block text-xs text-slate-600 mb-1">Região</label>
                        <input type="text" id="prof-regiao" name="regiao" value="<?= htmlspecialchars($acc['region']) ?>" required class="w-full bg-slate-100 border border-slate-300 rounded-xl px-3 py-2 text-xs text-slate-900">
                    </div>
                </div>
                <div>
                    <label for="prof-end" class="block text-xs text-slate-600 mb-1">Endereço</label>
                    <input type="text" id="prof-end" name="endereco" value="<?= htmlspecialchars($acc['address']) ?>" required class="w-full bg-slate-100 border border-slate-300 rounded-xl px-3 py-2 text-xs text-slate-900">
                </div>
                <button type="submit" class="w-full py-2.5 rounded-xl bg-red-600 hover:bg-red-700 text-white text-xs font-semibold">
                    Salvar dados de entrega
                </button>
            </form>
        </div>

        <div class="lg:col-span-7 surface-card rounded-2xl p-6 space-y-4">
            <h2 class="text-xl font-extrabold text-slate-900 border-b border-slate-200 pb-3">Histórico de Compras</h2>
            <?php if (empty($orders)): ?>
                <div class="surface-elevated rounded-xl p-8 text-center text-xs text-slate-600">
                    Nenhuma compra registrada nesta conta até o momento.
                </div>
            <?php else: ?>
                <div class="space-y-4">
                    <?php foreach ($orders as $ord): ?>
                        <article class="surface-elevated rounded-2xl p-4 space-y-3">
                            <div class="flex flex-wrap items-start justify-between gap-2 border-b border-slate-200 pb-2.5">
                                <div>
                                    <strong class="text-sm font-extrabold text-slate-900"><?= htmlspecialchars($ord['id']) ?></strong>
                                    <span class="ml-2 px-2 py-0.5 rounded-full text-[10px] font-semibold bg-slate-100 text-slate-700"><?= htmlspecialchars($ord['status']) ?></span>
                                    <p class="text-xs text-slate-500 mt-1"><?= htmlspecialchars($ord['date']) ?> • <?= htmlspecialchars($ord['destination']) ?></p>
                                </div>
                                <div class="text-right">
                                    <strong class="text-sm font-extrabold text-slate-900"><?= formatPoke($ord['total']) ?></strong>
                                    <?php if (($ord['discount'] ?? 0) > 0): ?>
                                        <span class="block text-[11px] text-slate-500">Desconto: -<?= formatPoke($ord['discount']) ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <?php $inst = $ord['installments'] ?? null; ?>
                            <?php if ($inst && (int) ($inst['count'] ?? 1) > 1): ?>
                                <?php $instPaid = (int) $inst['paid']; $instCount = (int) $inst['count']; ?>
                                <div class="bg-white border border-slate-200 rounded-xl p-3 flex flex-wrap items-center justify-between gap-2">
                                    <div>
                                        <p class="text-xs font-semibold text-slate-800">Parcelado em <?= $instCount ?>x sem juros</p>
                                        <p class="text-[11px] text-slate-500">
                                            <?= $instPaid ?>/<?= $instCount ?> parcelas pagas
                                            <?php if ($instPaid < $instCount): ?>
                                                • Próxima: <?= formatPoke($inst['values'][$instPaid]) ?>
                                            <?php else: ?>
                                                • Quitado
                                            <?php endif; ?>
                                        </p>
                                    </div>
                                    <?php if ($instPaid < $instCount): ?>
                                        <form action="pagar_parcela.php" method="POST">
                                            <input type="hidden" name="order_id" value="<?= htmlspecialchars($ord['id']) ?>">
                                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-red-600 hover:bg-red-700 text-white text-[11px] font-semibold transition">Pagar próxima parcela</button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                <?php foreach ($ord['items'] as $it): ?>
                                    <div class="flex items-center gap-2.5 bg-white border border-slate-200 rounded-xl p-2">
                                        <img loading="lazy" decoding="async" src="<?= htmlspecialchars($it['img']) ?>" alt="<?= htmlspecialchars($it['name']) ?>" onerror="handleSpriteFallback(this)" class="w-10 h-10 object-contain shrink-0">
                                        <div class="min-w-0">
                                            <p class="text-xs font-bold text-slate-900 truncate"><?= htmlspecialchars($it['name']) ?></p>
                                            <p class="text-[11px] text-slate-500"><?= (int) $it['qty'] ?>x <?= formatPoke($it['price']) ?></p>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
