<?php
$pageTitle = 'Market Relâmpago — EliteStore';
require_once __DIR__ . '/includes/header.php';

flashPurgeOldSlots();
$slot = getFlashSlot();
$lineup = getFlashLineup($slot);
$nextLineup = getFlashLineup(getFlashSlot($slot['end']));
$secondsLeft = max(1, $slot['end'] - time());
$hourLabel = sprintf('%02dh às %02dh', $slot['hour'], ($slot['hour'] + 1) % 24);
$nextHourLabel = sprintf('%02dh', ($slot['hour'] + 1) % 24);
$legendaryTotal = count(getLegendaryCatalog());
?>

<div class="space-y-8">
    <!-- Cabeçalho -->
    <div class="surface-card rounded-2xl p-6 flex flex-col md:flex-row md:items-center justify-between gap-5 border-yellow-400">
        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-amber-700">Market Relâmpago</span>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-0.5">Lendários &amp; Míticos por hora</h1>
            <p class="text-xs sm:text-sm text-slate-600 mt-1 max-w-2xl">
                Os <?= (int) $legendaryTotal ?> Pokémon Lendários e Míticos só são vendidos aqui. A cada hora a vitrine muda e cada oferta tem estoque limitado — quando acaba, só na próxima rotação.
            </p>
        </div>
        <div class="surface-elevated rounded-2xl px-6 py-4 text-center shrink-0">
            <span class="block text-[11px] uppercase tracking-wider text-slate-500">Vitrine das <?= htmlspecialchars($hourLabel) ?> encerra em</span>
            <strong id="flash-countdown" class="block text-3xl font-extrabold text-amber-700 tabular-nums mt-1">--:--</strong>
        </div>
    </div>

    <!-- Agenda do dia -->
    <div class="flex items-center gap-1.5 overflow-x-auto pb-1" aria-label="Horas do dia">
        <?php for ($h = 0; $h < 24; $h++): ?>
            <?php $isNow = $h === $slot['hour']; ?>
            <span class="shrink-0 px-2.5 py-1 rounded-lg text-[11px] font-semibold border <?= $isNow ? 'bg-yellow-100 border-yellow-500 text-amber-800' : 'bg-white border-slate-200 text-slate-500' ?>">
                <?= sprintf('%02dh', $h) ?>
            </span>
        <?php endfor; ?>
    </div>

    <!-- Vitrine da hora -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach ($lineup as $it): ?>
            <?php
            $remaining = flashRemaining($it);
            $pct = $it['stockMax'] > 0 ? (int) round($remaining / $it['stockMax'] * 100) : 0;
            $soldOut = $remaining < 1;
            $isMythic = $it['rarity'] === 'mitico';
            ?>
            <article class="group surface-card hover:border-yellow-500 rounded-2xl overflow-hidden flex flex-col transition <?= $soldOut ? 'opacity-70' : '' ?>">
                <div class="relative h-52 img-box flex items-center justify-center p-4">
                    <span style="background-color: <?= htmlspecialchars($it['color']) ?>;" class="absolute top-3 left-3 px-2.5 py-0.5 rounded-full text-[11px] font-bold text-white"><?= htmlspecialchars($it['type']) ?></span>
                    <span class="absolute top-3 right-3 px-2.5 py-0.5 rounded-full text-[11px] font-extrabold bg-yellow-400 text-black">-<?= (int) $it['discount'] ?>%</span>
                    <span class="absolute bottom-3 left-3 px-2.5 py-0.5 rounded-full text-[10px] font-bold border <?= $isMythic ? 'bg-fuchsia-100 text-fuchsia-700 border-fuchsia-300' : 'bg-yellow-100 text-amber-800 border-yellow-400' ?>"><?= htmlspecialchars($it['stage']) ?></span>
                    <span class="absolute bottom-3 right-3 px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-white/90 text-slate-700 border border-slate-300">Gen <?= (int) $it['gen'] ?> • <?= htmlspecialchars($it['region']) ?></span>
                    <img loading="lazy" decoding="async" src="<?= htmlspecialchars($it['img']) ?>" alt="<?= htmlspecialchars($it['name']) ?>" onerror="handleSpriteFallback(this)" class="w-40 h-40 object-contain artwork-img">
                </div>
                <div class="p-5 flex-1 flex flex-col justify-between gap-4">
                    <div class="space-y-3">
                        <h2 class="text-base font-bold text-slate-900"><?= htmlspecialchars($it['name']) ?></h2>
                        <div>
                            <div class="flex items-center justify-between text-[11px] mb-1">
                                <span class="text-slate-500">Estoque desta hora</span>
                                <strong class="<?= $soldOut ? 'text-red-700' : ($remaining === 1 ? 'text-amber-700' : 'text-slate-800') ?>">
                                    <?= $soldOut ? 'Esgotado' : "Restam {$remaining} de {$it['stockMax']}" ?>
                                </strong>
                            </div>
                            <div class="h-1.5 rounded-full bg-slate-100 overflow-hidden">
                                <div class="h-full rounded-full <?= $remaining <= 1 ? 'bg-yellow-400' : 'bg-red-500' ?>" style="width: <?= $pct ?>%;"></div>
                            </div>
                        </div>
                    </div>
                    <div class="pt-3 border-t border-slate-200 flex items-center justify-between gap-2">
                        <div>
                            <span class="block text-[11px] text-slate-500 line-through"><?= formatPoke($it['basePrice']) ?></span>
                            <span class="text-base font-extrabold text-amber-800"><?= formatPoke($it['price']) ?></span>
                        </div>
                        <form action="carrinho_acao.php" method="POST">
                            <input type="hidden" name="action" value="add_flash">
                            <input type="hidden" name="leg_id" value="<?= htmlspecialchars($it['id']) ?>">
                            <input type="hidden" name="redirect" value="relampago.php">
                            <?php if ($soldOut): ?>
                                <button type="button" disabled class="px-3.5 py-2 rounded-xl bg-slate-50 text-slate-500 text-xs font-semibold cursor-not-allowed">Esgotado</button>
                            <?php else: ?>
                                <button type="submit" class="px-3.5 py-2 rounded-xl bg-yellow-400 hover:bg-yellow-300 text-black text-xs font-bold transition">Adicionar</button>
                            <?php endif; ?>
                        </form>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>

    <!-- Prévia da próxima hora -->
    <div class="surface-card rounded-2xl p-6 space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
                <span class="text-xs font-semibold uppercase tracking-wider text-red-600">Próxima rotação</span>
                <h2 class="text-lg font-extrabold text-slate-900">Quem chega às <?= htmlspecialchars($nextHourLabel) ?>?</h2>
            </div>
            <span class="text-[11px] text-slate-500">Silhuetas reveladas quando a hora virar</span>
        </div>
        <div class="grid grid-cols-3 sm:grid-cols-6 gap-3">
            <?php foreach ($nextLineup as $nx): ?>
                <div class="surface-elevated rounded-xl p-3 text-center">
                    <img loading="lazy" decoding="async" src="<?= htmlspecialchars($nx['img']) ?>" alt="Silhueta misteriosa" onerror="handleSpriteFallback(this)" class="w-16 h-16 mx-auto object-contain brightness-0 opacity-60">
                    <span class="block mt-1.5 text-[10px] font-bold <?= $nx['rarity'] === 'mitico' ? 'text-fuchsia-700' : 'text-amber-700' ?>"><?= htmlspecialchars($nx['stage']) ?></span>
                    <span class="block text-[10px] text-slate-500">-<?= (int) $nx['discount'] ?>%</span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<script>
(function () {
    const el = document.getElementById('flash-countdown');
    const total = <?= (int) $secondsLeft ?>;
    const t0 = Date.now();
    function tick() {
        const rem = total - Math.floor((Date.now() - t0) / 1000);
        if (rem <= 0) {
            el.textContent = '00:00';
            window.location.reload();
            return;
        }
        const m = String(Math.floor(rem / 60)).padStart(2, '0');
        const s = String(rem % 60).padStart(2, '0');
        el.textContent = m + ':' + s;
    }
    tick();
    setInterval(tick, 1000);
})();
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
