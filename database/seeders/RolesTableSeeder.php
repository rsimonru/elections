<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Role;

class RolesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();

        $records = [
            ['id' => 1, 'created_at' => now(), 'updated_at' => now(), 'name' => 'admin',    'guard_name' => 'web', 'description' => json_encode(["es" => "Admin", "en" => "Admin"]), 'level' => '10'],
            ['id' => 2, 'created_at' => now(), 'updated_at' => now(), 'name' => 'user',     'guard_name' => 'web', 'description' => json_encode(["es" => "Usuario", "en" => "User"]), 'level' => '1'],
            ['id' => 3, 'created_at' => now(), 'updated_at' => now(), 'name' => 'councilor', 'guard_name' => 'web', 'description' => json_encode(["es" => "Concejal", "en" => "Councilor"]), 'level' => '3'],
        ];

        Role::upsert($records, ['id'], ['name', 'guard_name', 'description', 'level', 'created_at', 'updated_at']);

        Schema::enableForeignKeyConstraints();
    }
}
