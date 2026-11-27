<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();

        $records = [
            ['id' => 1, 'created_at' => now(), 'updated_at' => now(), 'name' => 'Sistema', 'email' => 'rsimonru@gmail.com', 'password' => Hash::make('elecciones'), 'active' => 1],
        ];

        User::upsert($records, ['id'], ['name', 'email', 'password', 'active', 'created_at', 'updated_at']);

        Schema::enableForeignKeyConstraints();
    }
}
