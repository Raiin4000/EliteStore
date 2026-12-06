<?php
require_once __DIR__ . '/includes/auth.php';
requireModerator();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $modAction = $_POST['mod_action'] ?? '';

    if ($modAction === 'add_pokemon') {
        $pokeName = trim($_POST['poke_name'] ?? '');
        $dexNum   = max(1, (int) ($_POST['dex_num'] ?? 1));
        $gen      = min(9, max(1, (int) ($_POST['gen'] ?? 1)));
        $region   = trim($_POST['region'] ?? 'Kanto');
        $role     = in_array($_POST['role'] ?? 'iconic', ['starter', 'iconic'], true) ? $_POST['role'] : 'iconic';
        $type     = trim($_POST['type'] ?? 'Elétrico');
        $stage    = trim($_POST['stage'] ?? 'Base');
        $price    = max(100, (int) ($_POST['price'] ?? 3500));
        $customImg = trim($_POST['img_url'] ?? '');

        $typeColors = getTypeColors();
        $color = $typeColors[$type] ?? '#64748b';
        $img = $customImg !== '' ? $customImg : pokeArt($dexNum);
        $formattedName = str_contains($pokeName, '#') ? $pokeName : "{$pokeName} #" . str_pad((string) $dexNum, 3, '0', STR_PAD_LEFT);

        if ($pokeName !== '') {
            $newId = 'custom-pkmn-' . bin2hex(random_bytes(3));
            $_SESSION['custom_pokemon'][] = [
                'id' => $newId,
                'gen' => $gen,
                'region' => $region !== '' ? $region : 'Kanto',
                'role' => $role,
                'isCustom' => true,
                'bestsellerRank' => null,
                'newestRank' => null,
                'evolutions' => [
                    [
                        'name' => $formattedName,
                        'stage' => $stage !== '' ? $stage : 'Base',
                        'type' => $type,
                        'color' => $color,
                        'price' => $price,
                        'img' => $img,
                    ]
                ]
            ];
            $_SESSION['flash_message'] = "Pokémon {$formattedName} adicionado ao catálogo!";
        }
        header('Location: moderacao.php#tab-pokemon');
        exit;
    }

    if ($modAction === 'add_item') {
        $itemName = trim($_POST['item_name'] ?? '');
        $category = in_array($_POST['category'] ?? 'evolucao', ['pokeball', 'cura', 'evolucao', 'batalha'], true) ? $_POST['category'] : 'evolucao';
        $price    = max(50, (int) ($_POST['price'] ?? 800));
        $desc     = trim($_POST['desc'] ?? 'Item adicionado pela moderação da PokéMart.');
        $spriteSlug = trim($_POST['sprite_slug'] ?? 'rare-candy');
        $customImg  = trim($_POST['img_url'] ?? '');

        $img = $customImg !== '' ? $customImg : itemSprite($spriteSlug !== '' ? $spriteSlug : 'rare-candy');

        if ($itemName !== '') {
            $newId = 'custom-item-' . bin2hex(random_bytes(3));
            $_SESSION['custom_items'][] = [
                'id' => $newId,
                'category' => $category,
                'img' => $img,
                'name' => $itemName,
                'price' => $price,
                'desc' => $desc !== '' ? $desc : 'Item cadastrado pela moderação.',
                'isCustom' => true,
            ];
            $_SESSION['flash_message'] = "Item {$itemName} adicionado à PokéMart!";
        }
        header('Location: moderacao.php#tab-itens');
        exit;
    }

    if ($modAction === 'delete_custom_pokemon') {
        $targetId = $_POST['id'] ?? '';
        $_SESSION['custom_pokemon'] = array_values(array_filter(
            $_SESSION['custom_pokemon'],
            fn($p) => ($p['id'] ?? '') !== $targetId
        ));
        $_SESSION['flash_message'] = 'Pokémon personalizado removido do catálogo.';
        header('Location: moderacao.php');
        exit;
    }

    if ($modAction === 'delete_custom_item') {
        $targetId = $_POST['id'] ?? '';
        $_SESSION['custom_items'] = array_values(array_filter(
            $_SESSION['custom_items'],
            fn($it) => ($it['id'] ?? '') !== $targetId
        ));
        $_SESSION['flash_message'] = 'Item personalizado removido da PokéMart.';
        header('Location: moderacao.php');
        exit;
    }
}

$pageTitle = 'Moderação — Catálogo e Vendas | EliteStore';
require_once __DIR__ . '/includes/header.php';

$allPokemon = getPokemonCatalog();
$allItems = getItemsCatalog();
$customPokemon = $_SESSION['custom_pokemon'];
$customItems = $_SESSION['custom_items'];
$allSales = getAllSalesOrders();
$totalRevenue = array_sum(array_column($allSales, 'total'));
$typeColors = getTypeColors();
?>

<div class="space-y-8">
    <div class="surface-card rounded-2xl p-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-amber-700">Painel de Moderação</span>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-0.5">Gerenciar Catálogo e Vendas</h1>
            <p class="text-xs sm:text-sm text-slate-600 mt-1">
                Cadastre novos Pokémon e itens na loja, remova itens adicionados e acompanhe todas as vendas realizadas.
            </p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="pokemon.php" class="px-4 py-2 rounded-xl surface-elevated text-xs font-semibold text-slate-800 hover:border-red-300">Ver Pokémon na Loja</a>
            <a href="itens.php" class="px-4 py-2 rounded-xl surface-elevated text-xs font-semibold text-slate-800 hover:border-red-300">Ver Itens na Loja</a>
        </div>
    </div>

    <!-- Resumo Geral -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="surface-card rounded-2xl p-4">
            <span class="text-xs text-slate-500">Total de Pokémon</span>
            <p class="text-2xl font-extrabold text-slate-900 mt-1"><?= count($allPokemon) ?></p>
            <span class="text-[11px] text-red-600"><?= count($customPokemon) ?> adicionados aqui</span>
        </div>
        <div class="surface-card rounded-2xl p-4">
            <span class="text-xs text-slate-500">Total de Itens</span>
            <p class="text-2xl font-extrabold text-slate-900 mt-1"><?= count($allItems) ?></p>
            <span class="text-[11px] text-red-600"><?= count($customItems) ?> adicionados aqui</span>
        </div>
        <div class="surface-card rounded-2xl p-4">
            <span class="text-xs text-slate-500">Vendas Realizadas</span>
            <p class="text-2xl font-extrabold text-slate-900 mt-1"><?= count($allSales) ?></p>
            <span class="text-[11px] text-red-600">Pedidos confirmados/entregues</span>
        </div>
        <div class="surface-card rounded-2xl p-4">
            <span class="text-xs text-slate-500">Volume em Vendas</span>
            <p class="text-xl font-extrabold text-slate-700 mt-1"><?= formatPoke($totalRevenue) ?></p>
            <span class="text-[11px] text-red-600">Receita acumulada</span>
        </div>
    </div>

    <!-- Formulários: Adicionar Pokémon e Adicionar Item -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Adicionar Pokémon -->
        <form id="tab-pokemon" action="moderacao.php" method="POST" class="lg:col-span-6 surface-card rounded-2xl p-6 space-y-4">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-red-600">Novo Cadastro</span>
                <h2 class="text-xl font-extrabold text-slate-900 mt-0.5">Adicionar Pokémon ao Catálogo</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div class="sm:col-span-2">
                    <label for="pk-nome" class="block text-xs font-semibold text-slate-600 mb-1">Nome do Pokémon</label>
                    <input type="text" id="pk-nome" name="poke_name" required placeholder="Ex: Lapras"
                           class="w-full bg-slate-100 border border-slate-300 rounded-xl px-3.5 py-2 text-sm text-slate-900">
                </div>
                <div>
                    <label for="pk-dex" class="block text-xs font-semibold text-slate-600 mb-1">Nº Pokédex</label>
                    <input type="number" id="pk-dex" name="dex_num" min="1" max="1025" value="131" required
                           class="w-full bg-slate-100 border border-slate-300 rounded-xl px-3.5 py-2 text-sm text-slate-900">
                </div>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                <div>
                    <label for="pk-gen" class="block text-xs font-semibold text-slate-600 mb-1">Geração</label>
                    <select id="pk-gen" name="gen" class="w-full bg-slate-100 border border-slate-300 rounded-xl px-3 py-2 text-xs text-slate-900">
                        <?php for ($g = 1; $g <= 9; $g++): ?>
                            <option value="<?= $g ?>">Gen <?= $g ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div>
                    <label for="pk-type" class="block text-xs font-semibold text-slate-600 mb-1">Tipo</label>
                    <select id="pk-type" name="type" class="w-full bg-slate-100 border border-slate-300 rounded-xl px-3 py-2 text-xs text-slate-900">
                        <?php foreach (array_keys($typeColors) as $t): ?>
                            <option value="<?= htmlspecialchars($t) ?>"><?= htmlspecialchars($t) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label for="pk-role" class="block text-xs font-semibold text-slate-600 mb-1">Grupo</label>
                    <select id="pk-role" name="role" class="w-full bg-slate-100 border border-slate-300 rounded-xl px-3 py-2 text-xs text-slate-900">
                        <option value="iconic">Destaque</option>
                        <option value="starter">Inicial</option>
                    </select>
                </div>
                <div>
                    <label for="pk-preco" class="block text-xs font-semibold text-slate-600 mb-1">Preço (₽)</label>
                    <input type="number" id="pk-preco" name="price" min="100" step="50" value="4800" required
                           class="w-full bg-slate-100 border border-slate-300 rounded-xl px-3 py-2 text-xs text-slate-900">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="pk-regiao" class="block text-xs font-semibold text-slate-600 mb-1">Região</label>
                    <input type="text" id="pk-regiao" name="region" value="Kanto"
                           class="w-full bg-slate-100 border border-slate-300 rounded-xl px-3.5 py-2 text-xs text-slate-900">
                </div>
                <div>
                    <label for="pk-estagio" class="block text-xs font-semibold text-slate-600 mb-1">Estágio</label>
                    <input type="text" id="pk-estagio" name="stage" value="Base"
                           class="w-full bg-slate-100 border border-slate-300 rounded-xl px-3.5 py-2 text-xs text-slate-900">
                </div>
            </div>

            <div>
                <label for="pk-img" class="block text-xs font-semibold text-slate-600 mb-1">URL da imagem (opcional — usa artwork oficial pelo nº da Pokédex se vazio)</label>
                <input type="text" id="pk-img" name="img_url" placeholder="https://..."
                       class="w-full bg-slate-100 border border-slate-300 rounded-xl px-3.5 py-2 text-xs text-slate-900">
            </div>

            <button type="submit" class="w-full py-3 rounded-xl bg-red-600 hover:bg-red-700 text-white font-bold text-sm transition">
                Adicionar Pokémon ao catálogo
            </button>
        </form>

        <!-- Adicionar Item -->
        <form id="tab-itens" action="moderacao.php" method="POST" class="lg:col-span-6 surface-card rounded-2xl p-6 space-y-4">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-amber-700">Novo Cadastro</span>
                <h2 class="text-xl font-extrabold text-slate-900 mt-0.5">Adicionar Item à PokéMart</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="it-nome" class="block text-xs font-semibold text-slate-600 mb-1">Nome do Item</label>
                    <input type="text" id="it-nome" name="item_name" required placeholder="Ex: Premier Ball (x5)"
                           class="w-full bg-slate-100 border border-slate-300 rounded-xl px-3.5 py-2 text-sm text-slate-900">
                </div>
                <div>
                    <label for="it-cat" class="block text-xs font-semibold text-slate-600 mb-1">Categoria</label>
                    <select id="it-cat" name="category" class="w-full bg-slate-100 border border-slate-300 rounded-xl px-3.5 py-2 text-sm text-slate-900">
                        <option value="pokeball">Poké Balls</option>
                        <option value="cura">Cura</option>
                        <option value="evolucao">Pedras &amp; Evolução</option>
                        <option value="batalha">Batalha &amp; TMs</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="it-preco" class="block text-xs font-semibold text-slate-600 mb-1">Preço (₽)</label>
                    <input type="number" id="it-preco" name="price" min="50" step="10" value="450" required
                           class="w-full bg-slate-100 border border-slate-300 rounded-xl px-3.5 py-2 text-sm text-slate-900">
                </div>
                <div>
                    <label for="it-slug" class="block text-xs font-semibold text-slate-600 mb-1">Slug do Sprite Oficial</label>
                    <input type="text" id="it-slug" name="sprite_slug" value="premier-ball" placeholder="ex: premier-ball, sun-stone"
                           class="w-full bg-slate-100 border border-slate-300 rounded-xl px-3.5 py-2 text-sm text-slate-900">
                </div>
            </div>

            <div>
                <label for="it-desc" class="block text-xs font-semibold text-slate-600 mb-1">Descrição</label>
                <input type="text" id="it-desc" name="desc" placeholder="Descrição curta do efeito ou uso do item"
                       class="w-full bg-slate-100 border border-slate-300 rounded-xl px-3.5 py-2 text-xs text-slate-900">
            </div>

            <div>
                <label for="it-img" class="block text-xs font-semibold text-slate-600 mb-1">URL da imagem (opcional — usa sprite oficial pelo slug se vazio)</label>
                <input type="text" id="it-img" name="img_url" placeholder="https://..."
                       class="w-full bg-slate-100 border border-slate-300 rounded-xl px-3.5 py-2 text-xs text-slate-900">
            </div>

            <button type="submit" class="w-full py-3 rounded-xl bg-yellow-100 hover:bg-yellow-200 border border-yellow-400 text-yellow-900 font-bold text-sm transition">
                Adicionar item à PokéMart
            </button>
        </form>
    </div>

    <!-- Itens e Pokémon Adicionados pela Moderação -->
    <?php if (!empty($customPokemon) || !empty($customItems)): ?>
        <div class="surface-card rounded-2xl p-6 space-y-4">
            <h2 class="text-lg font-extrabold text-slate-900">Cadastros Adicionados na Moderação</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <?php foreach ($customPokemon as $cp): ?>
                    <?php $ev0 = $cp['evolutions'][0]; ?>
                    <div class="surface-elevated rounded-xl p-3.5 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            <img loading="lazy" decoding="async" src="<?= htmlspecialchars($ev0['img']) ?>" alt="<?= htmlspecialchars($ev0['name']) ?>" onerror="handleSpriteFallback(this)" class="w-12 h-12 object-contain shrink-0">
                            <div class="min-w-0">
                                <p class="text-xs font-bold text-slate-900 truncate"><?= htmlspecialchars($ev0['name']) ?> (Pokémon)</p>
                                <p class="text-[11px] text-slate-500">Gen <?= (int) $cp['gen'] ?> • <?= htmlspecialchars($ev0['type']) ?> • <?= formatPoke($ev0['price']) ?></p>
                            </div>
                        </div>
                        <form action="moderacao.php" method="POST">
                            <input type="hidden" name="mod_action" value="delete_custom_pokemon">
                            <input type="hidden" name="id" value="<?= htmlspecialchars($cp['id']) ?>">
                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-red-50 hover:bg-red-100 border border-red-300 text-red-700 text-xs font-semibold">
                                Remover
                            </button>
                        </form>
                    </div>
                <?php endforeach; ?>

                <?php foreach ($customItems as $ci): ?>
                    <div class="surface-elevated rounded-xl p-3.5 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            <img loading="lazy" decoding="async" src="<?= htmlspecialchars($ci['img']) ?>" alt="<?= htmlspecialchars($ci['name']) ?>" onerror="handleSpriteFallback(this)" class="w-12 h-12 object-contain [image-rendering:pixelated] shrink-0">
                            <div class="min-w-0">
                                <p class="text-xs font-bold text-slate-900 truncate"><?= htmlspecialchars($ci['name']) ?> (Item)</p>
                                <p class="text-[11px] text-slate-500"><?= htmlspecialchars($ci['category']) ?> • <?= formatPoke($ci['price']) ?></p>
                            </div>
                        </div>
                        <form action="moderacao.php" method="POST">
                            <input type="hidden" name="mod_action" value="delete_custom_item">
                            <input type="hidden" name="id" value="<?= htmlspecialchars($ci['id']) ?>">
                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-red-50 hover:bg-red-100 border border-red-300 text-red-700 text-xs font-semibold">
                                Remover
                            </button>
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- Todas as Vendas -->
    <div id="tab-vendas" class="surface-card rounded-2xl p-6 space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200 pb-3">
            <div>
                <span class="text-xs font-semibold uppercase tracking-wider text-red-600">Relatório</span>
                <h2 class="text-xl font-extrabold text-slate-900">Vendas Realizadas</h2>
            </div>
            <span class="text-xs font-semibold text-slate-500"><?= count($allSales) ?> pedido(s) registrado(s)</span>
        </div>

        <?php if (empty($allSales)): ?>
            <div class="surface-elevated rounded-xl p-8 text-center text-xs text-slate-600">
                Nenhuma venda registrada até o momento.
            </div>
        <?php else: ?>
            <div class="space-y-4">
                <?php foreach ($allSales as $sale): ?>
                    <article class="surface-elevated rounded-2xl p-4 space-y-3">
                        <div class="flex flex-wrap items-start justify-between gap-2 border-b border-slate-200 pb-2.5">
                            <div>
                                <strong class="text-sm font-extrabold text-slate-900"><?= htmlspecialchars($sale['id']) ?></strong>
                                <span class="ml-2 px-2 py-0.5 rounded-full text-[10px] font-semibold bg-green-100 text-green-700">
                                    <?= htmlspecialchars($sale['status'] ?? 'Confirmado') ?>
                                </span>
                                <p class="text-xs text-slate-700 mt-1">
                                    Cliente: <strong><?= htmlspecialchars($sale['customerName'] ?? 'Conta') ?></strong> (<?= htmlspecialchars($sale['trainerId'] ?? '') ?>)
                                </p>
                                <p class="text-[11px] text-slate-500">
                                    <?= htmlspecialchars($sale['date'] ?? '') ?> • <?= htmlspecialchars($sale['destination'] ?? '') ?>
                                </p>
                                <?php if ((int) ($sale['installments']['count'] ?? 1) > 1): ?>
                                    <p class="text-[11px] text-amber-700">
                                        Parcelado em <?= (int) $sale['installments']['count'] ?>x sem juros • <?= (int) $sale['installments']['paid'] ?>/<?= (int) $sale['installments']['count'] ?> pagas
                                    </p>
                                <?php endif; ?>
                            </div>
                            <div class="text-right">
                                <strong class="text-base font-extrabold text-slate-900"><?= formatPoke($sale['total'] ?? 0) ?></strong>
                                <?php if (($sale['discount'] ?? 0) > 0): ?>
                                    <span class="block text-[11px] text-slate-500">Desconto: -<?= formatPoke($sale['discount']) ?></span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2">
                            <?php foreach ($sale['items'] ?? [] as $it): ?>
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

<?php require_once __DIR__ . '/includes/footer.php'; ?>
