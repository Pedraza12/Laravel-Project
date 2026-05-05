<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TeamGameSeeder extends Seeder
{
    public function run(): void
    {
        
        $teamGame = [
            ['team_id' => 1, 'game_id' => 1],
            ['team_id' => 3, 'game_id' => 1],
            
            ['team_id' => 2, 'game_id' => 2],
            ['team_id' => 4, 'game_id' => 2],
            
            ['team_id' => 3, 'game_id' => 3],
            ['team_id' => 8, 'game_id' => 3],
            
            ['team_id' => 4, 'game_id' => 4],
            ['team_id' => 10, 'game_id' => 4],
            
            ['team_id' => 5, 'game_id' => 5],
            ['team_id' => 2, 'game_id' => 5],
            
            ['team_id' => 6, 'game_id' => 6],
            ['team_id' => 9, 'game_id' => 6],
            
            ['team_id' => 7, 'game_id' => 7],
            ['team_id' => 1, 'game_id' => 7],
            
            ['team_id' => 8, 'game_id' => 8],
            ['team_id' => 9, 'game_id' => 8],
            
            ['team_id' => 9, 'game_id' => 9],
            ['team_id' => 7, 'game_id' => 9],
            
            ['team_id' => 1, 'game_id' => 10],
            ['team_id' => 2, 'game_id' => 10],
        ];

        foreach ($teamGame as $tg) {
            DB::table('team_game')->insert($tg);
        }
    }
}