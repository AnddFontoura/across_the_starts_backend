<?php

namespace Database\Seeders;

use App\Models\AircraftMatchup;
use App\Models\AircraftType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AircraftTypeSeeder extends Seeder
{
    /**
     * Legacy generic ships (one per class) replaced by the phonetic-alphabet
     * ships. Anything that still references them is moved to the first ship
     * of the same class, then they are removed.
     */
    private const LEGACY_REPLACEMENTS = [
        'fighter' => 'alpha',
        'cruiser' => 'bravo',
        'frigate' => 'charlie',
        'battleship' => 'papa',
    ];

    /** Tables holding an aircraft_type_id that must follow the replacement. */
    private const REFERENCING_TABLES = [
        'ship_designs',
        'aircraft',
        'aircraft_build_orders',
        'battle_ships',
        'investigation_enemy_slots',
    ];

    /**
     * Seed the 26 ships named after the NATO phonetic alphabet and the class
     * counter matrix. Classes rotate fighter -> cruiser -> frigate; battleships
     * only appear from Papa on (Papa, Tango, Xray, Zulu).
     *
     * Costs and movement come from the design spreadsheet ("Naves"): each ship
     * multiplies the previous ship of its class (fighter x1.6..x2.2, cruiser
     * x1.4..x1.9, frigate x1.5..x2.0). Battleship costs and every hull, shield,
     * storage, build time and energy value are PROVISIONAL extrapolations
     * (per class generation: hull/shield x1.35, build time and energy x1.25,
     * storage +1, or +2 for battleships), meant to be tuned in the admin.
     *
     * Aircraft are flat units (no levels) and deal no innate damage: damage
     * comes from modules. The matchup matrix (bonus/reduction %) is fully
     * admin-editable.
     */
    public function run(): void
    {
        $types = [
            ['key' => 'alpha', 'class' => 'fighter', 'name' => 'Alpha', 'description' => 'Caça de 1ª geração, leve e muito rápido, pouco escudo e pouco espaço para módulos.', 'color' => '#9fe0ff',
                'cost_gold' => 130, 'cost_metal' => 180, 'cost_energy' => 53, 'build_time' => 60,
                'hull' => 300, 'shield' => 150, 'storage' => 2, 'movement' => 3,
                'energy_capacity' => 40, 'energy_upkeep' => 1],
            ['key' => 'bravo', 'class' => 'cruiser', 'name' => 'Bravo', 'description' => 'Cruzador de 1ª geração, versátil: bom escudo, boa estrutura e espaço, mobilidade média.', 'color' => '#5ab0ff',
                'cost_gold' => 142, 'cost_metal' => 158, 'cost_energy' => 61, 'build_time' => 240,
                'hull' => 1200, 'shield' => 900, 'storage' => 5, 'movement' => 2,
                'energy_capacity' => 120, 'energy_upkeep' => 3],
            ['key' => 'charlie', 'class' => 'frigate', 'name' => 'Charlie', 'description' => 'Fragata de 1ª geração, de escolta: estrutura e espaço maiores, porém lenta e com pouco escudo.', 'color' => '#7fd0ff',
                'cost_gold' => 101, 'cost_metal' => 99, 'cost_energy' => 43, 'build_time' => 150,
                'hull' => 900, 'shield' => 250, 'storage' => 4, 'movement' => 1,
                'energy_capacity' => 80, 'energy_upkeep' => 2],
            ['key' => 'delta', 'class' => 'fighter', 'name' => 'Delta', 'description' => 'Caça de 2ª geração, leve e muito rápido, pouco escudo e pouco espaço para módulos.', 'color' => '#9fe0ff',
                'cost_gold' => 208, 'cost_metal' => 306, 'cost_energy' => 90, 'build_time' => 75,
                'hull' => 400, 'shield' => 200, 'storage' => 3, 'movement' => 3,
                'energy_capacity' => 50, 'energy_upkeep' => 1],
            ['key' => 'echo', 'class' => 'cruiser', 'name' => 'Echo', 'description' => 'Cruzador de 2ª geração, versátil: bom escudo, boa estrutura e espaço, mobilidade média.', 'color' => '#5ab0ff',
                'cost_gold' => 199, 'cost_metal' => 221, 'cost_energy' => 85, 'build_time' => 300,
                'hull' => 1620, 'shield' => 1220, 'storage' => 6, 'movement' => 2,
                'energy_capacity' => 150, 'energy_upkeep' => 4],
            ['key' => 'foxtrot', 'class' => 'frigate', 'name' => 'Foxtrot', 'description' => 'Fragata de 2ª geração, de escolta: estrutura e espaço maiores, porém lenta e com pouco escudo.', 'color' => '#7fd0ff',
                'cost_gold' => 152, 'cost_metal' => 148, 'cost_energy' => 64, 'build_time' => 188,
                'hull' => 1220, 'shield' => 340, 'storage' => 5, 'movement' => 1,
                'energy_capacity' => 100, 'energy_upkeep' => 2],
            ['key' => 'golf', 'class' => 'fighter', 'name' => 'Golf', 'description' => 'Caça de 3ª geração, leve e muito rápido, pouco escudo e pouco espaço para módulos.', 'color' => '#9fe0ff',
                'cost_gold' => 354, 'cost_metal' => 551, 'cost_energy' => 162, 'build_time' => 94,
                'hull' => 550, 'shield' => 270, 'storage' => 4, 'movement' => 3,
                'energy_capacity' => 62, 'energy_upkeep' => 2],
            ['key' => 'hotel', 'class' => 'cruiser', 'name' => 'Hotel', 'description' => 'Cruzador de 3ª geração, versátil: bom escudo, boa estrutura e espaço, mobilidade média.', 'color' => '#5ab0ff',
                'cost_gold' => 298, 'cost_metal' => 332, 'cost_energy' => 128, 'build_time' => 375,
                'hull' => 2190, 'shield' => 1640, 'storage' => 7, 'movement' => 2,
                'energy_capacity' => 188, 'energy_upkeep' => 5],
            ['key' => 'india', 'class' => 'frigate', 'name' => 'India', 'description' => 'Fragata de 3ª geração, de escolta: estrutura e espaço maiores, porém lenta e com pouco escudo.', 'color' => '#7fd0ff',
                'cost_gold' => 242, 'cost_metal' => 238, 'cost_energy' => 103, 'build_time' => 234,
                'hull' => 1640, 'shield' => 460, 'storage' => 6, 'movement' => 1,
                'energy_capacity' => 125, 'energy_upkeep' => 3],
            ['key' => 'juliette', 'class' => 'fighter', 'name' => 'Juliette', 'description' => 'Caça de 4ª geração, leve e muito rápido, pouco escudo e pouco espaço para módulos.', 'color' => '#9fe0ff',
                'cost_gold' => 636, 'cost_metal' => 1047, 'cost_energy' => 308, 'build_time' => 117,
                'hull' => 740, 'shield' => 370, 'storage' => 5, 'movement' => 3,
                'energy_capacity' => 78, 'energy_upkeep' => 2],
            ['key' => 'kilo', 'class' => 'cruiser', 'name' => 'Kilo', 'description' => 'Cruzador de 4ª geração, versátil: bom escudo, boa estrutura e espaço, mobilidade média.', 'color' => '#5ab0ff',
                'cost_gold' => 477, 'cost_metal' => 531, 'cost_energy' => 205, 'build_time' => 469,
                'hull' => 2950, 'shield' => 2210, 'storage' => 8, 'movement' => 2,
                'energy_capacity' => 234, 'energy_upkeep' => 6],
            ['key' => 'lima', 'class' => 'frigate', 'name' => 'Lima', 'description' => 'Fragata de 4ª geração, de escolta: estrutura e espaço maiores, porém lenta e com pouco escudo.', 'color' => '#7fd0ff',
                'cost_gold' => 412, 'cost_metal' => 404, 'cost_energy' => 175, 'build_time' => 293,
                'hull' => 2210, 'shield' => 620, 'storage' => 7, 'movement' => 1,
                'energy_capacity' => 156, 'energy_upkeep' => 4],
            ['key' => 'mike', 'class' => 'fighter', 'name' => 'Mike', 'description' => 'Caça de 5ª geração, leve e muito rápido, pouco escudo e pouco espaço para módulos.', 'color' => '#9fe0ff',
                'cost_gold' => 1209, 'cost_metal' => 2093, 'cost_energy' => 616, 'build_time' => 146,
                'hull' => 1000, 'shield' => 500, 'storage' => 6, 'movement' => 3,
                'energy_capacity' => 98, 'energy_upkeep' => 2],
            ['key' => 'november', 'class' => 'cruiser', 'name' => 'November', 'description' => 'Cruzador de 5ª geração, versátil: bom escudo, boa estrutura e espaço, mobilidade média.', 'color' => '#5ab0ff',
                'cost_gold' => 811, 'cost_metal' => 902, 'cost_energy' => 348, 'build_time' => 586,
                'hull' => 3990, 'shield' => 2990, 'storage' => 9, 'movement' => 2,
                'energy_capacity' => 293, 'energy_upkeep' => 7],
            ['key' => 'oscar', 'class' => 'frigate', 'name' => 'Oscar', 'description' => 'Fragata de 5ª geração, de escolta: estrutura e espaço maiores, porém lenta e com pouco escudo.', 'color' => '#7fd0ff',
                'cost_gold' => 742, 'cost_metal' => 727, 'cost_energy' => 316, 'build_time' => 366,
                'hull' => 2990, 'shield' => 830, 'storage' => 8, 'movement' => 1,
                'energy_capacity' => 195, 'energy_upkeep' => 5],
            ['key' => 'papa', 'class' => 'battleship', 'name' => 'Papa', 'description' => 'Encouraçado de 1ª geração, pesado de linha de frente: muito escudo, estrutura e espaço, porém lento.', 'color' => '#2f6fd6',
                'cost_gold' => 1100, 'cost_metal' => 1400, 'cost_energy' => 520, 'build_time' => 1800,
                'hull' => 9000, 'shield' => 7000, 'storage' => 12, 'movement' => 0,
                'energy_capacity' => 600, 'energy_upkeep' => 10],
            ['key' => 'quebec', 'class' => 'fighter', 'name' => 'Quebec', 'description' => 'Caça de 6ª geração, leve e muito rápido, pouco escudo e pouco espaço para módulos.', 'color' => '#9fe0ff',
                'cost_gold' => 2419, 'cost_metal' => 4395, 'cost_energy' => 1294, 'build_time' => 183,
                'hull' => 1350, 'shield' => 670, 'storage' => 7, 'movement' => 3,
                'energy_capacity' => 122, 'energy_upkeep' => 3],
            ['key' => 'romeo', 'class' => 'cruiser', 'name' => 'Romeo', 'description' => 'Cruzador de 6ª geração, versátil: bom escudo, boa estrutura e espaço, mobilidade média.', 'color' => '#5ab0ff',
                'cost_gold' => 1460, 'cost_metal' => 1624, 'cost_energy' => 627, 'build_time' => 732,
                'hull' => 5380, 'shield' => 4040, 'storage' => 10, 'movement' => 2,
                'energy_capacity' => 366, 'energy_upkeep' => 9],
            ['key' => 'sierra', 'class' => 'frigate', 'name' => 'Sierra', 'description' => 'Fragata de 6ª geração, de escolta: estrutura e espaço maiores, porém lenta e com pouco escudo.', 'color' => '#7fd0ff',
                'cost_gold' => 1409, 'cost_metal' => 1381, 'cost_energy' => 600, 'build_time' => 458,
                'hull' => 4040, 'shield' => 1120, 'storage' => 9, 'movement' => 1,
                'energy_capacity' => 244, 'energy_upkeep' => 6],
            ['key' => 'tango', 'class' => 'battleship', 'name' => 'Tango', 'description' => 'Encouraçado de 2ª geração, pesado de linha de frente: muito escudo, estrutura e espaço, porém lento.', 'color' => '#2f6fd6',
                'cost_gold' => 2200, 'cost_metal' => 2800, 'cost_energy' => 1040, 'build_time' => 2250,
                'hull' => 12150, 'shield' => 9450, 'storage' => 14, 'movement' => 0,
                'energy_capacity' => 750, 'energy_upkeep' => 12],
            ['key' => 'uniform', 'class' => 'fighter', 'name' => 'Uniform', 'description' => 'Caça de 7ª geração, leve e muito rápido, pouco escudo e pouco espaço para módulos.', 'color' => '#9fe0ff',
                'cost_gold' => 5079, 'cost_metal' => 9670, 'cost_energy' => 2847, 'build_time' => 229,
                'hull' => 1820, 'shield' => 910, 'storage' => 8, 'movement' => 4,
                'energy_capacity' => 153, 'energy_upkeep' => 4],
            ['key' => 'victor', 'class' => 'cruiser', 'name' => 'Victor', 'description' => 'Cruzador de 7ª geração, versátil: bom escudo, boa estrutura e espaço, mobilidade média.', 'color' => '#5ab0ff',
                'cost_gold' => 2774, 'cost_metal' => 3087, 'cost_energy' => 1192, 'build_time' => 916,
                'hull' => 7260, 'shield' => 5450, 'storage' => 11, 'movement' => 2,
                'energy_capacity' => 458, 'energy_upkeep' => 11],
            ['key' => 'whiskey', 'class' => 'frigate', 'name' => 'Whiskey', 'description' => 'Fragata de 7ª geração, de escolta: estrutura e espaço maiores, porém lenta e com pouco escudo.', 'color' => '#7fd0ff',
                'cost_gold' => 2819, 'cost_metal' => 2763, 'cost_energy' => 1200, 'build_time' => 572,
                'hull' => 5450, 'shield' => 1510, 'storage' => 10, 'movement' => 1,
                'energy_capacity' => 305, 'energy_upkeep' => 8],
            ['key' => 'xray', 'class' => 'battleship', 'name' => 'Xray', 'description' => 'Encouraçado de 3ª geração, pesado de linha de frente: muito escudo, estrutura e espaço, porém lento.', 'color' => '#2f6fd6',
                'cost_gold' => 4620, 'cost_metal' => 5880, 'cost_energy' => 2184, 'build_time' => 2812,
                'hull' => 16400, 'shield' => 12760, 'storage' => 16, 'movement' => 1,
                'energy_capacity' => 938, 'energy_upkeep' => 16],
            ['key' => 'yankee', 'class' => 'fighter', 'name' => 'Yankee', 'description' => 'Caça de 8ª geração, leve e muito rápido, pouco escudo e pouco espaço para módulos.', 'color' => '#9fe0ff',
                'cost_gold' => 11174, 'cost_metal' => 21274, 'cost_energy' => 6264, 'build_time' => 286,
                'hull' => 2450, 'shield' => 1230, 'storage' => 9, 'movement' => 5,
                'energy_capacity' => 191, 'energy_upkeep' => 5],
            ['key' => 'zulu', 'class' => 'battleship', 'name' => 'Zulu', 'description' => 'Encouraçado de 4ª geração, pesado de linha de frente: muito escudo, estrutura e espaço, porém lento.', 'color' => '#2f6fd6',
                'cost_gold' => 10164, 'cost_metal' => 12936, 'cost_energy' => 4805, 'build_time' => 3516,
                'hull' => 22140, 'shield' => 17220, 'storage' => 18, 'movement' => 1,
                'energy_capacity' => 1172, 'energy_upkeep' => 20],
        ];

        foreach ($types as $type) {
            $type['special_attributes'] = null;
            AircraftType::updateOrCreate(['key' => $type['key']], $type);
        }

        $this->replaceLegacyShips();

        // Counter matrix. attacker => [defender => [bonus%, reduction%]].
        // A rock-paper-scissors style triangle plus swarm/anti-swarm dynamics.
        // bonus = extra % damage attacker deals to defender.
        // reduction = % damage defender mitigates from attacker.
        $matrix = [
            'cruiser' => [
                'cruiser' => [0, 0],
                'battleship' => [20, 0],   // cruisers punch up vs battleships
                'frigate' => [0, 10],
                'fighter' => [10, 0],
            ],
            'battleship' => [
                'cruiser' => [15, 0],
                'battleship' => [0, 0],
                'frigate' => [25, 0],      // battleships crush frigates
                'fighter' => [0, 20],      // but shrug off fighters
            ],
            'frigate' => [
                'cruiser' => [20, 0],      // frigates counter cruisers
                'battleship' => [10, 0],
                'frigate' => [0, 0],
                'fighter' => [0, 10],
            ],
            'fighter' => [
                'cruiser' => [0, 0],
                'battleship' => [30, 0],   // fighter swarms tear battleships
                'frigate' => [15, 0],
                'fighter' => [0, 0],
            ],
        ];

        // The matrix is keyed by CLASS (not individual ship).
        foreach ($matrix as $attackerClass => $defenders) {
            foreach ($defenders as $defenderClass => [$bonus, $reduction]) {
                AircraftMatchup::updateOrCreate(
                    [
                        'attacker_class' => $attackerClass,
                        'defender_class' => $defenderClass,
                    ],
                    [
                        'damage_bonus_percent' => $bonus,
                        'damage_reduction_percent' => $reduction,
                    ]
                );
            }
        }
    }

    /**
     * Point every reference to a legacy generic ship at its replacement and
     * delete the legacy row. Idempotent: does nothing once they are gone.
     */
    private function replaceLegacyShips(): void
    {
        foreach (self::LEGACY_REPLACEMENTS as $legacyKey => $newKey) {
            $legacy = AircraftType::where('key', $legacyKey)->first();
            if (! $legacy) {
                continue;
            }
            $replacementId = AircraftType::where('key', $newKey)->value('id');

            DB::transaction(function () use ($legacy, $replacementId) {
                foreach (self::REFERENCING_TABLES as $table) {
                    if (Schema::hasTable($table)) {
                        DB::table($table)
                            ->where('aircraft_type_id', $legacy->id)
                            ->update(['aircraft_type_id' => $replacementId]);
                    }
                }
                $legacy->delete();
            });
        }
    }
}
