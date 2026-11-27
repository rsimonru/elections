<?php

namespace Database\Seeders;

use App\Models\PoliticParty;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class PoliticPartiesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();

        $records = [
            ['id' => 1, 'created_at' => now(), 'updated_at' => now(), 'description' => "PP",        'logo' => '/logos/pp.png', 'order' => 1],
            ['id' => 2, 'created_at' => now(), 'updated_at' => now(), 'description' => "PSOE",      'logo' => '/logos/psoe.png', 'order' => 2],
            ['id' => 3, 'created_at' => now(), 'updated_at' => now(), 'description' => "VOX",       'logo' => '/logos/vox.png', 'order' => 3],
            ['id' => 4, 'created_at' => now(), 'updated_at' => now(), 'description' => "Podemos",   'logo' => '/logos/podemos.png', 'order' => 4],
            ['id' => 5, 'created_at' => now(), 'updated_at' => now(), 'description' => "UCIN",      'logo' => '/logos/ucin.png', 'order' => 5],
            ['id' => 6, 'created_at' => now(), 'updated_at' => now(), 'description' => "Blanco",    'logo' => '/logos/blank.png', 'order' => 1001],
            ['id' => 7, 'created_at' => now(), 'updated_at' => now(), 'description' => "Nulo",      'logo' => '/logos/blank.png', 'order' => 1002],
            ['id' => 8, 'created_at' => now(), 'updated_at' => now(), 'description' => "Ciudadanos",      'logo' => '/logos/ciudadanos.png', 'order' => 6],
        ];

        PoliticParty::upsert($records, ['id'], ['description', 'logo', 'order', 'created_at', 'updated_at']);

        Schema::enableForeignKeyConstraints();
    }
}
