<?php
$pageTitle = 'Gachapon — EliteStore';
require_once __DIR__ . '/includes/header.php';

$tiers = getGachaTiers();
$pool = getGachaPool();
$pullCost = getGachaPullCost();
$acc = getActiveAccount();
$result = $_SESSION['gacha_result'] ?? null;
unset($_SESSION['gacha_result']);
$box = $acc['box'] ?? [];
$boxRecent = array_slice(array_reverse($box), 0, 24);
?>

<div class="space-y-8">
    <div class="surface-card rounded-2xl p-6 grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
        <div class="lg:col-span-7 space-y-4">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-red-600">Máquina de Gachapon</span>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-0.5">Puxe uma bola e ganhe um Pokémon</h1>
                <p class="text-xs sm:text-sm text-slate-600 mt-1 max-w-xl">
                    Cada puxada tem um valor fixo. O Pokémon sorteado é entregue gratuitamente na sua PokéBox — sem nenhum custo além da puxada.
                    Lendários e Míticos não saem aqui: são exclusivos do <a href="relampago.php" class="text-amber-700 hover:text-amber-900 underline">Market Relâmpago</a>.
                </p>
            </div>

            <div class="grid grid-cols-3 gap-3 max-w-md">
                <?php foreach ($tiers as $key => $t): ?>
                    <div class="surface-elevated rounded-xl p-3 text-center">
                        <span class="inline-block px-2 py-0.5 rounded-full text-[10px] font-bold border <?= $t['badge'] ?>"><?= htmlspecialchars($t['label']) ?></span>
                        <strong class="block text-lg font-extrabold text-slate-900 mt-1"><?= (int) $t['chance'] ?>%</strong>
                        <span class="text-[10px] text-slate-500"><?= count($pool[$key]) ?> formas</span>
                    </div>
                <?php endforeach; ?>
            </div>

            <?php if ($acc): ?>
                <div class="flex flex-wrap items-center gap-3">
                    <form action="gacha_acao.php" method="POST">
                        <input type="hidden" name="pulls" value="1">
                        <button type="submit" class="px-5 py-3 rounded-xl bg-red-600 hover:bg-red-700 text-white font-bold text-sm transition">
                            Puxar 1x — <?= formatPoke($pullCost) ?>
                        </button>
                    </form>
                    <form action="gacha_acao.php" method="POST">
                        <input type="hidden" name="pulls" value="10">
                        <button type="submit" class="px-5 py-3 rounded-xl border border-yellow-400 bg-yellow-100 hover:bg-yellow-200 text-yellow-900 font-bold text-sm transition">
                            Puxar 10x — <?= formatPoke($pullCost * 10) ?>
                        </button>
                    </form>
                    <span class="text-xs text-slate-500">Seu saldo: <strong class="text-slate-800"><?= formatPoke($acc['balance']) ?></strong></span>
                </div>
            <?php else: ?>
                <div class="flex flex-wrap items-center gap-3">
                    <span class="text-xs text-slate-600">Valor por puxada: <strong class="text-slate-900"><?= formatPoke($pullCost) ?></strong></span>
                    <a href="login.php" class="px-5 py-3 rounded-xl bg-yellow-100 hover:bg-yellow-200 border border-yellow-400 text-yellow-900 font-bold text-sm transition">
                        Entrar ou criar conta para puxar
                    </a>
                </div>
            <?php endif; ?>
        </div>

        <!-- Cápsula / revelação -->
        <div class="lg:col-span-5 flex flex-col items-center justify-center min-h-[16rem]">
            <?php if ($result): ?>
                <div id="gacha-stage" class="flex flex-col items-center gap-3">
                    <svg class="w-44 h-44 gacha-shake" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <circle cx="50" cy="50" r="45" fill="#ffffff" stroke="#1e293b" stroke-width="5"/>
                        <path d="M 5 50 A 45 45 0 0 1 95 50 Z" fill="#ef4444" stroke="#1e293b" stroke-width="4"/>
                        <circle cx="28" cy="30" r="6" fill="#fca5a5"/>
                        <rect x="5" y="45" width="90" height="10" fill="#1e293b"/>
                        <circle cx="50" cy="50" r="14" fill="#ffffff" stroke="#1e293b" stroke-width="5"/>
                        <circle cx="50" cy="50" r="5.5" fill="#cbd5e1"/>
                    </svg>
                    <span class="text-xs font-semibold text-slate-600">Abrindo a cápsula...</span>
                </div>
            <?php else: ?>
                <svg class="w-44 h-44" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <circle cx="50" cy="50" r="45" fill="#ffffff" stroke="#1e293b" stroke-width="5"/>
                    <path d="M 5 50 A 45 45 0 0 1 95 50 Z" fill="#ef4444" stroke="#1e293b" stroke-width="4"/>
                    <circle cx="28" cy="30" r="6" fill="#fca5a5"/>
                    <rect x="5" y="45" width="90" height="10" fill="#1e293b"/>
                    <circle cx="50" cy="50" r="14" fill="#ffffff" stroke="#1e293b" stroke-width="5"/>
                    <circle cx="50" cy="50" r="5.5" fill="#cbd5e1"/>
                </svg>
            <?php endif; ?>
        </div>
    </div>

    <?php if ($result): ?>
        <div id="gacha-reveal" class="<?= count($result['pulls']) > 0 ? 'hidden' : '' ?> surface-card rounded-2xl p-6 space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h2 class="text-lg font-extrabold text-slate-900">Você ganhou <?= count($result['pulls']) ?> Pokémon!</h2>
                <span class="text-xs text-slate-500">Custo das puxadas: <?= formatPoke($result['cost']) ?> • Pokémon entregue(s) sem custo adicional na PokéBox</span>
            </div>
            <div class="grid <?= count($result['pulls']) > 1 ? 'grid-cols-2 sm:grid-cols-3 lg:grid-cols-5' : 'grid-cols-1 max-w-xs' ?> gap-4">
                <?php foreach ($result['pulls'] as $i => $pr): ?>
                    <?php $t = $tiers[$pr['tier']] ?? $tiers['comum']; ?>
                    <div class="gacha-card gacha-pop tier-<?= htmlspecialchars($pr['tier']) ?> surface-elevated rounded-2xl p-3 text-center" style="animation-delay: <?= $i * 0.12 ?>s;">
                        <img src="<?= htmlspecialchars($pr['img']) ?>" alt="<?= htmlspecialchars($pr['name']) ?>" onerror="handleSpriteFallback(this)" class="w-28 h-28 mx-auto object-contain artwork-img">
                        <p class="text-xs font-bold text-slate-900 mt-2"><?= htmlspecialchars($pr['name']) ?></p>
                        <p class="text-[10px] text-slate-500"><?= htmlspecialchars($pr['stage']) ?> • <?= htmlspecialchars($pr['type']) ?></p>
                        <span class="inline-block mt-1.5 px-2 py-0.5 rounded-full text-[10px] font-bold border <?= $t['badge'] ?>"><?= htmlspecialchars($t['label']) ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <script>
        setTimeout(function () {
            var stage = document.getElementById('gacha-stage');
            var reveal = document.getElementById('gacha-reveal');
            if (stage) stage.classList.add('hidden');
            if (reveal) reveal.classList.remove('hidden');
        }, 1500);
        </script>
    <?php endif; ?>

    <!-- PokéBox -->
    <div class="surface-card rounded-2xl p-6 space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200 pb-3">
            <div>
                <span class="text-xs font-semibold uppercase tracking-wider text-red-600">Coleção</span>
                <h2 class="text-xl font-extrabold text-slate-900">Minha PokéBox</h2>
            </div>
            <span class="text-xs font-semibold text-slate-500"><?= count($box) ?> Pokémon do Gachapon</span>
        </div>

        <?php if (!$acc): ?>
            <div class="surface-elevated rounded-xl p-8 text-center text-xs text-slate-600">
                Entre em uma conta para ver os Pokémon que você ganhou.
            </div>
        <?php elseif (empty($box)): ?>
            <div class="surface-elevated rounded-xl p-8 text-center text-xs text-slate-600">
                Sua PokéBox está vazia. Puxe uma bola para ganhar seu primeiro Pokémon!
            </div>
        <?php else: ?>
            <div class="grid grid-cols-3 sm:grid-cols-4 lg:grid-cols-6 gap-3">
                <?php foreach ($boxRecent as $bp): ?>
                    <?php $bt = $tiers[$bp['tier'] ?? 'comum'] ?? $tiers['comum']; ?>
                    <div class="surface-elevated rounded-xl p-2.5 text-center">
                        <img loading="lazy" decoding="async" src="<?= htmlspecialchars($bp['img']) ?>" alt="<?= htmlspecialchars($bp['name']) ?>" onerror="handleSpriteFallback(this)" class="w-16 h-16 mx-auto object-contain">
                        <p class="text-[11px] font-bold text-slate-900 mt-1 truncate"><?= htmlspecialchars($bp['name']) ?></p>
                        <span class="inline-block mt-1 px-1.5 py-0.5 rounded-full text-[9px] font-bold border <?= $bt['badge'] ?>"><?= htmlspecialchars($bt['label']) ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
            <?php if (count($box) > count($boxRecent)): ?>
                <p class="text-[11px] text-slate-500">Mostrando os 24 mais recentes de <?= count($box) ?>.</p>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
