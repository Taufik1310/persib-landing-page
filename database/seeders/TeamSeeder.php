<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Team;
use Illuminate\Support\Str;

class TeamSeeder extends Seeder
{
    public function run(): void
    {
        $teams = [
            ['name' => 'Persib Bandung', 'logo' => 'persib.png', 'city' => 'Bandung'],
            ['name' => 'Semen Padang FC', 'logo' => 'semen-padang.png', 'city' => 'Padang'],
            ['name' => 'Bali United FC', 'logo' => 'bali-united.png', 'city' => 'Bali'],
            ['name' => 'Dewa United', 'logo' => 'dewa-united.png', 'city' => 'Banten'],
            ['name' => 'Arema FC', 'logo' => 'arema.png', 'city' => 'Malang'],
            ['name' => 'Bhayangkara FC', 'logo' => 'bhayangkara.png', 'city' => 'Jakarta'],
        ];

        foreach ($teams as $team) {
            Team::create([
                'name' => $team['name'],
                'slug' => Str::slug($team['name']),
                'logo' => $team['logo'],
                'city' => $team['city'],
                'is_active' => true
            ]);
        }
    }
}
