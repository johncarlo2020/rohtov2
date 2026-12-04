<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Station;
use App\Models\Workshop;
use Spatie\Permission\Models\Role;
use App\Models\User;
use App\Models\AppointmentDate;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class StationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $stations = [
            1 => [
                'name' => 'Genting SkyWorlds Theme Park (Gateway Entrance)',
                'description' => '云顶天城世界主题乐园（云天大道入口处）',
            ],
            2 => [
                'name' => 'Arena of Stars',
                'description' => '云星剧场',
            ],
            3 => [
                'name' => 'Genting SkyWorlds Theme Park (Studio Plaza)',
                'description' => '云顶天城世界主题乐园（时光广场）',
            ],
            4 => [
                'name' => 'Kimhua Atrium',
                'description' => '金华庭',
            ],
            5 => [
                'name' => 'Pavilion Hall (Near Skytropolis Indoor Theme Park)',
                'description' => 'Pavilion Hall (邻近天城室内游乐园)',
            ],
            6 => [
                'name' => "SkyAvenue (Near Level 1, Swensen's)",
                'description' => "云天大道（邻近Level 1, Swensen's）",
            ],
            7 => [
                'name' => 'Gift Redemption',
                'description' => null,
            ],
        ];

        foreach ($stations as $id => $data) {
            DB::table('stations')->updateOrInsert(
                ['id' => $id],
                array_merge($data, ['created_at' => now(), 'updated_at' => now()])
            );
        }

        Role::firstOrCreate(['name' => 'client']);
        Role::firstOrCreate(['name' => 'admin']);
        Role::firstOrCreate(['name' => 'Super Admin']);
        Role::firstOrCreate(['name' => 'Campaign Admin']);
        Role::firstOrCreate(['name' => 'Redemption Staff']);

        $user = User::firstOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'fname' => 'admin',
                'number' => '0123456789',
                'country' => 'Malaysia',
                'password' => Hash::make('WowsomeGenting2026'),
            ]
        );

        $user->assignRole('admin');
        $user->assignRole('Super Admin');

        // Seed Default Campaign Gift with 300 daily quota
        \App\Models\Gifts::updateOrCreate(
            ['id' => 1],
            [
                'name' => 'Winter Wonderland Treasure Hunt Reward',
                'stock_level' => 300,
            ]
        );
    }
}
