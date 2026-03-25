<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Game;
use App\Models\Team;
use App\Models\League;
use Carbon\Carbon;

class GameSeeder extends Seeder
{
    public function run(): void
    {
        $league = League::where('slug', 'super-league')->first();

        $persib = Team::where('slug', 'persib-bandung')->first();
        $semenPadang = Team::where('slug', 'semen-padang-fc')->first();
        $baliUnited = Team::where('slug', 'bali-united-fc')->first();
        $dewaUnited = Team::where('slug', 'dewa-united')->first();
        $arema = Team::where('slug', 'arema-fc')->first();
        $bhayangkara = Team::where('slug', 'bhayangkara-fc')->first();

        $matches = [
            [
                'league_id' => $league->id,
                'home_team_id' => $semenPadang->id,
                'away_team_id' => $persib->id,
                'match_datetime' => Carbon::parse('2026-04-05 19:00:00'),
                'stadium' => 'HAJI AGUS SALIM',
                'status' => 'scheduled'
            ],
            [
                'league_id' => $league->id,
                'home_team_id' => $persib->id,
                'away_team_id' => $baliUnited->id,
                'match_datetime' => Carbon::parse('2026-04-12 19:00:00'),
                'stadium' => 'GELORA BANDUNG LAUTAN API',
                'status' => 'scheduled'
            ],
            [
                'league_id' => $league->id,
                'home_team_id' => $dewaUnited->id,
                'away_team_id' => $persib->id,
                'match_datetime' => Carbon::parse('2026-04-20 19:00:00'),
                'stadium' => 'BANTEN INTERNATIONAL STADIUM',
                'status' => 'scheduled'
            ],
            [
                'league_id' => $league->id,
                'home_team_id' => $persib->id,
                'away_team_id' => $arema->id,
                'match_datetime' => Carbon::parse('2026-04-24 19:00:00'),
                'stadium' => 'GELORA BANDUNG LAUTAN API',
                'status' => 'scheduled'
            ],
            [
                'league_id' => $league->id,
                'home_team_id' => $bhayangkara->id,
                'away_team_id' => $persib->id,
                'match_datetime' => Carbon::parse('2026-04-30 19:00:00'),
                'stadium' => 'PKOR SUMPAH PEMUDA',
                'status' => 'scheduled'
            ]
        ];

        foreach ($matches as $match) {
            Game::create($match);
        }
    }
}
