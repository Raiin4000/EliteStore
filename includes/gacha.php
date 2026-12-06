<?php
// includes/gacha.php — Gachapon: cada puxada tem um valor; o Pokémon sorteado é entregue sem custo adicional.
// Lendários e Míticos NÃO entram no sorteio (são exclusivos do Market Relâmpago).

function getGachaPullCost(): int {
    return 1500; // valor de cada pull (₽)
}

function getGachaTiers(): array {
    return [
        'comum' => ['label' => 'Comum', 'chance' => 65, 'badge' => 'bg-slate-500/25 text-slate-200 border-slate-400/40'],
        'raro'  => ['label' => 'Raro',  'chance' => 27, 'badge' => 'bg-sky-500/25 text-sky-200 border-sky-400/40'],
        'epico' => ['label' => 'Épico', 'chance' => 8,  'badge' => 'bg-fuchsia-100 text-fuchsia-700 border-fuchsia-300'],
    ];
}

/** Prêmios possíveis, agrupados por raridade (definida pelo preço de vitrine da forma). */
function getGachaPool(): array {
    $pool = ['comum' => [], 'raro' => [], 'epico' => []];
    foreach (getPokemonCatalog() as $p) {
        foreach ($p['evolutions'] as $ev) {
            if (in_array($ev['stage'], ['Lendário', 'Mítico'], true)) {
                continue;
            }
            $tier = $ev['price'] < 3000 ? 'comum' : ($ev['price'] < 6500 ? 'raro' : 'epico');
            $pool[$tier][] = [
                'pokeId' => $p['id'],
                'name'   => $ev['name'],
                'stage'  => $ev['stage'],
                'type'   => $ev['type'],
                'color'  => $ev['color'],
                'img'    => $ev['img'],
                'price'  => $ev['price'],
                'tier'   => $tier,
            ];
        }
    }
    return $pool;
}

function gachaPickPrize(array $pool): ?array {
    $roll = random_int(1, 100);
    $acc = 0;
    $tier = 'comum';
    foreach (getGachaTiers() as $key => $t) {
        $acc += $t['chance'];
        if ($roll <= $acc) {
            $tier = $key;
            break;
        }
    }
    if (empty($pool[$tier])) {
        foreach ($pool as $list) {
            if (!empty($list)) {
                $pool[$tier] = $list;
                break;
            }
        }
    }
    if (empty($pool[$tier])) {
        return null;
    }
    return $pool[$tier][random_int(0, count($pool[$tier]) - 1)];
}
