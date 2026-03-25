<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\League;
use Illuminate\Support\Str;

class LeagueSeeder extends Seeder
{
    public function run(): void
    {
        League::create([
            'name' => 'Super League',
            'slug' => Str::slug('Super League'),
            'logo' => 'super-league.png',
            'season' => '2025/2026',
            'is_active' => true
        ]);
    }
}
