<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

date_default_timezone_set('America/Sao_Paulo');

require_once __DIR__ . '/../DAO/conexao.php';
require_once __DIR__ . '/market.php';
require_once __DIR__ . '/gacha.php';

function pokeArt(int $id): string {
    return "https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/other/official-artwork/{$id}.png";
}

function itemSprite(string $slug): string {
    return "https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/items/{$slug}.png";
}

function formatPoke(float|int $val): string {
    return '₽ ' . number_format((float) $val, 0, ',', '.');
}

function getGenerationsList(): array {
    return [
        ['id' => 'all', 'label' => 'Todas'],
        ['id' => 1, 'label' => 'Gen 1'],
        ['id' => 2, 'label' => 'Gen 2'],
        ['id' => 3, 'label' => 'Gen 3'],
        ['id' => 4, 'label' => 'Gen 4'],
        ['id' => 5, 'label' => 'Gen 5'],
        ['id' => 6, 'label' => 'Gen 6'],
        ['id' => 7, 'label' => 'Gen 7'],
        ['id' => 8, 'label' => 'Gen 8'],
        ['id' => 9, 'label' => 'Gen 9'],
    ];
}

function getTypeColors(): array {
    return [
        'Planta' => '#22c55e',
        'Fogo' => '#ef4444',
        'Água' => '#3b82f6',
        'Elétrico' => '#eab308',
        'Psíquico' => '#a855f7',
        'Dragão' => '#6366f1',
        'Fantasma' => '#7c3aed',
        'Sombrio' => '#475569',
        'Lutador' => '#ea580c',
        'Fada' => '#d946ef',
        'Aço' => '#94a3b8',
        'Normal' => '#a8a29e',
        'Gelo' => '#38bdf8',
        'Pedra' => '#b45309',
        'Inseto' => '#84cc16',
    ];
}

function getAllEvolutionStoneIds(): array {
    static $ids = null;
    if ($ids !== null) {
        return $ids;
    }
    return $ids = [
        'item-firestone',
        'item-waterstone',
        'item-thunderstone',
        'item-leafstone',
        'item-icestone',
        'item-moonstone',
        'item-sunstone',
        'item-shinystone',
        'item-duskstone',
        'item-dawnstone',
    ];
}

function getBasePokemonCatalog(): array {
    static $cache = null;
    if ($cache !== null) {
        return $cache;
    }
    $raw = [
        // --- GEN 1 ---
        [
            'id' => 'g1-bulbasaur', 'gen' => 1, 'region' => 'Kanto', 'role' => 'starter', 'bestsellerRank' => null, 'newestRank' => null,
            'evolutions' => [
                ['name' => 'Bulbasaur #001', 'stage' => 'Inicial', 'type' => 'Planta', 'color' => '#4ade80', 'price' => 1400, 'img' => pokeArt(1)],
                ['name' => 'Ivysaur #002', 'stage' => 'Estágio 2', 'type' => 'Planta', 'color' => '#16a34a', 'price' => 3100, 'img' => pokeArt(2)],
                ['name' => 'Venusaur #003', 'stage' => 'Final', 'type' => 'Planta', 'color' => '#14532d', 'price' => 7800, 'img' => pokeArt(3)],
            ]
        ],
        [
            'id' => 'g1-charmander', 'gen' => 1, 'region' => 'Kanto', 'role' => 'starter', 'bestsellerRank' => 2, 'newestRank' => null,
            'evolutions' => [
                ['name' => 'Charmander #004', 'stage' => 'Inicial', 'type' => 'Fogo', 'color' => '#fb923c', 'price' => 1500, 'img' => pokeArt(4)],
                ['name' => 'Charmeleon #005', 'stage' => 'Estágio 2', 'type' => 'Fogo', 'color' => '#ef4444', 'price' => 3400, 'img' => pokeArt(5)],
                ['name' => 'Charizard #006', 'stage' => 'Final', 'type' => 'Fogo', 'color' => '#991b1b', 'price' => 8500, 'img' => pokeArt(6)],
            ]
        ],
        [
            'id' => 'g1-squirtle', 'gen' => 1, 'region' => 'Kanto', 'role' => 'starter', 'bestsellerRank' => null, 'newestRank' => null,
            'evolutions' => [
                ['name' => 'Squirtle #007', 'stage' => 'Inicial', 'type' => 'Água', 'color' => '#60a5fa', 'price' => 1450, 'img' => pokeArt(7)],
                ['name' => 'Wartortle #008', 'stage' => 'Estágio 2', 'type' => 'Água', 'color' => '#2563eb', 'price' => 3200, 'img' => pokeArt(8)],
                ['name' => 'Blastoise #009', 'stage' => 'Final', 'type' => 'Água', 'color' => '#1e3a8a', 'price' => 8100, 'img' => pokeArt(9)],
            ]
        ],
        [
            'id' => 'g1-eevee', 'gen' => 1, 'region' => 'Kanto', 'role' => 'iconic', 'bestsellerRank' => null, 'newestRank' => null,
            'evolutions' => [
                ['name' => 'Eevee #133', 'stage' => 'Base', 'type' => 'Normal', 'color' => '#d6a26f', 'price' => 2100, 'img' => pokeArt(133)],
                ['name' => 'Vaporeon #134', 'stage' => 'Water Stone', 'type' => 'Água', 'color' => '#3b82f6', 'price' => 5200, 'img' => pokeArt(134)],
                ['name' => 'Jolteon #135', 'stage' => 'Thunder Stone', 'type' => 'Elétrico', 'color' => '#eab308', 'price' => 5200, 'img' => pokeArt(135)],
                ['name' => 'Flareon #136', 'stage' => 'Fire Stone', 'type' => 'Fogo', 'color' => '#ef4444', 'price' => 5200, 'img' => pokeArt(136)],
                ['name' => 'Leafeon #470', 'stage' => 'Leaf Stone', 'type' => 'Planta', 'color' => '#22c55e', 'price' => 5500, 'img' => pokeArt(470)],
                ['name' => 'Glaceon #471', 'stage' => 'Ice Stone', 'type' => 'Gelo', 'color' => '#38bdf8', 'price' => 5500, 'img' => pokeArt(471)],
            ]
        ],
        [
            'id' => 'g1-pikachu', 'gen' => 1, 'region' => 'Kanto', 'role' => 'iconic', 'bestsellerRank' => 1, 'newestRank' => null,
            'evolutions' => [
                ['name' => 'Pichu #172', 'stage' => 'Base', 'type' => 'Elétrico', 'color' => '#fef08a', 'price' => 1100, 'img' => pokeArt(172)],
                ['name' => 'Pikachu #025', 'stage' => 'Clássico', 'type' => 'Elétrico', 'color' => '#eab308', 'price' => 2200, 'img' => pokeArt(25)],
                ['name' => 'Raichu #026', 'stage' => 'Final', 'type' => 'Elétrico', 'color' => '#ea580c', 'price' => 4600, 'img' => pokeArt(26)],
            ]
        ],
        [
            'id' => 'g1-mewtwo', 'gen' => 1, 'region' => 'Kanto', 'role' => 'iconic', 'bestsellerRank' => null, 'newestRank' => null,
            'evolutions' => [['name' => 'Mewtwo #150', 'stage' => 'Lendário', 'type' => 'Psíquico', 'color' => '#c084fc', 'price' => 25000, 'img' => pokeArt(150)]]
        ],
        [
            'id' => 'g1-gengar', 'gen' => 1, 'region' => 'Kanto', 'role' => 'iconic', 'bestsellerRank' => null, 'newestRank' => null,
            'evolutions' => [
                ['name' => 'Gastly #092', 'stage' => 'Estágio 1', 'type' => 'Fantasma', 'color' => '#a855f7', 'price' => 1800, 'img' => pokeArt(92)],
                ['name' => 'Haunter #093', 'stage' => 'Estágio 2', 'type' => 'Fantasma', 'color' => '#7e22ce', 'price' => 3400, 'img' => pokeArt(93)],
                ['name' => 'Gengar #094', 'stage' => 'Final', 'type' => 'Fantasma', 'color' => '#4c1d95', 'price' => 6200, 'img' => pokeArt(94)],
            ]
        ],
        [
            'id' => 'g1-dragonite', 'gen' => 1, 'region' => 'Kanto', 'role' => 'iconic', 'bestsellerRank' => null, 'newestRank' => null,
            'evolutions' => [
                ['name' => 'Dratini #147', 'stage' => 'Estágio 1', 'type' => 'Dragão', 'color' => '#93c5fd', 'price' => 3200, 'img' => pokeArt(147)],
                ['name' => 'Dragonair #148', 'stage' => 'Estágio 2', 'type' => 'Dragão', 'color' => '#3b82f6', 'price' => 5900, 'img' => pokeArt(148)],
                ['name' => 'Dragonite #149', 'stage' => 'Final', 'type' => 'Dragão', 'color' => '#f59e0b', 'price' => 9400, 'img' => pokeArt(149)],
            ]
        ],
        [
            'id' => 'g1-snorlax', 'gen' => 1, 'region' => 'Kanto', 'role' => 'iconic', 'bestsellerRank' => null, 'newestRank' => null,
            'evolutions' => [
                ['name' => 'Munchlax #446', 'stage' => 'Base', 'type' => 'Normal', 'color' => '#38bdf8', 'price' => 1900, 'img' => pokeArt(446)],
                ['name' => 'Snorlax #143', 'stage' => 'Final', 'type' => 'Normal', 'color' => '#1e3a8a', 'price' => 5400, 'img' => pokeArt(143)],
            ]
        ],

        // --- GEN 2 ---
        [
            'id' => 'g2-chikorita', 'gen' => 2, 'region' => 'Johto', 'role' => 'starter', 'bestsellerRank' => null, 'newestRank' => null,
            'evolutions' => [
                ['name' => 'Chikorita #152', 'stage' => 'Inicial', 'type' => 'Planta', 'color' => '#86efac', 'price' => 1350, 'img' => pokeArt(152)],
                ['name' => 'Bayleef #153', 'stage' => 'Estágio 2', 'type' => 'Planta', 'color' => '#4ade80', 'price' => 2900, 'img' => pokeArt(153)],
                ['name' => 'Meganium #154', 'stage' => 'Final', 'type' => 'Planta', 'color' => '#15803d', 'price' => 7200, 'img' => pokeArt(154)],
            ]
        ],
        [
            'id' => 'g2-cyndaquil', 'gen' => 2, 'region' => 'Johto', 'role' => 'starter', 'bestsellerRank' => null, 'newestRank' => null,
            'evolutions' => [
                ['name' => 'Cyndaquil #155', 'stage' => 'Inicial', 'type' => 'Fogo', 'color' => '#fdba74', 'price' => 1450, 'img' => pokeArt(155)],
                ['name' => 'Quilava #156', 'stage' => 'Estágio 2', 'type' => 'Fogo', 'color' => '#f97316', 'price' => 3200, 'img' => pokeArt(156)],
                ['name' => 'Typhlosion #157', 'stage' => 'Final', 'type' => 'Fogo', 'color' => '#b91c1c', 'price' => 7900, 'img' => pokeArt(157)],
            ]
        ],
        [
            'id' => 'g2-totodile', 'gen' => 2, 'region' => 'Johto', 'role' => 'starter', 'bestsellerRank' => null, 'newestRank' => null,
            'evolutions' => [
                ['name' => 'Totodile #158', 'stage' => 'Inicial', 'type' => 'Água', 'color' => '#7dd3fc', 'price' => 1450, 'img' => pokeArt(158)],
                ['name' => 'Croconaw #159', 'stage' => 'Estágio 2', 'type' => 'Água', 'color' => '#0284c7', 'price' => 3150, 'img' => pokeArt(159)],
                ['name' => 'Feraligatr #160', 'stage' => 'Final', 'type' => 'Água', 'color' => '#1d4ed8', 'price' => 7850, 'img' => pokeArt(160)],
            ]
        ],
        [
            'id' => 'g2-lugia', 'gen' => 2, 'region' => 'Johto', 'role' => 'iconic', 'bestsellerRank' => null, 'newestRank' => null,
            'evolutions' => [['name' => 'Lugia #249', 'stage' => 'Lendário', 'type' => 'Psíquico', 'color' => '#e2e8f0', 'price' => 22000, 'img' => pokeArt(249)]]
        ],
        [
            'id' => 'g2-hooh', 'gen' => 2, 'region' => 'Johto', 'role' => 'iconic', 'bestsellerRank' => null, 'newestRank' => null,
            'evolutions' => [['name' => 'Ho-Oh #250', 'stage' => 'Lendário', 'type' => 'Fogo', 'color' => '#ef4444', 'price' => 22500, 'img' => pokeArt(250)]]
        ],
        [
            'id' => 'g2-tyranitar', 'gen' => 2, 'region' => 'Johto', 'role' => 'iconic', 'bestsellerRank' => null, 'newestRank' => null,
            'evolutions' => [
                ['name' => 'Larvitar #246', 'stage' => 'Estágio 1', 'type' => 'Pedra', 'color' => '#84cc16', 'price' => 3100, 'img' => pokeArt(246)],
                ['name' => 'Pupitar #247', 'stage' => 'Estágio 2', 'type' => 'Pedra', 'color' => '#64748b', 'price' => 5600, 'img' => pokeArt(247)],
                ['name' => 'Tyranitar #248', 'stage' => 'Final', 'type' => 'Sombrio', 'color' => '#3f6212', 'price' => 9600, 'img' => pokeArt(248)],
            ]
        ],
        [
            'id' => 'g2-umbreon', 'gen' => 2, 'region' => 'Johto', 'role' => 'iconic', 'bestsellerRank' => null, 'newestRank' => null,
            'evolutions' => [['name' => 'Umbreon #197', 'stage' => 'Noturno', 'type' => 'Sombrio', 'color' => '#facc15', 'price' => 5400, 'img' => pokeArt(197)]]
        ],
        [
            'id' => 'g2-espeon', 'gen' => 2, 'region' => 'Johto', 'role' => 'iconic', 'bestsellerRank' => null, 'newestRank' => null,
            'evolutions' => [['name' => 'Espeon #196', 'stage' => 'Solar', 'type' => 'Psíquico', 'color' => '#d946ef', 'price' => 5400, 'img' => pokeArt(196)]]
        ],

        // --- GEN 3 ---
        [
            'id' => 'g3-treecko', 'gen' => 3, 'region' => 'Hoenn', 'role' => 'starter', 'bestsellerRank' => null, 'newestRank' => null,
            'evolutions' => [
                ['name' => 'Treecko #252', 'stage' => 'Inicial', 'type' => 'Planta', 'color' => '#4ade80', 'price' => 1500, 'img' => pokeArt(252)],
                ['name' => 'Grovyle #253', 'stage' => 'Estágio 2', 'type' => 'Planta', 'color' => '#16a34a', 'price' => 3300, 'img' => pokeArt(253)],
                ['name' => 'Sceptile #254', 'stage' => 'Final', 'type' => 'Planta', 'color' => '#15803d', 'price' => 8200, 'img' => pokeArt(254)],
            ]
        ],
        [
            'id' => 'g3-torchic', 'gen' => 3, 'region' => 'Hoenn', 'role' => 'starter', 'bestsellerRank' => null, 'newestRank' => null,
            'evolutions' => [
                ['name' => 'Torchic #255', 'stage' => 'Inicial', 'type' => 'Fogo', 'color' => '#fb923c', 'price' => 1500, 'img' => pokeArt(255)],
                ['name' => 'Combusken #256', 'stage' => 'Estágio 2', 'type' => 'Fogo', 'color' => '#ea580c', 'price' => 3400, 'img' => pokeArt(256)],
                ['name' => 'Blaziken #257', 'stage' => 'Final', 'type' => 'Fogo', 'color' => '#dc2626', 'price' => 8400, 'img' => pokeArt(257)],
            ]
        ],
        [
            'id' => 'g3-mudkip', 'gen' => 3, 'region' => 'Hoenn', 'role' => 'starter', 'bestsellerRank' => null, 'newestRank' => null,
            'evolutions' => [
                ['name' => 'Mudkip #258', 'stage' => 'Inicial', 'type' => 'Água', 'color' => '#38bdf8', 'price' => 1550, 'img' => pokeArt(258)],
                ['name' => 'Marshtomp #259', 'stage' => 'Estágio 2', 'type' => 'Água', 'color' => '#0284c7', 'price' => 3350, 'img' => pokeArt(259)],
                ['name' => 'Swampert #260', 'stage' => 'Final', 'type' => 'Água', 'color' => '#1e40af', 'price' => 8300, 'img' => pokeArt(260)],
            ]
        ],
        [
            'id' => 'g3-rayquaza', 'gen' => 3, 'region' => 'Hoenn', 'role' => 'iconic', 'bestsellerRank' => null, 'newestRank' => null,
            'evolutions' => [['name' => 'Rayquaza #384', 'stage' => 'Lendário', 'type' => 'Dragão', 'color' => '#10b981', 'price' => 24500, 'img' => pokeArt(384)]]
        ],
        [
            'id' => 'g3-kyogre', 'gen' => 3, 'region' => 'Hoenn', 'role' => 'iconic', 'bestsellerRank' => null, 'newestRank' => null,
            'evolutions' => [['name' => 'Kyogre #382', 'stage' => 'Lendário', 'type' => 'Água', 'color' => '#2563eb', 'price' => 23500, 'img' => pokeArt(382)]]
        ],
        [
            'id' => 'g3-groudon', 'gen' => 3, 'region' => 'Hoenn', 'role' => 'iconic', 'bestsellerRank' => null, 'newestRank' => null,
            'evolutions' => [['name' => 'Groudon #383', 'stage' => 'Lendário', 'type' => 'Pedra', 'color' => '#dc2626', 'price' => 23500, 'img' => pokeArt(383)]]
        ],
        [
            'id' => 'g3-gardevoir', 'gen' => 3, 'region' => 'Hoenn', 'role' => 'iconic', 'bestsellerRank' => null, 'newestRank' => null,
            'evolutions' => [
                ['name' => 'Ralts #280', 'stage' => 'Estágio 1', 'type' => 'Psíquico', 'color' => '#86efac', 'price' => 1700, 'img' => pokeArt(280)],
                ['name' => 'Kirlia #281', 'stage' => 'Estágio 2', 'type' => 'Psíquico', 'color' => '#4ade80', 'price' => 3400, 'img' => pokeArt(281)],
                ['name' => 'Gardevoir #282', 'stage' => 'Final', 'type' => 'Psíquico', 'color' => '#d946ef', 'price' => 6800, 'img' => pokeArt(282)],
            ]
        ],
        [
            'id' => 'g3-metagross', 'gen' => 3, 'region' => 'Hoenn', 'role' => 'iconic', 'bestsellerRank' => null, 'newestRank' => null,
            'evolutions' => [
                ['name' => 'Beldum #374', 'stage' => 'Estágio 1', 'type' => 'Aço', 'color' => '#93c5fd', 'price' => 3000, 'img' => pokeArt(374)],
                ['name' => 'Metang #375', 'stage' => 'Estágio 2', 'type' => 'Aço', 'color' => '#60a5fa', 'price' => 5800, 'img' => pokeArt(375)],
                ['name' => 'Metagross #376', 'stage' => 'Final', 'type' => 'Aço', 'color' => '#1d4ed8', 'price' => 9500, 'img' => pokeArt(376)],
            ]
        ],

        // --- GEN 4 ---
        [
            'id' => 'g4-turtwig', 'gen' => 4, 'region' => 'Sinnoh', 'role' => 'starter', 'bestsellerRank' => null, 'newestRank' => null,
            'evolutions' => [
                ['name' => 'Turtwig #387', 'stage' => 'Inicial', 'type' => 'Planta', 'color' => '#4ade80', 'price' => 1450, 'img' => pokeArt(387)],
                ['name' => 'Grotle #388', 'stage' => 'Estágio 2', 'type' => 'Planta', 'color' => '#22c55e', 'price' => 3100, 'img' => pokeArt(388)],
                ['name' => 'Torterra #389', 'stage' => 'Final', 'type' => 'Planta', 'color' => '#166534', 'price' => 7900, 'img' => pokeArt(389)],
            ]
        ],
        [
            'id' => 'g4-chimchar', 'gen' => 4, 'region' => 'Sinnoh', 'role' => 'starter', 'bestsellerRank' => null, 'newestRank' => null,
            'evolutions' => [
                ['name' => 'Chimchar #390', 'stage' => 'Inicial', 'type' => 'Fogo', 'color' => '#fb923c', 'price' => 1500, 'img' => pokeArt(390)],
                ['name' => 'Monferno #391', 'stage' => 'Estágio 2', 'type' => 'Fogo', 'color' => '#f97316', 'price' => 3350, 'img' => pokeArt(391)],
                ['name' => 'Infernape #392', 'stage' => 'Final', 'type' => 'Fogo', 'color' => '#dc2626', 'price' => 8300, 'img' => pokeArt(392)],
            ]
        ],
        [
            'id' => 'g4-piplup', 'gen' => 4, 'region' => 'Sinnoh', 'role' => 'starter', 'bestsellerRank' => null, 'newestRank' => null,
            'evolutions' => [
                ['name' => 'Piplup #393', 'stage' => 'Inicial', 'type' => 'Água', 'color' => '#7dd3fc', 'price' => 1500, 'img' => pokeArt(393)],
                ['name' => 'Prinplup #394', 'stage' => 'Estágio 2', 'type' => 'Água', 'color' => '#0284c7', 'price' => 3250, 'img' => pokeArt(394)],
                ['name' => 'Empoleon #395', 'stage' => 'Final', 'type' => 'Água', 'color' => '#1e3a8a', 'price' => 8100, 'img' => pokeArt(395)],
            ]
        ],
        [
            'id' => 'g4-lucario', 'gen' => 4, 'region' => 'Sinnoh', 'role' => 'iconic', 'bestsellerRank' => 3, 'newestRank' => null,
            'evolutions' => [
                ['name' => 'Riolu #447', 'stage' => 'Base', 'type' => 'Lutador', 'color' => '#60a5fa', 'price' => 2800, 'img' => pokeArt(447)],
                ['name' => 'Lucario #448', 'stage' => 'Final', 'type' => 'Lutador', 'color' => '#2563eb', 'price' => 7400, 'img' => pokeArt(448)],
            ]
        ],
        [
            'id' => 'g4-garchomp', 'gen' => 4, 'region' => 'Sinnoh', 'role' => 'iconic', 'bestsellerRank' => null, 'newestRank' => null,
            'evolutions' => [
                ['name' => 'Gible #443', 'stage' => 'Estágio 1', 'type' => 'Dragão', 'color' => '#60a5fa', 'price' => 3200, 'img' => pokeArt(443)],
                ['name' => 'Gabite #444', 'stage' => 'Estágio 2', 'type' => 'Dragão', 'color' => '#3b82f6', 'price' => 6100, 'img' => pokeArt(444)],
                ['name' => 'Garchomp #445', 'stage' => 'Final', 'type' => 'Dragão', 'color' => '#1e3a8a', 'price' => 9900, 'img' => pokeArt(445)],
            ]
        ],
        [
            'id' => 'g4-arceus', 'gen' => 4, 'region' => 'Sinnoh', 'role' => 'iconic', 'bestsellerRank' => null, 'newestRank' => null,
            'evolutions' => [['name' => 'Arceus #493', 'stage' => 'Mítico', 'type' => 'Normal', 'color' => '#fef08a', 'price' => 29900, 'img' => pokeArt(493)]]
        ],
        [
            'id' => 'g4-darkrai', 'gen' => 4, 'region' => 'Sinnoh', 'role' => 'iconic', 'bestsellerRank' => null, 'newestRank' => null,
            'evolutions' => [['name' => 'Darkrai #491', 'stage' => 'Mítico', 'type' => 'Sombrio', 'color' => '#334155', 'price' => 19500, 'img' => pokeArt(491)]]
        ],
        [
            'id' => 'g4-luxray', 'gen' => 4, 'region' => 'Sinnoh', 'role' => 'iconic', 'bestsellerRank' => null, 'newestRank' => null,
            'evolutions' => [
                ['name' => 'Shinx #403', 'stage' => 'Estágio 1', 'type' => 'Elétrico', 'color' => '#7dd3fc', 'price' => 1400, 'img' => pokeArt(403)],
                ['name' => 'Luxio #404', 'stage' => 'Estágio 2', 'type' => 'Elétrico', 'color' => '#38bdf8', 'price' => 3100, 'img' => pokeArt(404)],
                ['name' => 'Luxray #405', 'stage' => 'Final', 'type' => 'Elétrico', 'color' => '#1e293b', 'price' => 6400, 'img' => pokeArt(405)],
            ]
        ],

        // --- GEN 5 ---
        [
            'id' => 'g5-snivy', 'gen' => 5, 'region' => 'Unova', 'role' => 'starter', 'bestsellerRank' => null, 'newestRank' => null,
            'evolutions' => [
                ['name' => 'Snivy #495', 'stage' => 'Inicial', 'type' => 'Planta', 'color' => '#4ade80', 'price' => 1450, 'img' => pokeArt(495)],
                ['name' => 'Servine #496', 'stage' => 'Estágio 2', 'type' => 'Planta', 'color' => '#22c55e', 'price' => 3100, 'img' => pokeArt(496)],
                ['name' => 'Serperior #497', 'stage' => 'Final', 'type' => 'Planta', 'color' => '#15803d', 'price' => 7800, 'img' => pokeArt(497)],
            ]
        ],
        [
            'id' => 'g5-tepig', 'gen' => 5, 'region' => 'Unova', 'role' => 'starter', 'bestsellerRank' => null, 'newestRank' => null,
            'evolutions' => [
                ['name' => 'Tepig #498', 'stage' => 'Inicial', 'type' => 'Fogo', 'color' => '#fb923c', 'price' => 1400, 'img' => pokeArt(498)],
                ['name' => 'Pignite #499', 'stage' => 'Estágio 2', 'type' => 'Fogo', 'color' => '#ea580c', 'price' => 3000, 'img' => pokeArt(499)],
                ['name' => 'Emboar #500', 'stage' => 'Final', 'type' => 'Fogo', 'color' => '#b91c1c', 'price' => 7600, 'img' => pokeArt(500)],
            ]
        ],
        [
            'id' => 'g5-oshawott', 'gen' => 5, 'region' => 'Unova', 'role' => 'starter', 'bestsellerRank' => null, 'newestRank' => null,
            'evolutions' => [
                ['name' => 'Oshawott #501', 'stage' => 'Inicial', 'type' => 'Água', 'color' => '#7dd3fc', 'price' => 1450, 'img' => pokeArt(501)],
                ['name' => 'Dewott #502', 'stage' => 'Estágio 2', 'type' => 'Água', 'color' => '#0284c7', 'price' => 3150, 'img' => pokeArt(502)],
                ['name' => 'Samurott #503', 'stage' => 'Final', 'type' => 'Água', 'color' => '#1e3a8a', 'price' => 7850, 'img' => pokeArt(503)],
            ]
        ],
        [
            'id' => 'g5-zoroark', 'gen' => 5, 'region' => 'Unova', 'role' => 'iconic', 'bestsellerRank' => null, 'newestRank' => null,
            'evolutions' => [
                ['name' => 'Zorua #570', 'stage' => 'Base', 'type' => 'Sombrio', 'color' => '#64748b', 'price' => 2400, 'img' => pokeArt(570)],
                ['name' => 'Zoroark #571', 'stage' => 'Final', 'type' => 'Sombrio', 'color' => '#dc2626', 'price' => 6500, 'img' => pokeArt(571)],
            ]
        ],
        [
            'id' => 'g5-zekrom', 'gen' => 5, 'region' => 'Unova', 'role' => 'iconic', 'bestsellerRank' => null, 'newestRank' => null,
            'evolutions' => [['name' => 'Zekrom #644', 'stage' => 'Lendário', 'type' => 'Dragão', 'color' => '#334155', 'price' => 21500, 'img' => pokeArt(644)]]
        ],
        [
            'id' => 'g5-reshiram', 'gen' => 5, 'region' => 'Unova', 'role' => 'iconic', 'bestsellerRank' => null, 'newestRank' => null,
            'evolutions' => [['name' => 'Reshiram #643', 'stage' => 'Lendário', 'type' => 'Dragão', 'color' => '#f8fafc', 'price' => 21500, 'img' => pokeArt(643)]]
        ],
        [
            'id' => 'g5-hydreigon', 'gen' => 5, 'region' => 'Unova', 'role' => 'iconic', 'bestsellerRank' => null, 'newestRank' => null,
            'evolutions' => [
                ['name' => 'Deino #633', 'stage' => 'Estágio 1', 'type' => 'Sombrio', 'color' => '#6366f1', 'price' => 3100, 'img' => pokeArt(633)],
                ['name' => 'Zweilous #634', 'stage' => 'Estágio 2', 'type' => 'Sombrio', 'color' => '#4f46e5', 'price' => 5900, 'img' => pokeArt(634)],
                ['name' => 'Hydreigon #635', 'stage' => 'Final', 'type' => 'Sombrio', 'color' => '#312e81', 'price' => 9400, 'img' => pokeArt(635)],
            ]
        ],
        [
            'id' => 'g5-volcarona', 'gen' => 5, 'region' => 'Unova', 'role' => 'iconic', 'bestsellerRank' => null, 'newestRank' => null,
            'evolutions' => [
                ['name' => 'Larvesta #636', 'stage' => 'Base', 'type' => 'Inseto', 'color' => '#fdba74', 'price' => 2900, 'img' => pokeArt(636)],
                ['name' => 'Volcarona #637', 'stage' => 'Final', 'type' => 'Fogo', 'color' => '#f97316', 'price' => 7700, 'img' => pokeArt(637)],
            ]
        ],

        // --- GEN 6 ---
        [
            'id' => 'g6-chespin', 'gen' => 6, 'region' => 'Kalos', 'role' => 'starter', 'bestsellerRank' => null, 'newestRank' => null,
            'evolutions' => [
                ['name' => 'Chespin #650', 'stage' => 'Inicial', 'type' => 'Planta', 'color' => '#4ade80', 'price' => 1400, 'img' => pokeArt(650)],
                ['name' => 'Quilladin #651', 'stage' => 'Estágio 2', 'type' => 'Planta', 'color' => '#22c55e', 'price' => 3000, 'img' => pokeArt(651)],
                ['name' => 'Chesnaught #652', 'stage' => 'Final', 'type' => 'Planta', 'color' => '#166534', 'price' => 7600, 'img' => pokeArt(652)],
            ]
        ],
        [
            'id' => 'g6-fennekin', 'gen' => 6, 'region' => 'Kalos', 'role' => 'starter', 'bestsellerRank' => null, 'newestRank' => null,
            'evolutions' => [
                ['name' => 'Fennekin #653', 'stage' => 'Inicial', 'type' => 'Fogo', 'color' => '#fb923c', 'price' => 1500, 'img' => pokeArt(653)],
                ['name' => 'Braixen #654', 'stage' => 'Estágio 2', 'type' => 'Fogo', 'color' => '#f97316', 'price' => 3300, 'img' => pokeArt(654)],
                ['name' => 'Delphox #655', 'stage' => 'Final', 'type' => 'Fogo', 'color' => '#b91c1c', 'price' => 7900, 'img' => pokeArt(655)],
            ]
        ],
        [
            'id' => 'g6-froakie', 'gen' => 6, 'region' => 'Kalos', 'role' => 'starter', 'bestsellerRank' => null, 'newestRank' => null,
            'evolutions' => [
                ['name' => 'Froakie #656', 'stage' => 'Inicial', 'type' => 'Água', 'color' => '#7dd3fc', 'price' => 1600, 'img' => pokeArt(656)],
                ['name' => 'Frogadier #657', 'stage' => 'Estágio 2', 'type' => 'Água', 'color' => '#0284c7', 'price' => 3600, 'img' => pokeArt(657)],
                ['name' => 'Greninja #658', 'stage' => 'Final', 'type' => 'Água', 'color' => '#1e3a8a', 'price' => 8900, 'img' => pokeArt(658)],
            ]
        ],
        [
            'id' => 'g6-sylveon', 'gen' => 6, 'region' => 'Kalos', 'role' => 'iconic', 'bestsellerRank' => null, 'newestRank' => null,
            'evolutions' => [['name' => 'Sylveon #700', 'stage' => 'Evolução', 'type' => 'Fada', 'color' => '#d946ef', 'price' => 5900, 'img' => pokeArt(700)]]
        ],
        [
            'id' => 'g6-xerneas', 'gen' => 6, 'region' => 'Kalos', 'role' => 'iconic', 'bestsellerRank' => null, 'newestRank' => null,
            'evolutions' => [['name' => 'Xerneas #716', 'stage' => 'Lendário', 'type' => 'Fada', 'color' => '#38bdf8', 'price' => 21000, 'img' => pokeArt(716)]]
        ],
        [
            'id' => 'g6-yveltal', 'gen' => 6, 'region' => 'Kalos', 'role' => 'iconic', 'bestsellerRank' => null, 'newestRank' => null,
            'evolutions' => [['name' => 'Yveltal #717', 'stage' => 'Lendário', 'type' => 'Sombrio', 'color' => '#dc2626', 'price' => 21000, 'img' => pokeArt(717)]]
        ],
        [
            'id' => 'g6-aegislash', 'gen' => 6, 'region' => 'Kalos', 'role' => 'iconic', 'bestsellerRank' => null, 'newestRank' => null,
            'evolutions' => [
                ['name' => 'Honedge #679', 'stage' => 'Estágio 1', 'type' => 'Aço', 'color' => '#94a3b8', 'price' => 2100, 'img' => pokeArt(679)],
                ['name' => 'Doublade #680', 'stage' => 'Estágio 2', 'type' => 'Aço', 'color' => '#d946ef', 'price' => 4200, 'img' => pokeArt(680)],
                ['name' => 'Aegislash #681', 'stage' => 'Final', 'type' => 'Aço', 'color' => '#eab308', 'price' => 7500, 'img' => pokeArt(681)],
            ]
        ],
        [
            'id' => 'g6-goodra', 'gen' => 6, 'region' => 'Kalos', 'role' => 'iconic', 'bestsellerRank' => null, 'newestRank' => null,
            'evolutions' => [
                ['name' => 'Goomy #704', 'stage' => 'Estágio 1', 'type' => 'Dragão', 'color' => '#c084fc', 'price' => 2600, 'img' => pokeArt(704)],
                ['name' => 'Sliggoo #705', 'stage' => 'Estágio 2', 'type' => 'Dragão', 'color' => '#a855f7', 'price' => 5100, 'img' => pokeArt(705)],
                ['name' => 'Goodra #706', 'stage' => 'Final', 'type' => 'Dragão', 'color' => '#7e22ce', 'price' => 8800, 'img' => pokeArt(706)],
            ]
        ],

        // --- GEN 7 ---
        [
            'id' => 'g7-rowlet', 'gen' => 7, 'region' => 'Alola', 'role' => 'starter', 'bestsellerRank' => null, 'newestRank' => null,
            'evolutions' => [
                ['name' => 'Rowlet #722', 'stage' => 'Inicial', 'type' => 'Planta', 'color' => '#86efac', 'price' => 1550, 'img' => pokeArt(722)],
                ['name' => 'Dartrix #723', 'stage' => 'Estágio 2', 'type' => 'Planta', 'color' => '#22c55e', 'price' => 3300, 'img' => pokeArt(723)],
                ['name' => 'Decidueye #724', 'stage' => 'Final', 'type' => 'Planta', 'color' => '#14532d', 'price' => 8200, 'img' => pokeArt(724)],
            ]
        ],
        [
            'id' => 'g7-litten', 'gen' => 7, 'region' => 'Alola', 'role' => 'starter', 'bestsellerRank' => null, 'newestRank' => null,
            'evolutions' => [
                ['name' => 'Litten #725', 'stage' => 'Inicial', 'type' => 'Fogo', 'color' => '#f87171', 'price' => 1500, 'img' => pokeArt(725)],
                ['name' => 'Torracat #726', 'stage' => 'Estágio 2', 'type' => 'Fogo', 'color' => '#ef4444', 'price' => 3250, 'img' => pokeArt(726)],
                ['name' => 'Incineroar #727', 'stage' => 'Final', 'type' => 'Fogo', 'color' => '#991b1b', 'price' => 8100, 'img' => pokeArt(727)],
            ]
        ],
        [
            'id' => 'g7-popplio', 'gen' => 7, 'region' => 'Alola', 'role' => 'starter', 'bestsellerRank' => null, 'newestRank' => null,
            'evolutions' => [
                ['name' => 'Popplio #728', 'stage' => 'Inicial', 'type' => 'Água', 'color' => '#7dd3fc', 'price' => 1450, 'img' => pokeArt(728)],
                ['name' => 'Brionne #729', 'stage' => 'Estágio 2', 'type' => 'Água', 'color' => '#38bdf8', 'price' => 3150, 'img' => pokeArt(729)],
                ['name' => 'Primarina #730', 'stage' => 'Final', 'type' => 'Água', 'color' => '#2563eb', 'price' => 7950, 'img' => pokeArt(730)],
            ]
        ],
        [
            'id' => 'g7-mimikyu', 'gen' => 7, 'region' => 'Alola', 'role' => 'iconic', 'bestsellerRank' => null, 'newestRank' => null,
            'evolutions' => [['name' => 'Mimikyu #778', 'stage' => 'Único', 'type' => 'Fantasma', 'color' => '#fef08a', 'price' => 6100, 'img' => pokeArt(778)]]
        ],
        [
            'id' => 'g7-solgaleo', 'gen' => 7, 'region' => 'Alola', 'role' => 'iconic', 'bestsellerRank' => null, 'newestRank' => null,
            'evolutions' => [['name' => 'Solgaleo #791', 'stage' => 'Lendário', 'type' => 'Psíquico', 'color' => '#f59e0b', 'price' => 22000, 'img' => pokeArt(791)]]
        ],
        [
            'id' => 'g7-lunala', 'gen' => 7, 'region' => 'Alola', 'role' => 'iconic', 'bestsellerRank' => null, 'newestRank' => null,
            'evolutions' => [['name' => 'Lunala #792', 'stage' => 'Lendário', 'type' => 'Psíquico', 'color' => '#7e22ce', 'price' => 22000, 'img' => pokeArt(792)]]
        ],
        [
            'id' => 'g7-lycanroc', 'gen' => 7, 'region' => 'Alola', 'role' => 'iconic', 'bestsellerRank' => null, 'newestRank' => null,
            'evolutions' => [
                ['name' => 'Rockruff #744', 'stage' => 'Base', 'type' => 'Pedra', 'color' => '#d6a26f', 'price' => 1900, 'img' => pokeArt(744)],
                ['name' => 'Lycanroc #745', 'stage' => 'Final', 'type' => 'Pedra', 'color' => '#ea580c', 'price' => 5400, 'img' => pokeArt(745)],
            ]
        ],
        [
            'id' => 'g7-kommoo', 'gen' => 7, 'region' => 'Alola', 'role' => 'iconic', 'bestsellerRank' => null, 'newestRank' => null,
            'evolutions' => [
                ['name' => 'Jangmo-o #782', 'stage' => 'Estágio 1', 'type' => 'Dragão', 'color' => '#cbd5e1', 'price' => 2900, 'img' => pokeArt(782)],
                ['name' => 'Hakamo-o #783', 'stage' => 'Estágio 2', 'type' => 'Dragão', 'color' => '#facc15', 'price' => 5500, 'img' => pokeArt(783)],
                ['name' => 'Kommo-o #784', 'stage' => 'Final', 'type' => 'Dragão', 'color' => '#ea580c', 'price' => 9100, 'img' => pokeArt(784)],
            ]
        ],

        // --- GEN 8 ---
        [
            'id' => 'g8-grookey', 'gen' => 8, 'region' => 'Galar', 'role' => 'starter', 'bestsellerRank' => null, 'newestRank' => null,
            'evolutions' => [
                ['name' => 'Grookey #810', 'stage' => 'Inicial', 'type' => 'Planta', 'color' => '#4ade80', 'price' => 1450, 'img' => pokeArt(810)],
                ['name' => 'Thwackey #811', 'stage' => 'Estágio 2', 'type' => 'Planta', 'color' => '#22c55e', 'price' => 3100, 'img' => pokeArt(811)],
                ['name' => 'Rillaboom #812', 'stage' => 'Final', 'type' => 'Planta', 'color' => '#15803d', 'price' => 7900, 'img' => pokeArt(812)],
            ]
        ],
        [
            'id' => 'g8-scorbunny', 'gen' => 8, 'region' => 'Galar', 'role' => 'starter', 'bestsellerRank' => null, 'newestRank' => null,
            'evolutions' => [
                ['name' => 'Scorbunny #813', 'stage' => 'Inicial', 'type' => 'Fogo', 'color' => '#fb923c', 'price' => 1550, 'img' => pokeArt(813)],
                ['name' => 'Raboot #814', 'stage' => 'Estágio 2', 'type' => 'Fogo', 'color' => '#f97316', 'price' => 3350, 'img' => pokeArt(814)],
                ['name' => 'Cinderace #815', 'stage' => 'Final', 'type' => 'Fogo', 'color' => '#dc2626', 'price' => 8400, 'img' => pokeArt(815)],
            ]
        ],
        [
            'id' => 'g8-sobble', 'gen' => 8, 'region' => 'Galar', 'role' => 'starter', 'bestsellerRank' => null, 'newestRank' => null,
            'evolutions' => [
                ['name' => 'Sobble #816', 'stage' => 'Inicial', 'type' => 'Água', 'color' => '#7dd3fc', 'price' => 1450, 'img' => pokeArt(816)],
                ['name' => 'Drizzile #817', 'stage' => 'Estágio 2', 'type' => 'Água', 'color' => '#0284c7', 'price' => 3150, 'img' => pokeArt(817)],
                ['name' => 'Inteleon #818', 'stage' => 'Final', 'type' => 'Água', 'color' => '#1d4ed8', 'price' => 7950, 'img' => pokeArt(818)],
            ]
        ],
        [
            'id' => 'g8-zacian', 'gen' => 8, 'region' => 'Galar', 'role' => 'iconic', 'bestsellerRank' => null, 'newestRank' => null,
            'evolutions' => [['name' => 'Zacian #888', 'stage' => 'Lendário', 'type' => 'Fada', 'color' => '#38bdf8', 'price' => 24000, 'img' => pokeArt(888)]]
        ],
        [
            'id' => 'g8-zamazenta', 'gen' => 8, 'region' => 'Galar', 'role' => 'iconic', 'bestsellerRank' => null, 'newestRank' => null,
            'evolutions' => [['name' => 'Zamazenta #889', 'stage' => 'Lendário', 'type' => 'Lutador', 'color' => '#a855f7', 'price' => 23500, 'img' => pokeArt(889)]]
        ],
        [
            'id' => 'g8-dragapult', 'gen' => 8, 'region' => 'Galar', 'role' => 'iconic', 'bestsellerRank' => null, 'newestRank' => null,
            'evolutions' => [
                ['name' => 'Dreepy #885', 'stage' => 'Estágio 1', 'type' => 'Dragão', 'color' => '#6ee7b7', 'price' => 3100, 'img' => pokeArt(885)],
                ['name' => 'Drakloak #886', 'stage' => 'Estágio 2', 'type' => 'Dragão', 'color' => '#34d399', 'price' => 6000, 'img' => pokeArt(886)],
                ['name' => 'Dragapult #887', 'stage' => 'Final', 'type' => 'Dragão', 'color' => '#ef4444', 'price' => 9600, 'img' => pokeArt(887)],
            ]
        ],
        [
            'id' => 'g8-corviknight', 'gen' => 8, 'region' => 'Galar', 'role' => 'iconic', 'bestsellerRank' => null, 'newestRank' => null,
            'evolutions' => [
                ['name' => 'Rookidee #821', 'stage' => 'Estágio 1', 'type' => 'Aço', 'color' => '#60a5fa', 'price' => 1200, 'img' => pokeArt(821)],
                ['name' => 'Corvisquire #822', 'stage' => 'Estágio 2', 'type' => 'Aço', 'color' => '#3b82f6', 'price' => 2800, 'img' => pokeArt(822)],
                ['name' => 'Corviknight #823', 'stage' => 'Final', 'type' => 'Aço', 'color' => '#334155', 'price' => 6300, 'img' => pokeArt(823)],
            ]
        ],
        [
            'id' => 'g8-toxtricity', 'gen' => 8, 'region' => 'Galar', 'role' => 'iconic', 'bestsellerRank' => null, 'newestRank' => null,
            'evolutions' => [
                ['name' => 'Toxel #848', 'stage' => 'Base', 'type' => 'Elétrico', 'color' => '#c084fc', 'price' => 1900, 'img' => pokeArt(848)],
                ['name' => 'Toxtricity #849', 'stage' => 'Final', 'type' => 'Elétrico', 'color' => '#facc15', 'price' => 5800, 'img' => pokeArt(849)],
            ]
        ],

        // --- GEN 9 ---
        [
            'id' => 'g9-sprigatito', 'gen' => 9, 'region' => 'Paldea', 'role' => 'starter', 'bestsellerRank' => null, 'newestRank' => 3,
            'evolutions' => [
                ['name' => 'Sprigatito #906', 'stage' => 'Inicial', 'type' => 'Planta', 'color' => '#4ade80', 'price' => 1600, 'img' => pokeArt(906)],
                ['name' => 'Floragato #907', 'stage' => 'Estágio 2', 'type' => 'Planta', 'color' => '#22c55e', 'price' => 3500, 'img' => pokeArt(907)],
                ['name' => 'Meowscarada #908', 'stage' => 'Final', 'type' => 'Planta', 'color' => '#15803d', 'price' => 8600, 'img' => pokeArt(908)],
            ]
        ],
        [
            'id' => 'g9-fuecoco', 'gen' => 9, 'region' => 'Paldea', 'role' => 'starter', 'bestsellerRank' => null, 'newestRank' => null,
            'evolutions' => [
                ['name' => 'Fuecoco #909', 'stage' => 'Inicial', 'type' => 'Fogo', 'color' => '#f87171', 'price' => 1550, 'img' => pokeArt(909)],
                ['name' => 'Crocalor #910', 'stage' => 'Estágio 2', 'type' => 'Fogo', 'color' => '#ef4444', 'price' => 3350, 'img' => pokeArt(910)],
                ['name' => 'Skeledirge #911', 'stage' => 'Final', 'type' => 'Fogo', 'color' => '#991b1b', 'price' => 8300, 'img' => pokeArt(911)],
            ]
        ],
        [
            'id' => 'g9-quaxly', 'gen' => 9, 'region' => 'Paldea', 'role' => 'starter', 'bestsellerRank' => null, 'newestRank' => null,
            'evolutions' => [
                ['name' => 'Quaxly #912', 'stage' => 'Inicial', 'type' => 'Água', 'color' => '#7dd3fc', 'price' => 1500, 'img' => pokeArt(912)],
                ['name' => 'Quaxwell #913', 'stage' => 'Estágio 2', 'type' => 'Água', 'color' => '#0284c7', 'price' => 3250, 'img' => pokeArt(913)],
                ['name' => 'Quaquaval #914', 'stage' => 'Final', 'type' => 'Água', 'color' => '#1d4ed8', 'price' => 8100, 'img' => pokeArt(914)],
            ]
        ],
        [
            'id' => 'g9-miraidon', 'gen' => 9, 'region' => 'Paldea', 'role' => 'iconic', 'bestsellerRank' => null, 'newestRank' => 1,
            'evolutions' => [['name' => 'Miraidon #1008', 'stage' => 'Lendário', 'type' => 'Elétrico', 'color' => '#a855f7', 'price' => 24800, 'img' => pokeArt(1008)]]
        ],
        [
            'id' => 'g9-koraidon', 'gen' => 9, 'region' => 'Paldea', 'role' => 'iconic', 'bestsellerRank' => null, 'newestRank' => 2,
            'evolutions' => [['name' => 'Koraidon #1007', 'stage' => 'Lendário', 'type' => 'Lutador', 'color' => '#ef4444', 'price' => 24800, 'img' => pokeArt(1007)]]
        ],
        [
            'id' => 'g9-tinkaton', 'gen' => 9, 'region' => 'Paldea', 'role' => 'iconic', 'bestsellerRank' => null, 'newestRank' => 1,
            'evolutions' => [
                ['name' => 'Tinkatink #957', 'stage' => 'Estágio 1', 'type' => 'Fada', 'color' => '#f9a8d4', 'price' => 2100, 'img' => pokeArt(957)],
                ['name' => 'Tinkatuff #958', 'stage' => 'Estágio 2', 'type' => 'Fada', 'color' => '#e879f9', 'price' => 4200, 'img' => pokeArt(958)],
                ['name' => 'Tinkaton #959', 'stage' => 'Final', 'type' => 'Fada', 'color' => '#c026d3', 'price' => 7300, 'img' => pokeArt(959)],
            ]
        ],
        [
            'id' => 'g9-ceruledge', 'gen' => 9, 'region' => 'Paldea', 'role' => 'iconic', 'bestsellerRank' => null, 'newestRank' => 2,
            'evolutions' => [
                ['name' => 'Charcadet #935', 'stage' => 'Base', 'type' => 'Fogo', 'color' => '#fb923c', 'price' => 2300, 'img' => pokeArt(935)],
                ['name' => 'Ceruledge #937', 'stage' => 'Final', 'type' => 'Fantasma', 'color' => '#6366f1', 'price' => 7600, 'img' => pokeArt(937)],
            ]
        ],
        [
            'id' => 'g9-baxcalibur', 'gen' => 9, 'region' => 'Paldea', 'role' => 'iconic', 'bestsellerRank' => null, 'newestRank' => null,
            'evolutions' => [
                ['name' => 'Frigibax #996', 'stage' => 'Estágio 1', 'type' => 'Gelo', 'color' => '#93c5fd', 'price' => 3200, 'img' => pokeArt(996)],
                ['name' => 'Arctibax #997', 'stage' => 'Estágio 2', 'type' => 'Gelo', 'color' => '#38bdf8', 'price' => 6100, 'img' => pokeArt(997)],
                ['name' => 'Baxcalibur #998', 'stage' => 'Final', 'type' => 'Dragão', 'color' => '#1e3a8a', 'price' => 9700, 'img' => pokeArt(998)],
            ]
        ],
    ];

    // Lendários e Míticos são exclusivos do Market Relâmpago (includes/market.php).
    return $cache = array_values(array_filter(
        $raw,
        fn($p) => !in_array($p['evolutions'][0]['stage'] ?? '', ['Lendário', 'Mítico'], true)
    ));
}

function getBaseItemsCatalog(): array {
    static $cache = null;
    if ($cache !== null) {
        return $cache;
    }
    return $cache = [
        // Poké Balls
        ['id' => 'item-pokeball', 'category' => 'pokeball', 'img' => itemSprite('poke-ball'), 'name' => 'Poké Ball (x10)', 'price' => 200, 'desc' => 'Esfera padrão de captura para Pokémon selvagens em rotas e campos.'],
        ['id' => 'item-greatball', 'category' => 'pokeball', 'img' => itemSprite('great-ball'), 'name' => 'Great Ball (x5)', 'price' => 320, 'desc' => 'Taxa de captura superior à Poké Ball comum para espécies mais resistentes.'],
        ['id' => 'item-ultraball', 'category' => 'pokeball', 'img' => itemSprite('ultra-ball'), 'name' => 'Ultra Ball (x5)', 'price' => 580, 'desc' => 'Esfera de alto desempenho indicada para Pokémon raros e estágios avançados.'],
        ['id' => 'item-masterball', 'category' => 'pokeball', 'img' => itemSprite('master-ball'), 'name' => 'Master Ball', 'price' => 14000, 'desc' => 'Captura garantida sem falha em qualquer encontro selvagem.'],

        // Cura
        ['id' => 'item-potion', 'category' => 'cura', 'img' => itemSprite('potion'), 'name' => 'Potion (x5)', 'price' => 180, 'desc' => 'Recupera HP básico durante viagens entre Centros Pokémon.'],
        ['id' => 'item-hyperpotion', 'category' => 'cura', 'img' => itemSprite('hyper-potion'), 'name' => 'Hyper Potion (x3)', 'price' => 620, 'desc' => 'Restaura uma ampla quantidade de HP para confrontos de ginásio.'],
        ['id' => 'item-fullrestore', 'category' => 'cura', 'img' => itemSprite('full-restore'), 'name' => 'Full Restore (x2)', 'price' => 980, 'desc' => 'Restaura todo o HP e remove problemas de condição da equipe.'],

        // Todas as 10 Pedras de Evolução + Rare Candy
        ['id' => 'item-rarecandy', 'category' => 'evolucao', 'img' => itemSprite('rare-candy'), 'name' => 'Rare Candy (x3)', 'price' => 1350, 'desc' => 'Eleva o nível de um Pokémon em 1 unidade de forma direta.'],
        ['id' => 'item-firestone', 'category' => 'evolucao', 'img' => itemSprite('fire-stone'), 'name' => 'Fire Stone', 'price' => 750, 'desc' => 'Pedra evolutiva de Fogo (Eevee → Flareon, Vulpix, Growlithe).'],
        ['id' => 'item-waterstone', 'category' => 'evolucao', 'img' => itemSprite('water-stone'), 'name' => 'Water Stone', 'price' => 750, 'desc' => 'Pedra evolutiva de Água (Eevee → Vaporeon, Poliwhirl, Staryu).'],
        ['id' => 'item-thunderstone', 'category' => 'evolucao', 'img' => itemSprite('thunder-stone'), 'name' => 'Thunder Stone', 'price' => 750, 'desc' => 'Pedra evolutiva Elétrica (Eevee → Jolteon, Pikachu, Eelektrik).'],
        ['id' => 'item-leafstone', 'category' => 'evolucao', 'img' => itemSprite('leaf-stone'), 'name' => 'Leaf Stone', 'price' => 750, 'desc' => 'Pedra evolutiva de Planta (Eevee → Leafeon, Gloom, Exeggcute).'],
        ['id' => 'item-icestone', 'category' => 'evolucao', 'img' => itemSprite('ice-stone'), 'name' => 'Ice Stone', 'price' => 780, 'desc' => 'Pedra evolutiva de Gelo (Eevee → Glaceon, Alolan Vulpix, Galarian Darumaka).'],
        ['id' => 'item-moonstone', 'category' => 'evolucao', 'img' => itemSprite('moon-stone'), 'name' => 'Moon Stone', 'price' => 820, 'desc' => 'Pedra lunar para Clefairy, Jigglypuff, Nidorino, Munna e Skitty.'],
        ['id' => 'item-sunstone', 'category' => 'evolucao', 'img' => itemSprite('sun-stone'), 'name' => 'Sun Stone', 'price' => 820, 'desc' => 'Pedra solar para Gloom, Sunkern, Cottonee, Petilil e Helioptile.'],
        ['id' => 'item-shinystone', 'category' => 'evolucao', 'img' => itemSprite('shiny-stone'), 'name' => 'Shiny Stone', 'price' => 850, 'desc' => 'Pedra brilhante para Togetic, Roselia, Minccino e Floette.'],
        ['id' => 'item-duskstone', 'category' => 'evolucao', 'img' => itemSprite('dusk-stone'), 'name' => 'Dusk Stone', 'price' => 850, 'desc' => 'Pedra sombria para Murkrow, Misdreavus, Lampent e Doublade.'],
        ['id' => 'item-dawnstone', 'category' => 'evolucao', 'img' => itemSprite('dawn-stone'), 'name' => 'Dawn Stone', 'price' => 850, 'desc' => 'Pedra da aurora para Kirlia (macho) e Snorunt (fêmea).'],

        // Batalha & TMs
        ['id' => 'item-tm-earthquake', 'category' => 'batalha', 'img' => itemSprite('tm-ground'), 'name' => 'TM26 Earthquake', 'price' => 1200, 'desc' => 'Máquina técnica com golpe terrestre de alto poder e consistência.'],
        ['id' => 'item-choiceband', 'category' => 'batalha', 'img' => itemSprite('choice-band'), 'name' => 'Choice Band', 'price' => 1500, 'desc' => 'Aumenta o ataque físico em batalha restringindo o movimento escolhido.'],
        ['id' => 'item-luckyegg', 'category' => 'batalha', 'img' => itemSprite('lucky-egg'), 'name' => 'Lucky Egg', 'price' => 1650, 'desc' => 'Aumenta a experiência recebida pelo Pokémon portador após batalhas.'],
    ];
}

function getDefaultAccounts(): array {
    return [
        'admin' => [
            'key' => 'admin',
            'role' => 'admin',
            'roleLabel' => 'Administrador',
            'name' => 'Administrador da Liga',
            'trainerId' => '#00001',
            'email' => 'admin@elitestore.liga.org',
            'password' => '1234',
            'city' => 'Indigo Plateau',
            'region' => 'Kanto',
            'address' => 'Sede Central da Elite Four, Torre 01',
            'landmark' => 'Sala de Controle PokéMart',
            'balance' => 9999999,
            'orders' => []
        ],
        'lucas' => [
            'key' => 'lucas',
            'role' => 'trainer',
            'roleLabel' => 'Treinador',
            'name' => 'Lucas Andrade',
            'trainerId' => '#84920',
            'email' => 'lucas.andrade@liga.org',
            'password' => '1234',
            'city' => 'Ijuí',
            'region' => 'Rio Grande do Sul',
            'address' => 'Rua do Comércio, 410 — Centro',
            'landmark' => 'Próximo ao Centro Pokémon Regional',
            'balance' => 250000,
            'orders' => [
                [
                    'id' => 'ORD-4012',
                    'accountKey' => 'lucas',
                    'customerName' => 'Lucas Andrade',
                    'trainerId' => '#84920',
                    'date' => '04/12/2026 15:40',
                    'destination' => 'Ijuí, Rio Grande do Sul — Rua do Comércio, 410 — Centro',
                    'shipping' => 'Correio Voador Pidgeot (2 a 3 dias)',
                    'subtotal' => 8500,
                    'discount' => 0,
                    'total' => 8500,
                    'status' => 'Entregue',
                    'items' => [
                        ['kind' => 'pokemon', 'img' => pokeArt(6), 'name' => 'Charizard #006 (Final)', 'qty' => 1, 'price' => 8500]
                    ]
                ]
            ]
        ],
        'cynthia' => [
            'key' => 'cynthia',
            'role' => 'champion',
            'roleLabel' => 'Campeã',
            'name' => 'Cynthia Shirona',
            'trainerId' => '#00445',
            'email' => 'cynthia@sinnoh.liga.org',
            'password' => '1234',
            'city' => 'Celestic Town',
            'region' => 'Sinnoh',
            'address' => 'Alameda das Ruínas, 12',
            'landmark' => 'Instituto Histórico de Sinnoh',
            'balance' => 680000,
            'orders' => []
        ],
    ];
}

function ensureStoreSession(): void {
    if (!isset($_SESSION['accounts']) || !is_array($_SESSION['accounts'])) {
        $_SESSION['accounts'] = getDefaultAccounts();
    }
    // Padrão: sem conta ativa (null). Só define conta quando o usuário faz login, cria conta ou usa troca rápida.
    if (!array_key_exists('active_account', $_SESSION)) {
        $_SESSION['active_account'] = null;
    } elseif ($_SESSION['active_account'] !== null && !isset($_SESSION['accounts'][$_SESSION['active_account']])) {
        $_SESSION['active_account'] = null;
    }

    if (!isset($_SESSION['custom_pokemon']) || !is_array($_SESSION['custom_pokemon'])) {
        $_SESSION['custom_pokemon'] = [];
    }
    if (!isset($_SESSION['custom_items']) || !is_array($_SESSION['custom_items'])) {
        $_SESSION['custom_items'] = [];
    }
    if (!isset($_SESSION['carts']) || !is_array($_SESSION['carts'])) {
        $_SESSION['carts'] = ['guest' => []];
    }
    if (!isset($_SESSION['carts']['guest'])) {
        $_SESSION['carts']['guest'] = [];
    }
    // Garante carrinho para todas as contas (evita avisos em login/migração de carrinho)
    foreach ($_SESSION['accounts'] as $accKey => $_acc) {
        if (!isset($_SESSION['carts'][$accKey]) || !is_array($_SESSION['carts'][$accKey])) {
            $_SESSION['carts'][$accKey] = [];
        }
    }
}

ensureStoreSession();

// Estas funções NÃO chamam ensureStoreSession(): ela já roda ao carregar o arquivo.
// (No v3 original havia recursão infinita ensureStoreSession → getCartStorageKey → isLoggedIn → ensureStoreSession.)
function isLoggedIn(): bool {
    $key = $_SESSION['active_account'] ?? null;
    return $key !== null && isset($_SESSION['accounts'][$key]);
}

// Moderador = conta logada com perfil 'admin' (Administrador/Moderador).
function isModerator(): bool {
    return isLoggedIn() && ($_SESSION['accounts'][$_SESSION['active_account']]['role'] ?? '') === 'admin';
}

// Bloqueia a página para quem não for moderador.
function requireModerator(): void {
    if (isModerator()) {
        return;
    }
    if (!isLoggedIn()) {
        $_SESSION['flash_message'] = 'Entre em uma conta de moderador para acessar a Moderação.';
        header('Location: login.php');
    } else {
        $_SESSION['flash_message'] = 'Acesso negado: a Moderação é exclusiva de contas de moderador.';
        header('Location: index.php');
    }
    exit;
}

function getActiveAccount(): ?array {
    return isLoggedIn() ? $_SESSION['accounts'][$_SESSION['active_account']] : null;
}

function getCartStorageKey(): string {
    return isLoggedIn() ? (string) $_SESSION['active_account'] : 'guest';
}

function getActiveCart(): array {
    return $_SESSION['carts'][getCartStorageKey()] ?? [];
}

function getPokemonCatalog(): array {
    $custom = $_SESSION['custom_pokemon'] ?? [];
    return $custom ? array_merge(getBasePokemonCatalog(), $custom) : getBasePokemonCatalog();
}

function getItemsCatalog(): array {
    $custom = $_SESSION['custom_items'] ?? [];
    return $custom ? array_merge(getBaseItemsCatalog(), $custom) : getBaseItemsCatalog();
}

function getAllSalesOrders(): array {
    $all = [];
    foreach ($_SESSION['accounts'] as $accKey => $acc) {
        foreach ($acc['orders'] ?? [] as $ord) {
            $ord['accountKey'] = $ord['accountKey'] ?? $accKey;
            $ord['customerName'] = $ord['customerName'] ?? $acc['name'];
            $ord['trainerId'] = $ord['trainerId'] ?? $acc['trainerId'];
            $all[] = $ord;
        }
    }
    return $all;
}

function findPokemonEntry(string $id): ?array {
    static $baseIndex = null;
    if ($baseIndex === null) {
        $baseIndex = [];
        foreach (getBasePokemonCatalog() as $p) {
            $baseIndex[$p['id']] = $p;
        }
    }
    if (isset($baseIndex[$id])) return $baseIndex[$id];
    foreach ($_SESSION['custom_pokemon'] ?? [] as $p) {
        if (($p['id'] ?? '') === $id) return $p;
    }
    return null;
}

function findItemEntry(string $id): ?array {
    static $baseIndex = null;
    if ($baseIndex === null) {
        $baseIndex = [];
        foreach (getBaseItemsCatalog() as $it) {
            $baseIndex[$it['id']] = $it;
        }
    }
    if (isset($baseIndex[$id])) return $baseIndex[$id];
    foreach ($_SESSION['custom_items'] ?? [] as $it) {
        if (($it['id'] ?? '') === $id) return $it;
    }
    return null;
}

function addPokemonToCart(string $pokeId, int $evoIdx = 0): ?string {
    $poke = findPokemonEntry($pokeId);
    if (!$poke) return null;

    $evo = $poke['evolutions'][$evoIdx] ?? $poke['evolutions'][0];
    $key = "pkmn:{$poke['id']}:{$evoIdx}";
    $cartKey = getCartStorageKey();
    $cart =& $_SESSION['carts'][$cartKey];

    foreach ($cart as &$entry) {
        if ($entry['key'] === $key) {
            $entry['qty'] += 1;
            return $evo['name'];
        }
    }
    unset($entry);

    $cart[] = [
        'key' => $key,
        'kind' => 'pokemon',
        'pokeId' => $poke['id'],
        'role' => $poke['role'],
        'region' => $poke['region'],
        'name' => "{$evo['name']} ({$evo['stage']})",
        'price' => $evo['price'],
        'img' => $evo['img'],
        'qty' => 1,
    ];
    return $evo['name'];
}

function addItemToCart(string $itemId): ?string {
    $item = findItemEntry($itemId);
    if (!$item) return null;

    $key = "item:{$item['id']}";
    $cartKey = getCartStorageKey();
    $cart =& $_SESSION['carts'][$cartKey];

    foreach ($cart as &$entry) {
        if ($entry['key'] === $key) {
            $entry['qty'] += 1;
            return $item['name'];
        }
    }
    unset($entry);

    $cart[] = [
        'key' => $key,
        'kind' => 'item',
        'itemId' => $item['id'],
        'name' => $item['name'],
        'price' => $item['price'],
        'img' => $item['img'],
        'qty' => 1,
    ];
    return $item['name'];
}

function applyStoreBundle(string $bundleKey): string {
    if ($bundleKey === 'eevee-stones') {
        addPokemonToCart('g1-eevee', 0);
        foreach (getAllEvolutionStoneIds() as $stoneId) {
            addItemToCart($stoneId);
        }
        return 'Bundle Eevee + Todas as 10 Pedras de Evolução adicionado (20% OFF no conjunto).';
    }
    if ($bundleKey === 'kanto-trio') {
        addPokemonToCart('g1-bulbasaur', 0);
        addPokemonToCart('g1-charmander', 0);
        addPokemonToCart('g1-squirtle', 0);
        return 'Trio Inicial Clássico (Kanto) adicionado ao carrinho (15% OFF).';
    }
    if ($bundleKey === 'battle-kit') {
        addItemToCart('item-ultraball');
        addItemToCart('item-hyperpotion');
        addItemToCart('item-rarecandy');
        addItemToCart('item-tm-earthquake');
        return 'Kit Evolução & Batalha adicionado ao carrinho (12% OFF nos itens).';
    }
    if ($bundleKey === 'legendary-pack') {
        addItemToCart('item-masterball');
        [$mewOk] = addFlashToCart('leg-150');
        if ($mewOk) {
            return 'Pacote Lendário & Suprimentos adicionado ao carrinho (₽ 1.500 OFF).';
        }
        return 'Master Ball adicionada. O Mewtwo é exclusivo do Market Relâmpago e não está disponível agora; o desconto de ₽ 1.500 vale quando Mewtwo e Master Ball estiverem juntos no carrinho.';
    }
    return 'Bundle aplicado.';
}

function calculateCartBreakdown(array $cart, ?array $profile, string $shippingMethod = 'express'): array {
    $stoneIds = getAllEvolutionStoneIds();
    $subtotal = 0;
    $itemsSubtotal = 0;
    $itemsCount = 0;

    $kantoStarters = [];
    $kitItems = [];
    $stonesInCart = [];
    $eeveeBundleSubtotal = 0;
    $hasEevee = false;
    $hasMewtwo = false;
    $hasMasterBall = false;

    foreach ($cart as $entry) {
        $line = $entry['price'] * $entry['qty'];
        $subtotal += $line;

        if ($entry['kind'] === 'item') {
            $itemsSubtotal += $line;
            $itemsCount += $entry['qty'];
            if (in_array($entry['itemId'], ['item-ultraball', 'item-hyperpotion', 'item-rarecandy', 'item-tm-earthquake'], true)) {
                $kitItems[$entry['itemId']] = true;
            }
            if ($entry['itemId'] === 'item-masterball') {
                $hasMasterBall = true;
            }
            if (in_array($entry['itemId'], $stoneIds, true)) {
                $stonesInCart[$entry['itemId']] = true;
                $eeveeBundleSubtotal += $entry['price'];
            }
        } else {
            if (($entry['region'] ?? '') === 'Kanto' && ($entry['role'] ?? '') === 'starter') {
                $kantoStarters[$entry['pokeId']] = true;
            }
            if (in_array($entry['pokeId'] ?? '', ['g1-mewtwo', 'leg-150'], true)) {
                $hasMewtwo = true;
            }
            if (($entry['pokeId'] ?? '') === 'g1-eevee') {
                $hasEevee = true;
                $eeveeBundleSubtotal += $entry['price'];
            }
        }
    }

    $discount = 0;
    $reasons = [];

    if (count($kantoStarters) >= 3) {
        $d = (int) round($subtotal * 0.15);
        $discount += $d;
        $reasons[] = 'Trio Inicial Clássico (15% OFF): -' . formatPoke($d);
    }

    if ($hasEevee && count($stonesInCart) >= count($stoneIds)) {
        $d = (int) round($eeveeBundleSubtotal * 0.20);
        $discount += $d;
        $reasons[] = 'Bundle Eevee + Todas as Pedras (20% OFF): -' . formatPoke($d);
    }

    if (count($kitItems) >= 4) {
        $d = (int) round($itemsSubtotal * 0.12);
        $discount += $d;
        $reasons[] = 'Kit Evolução & Batalha (12% OFF itens): -' . formatPoke($d);
    }

    if ($hasMewtwo && $hasMasterBall) {
        $discount += 1500;
        $reasons[] = 'Pacote Lendário: -₽ 1.500';
    }

    if ($discount > $subtotal) {
        $discount = $subtotal;
    }

    $freightTable = [
        'express' => ['label' => 'Rota Expressa (1 a 2 dias)', 'cost' => 350],
        'pidgeot' => ['label' => 'Correio Voador Pidgeot (2 a 3 dias)', 'cost' => 240],
        'standard' => ['label' => 'Entrega Padrão PokéMart (4 a 6 dias)', 'cost' => 140],
    ];
    $freight = $freightTable[$shippingMethod] ?? $freightTable['express'];

    $destCity = $profile['city'] ?? 'sua cidade';
    $destRegion = $profile['region'] ?? 'sua região';
    $destAddress = $profile['address'] ?? 'Endereço definido na conta';

    $shippingCost = 0;
    $shippingText = 'Grátis (Transferência via PC Box)';
    $shippingNote = 'Pedidos compostos apenas por Pokémon não possuem frete de encomenda.';

    if ($itemsCount > 0) {
        if ($itemsSubtotal >= 4000) {
            $shippingCost = 0;
            $shippingText = 'Grátis (acima de ₽ 4.000 em itens)';
            $shippingNote = "Frete cortesia habilitado para {$destCity}, {$destRegion}.";
        } else {
            $shippingCost = $freight['cost'];
            $shippingText = "{$freight['label']} — " . formatPoke($shippingCost);
            $shippingNote = "Destino: {$destAddress} ({$destCity}/{$destRegion}).";
        }
    }

    $total = max(0, $subtotal - $discount) + $shippingCost;

    return [
        'subtotal' => $subtotal,
        'discount' => $discount,
        'reasons' => $reasons,
        'shippingCost' => $shippingCost,
        'shippingText' => $shippingText,
        'shippingNote' => $shippingNote,
        'total' => $total,
    ];
}


// ---------- Parcelamento sem juros (até 6x) ----------
function getInstallmentMinValue(): int {
    return 500; // valor mínimo por parcela (₽)
}

/** Divide o total em n parcelas; o resto da divisão vai para a 1ª parcela (paga na hora). */
function splitInstallments(int $total, int $n): array {
    $n = max(1, $n);
    $base = intdiv($total, $n);
    $values = array_fill(0, $n, $base);
    $values[0] += $total - $base * $n;
    return $values;
}

/** Opções disponíveis para o total: [n => [valores das parcelas]]. Sem juros, até 6x. */
function getInstallmentOptions(int|float $total): array {
    $total = (int) round($total);
    $options = [];
    for ($n = 1; $n <= 6; $n++) {
        if ($n > 1 && intdiv($total, $n) < getInstallmentMinValue()) {
            break;
        }
        $options[$n] = splitInstallments($total, $n);
    }
    return $options;
}

function installmentLabel(array $values): string {
    $n = count($values);
    if ($n === 1) {
        return 'À vista — ' . formatPoke($values[0]);
    }
    $base = end($values);
    $label = "{$n}x de " . formatPoke($base) . ' sem juros';
    if ($values[0] !== $base) {
        $label .= ' (1ª de ' . formatPoke($values[0]) . ')';
    }
    return $label;
}
