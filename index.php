<?php
$pageTitle = 'EliteStore — Loja Pokémon & PokéMart';
require_once __DIR__ . '/includes/header.php';

$catalog = getPokemonCatalog();
$typeColors = getTypeColors();

$topSold = array_slice(array_values(array_filter($catalog, fn($p) => ($p['bestsellerRank'] ?? null) !== null)), 0, 3);
usort($topSold, fn($a, $b) => $a['bestsellerRank'] <=> $b['bestsellerRank']);

$newest = array_slice(array_values(array_filter($catalog, fn($p) => ($p['newestRank'] ?? null) !== null)), 0, 3);
usort($newest, fn($a, $b) => $a['newestRank'] <=> $b['newestRank']);

function renderHomePokemonCard(array $poke, string $tagLabel, array $typeColors): void {
    $defaultIdx = 0;
    if ($poke['id'] === 'g1-charmander') $defaultIdx = 2;
    elseif ($poke['id'] === 'g1-pikachu') $defaultIdx = 1;
    elseif ($poke['id'] === 'g4-lucario') $defaultIdx = 1;

    $evo = $poke['evolutions'][$defaultIdx] ?? $poke['evolutions'][0];
    $badgeColor = $typeColors[$evo['type']] ?? '#64748b';
    ?>
    <article class="group surface-card hover:border-red-300 rounded-2xl overflow-hidden flex flex-col transition">
        <div class="relative h-48 img-box flex items-center justify-center p-4">
            <span style="background-color: <?= htmlspecialchars($badgeColor) ?>;" class="absolute top-3 left-3 px-2.5 py-0.5 rounded-full text-[11px] font-bold text-white">
                <?= htmlspecialchars($evo['type']) ?>
            </span>
            <span class="absolute top-3 right-3 px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-white/90 text-slate-700 border border-slate-300">
                <?= htmlspecialchars($tagLabel) ?>
            </span>
            <a href="pokemon_detalhes.php?id=<?= urlencode($poke['id']) ?>&evo=<?= $defaultIdx ?>" class="flex items-center justify-center w-36 h-36">
                <img loading="lazy" decoding="async" src="<?= htmlspecialchars($evo['img']) ?>" alt="<?= htmlspecialchars($evo['name']) ?>"
                     onerror="handleSpriteFallback(this)" class="w-36 h-36 object-contain artwork-img">
            </a>
        </div>
        <div class="p-5 flex-1 flex flex-col justify-between gap-4">
            <div>
                <a href="pokemon_detalhes.php?id=<?= urlencode($poke['id']) ?>&evo=<?= $defaultIdx ?>" class="text-base font-bold text-slate-900 hover:text-red-600 transition">
                    <?= htmlspecialchars($evo['name']) ?>
                </a>
                <p class="text-xs text-slate-500 mt-1">Estágio: <strong class="text-slate-800"><?= htmlspecialchars($evo['stage']) ?></strong> • <?= htmlspecialchars($poke['region']) ?></p>
            </div>
            <div class="pt-3 border-t border-slate-200 flex items-center justify-between gap-2">
                <div>
                    <span class="block text-[10px] uppercase tracking-wider text-slate-500">Preço</span>
                    <span class="text-base font-extrabold text-slate-700"><?= formatPoke($evo['price']) ?></span>
                </div>
                <div class="flex items-center gap-1.5">
                    <a href="pokemon_detalhes.php?id=<?= urlencode($poke['id']) ?>&evo=<?= $defaultIdx ?>" class="px-2.5 py-2 rounded-xl surface-elevated text-slate-700 hover:text-red-600 text-xs font-semibold">
                        Detalhes
                    </a>
                    <form action="carrinho_acao.php" method="POST">
                        <input type="hidden" name="action" value="add_pokemon">
                        <input type="hidden" name="poke_id" value="<?= htmlspecialchars($poke['id']) ?>">
                        <input type="hidden" name="evo_idx" value="<?= $defaultIdx ?>">
                        <button type="submit" class="px-3.5 py-2 rounded-xl bg-red-600 hover:bg-red-700 text-white text-xs font-semibold transition">
                            Adicionar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </article>
    <?php
}
?>

<div class="space-y-10">
    <section class="hero grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
        <div class="hero-copy lg:col-span-7 space-y-4">
            <span class="hero-tag">
                Gerações 1 a 9 • Catálogo, PokéMart &amp; Moderação
            </span>
            <h1 class="!text-3xl sm:!text-4xl lg:!text-5xl tracking-tight">
                Escolha seu próximo parceiro Pokémon e os suprimentos da liga em um só lugar.
            </h1>
            <p class="text-sm sm:text-base max-w-2xl leading-relaxed">
                Navegue livremente sem necessidade de conta prévia, cadastre Pokémon e itens na moderação, acompanhe vendas e entre ou crie sua conta quando quiser finalizar pedidos.
            </p>
            <div class="flex flex-wrap gap-3 pt-2">
                <a href="pokemon.php" class="px-5 py-3 rounded-lg btn-accent font-semibold text-sm transition">
                    Ver Página de Pokémon
                </a>
                <a href="relampago.php" class="px-5 py-3 rounded-lg btn-ghost-light font-semibold text-sm transition">
                    Market Relâmpago
                </a>
                <a href="gacha.php" class="px-5 py-3 rounded-lg btn-ghost-light font-semibold text-sm transition">
                    Gachapon
                </a>
                <?php if (isModerator()): ?>
                <a href="moderacao.php" class="px-5 py-3 rounded-lg btn-ghost-light font-semibold text-sm transition">
                    Abrir Moderação
                </a>
                <?php endif; ?>
                <a href="login.php" class="px-5 py-3 rounded-lg btn-ghost-light font-semibold text-sm transition">
                    Entrar / Criar Conta
                </a>
            </div>
        </div>

        <div class="lg:col-span-5 group flex flex-col items-center justify-center hero-art p-6">
            <a href="pokemon_detalhes.php?id=g1-eevee&evo=0" class="flex items-center justify-center">
                <img src="<?= htmlspecialchars(pokeArt(133)) ?>" alt="Eevee" onerror="handleSpriteFallback(this)" class="w-48 h-48 sm:w-56 sm:h-56 object-contain artwork-img">
            </a>
            <div class="mt-3 text-center">
                <p class="text-sm font-bold text-slate-900">Eevee #133 &amp; Pedras Evolutivas</p>
                <p class="text-xs text-slate-500">Bundle completo com Eevee + todas as 10 pedras evolutivas (20% OFF)</p>
            </div>
        </div>
    </section>

    <!-- Faixa de Bundles -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="surface-card rounded-2xl p-5 flex flex-col justify-between gap-4 border-yellow-400">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-amber-700">Novo Bundle • 20% OFF</span>
                <h2 class="text-base font-bold text-slate-900 mt-1">Eevee + Todas as Pedras de Evolução</h2>
                <p class="text-xs text-slate-600 mt-1">
                    Eevee #133 + todas as 10 pedras evolutivas da loja com 20% de desconto no conjunto.
                </p>
            </div>
            <form action="carrinho_acao.php" method="POST">
                <input type="hidden" name="action" value="apply_bundle">
                <input type="hidden" name="bundle_key" value="eevee-stones">
                <button type="submit" class="px-3.5 py-2 rounded-lg bg-yellow-100 hover:bg-yellow-200 border border-yellow-400 text-yellow-900 text-xs font-semibold transition">
                    Adicionar bundle Eevee
                </button>
            </form>
        </div>

        <div class="surface-card rounded-2xl p-5 flex flex-col justify-between gap-4">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-red-600">Bundle 01 • 15% OFF</span>
                <h2 class="text-base font-bold text-slate-900 mt-1">Trio Inicial Clássico (Kanto)</h2>
                <p class="text-xs text-slate-600 mt-1">
                    Bulbasaur, Charmander e Squirtle com 15% de desconto sobre o subtotal.
                </p>
            </div>
            <form action="carrinho_acao.php" method="POST">
                <input type="hidden" name="action" value="apply_bundle">
                <input type="hidden" name="bundle_key" value="kanto-trio">
                <button type="submit" class="px-3.5 py-2 rounded-lg bg-blue-50 hover:bg-blue-100 border border-blue-300 text-blue-700 text-xs font-semibold transition">
                    Adicionar trio ao carrinho
                </button>
            </form>
        </div>

        <div class="surface-card rounded-2xl p-5 flex flex-col justify-between gap-4">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-red-600">Bundle 02 • 12% OFF nos Itens</span>
                <h2 class="text-base font-bold text-slate-900 mt-1">Kit Evolução &amp; Batalha</h2>
                <p class="text-xs text-slate-600 mt-1">
                    Ultra Balls, Hyper Potions, Rare Candy e TM26 Earthquake com 12% OFF nos itens.
                </p>
            </div>
            <form action="carrinho_acao.php" method="POST">
                <input type="hidden" name="action" value="apply_bundle">
                <input type="hidden" name="bundle_key" value="battle-kit">
                <button type="submit" class="px-3.5 py-2 rounded-lg bg-blue-50 hover:bg-blue-100 border border-blue-300 text-blue-700 text-xs font-semibold transition">
                    Adicionar kit de itens
                </button>
            </form>
        </div>

        <div class="surface-card rounded-2xl p-5 flex flex-col justify-between gap-4">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-red-600">Bundle 03 • ₽ 1.500 OFF</span>
                <h2 class="text-base font-bold text-slate-900 mt-1">Pacote Lendário &amp; Suprimentos</h2>
                <p class="text-xs text-slate-600 mt-1">
                    Mewtwo (exclusivo do Market Relâmpago, quando estiver na vitrine) e uma Master Ball com abatimento direto de ₽ 1.500 no pedido.
                </p>
            </div>
            <form action="carrinho_acao.php" method="POST">
                <input type="hidden" name="action" value="apply_bundle">
                <input type="hidden" name="bundle_key" value="legendary-pack">
                <button type="submit" class="px-3.5 py-2 rounded-lg bg-blue-50 hover:bg-blue-100 border border-blue-300 text-blue-700 text-xs font-semibold transition">
                    Adicionar pacote lendário
                </button>
            </form>
        </div>
    </div>

    <!-- 3 Mais Vendidos -->
    <div class="space-y-4">
        <div class="flex items-end justify-between border-b border-slate-200 pb-3">
            <div>
                <span class="text-xs font-semibold uppercase tracking-wider text-red-600">Destaques</span>
                <h2 class="text-2xl font-extrabold text-slate-900">3 Mais Vendidos</h2>
            </div>
            <a href="pokemon.php" class="text-xs font-semibold text-slate-500 hover:text-red-600 transition">Catálogo completo</a>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <?php foreach ($topSold as $i => $p): ?>
                <?php renderHomePokemonCard($p, 'Mais vendido #' . ($i + 1), $typeColors); ?>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- 3 Mais Recentes -->
    <div class="space-y-4">
        <div class="flex items-end justify-between border-b border-slate-200 pb-3">
            <div>
                <span class="text-xs font-semibold uppercase tracking-wider text-red-600">Lançamentos</span>
                <h2 class="text-2xl font-extrabold text-slate-900">3 Mais Recentes</h2>
            </div>
            <a href="pokemon.php?gen=9" class="text-xs font-semibold text-slate-500 hover:text-red-600 transition">Ver Geração 9</a>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <?php foreach ($newest as $p): ?>
                <?php renderHomePokemonCard($p, 'Recente • Gen ' . $p['gen'], $typeColors); ?>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
