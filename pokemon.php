<?php
$pageTitle = 'Catálogo de Pokémon — EliteStore';
require_once __DIR__ . '/includes/header.php';

$generations = getGenerationsList();
$typeColors = getTypeColors();
$catalog = getPokemonCatalog();
?>

<div class="space-y-6">
    <div class="surface-card rounded-2xl p-5 sm:p-6 space-y-5">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <span class="text-xs font-semibold uppercase tracking-wider text-red-600">Página Dedicada</span>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-0.5">Catálogo de Pokémon</h1>
                <p class="text-xs sm:text-sm text-slate-600 mt-1">
                    Todos os iniciais, Eevee #133, destaques icônicos e Pokémon adicionados pela moderação. Lendários e Míticos aparecem somente no <a href="relampago.php" class="text-amber-700 hover:text-amber-900 underline">Market Relâmpago</a>.
                </p>
            </div>
            <div class="w-full md:w-80">
                <label for="pokemon-search" class="sr-only">Buscar Pokémon por nome ou tipo</label>
                <input type="text" id="pokemon-search" oninput="debouncedRender()"
                       placeholder="Buscar por nome, tipo ou região..."
                       class="w-full bg-slate-100 border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-blue-600">
            </div>
        </div>

        <div class="space-y-2">
            <span class="block text-xs font-semibold uppercase tracking-wider text-slate-500">Geração</span>
            <div id="gen-pills" class="flex flex-wrap gap-2"></div>
        </div>

        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-3 border-t border-slate-200">
            <div class="flex flex-wrap gap-2">
                <button type="button" onclick="setRoleFilter('all')" id="role-all" class="role-pill px-3.5 py-1.5 rounded-full text-xs font-semibold transition">Todos</button>
                <button type="button" onclick="setRoleFilter('starter')" id="role-starter" class="role-pill px-3.5 py-1.5 rounded-full text-xs font-semibold transition">Iniciais</button>
                <button type="button" onclick="setRoleFilter('iconic')" id="role-iconic" class="role-pill px-3.5 py-1.5 rounded-full text-xs font-semibold transition">Destaques da Geração</button>
            </div>

            <div class="flex items-center gap-2">
                <label for="type-select" class="text-xs font-semibold text-slate-500">Tipo:</label>
                <select id="type-select" onchange="renderPokemonList()" class="bg-slate-100 border border-slate-300 rounded-xl px-3 py-1.5 text-xs font-medium text-slate-900 focus:outline-none focus:border-blue-600">
                    <option value="all">Todos os tipos</option>
                    <?php foreach (array_keys($typeColors) as $t): ?>
                        <option value="<?= htmlspecialchars($t) ?>"><?= htmlspecialchars($t) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
    </div>

    <div class="flex flex-wrap items-center justify-between gap-2 text-xs text-slate-500 px-1">
        <span id="pokemon-total-label">0 linhas Pokémon</span>
        <span>Clique nos marcadores coloridos para alternar a evolução ou abrir os detalhes</span>
    </div>

    <div id="pokemon-catalog-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6"></div>
</div>

<script>
const POKEMON_DATA = <?= json_encode($catalog, JSON_UNESCAPED_UNICODE) ?>;
const GENS_DATA = <?= json_encode($generations, JSON_UNESCAPED_UNICODE) ?>;
const TYPE_MAP = <?= json_encode($typeColors, JSON_UNESCAPED_UNICODE) ?>;

const urlParams = new URLSearchParams(window.location.search);
let currentGen = urlParams.get('gen') ? (urlParams.get('gen') === 'all' ? 'all' : Number(urlParams.get('gen'))) : 'all';
let currentRole = 'all';
const evoSelection = {};
POKEMON_DATA.forEach((p) => { evoSelection[p.id] = 0; });

function fmtPoke(v) {
    return '₽ ' + Math.round(v).toLocaleString('pt-BR');
}

function renderGenButtons() {
    document.getElementById('gen-pills').innerHTML = GENS_DATA.map((g) => {
        const active = String(currentGen) === String(g.id);
        return `<button type="button" onclick="selectGen('${g.id}')"
            class="px-3.5 py-1.5 rounded-full text-xs font-semibold border transition ${active
                ? 'bg-slate-800 border-slate-800 text-white'
                : 'bg-slate-200 border-slate-200 text-slate-800 hover:bg-slate-300'}">${g.label}</button>`;
    }).join('');
}

function selectGen(g) {
    currentGen = g === 'all' ? 'all' : Number(g);
    renderGenButtons();
    renderPokemonList();
}

function setRoleFilter(r) {
    currentRole = r;
    document.querySelectorAll('.role-pill').forEach((b) => {
        b.className = 'role-pill px-3.5 py-1.5 rounded-full text-xs font-semibold bg-slate-200 border border-slate-200 text-slate-800 hover:bg-slate-300 transition';
    });
    const el = document.getElementById(`role-${r}`);
    if (el) el.className = 'role-pill px-3.5 py-1.5 rounded-full text-xs font-semibold bg-slate-800 border border-slate-800 text-white transition';
    renderPokemonList();
}

function setEvo(pokeId, idx) {
    evoSelection[pokeId] = idx;
    renderPokemonList();
}

let renderTimer = null;
function debouncedRender() {
    clearTimeout(renderTimer);
    renderTimer = setTimeout(renderPokemonList, 160);
}

function renderPokemonList() {
    const q = (document.getElementById('pokemon-search')?.value || '').trim().toLowerCase();
    const typeFilter = document.getElementById('type-select')?.value || 'all';

    const list = POKEMON_DATA.filter((p) => {
        if (currentGen !== 'all' && p.gen !== currentGen) return false;
        if (currentRole !== 'all' && p.role !== currentRole) return false;
        if (typeFilter !== 'all' && !p.evolutions.some((e) => e.type === typeFilter)) return false;
        if (q !== '') {
            const matchName = p.evolutions.some((e) => e.name.toLowerCase().includes(q));
            const matchType = p.evolutions.some((e) => e.type.toLowerCase().includes(q));
            const matchReg = p.region.toLowerCase().includes(q);
            if (!matchName && !matchType && !matchReg) return false;
        }
        return true;
    });

    document.getElementById('pokemon-total-label').textContent = `${list.length} linhas Pokémon exibidas`;

    document.getElementById('pokemon-catalog-grid').innerHTML = list.map((p) => {
        const idx = evoSelection[p.id] || 0;
        const evo = p.evolutions[idx] || p.evolutions[0];
        const badgeColor = TYPE_MAP[evo.type] || '#64748b';

        const evoCircles = p.evolutions.length > 1
            ? `<div class="flex items-center justify-between bg-slate-100 border border-slate-200 rounded-xl px-3 py-2 mt-2.5">
                    <span class="text-[11px] text-slate-500">Estágio: <strong class="text-slate-800">${evo.stage}</strong></span>
                    <div class="flex items-center gap-1.5">
                        ${p.evolutions.map((ev, i) => `
                            <button type="button" onclick="setEvo('${p.id}', ${i})"
                                title="${ev.name} — ${ev.stage}"
                                style="background-color: ${ev.color};"
                                class="w-5 h-5 rounded-full border transition ${i === idx ? 'border-slate-800 scale-115 ring-2 ring-red-400' : 'border-slate-300 opacity-80 hover:opacity-100'}"></button>
                        `).join('')}
                    </div>
               </div>`
            : `<div class="flex items-center justify-between bg-slate-100 border border-slate-200 rounded-xl px-3 py-2 mt-2.5">
                    <span class="text-[11px] text-slate-500">Estágio: <strong class="text-slate-800">${evo.stage}</strong></span>
                    <span class="text-[11px] text-red-600">${p.isCustom ? 'Moderação' : 'Forma única'}</span>
               </div>`;

        return `
            <article class="group surface-card hover:border-red-300 rounded-2xl overflow-hidden flex flex-col transition">
                <div class="relative h-48 img-box flex items-center justify-center p-4">
                    <span style="background-color: ${badgeColor};" class="absolute top-3 left-3 px-2.5 py-0.5 rounded-full text-[11px] font-bold text-white">${evo.type}</span>
                    <span class="absolute top-3 right-3 px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-white/90 text-slate-700 border border-slate-300">Gen ${p.gen} • ${p.region}</span>
                    <a href="pokemon_detalhes.php?id=${encodeURIComponent(p.id)}&evo=${idx}" class="flex items-center justify-center w-36 h-36">
                        <img loading="lazy" decoding="async" src="${evo.img}" alt="${evo.name}" onerror="handleSpriteFallback(this)" class="w-36 h-36 object-contain artwork-img">
                    </a>
                </div>
                <div class="p-5 flex-1 flex flex-col justify-between gap-4">
                    <div>
                        <a href="pokemon_detalhes.php?id=${encodeURIComponent(p.id)}&evo=${idx}" class="text-base font-bold text-slate-900 hover:text-red-600 transition">${evo.name}</a>
                        ${evoCircles}
                    </div>
                    <div class="pt-3 border-t border-slate-200 flex items-center justify-between gap-2">
                        <div>
                            <span class="block text-[10px] uppercase tracking-wider text-slate-500">Preço</span>
                            <span class="text-base font-extrabold text-slate-700">${fmtPoke(evo.price)}</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <a href="pokemon_detalhes.php?id=${encodeURIComponent(p.id)}&evo=${idx}" class="px-2.5 py-2 rounded-xl surface-elevated text-slate-700 hover:text-red-600 text-xs font-semibold">Info</a>
                            <form action="carrinho_acao.php" method="POST">
                                <input type="hidden" name="action" value="add_pokemon">
                                <input type="hidden" name="poke_id" value="${p.id}">
                                <input type="hidden" name="evo_idx" value="${idx}">
                                <button type="submit" class="px-3.5 py-2 rounded-xl bg-red-600 hover:bg-red-700 text-white text-xs font-semibold transition">Adicionar</button>
                            </form>
                        </div>
                    </div>
                </div>
            </article>
        `;
    }).join('');
}

document.addEventListener('DOMContentLoaded', () => {
    renderGenButtons();
    setRoleFilter('all');
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
