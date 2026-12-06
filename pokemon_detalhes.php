<?php
require_once __DIR__ . '/includes/auth.php';
$id = $_GET['id'] ?? 'g1-eevee';
$evoIdx = max(0, (int) ($_GET['evo'] ?? 0));
$poke = findPokemonEntry($id) ?? findPokemonEntry('g1-eevee');
$evo = $poke['evolutions'][$evoIdx] ?? $poke['evolutions'][0];
$pageTitle = $evo['name'] . ' — Detalhes Pokémon';
require_once __DIR__ . '/includes/header.php';
?>

<div class="space-y-6">
    <a href="pokemon.php" class="inline-flex items-center gap-2 text-xs font-semibold text-slate-500 hover:text-red-600">
        ← Voltar para o catálogo de Pokémon
    </a>

    <div class="surface-card rounded-2xl p-6 sm:p-8 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
        <div class="lg:col-span-5 flex items-center justify-center bg-slate-100 rounded-2xl border border-slate-200 p-8">
            <img src="<?= htmlspecialchars($evo['img']) ?>" alt="<?= htmlspecialchars($evo['name']) ?>"
                 onerror="handleSpriteFallback(this)" class="w-56 h-56 object-contain artwork-img">
        </div>

        <div class="lg:col-span-7 space-y-5">
            <div class="flex flex-wrap items-center gap-2">
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-blue-50 text-slate-700 border border-slate-300">
                    Gen <?= (int) $poke['gen'] ?> • <?= htmlspecialchars($poke['region']) ?>
                </span>
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-slate-50 text-slate-700 border border-slate-300">
                    Tipo: <?= htmlspecialchars($evo['type']) ?>
                </span>
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-slate-50 text-slate-700 border border-slate-300">
                    Estágio: <?= htmlspecialchars($evo['stage']) ?>
                </span>
            </div>

            <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900"><?= htmlspecialchars($evo['name']) ?></h1>
            <p class="text-2xl font-extrabold text-slate-500"><?= formatPoke($evo['price']) ?></p>

            <?php if (count($poke['evolutions']) > 1): ?>
                <div class="space-y-2 pt-2">
                    <span class="block text-xs font-semibold uppercase tracking-wider text-slate-500">Estágios / Evoluções desta linha</span>
                    <div class="flex flex-wrap gap-2">
                        <?php foreach ($poke['evolutions'] as $i => $ev): ?>
                            <a href="pokemon_detalhes.php?id=<?= urlencode($poke['id']) ?>&evo=<?= $i ?>"
                               class="px-3.5 py-2 rounded-xl text-xs font-semibold border transition <?= $i === $evoIdx ? 'bg-slate-800 border-slate-800 text-white' : 'bg-slate-200 border-slate-200 text-slate-800 hover:bg-slate-300' ?>">
                                <?= htmlspecialchars($ev['name']) ?> (<?= htmlspecialchars($ev['stage']) ?>)
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <div class="flex flex-wrap items-center gap-3 pt-4 border-t border-slate-200">
                <form action="carrinho_acao.php" method="POST">
                    <input type="hidden" name="action" value="add_pokemon">
                    <input type="hidden" name="poke_id" value="<?= htmlspecialchars($poke['id']) ?>">
                    <input type="hidden" name="evo_idx" value="<?= $evoIdx ?>">
                    <button type="submit" class="px-6 py-3 rounded-xl bg-red-600 hover:bg-red-700 text-white font-bold text-sm transition">
                        Adicionar ao carrinho
                    </button>
                </form>

                <?php if ($poke['id'] === 'g1-eevee'): ?>
                    <form action="carrinho_acao.php" method="POST">
                        <input type="hidden" name="action" value="apply_bundle">
                        <input type="hidden" name="bundle_key" value="eevee-stones">
                        <button type="submit" class="px-5 py-3 rounded-xl bg-yellow-100 hover:bg-yellow-200 border border-yellow-400 text-yellow-900 font-bold text-sm transition">
                            Comprar Bundle Eevee + Todas as Pedras (20% OFF)
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
