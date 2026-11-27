<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class MenusTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();

        $records = [
            ['id' => 1, 'created_at' => now(), 'updated_at' => now(), 'description' => json_encode(["es" => "Ajustes", "en" => "Settings"]), 'route' => '/admin',
                'pmenus_id' => null, 'order' => 1, 'deep' => 1, 'type' => 'route', 'icon' => 'la la-cog', 'level' => 10, 'group' => null, 'group_description' => null],
            ['id' => 2, 'created_at' => now(), 'updated_at' => now(), 'description' => json_encode(["es" => "Usuarios", "en" => "Users"]), 'route' => '/admin/users',
                'pmenus_id' => 1, 'order' => 1, 'deep' => 2, 'type' => 'route', 'icon' => 'la la-user', 'level' => 10, 'group' => null, 'group_description' => null],
            ['id' => 3, 'created_at' => now(), 'updated_at' => now(), 'description' => json_encode(["es" => "Elecciones", "en" => "Elections"]), 'route' => '/elections',
                'pmenus_id' => null, 'order' => 2, 'deep' => 1, 'type' => 'route', 'icon' => 'las la-envelope', 'level' => 1, 'group' => null, 'group_description' => null],
            ['id' => 4, 'created_at' => now(), 'updated_at' => now(), 'description' => json_encode(["es" => "Listados", "en" => "Listing"]), 'route' => '/elections/voters',
                'pmenus_id' => 3, 'order' => 1, 'deep' => 2, 'type' => 'route', 'icon' => 'la la-file-text-o', 'level' => 1, 'group' => null, 'group_description' => null],
            ['id' => 5, 'created_at' => now(), 'updated_at' => now(), 'description' => json_encode(["es" => "Votación", "en" => "Voting"]), 'route' => '/elections/voting',
                'pmenus_id' => 3, 'order' => 2, 'deep' => 2, 'type' => 'route', 'icon' => 'las la-vote-yea', 'level' => 1, 'group' => null, 'group_description' => null],
            ['id' => 6, 'created_at' => now(), 'updated_at' => now(), 'description' => json_encode(["es" => "Cuenta-votos", "en" => "Votes counting"]), 'route' => '/elections/votes-counting',
                'pmenus_id' => 3, 'order' => 3, 'deep' => 2, 'type' => 'route', 'icon' => 'las la-vote-yea', 'level' => 1, 'group' => null, 'group_description' => null],
            ['id' => 7, 'created_at' => now(), 'updated_at' => now(), 'description' => json_encode(["es" => "Informe participación", "en" => "Participation report"]), 'route' => '/elections/voters-summary',
                'pmenus_id' => 3, 'order' => 4, 'deep' => 2, 'type' => 'route', 'icon' => 'la la-file-text-o', 'level' => 1, 'group' => null, 'group_description' => null],
            ['id' => 8, 'created_at' => now(), 'updated_at' => now(), 'description' => json_encode(["es" => "Informe votos", "en" => "Votes report"]), 'route' => '/elections/votes-summary',
                'pmenus_id' => 3, 'order' => 4, 'deep' => 2, 'type' => 'route', 'icon' => 'la la-file-text-o', 'level' => 1, 'group' => null, 'group_description' => null],
            ['id' => 9, 'created_at' => now(), 'updated_at' => now(), 'description' => json_encode(["es" => "Reparto de concejales", "en" => "Distribution of councilors"]), 'route' => '/elections/councilors-distribution',
                'pmenus_id' => 3, 'order' => 4, 'deep' => 2, 'type' => 'route', 'icon' => 'las la-users', 'level' => 1, 'group' => null, 'group_description' => null],
        ];

        Menu::upsert($records, ['id'], ['description', 'route', 'pmenus_id', 'order', 'deep', 'type', 'icon', 'level', 'group', 'group_description', 'created_at', 'updated_at']);

        Schema::enableForeignKeyConstraints();
    }
}
