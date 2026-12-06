<?php
$pageTitle = 'Pedido Confirmado — EliteStore';
require_once __DIR__ . '/includes/header.php';
$acc = getActiveAccount();
$order = $_SESSION['last_order'] ?? ($acc['orders'][0] ?? null);
?>

<div class="surface-card rounded-2xl p-6 sm:p-8 space-y-5 max-w-3xl mx-auto">
    <span class="inline-block px-3 py-1 rounded-full text-xs font-bold bg-green-100 text-green-700 border border-green-300">
        Pedido Confirmado
    </span>
    <?php if ($order): ?>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Código <?= htmlspecialchars($order['id']) ?></h1>
        <p class="text-xs sm:text-sm text-slate-600">
            Data: <?= htmlspecialchars($order['date']) ?> • Destino: <?= htmlspecialchars($order['destination']) ?>
        </p>
        <p class="text-xs sm:text-sm text-slate-600">Frete: <?= htmlspecialchars($order['shipping']) ?></p>
        <?php $inst = $order['installments'] ?? null; $isInst = $inst && (int) ($inst['count'] ?? 1) > 1; ?>
        <div class="pt-4 border-t border-slate-200 flex items-center justify-between">
            <span class="text-sm font-bold text-slate-700"><?= $isInst ? 'Pago agora (1ª parcela)' : 'Total pago' ?></span>
            <span class="text-xl font-extrabold text-slate-900"><?= formatPoke($isInst ? $inst['values'][0] : $order['total']) ?></span>
        </div>
        <?php if ($isInst): ?>
            <p class="text-xs text-slate-600">
                Parcelado em <?= (int) $inst['count'] ?>x sem juros — total do pedido <?= formatPoke($order['total']) ?>.
                As demais parcelas podem ser pagas em Meus Pedidos.
            </p>
        <?php endif; ?>
    <?php endif; ?>
    <div class="flex flex-wrap gap-3 pt-2">
        <a href="meus_pedidos.php" class="px-4 py-2.5 rounded-xl bg-red-600 hover:bg-red-700 text-white text-xs font-semibold">Ver Meus Pedidos</a>
        <?php if (isModerator()): ?>
        <a href="moderacao.php#tab-vendas" class="px-4 py-2.5 rounded-xl surface-elevated text-slate-800 text-xs font-semibold">Ver na Moderação</a>
        <?php endif; ?>
        <a href="index.php" class="px-4 py-2.5 rounded-xl surface-elevated text-slate-800 text-xs font-semibold">Voltar à Home</a>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
