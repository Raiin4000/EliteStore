<?php
$pageTitle = 'PokéMart — Itens & Pedras de Evolução';
require_once __DIR__ . '/includes/header.php';

$items = getItemsCatalog();
$catFilter = $_GET['cat'] ?? 'all';
$catLabels = [
    'all' => 'Todas',
    'pokeball' => 'Poké Balls',
    'cura' => 'Cura',
    'evolucao' => 'Pedras & Evolução',
    'batalha' => 'Batalha & TMs',
];
$filtered = $catFilter === 'all' ? $items : array_values(array_filter($items, fn($i) => $i['category'] === $catFilter));
?>

<div class="space-y-6">
    <div class="surface-card rounded-2xl p-5 sm:p-6 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div>
            <span class="text-xs font-semibold uppercase tracking-wider text-red-600">PokéMart</span>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-0.5">Itens de Captura, Cura, Evolução e Batalha</h1>
            <p class="text-xs sm:text-sm text-slate-600 mt-1">
                Sprites oficiais dos jogos Pokémon com todas as 10 pedras evolutivas e itens adicionados pela moderação.
            </p>
        </div>
        <div class="flex flex-wrap gap-2">
            <?php foreach ($catLabels as $slug => $label): ?>
                <a href="itens.php?cat=<?= urlencode($slug) ?>"
                   class="px-3.5 py-2 rounded-full text-xs font-semibold transition <?= $catFilter === $slug ? 'bg-slate-800 text-white' : 'bg-slate-200 border border-slate-200 text-slate-800 hover:bg-slate-300' ?>">
                    <?= htmlspecialchars($label) ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        <?php foreach ($filtered as $item): ?>
            <article class="group surface-card hover:border-red-300 rounded-2xl overflow-hidden flex flex-col transition">
                <div class="relative h-48 img-box flex items-center justify-center p-4">
                    <span class="absolute top-3 left-3 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-white/90 text-slate-700 border border-slate-300">
                        <?= htmlspecialchars($catLabels[$item['category']] ?? $item['category']) ?>
                    </span>
                    <img loading="lazy" decoding="async" src="<?= htmlspecialchars($item['img']) ?>" alt="<?= htmlspecialchars($item['name']) ?>"
                         onerror="handleSpriteFallback(this)" class="game-item-sprite">
                </div>
                <div class="p-5 flex-1 flex flex-col justify-between gap-4">
                    <div>
                        <h2 class="text-base font-bold text-slate-900"><?= htmlspecialchars($item['name']) ?></h2>
                        <p class="text-xs text-slate-600 mt-1.5 leading-relaxed"><?= htmlspecialchars($item['desc']) ?></p>
                    </div>
                    <div class="pt-3 border-t border-slate-200 flex items-center justify-between gap-2">
                        <div>
                            <span class="block text-[10px] uppercase tracking-wider text-slate-500">Preço</span>
                            <span class="text-base font-extrabold text-slate-700"><?= formatPoke($item['price']) ?></span>
                        </div>
                        <form action="carrinho_acao.php" method="POST">
                            <input type="hidden" name="action" value="add_item">
                            <input type="hidden" name="item_id" value="<?= htmlspecialchars($item['id']) ?>">
                            <button type="submit" class="px-3.5 py-2 rounded-xl bg-red-600 hover:bg-red-700 text-white text-xs font-semibold transition">
                                Adicionar
                            </button>
                        </form>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
