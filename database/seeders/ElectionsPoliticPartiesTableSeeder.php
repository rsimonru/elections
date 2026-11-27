<?php

namespace Database\Seeders;

use App\Models\ElectionsPoliticParty;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class ElectionsPoliticPartiesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();

        $records = [
            ['id' => 1, 'created_at' => now(), 'updated_at' => now(), 'election_id' => 1,   'party_id' => 1],
            ['id' => 2, 'created_at' => now(), 'updated_at' => now(), 'election_id' => 1,   'party_id' => 2],
            ['id' => 3, 'created_at' => now(), 'updated_at' => now(), 'election_id' => 1,   'party_id' => 3],
            ['id' => 4, 'created_at' => now(), 'updated_at' => now(), 'election_id' => 1,   'party_id' => 4],
            ['id' => 5, 'created_at' => now(), 'updated_at' => now(), 'election_id' => 1,   'party_id' => 5],
            ['id' => 6, 'created_at' => now(), 'updated_at' => now(), 'election_id' => 1,   'party_id' => 6],
            ['id' => 7, 'created_at' => now(), 'updated_at' => now(), 'election_id' => 1,   'party_id' => 7],
            ['id' => 8, 'created_at' => now(), 'updated_at' => now(), 'election_id' => 2,   'party_id' => 1],
            ['id' => 9, 'created_at' => now(), 'updated_at' => now(), 'election_id' => 2,   'party_id' => 2],
            ['id' => 10, 'created_at' => now(), 'updated_at' => now(), 'election_id' => 2,   'party_id' => 3],
            ['id' => 11, 'created_at' => now(), 'updated_at' => now(), 'election_id' => 2,   'party_id' => 4],
            ['id' => 12, 'created_at' => now(), 'updated_at' => now(), 'election_id' => 2,   'party_id' => 5],
            ['id' => 13, 'created_at' => now(), 'updated_at' => now(), 'election_id' => 2,   'party_id' => 6],
            ['id' => 14, 'created_at' => now(), 'updated_at' => now(), 'election_id' => 2,   'party_id' => 7],
        ];

        ElectionsPoliticParty::upsert($records, ['id'], ['election_id', 'party_id', 'created_at', 'updated_at']);

        Schema::enableForeignKeyConstraints();
    }
}
