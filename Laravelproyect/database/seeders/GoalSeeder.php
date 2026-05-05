<?php

namespace Database\Seeders;

use App\Models\Goal;
use Illuminate\Database\Seeder;

class GoalSeeder extends Seeder
{
    public function run(): void
    {
        $goals = [
            [
                'name' => 'Gol normal',
                'description' => 'Disparo desde dentro del área',
                'player_id' => 1, 
                'game_id' => 1
            ],
            

            [
                'name' => 'Gol de cabeza',
                'description' => 'Centro desde la derecha',
                'player_id' => 7,   
                'game_id' => 2
            ],
            [
                'name' => 'Gol normal',
                'description' => 'Jugada individual por la izquierda',
                'player_id' => 6,   
                'game_id' => 2
            ],
            [
                'name' => 'Gol de penal',
                'description' => 'Penal cometido sobre Dybala',
                'player_id' => 17, 
                'game_id' => 2
            ],
            [
                'name' => 'Gol normal',
                'description' => 'Remate de primera',
                'player_id' => 9,   
                'game_id' => 2
            ],
            

            [
                'name' => 'Gol de cabeza',
                'description' => 'Centro de Kostic',
                'player_id' => 11, 
                'game_id' => 3
            ],
            [
                'name' => 'Gol normal',
                'description' => 'Contraataque rápido',
                'player_id' => 31,  
                'game_id' => 3
            ],
            [
                'name' => 'Gol de penal',
                'description' => 'Penal por mano en el área',
                'player_id' => 12,  
                'game_id' => 3
            ],
            [
                'name' => 'Tiro libre',
                'description' => 'Tiro libre directo',
                'player_id' => 32,  
                'game_id' => 3
            ],
            

            [
                'name' => 'Gol normal',
                'description' => 'Pase filtrado de Pellegrini',
                'player_id' => 17, 
                'game_id' => 4
            ],
            [
                'name' => 'Gol de penal',
                'description' => 'Penal por derribo en el área',
                'player_id' => 16, 
                'game_id' => 4
            ],
            
            [
                'name' => 'Gol de cabeza',
                'description' => 'Centro de Kvaratskhelia',
                'player_id' => 21,  
                'game_id' => 5
            ],
            [
                'name' => 'Gol normal',
                'description' => 'Regate y disparo',
                'player_id' => 22, 
                'game_id' => 5
            ],
            [
                'name' => 'Gol normal',
                'description' => 'Jugada personal',
                'player_id' => 6,   
                'game_id' => 5
            ],
            

            [
                'name' => 'Gol de penal',
                'description' => 'Penal cometido sobre Immobile',
                'player_id' => 26,  
                'game_id' => 6
            ],
            [
                'name' => 'Gol de cabeza',
                'description' => 'Centro de Ferguson',
                'player_id' => 41,  
                'game_id' => 6
            ],
            
            [
                'name' => 'Gol normal',
                'description' => 'Disparo de larga distancia',
                'player_id' => 30, 
                'game_id' => 7
            ],
            [
                'name' => 'Gol de penal',
                'description' => 'Penal cometido sobre Thuram',
                'player_id' => 1,   
                'game_id' => 7
            ],
            [
                'name' => 'Gol normal',
                'description' => 'Contraataque',
                'player_id' => 3,  
                'game_id' => 7
            ],

            [
                'name' => 'Gol normal',
                'description' => 'Jugada en equipo',
                'player_id' => 31, 
                'game_id' => 8
            ],
            [
                'name' => 'Gol de cabeza',
                'description' => 'Centro de Koopmeiners',
                'player_id' => 32,  
                'game_id' => 8
            ],
            [
                'name' => 'Tiro libre',
                'description' => 'Tiro libre indirecto',
                'player_id' => 33,  
                'game_id' => 8
            ],
            
            

            [
                'name' => 'Gol de cabeza',
                'description' => 'Centro de Dimarco',
                'player_id' => 2,  
                'game_id' => 10
            ],
            [
                'name' => 'Autogol',
                'description' => 'Desvío involuntario de Maignan',
                'player_id' => 10, 
                'game_id' => 10
            ],
            [
                'name' => 'Gol de cabeza',
                'description' => 'Centro de Hernández',
                'player_id' => 7,   
                'game_id' => 10
            ],
        ];

        foreach ($goals as $goal) {
            Goal::create($goal);
        }
    }
}