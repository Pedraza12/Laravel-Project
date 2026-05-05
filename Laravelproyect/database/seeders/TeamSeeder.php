<?php

namespace Database\Seeders;

use App\Models\Team;
use Illuminate\Database\Seeder;

class TeamSeeder extends Seeder
{
    public function run(): void
    {
        $teams = [
            [
                'name' => 'Internazionale Milano',
                'city' => 'Milán',
                'stadium' => 'Giuseppe Meazza',
                'capacity' => 75717,
                'year_of_fundation' => 1908,
                'president_id' => 1
            ],
            [
                'name' => 'AC Milan',
                'city' => 'Milán',
                'stadium' => 'Giuseppe Meazza',
                'capacity' => 75717,
                'year_of_fundation' => 1899,
                'president_id' => 2
            ],
            [
                'name' => 'Juventus FC',
                'city' => 'Turín',
                'stadium' => 'Allianz Stadium',
                'capacity' => 41507,
                'year_of_fundation' => 1897,
                'president_id' => 3
            ],
            [
                'name' => 'AS Roma',
                'city' => 'Roma',
                'stadium' => 'Olimpico',
                'capacity' => 72698,
                'year_of_fundation' => 1927,
                'president_id' => 4
            ],
            [
                'name' => 'SSC Napoli',
                'city' => 'Nápoles',
                'stadium' => 'Diego Armando Maradona',
                'capacity' => 54726,
                'year_of_fundation' => 1926,
                'president_id' => 5
            ],
            [
                'name' => 'SS Lazio',
                'city' => 'Roma',
                'stadium' => 'Olimpico',
                'capacity' => 72698,
                'year_of_fundation' => 1900,
                'president_id' => 6
            ],
            [
                'name' => 'ACF Fiorentina',
                'city' => 'Florencia',
                'stadium' => 'Artemio Franchi',
                'capacity' => 43147,
                'year_of_fundation' => 1926,
                'president_id' => 7
            ],
            [
                'name' => 'Atalanta BC',
                'city' => 'Bérgamo',
                'stadium' => 'Gewiss Stadium',
                'capacity' => 21300,
                'year_of_fundation' => 1907,
                'president_id' => 9
            ],
            [
                'name' => 'Bologna FC',
                'city' => 'Boloña',
                'stadium' => 'Renato Dall\'Ara',
                'capacity' => 38279,
                'year_of_fundation' => 1909,
                'president_id' => 10
            ],
            [
                'name' => 'Torino FC',
                'city' => 'Turín',
                'stadium' => 'Olimpico Grande Torino',
                'capacity' => 27958,
                'year_of_fundation' => 1906,
                'president_id' => 8
            ],
        ];

        foreach ($teams as $team) {
            Team::create($team);
        }
    }
}