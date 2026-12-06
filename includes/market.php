<?php
// includes/market.php — Market Relâmpago: Lendários e Míticos com estoque limitado por hora do dia.
// Os lendários/míticos NÃO existem no catálogo comum: só podem ser comprados aqui.

function getLegendaryTypeColors(): array {
    // Mantém as cores do catálogo e acrescenta os tipos exclusivos dos lendários.
    return getTypeColors() + [
        'Terra'  => '#d97706',
        'Voador' => '#60a5fa',
        'Veneno' => '#a21caf',
    ];
}

/**
 * Todos os Pokémon Lendários e Míticos (Gen 1 a 9). L = Lendário, M = Mítico.
 * Geração e região são derivadas do número da Pokédex.
 */
function getLegendaryCatalog(): array {
    static $cache = null;
    if ($cache !== null) {
        return $cache;
    }

    $rows = [
        // Gen 1
        [144, 'Articuno', 'Gelo', 'L'], [145, 'Zapdos', 'Elétrico', 'L'], [146, 'Moltres', 'Fogo', 'L'],
        [150, 'Mewtwo', 'Psíquico', 'L'], [151, 'Mew', 'Psíquico', 'M'],
        // Gen 2
        [243, 'Raikou', 'Elétrico', 'L'], [244, 'Entei', 'Fogo', 'L'], [245, 'Suicune', 'Água', 'L'],
        [249, 'Lugia', 'Psíquico', 'L'], [250, 'Ho-Oh', 'Fogo', 'L'], [251, 'Celebi', 'Planta', 'M'],
        // Gen 3
        [377, 'Regirock', 'Pedra', 'L'], [378, 'Regice', 'Gelo', 'L'], [379, 'Registeel', 'Aço', 'L'],
        [380, 'Latias', 'Dragão', 'L'], [381, 'Latios', 'Dragão', 'L'], [382, 'Kyogre', 'Água', 'L'],
        [383, 'Groudon', 'Terra', 'L'], [384, 'Rayquaza', 'Dragão', 'L'], [385, 'Jirachi', 'Aço', 'M'],
        [386, 'Deoxys', 'Psíquico', 'M'],
        // Gen 4
        [480, 'Uxie', 'Psíquico', 'L'], [481, 'Mesprit', 'Psíquico', 'L'], [482, 'Azelf', 'Psíquico', 'L'],
        [483, 'Dialga', 'Aço', 'L'], [484, 'Palkia', 'Água', 'L'], [485, 'Heatran', 'Fogo', 'L'],
        [486, 'Regigigas', 'Normal', 'L'], [487, 'Giratina', 'Fantasma', 'L'], [488, 'Cresselia', 'Psíquico', 'L'],
        [489, 'Phione', 'Água', 'M'], [490, 'Manaphy', 'Água', 'M'], [491, 'Darkrai', 'Sombrio', 'M'],
        [492, 'Shaymin', 'Planta', 'M'], [493, 'Arceus', 'Normal', 'M'],
        // Gen 5
        [494, 'Victini', 'Psíquico', 'M'], [638, 'Cobalion', 'Aço', 'L'], [639, 'Terrakion', 'Pedra', 'L'],
        [640, 'Virizion', 'Planta', 'L'], [641, 'Tornadus', 'Voador', 'L'], [642, 'Thundurus', 'Elétrico', 'L'],
        [643, 'Reshiram', 'Dragão', 'L'], [644, 'Zekrom', 'Dragão', 'L'], [645, 'Landorus', 'Terra', 'L'],
        [646, 'Kyurem', 'Dragão', 'L'], [647, 'Keldeo', 'Água', 'M'], [648, 'Meloetta', 'Normal', 'M'],
        [649, 'Genesect', 'Inseto', 'M'],
        // Gen 6
        [716, 'Xerneas', 'Fada', 'L'], [717, 'Yveltal', 'Sombrio', 'L'], [718, 'Zygarde', 'Dragão', 'L'],
        [719, 'Diancie', 'Pedra', 'M'], [720, 'Hoopa', 'Psíquico', 'M'], [721, 'Volcanion', 'Fogo', 'M'],
        // Gen 7
        [772, 'Type: Null', 'Normal', 'L'], [773, 'Silvally', 'Normal', 'L'], [785, 'Tapu Koko', 'Elétrico', 'L'],
        [786, 'Tapu Lele', 'Psíquico', 'L'], [787, 'Tapu Bulu', 'Planta', 'L'], [788, 'Tapu Fini', 'Água', 'L'],
        [789, 'Cosmog', 'Psíquico', 'L'], [790, 'Cosmoem', 'Psíquico', 'L'], [791, 'Solgaleo', 'Psíquico', 'L'],
        [792, 'Lunala', 'Psíquico', 'L'], [800, 'Necrozma', 'Psíquico', 'L'], [801, 'Magearna', 'Aço', 'M'],
        [802, 'Marshadow', 'Lutador', 'M'], [807, 'Zeraora', 'Elétrico', 'M'], [808, 'Meltan', 'Aço', 'M'],
        [809, 'Melmetal', 'Aço', 'M'],
        // Gen 8
        [888, 'Zacian', 'Fada', 'L'], [889, 'Zamazenta', 'Lutador', 'L'], [890, 'Eternatus', 'Veneno', 'L'],
        [891, 'Kubfu', 'Lutador', 'L'], [892, 'Urshifu', 'Lutador', 'L'], [893, 'Zarude', 'Sombrio', 'M'],
        [894, 'Regieleki', 'Elétrico', 'L'], [895, 'Regidrago', 'Dragão', 'L'], [896, 'Glastrier', 'Gelo', 'L'],
        [897, 'Spectrier', 'Fantasma', 'L'], [898, 'Calyrex', 'Psíquico', 'L'], [905, 'Enamorus', 'Fada', 'L'],
        // Gen 9
        [1001, 'Wo-Chien', 'Sombrio', 'L'], [1002, 'Chien-Pao', 'Gelo', 'L'], [1003, 'Ting-Lu', 'Terra', 'L'],
        [1004, 'Chi-Yu', 'Fogo', 'L'], [1007, 'Koraidon', 'Lutador', 'L'], [1008, 'Miraidon', 'Elétrico', 'L'],
        [1014, 'Okidogi', 'Veneno', 'L'], [1015, 'Munkidori', 'Veneno', 'L'], [1016, 'Fezandipiti', 'Veneno', 'L'],
        [1017, 'Ogerpon', 'Planta', 'L'], [1024, 'Terapagos', 'Normal', 'L'], [1025, 'Pecharunt', 'Veneno', 'M'],
    ];

    $regions = [1 => 'Kanto', 2 => 'Johto', 3 => 'Hoenn', 4 => 'Sinnoh', 5 => 'Unova', 6 => 'Kalos', 7 => 'Alola', 8 => 'Galar', 9 => 'Paldea'];
    $colors = getLegendaryTypeColors();

    $cache = [];
    foreach ($rows as [$dex, $name, $type, $r]) {
        if ($dex <= 151) $gen = 1;
        elseif ($dex <= 251) $gen = 2;
        elseif ($dex <= 386) $gen = 3;
        elseif ($dex <= 493) $gen = 4;
        elseif ($dex <= 649) $gen = 5;
        elseif ($dex <= 721) $gen = 6;
        elseif ($dex <= 809) $gen = 7;
        elseif ($dex <= 905) $gen = 8;
        else $gen = 9;

        $mythic = $r === 'M';
        $cache[] = [
            'id'        => 'leg-' . $dex,
            'dex'       => $dex,
            'name'      => $name . ' #' . str_pad((string) $dex, 3, '0', STR_PAD_LEFT),
            'type'      => $type,
            'color'     => $colors[$type] ?? '#a855f7',
            'rarity'    => $mythic ? 'mitico' : 'lendario',
            'stage'     => $mythic ? 'Mítico' : 'Lendário',
            'gen'       => $gen,
            'region'    => $dex === 905 ? 'Hisui' : $regions[$gen],
            'basePrice' => $mythic ? 48000 + ($dex % 5) * 4000 : 28000 + ($dex % 8) * 2000,
            'img'       => pokeArt($dex),
        ];
    }
    return $cache;
}

/** Janela (slot) de 1 hora atual — ou a que contém o timestamp informado. */
function getFlashSlot(?int $ts = null): array {
    $ts = $ts ?? time();
    $start = mktime((int) date('G', $ts), 0, 0, (int) date('n', $ts), (int) date('j', $ts), (int) date('Y', $ts));
    return [
        'key'   => date('Y-m-d-H', $start),
        'hour'  => (int) date('G', $start),
        'start' => $start,
        'end'   => $start + 3600,
    ];
}

/**
 * Seleção da hora: 4 lendários + 2 míticos, determinísticos pelo horário
 * (todos veem a mesma vitrine). Cada item tem estoque máximo e desconto próprios.
 */
function getFlashLineup(?array $slot = null): array {
    static $cache = [];
    $slot = $slot ?? getFlashSlot();
    $sk = $slot['key'];
    if (isset($cache[$sk])) {
        return $cache[$sk];
    }

    $legs = [];
    $myth = [];
    foreach (getLegendaryCatalog() as $p) {
        if ($p['rarity'] === 'mitico') $myth[] = $p; else $legs[] = $p;
    }
    $rank = fn(array $p) => crc32($sk . '|r|' . $p['id']) & 0x7FFFFFFF;
    usort($legs, fn($a, $b) => $rank($a) <=> $rank($b));
    usort($myth, fn($a, $b) => $rank($a) <=> $rank($b));

    $out = [];
    foreach (array_merge(array_slice($legs, 0, 4), array_slice($myth, 0, 2)) as $p) {
        $h = crc32($sk . '|s|' . $p['id']) & 0x7FFFFFFF;
        $d = crc32($sk . '|d|' . $p['id']) & 0x7FFFFFFF;
        $p['slotKey']  = $sk;
        $p['stockMax'] = $p['rarity'] === 'mitico' ? 1 + ($h % 2) : 2 + ($h % 3);   // mítico: 1–2 • lendário: 2–4
        $p['discount'] = 10 + ($d % 4) * 5;                                          // 10%, 15%, 20% ou 25%
        $p['price']    = (int) (round($p['basePrice'] * (100 - $p['discount']) / 100 / 10) * 10);
        $out[] = $p;
    }
    return $cache[$sk] = $out;
}

function findFlashItem(string $legId, ?array $slot = null): ?array {
    foreach (getFlashLineup($slot) as $item) {
        if ($item['id'] === $legId) return $item;
    }
    return null;
}

function flashSold(string $slotKey, string $legId): int {
    return (int) ($_SESSION['flash_sold'][$slotKey][$legId] ?? 0);
}

function flashRemaining(array $item): int {
    return max(0, $item['stockMax'] - flashSold($item['slotKey'], $item['id']));
}

/** Descarta o controle de estoque de horas que já passaram (mantém atual e próxima). */
function flashPurgeOldSlots(): void {
    if (empty($_SESSION['flash_sold']) || !is_array($_SESSION['flash_sold'])) {
        return;
    }
    $current = getFlashSlot();
    $keep = [$current['key'], getFlashSlot($current['end'])['key']];
    foreach (array_keys($_SESSION['flash_sold']) as $k) {
        if (!in_array($k, $keep, true)) {
            unset($_SESSION['flash_sold'][$k]);
        }
    }
}

/** Adiciona um item relâmpago ao carrinho respeitando o estoque da hora. Retorna [ok, mensagem]. */
function addFlashToCart(string $legId): array {
    $item = findFlashItem($legId);
    if (!$item) {
        return [false, 'Esta oferta não está no Market Relâmpago nesta hora.'];
    }
    $remaining = flashRemaining($item);
    if ($remaining < 1) {
        return [false, "{$item['name']} esgotou nesta hora. Volte na próxima rotação!"];
    }

    $key = "flash:{$item['slotKey']}:{$item['id']}";
    $cartKey = getCartStorageKey();
    $cart =& $_SESSION['carts'][$cartKey];

    foreach ($cart as &$entry) {
        if ($entry['key'] === $key) {
            if ($entry['qty'] >= $remaining) {
                unset($entry);
                return [false, "Estoque relâmpago de {$item['name']} atingido: restam apenas {$remaining} nesta hora."];
            }
            $entry['qty'] += 1;
            unset($entry);
            return [true, "{$item['name']} adicionado ao carrinho (oferta relâmpago)."];
        }
    }
    unset($entry);

    $cart[] = [
        'key'       => $key,
        'kind'      => 'pokemon',
        'pokeId'    => $item['id'],
        'role'      => 'legendary',
        'region'    => $item['region'],
        'name'      => "{$item['name']} ({$item['stage']})",
        'price'     => $item['price'],
        'img'       => $item['img'],
        'qty'       => 1,
        'flash'     => true,
        'flashSlot' => $item['slotKey'],
    ];
    return [true, "{$item['name']} adicionado ao carrinho (oferta relâmpago)."];
}

/**
 * Remove do carrinho ofertas relâmpago expiradas/esgotadas e ajusta quantidades acima do estoque.
 * Retorna a lista de avisos (vazia se nada mudou).
 */
function pruneFlashCart(): array {
    $key = getCartStorageKey();
    $cart = $_SESSION['carts'][$key] ?? [];
    $kept = [];
    $notes = [];

    foreach ($cart as $e) {
        if (!empty($e['flash'])) {
            $item = findFlashItem((string) ($e['pokeId'] ?? ''));
            if (!$item || $item['slotKey'] !== ($e['flashSlot'] ?? '')) {
                $notes[] = "{$e['name']}: oferta relâmpago encerrada";
                continue;
            }
            $rem = flashRemaining($item);
            if ($rem < 1) {
                $notes[] = "{$e['name']}: esgotado";
                continue;
            }
            if ($e['qty'] > $rem) {
                $e['qty'] = $rem;
                $notes[] = "{$e['name']}: quantidade ajustada ao estoque ({$rem})";
            }
        }
        $kept[] = $e;
    }

    if ($notes) {
        $_SESSION['carts'][$key] = $kept;
    }
    return $notes;
}
