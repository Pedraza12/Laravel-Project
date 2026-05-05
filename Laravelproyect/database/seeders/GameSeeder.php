<?php

namespace Database\Seeders;

use App\Models\Game;
use Illuminate\Database\Seeder;

class GameSeeder extends Seeder
{
    public function run(): void
    {
        $games = [
            [
                'date' => '2024-02-04 20:45:00',
                'local_goals' => 1,
                'away_goals' => 0,
            ],

            [
                'date' => '2024-01-14 20:45:00',
                'local_goals' => 3,
                'away_goals' => 1,
            ],

            [
                'date' => '2024-03-10 20:45:00',
                'local_goals' => 2,
                'away_goals' => 2,
            ],

            [
                'date' => '2024-02-28 18:30:00',
                'local_goals' => 2,
                'away_goals' => 0,
            ],

            [
                'date' => '2024-03-17 20:45:00',
                'local_goals' => 2,
                'away_goals' => 1,
            ],

            [
                'date' => '2024-02-18 15:00:00',
                'local_goals' => 1,
                'away_goals' => 1,
            ],

            [
                'date' => '2024-01-27 18:00:00',
                'local_goals' => 1,
                'away_goals' => 2,
            ],

            [
                'date' => '2024-03-03 15:00:00',
                'local_goals' => 3,
                'away_goals' => 0,
            ],

            [
                'date' => '2024-02-11 12:30:00',
                'local_goals' => 0,
                'away_goals' => 0,
            ],

            [
                'date' => '2024-04-21 20:45:00',
                'local_goals' => 2,
                'away_goals' => 1,
            ],
        ];

        foreach ($games as $game) {
            Game::create($game);
        }
    }
}
