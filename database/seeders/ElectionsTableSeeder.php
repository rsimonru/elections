<?php

namespace Database\Seeders;

use App\Models\Election;
use App\Models\PoliticParties;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class ElectionsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();

        $records = [
            ['id' => 1, 'created_at' => now(), 'updated_at' => now(), 'name' => "Municipales, autonómicas y europeas 2019",     'date' => '2019-05-26'],
            ['id' => 2, 'created_at' => now(), 'updated_at' => now(), 'name' => "Municipales y autonómicas 2023",               'date' => '2023-05-28'],
        ];

        Election::upsert($records, ['id'], ['name', 'date', 'created_at', 'updated_at']);

        Schema::enableForeignKeyConstraints();
    }
}
