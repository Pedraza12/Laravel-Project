<?php

namespace Database\Seeders;

use App\Models\President;
use Illuminate\Database\Seeder;

class PresidentSeeder extends Seeder
{
    public function run(): void
    {
        $presidents = [
            ['name' => 'Steven Zhang', 'year' => 2018],
            ['name' => 'Paolo Scaroni', 'year' => 2018],
            ['name' => 'Andrea Agnelli', 'year' => 2010],
            ['name' => 'Daniele De Rossi', 'year' => 2024],
            ['name' => 'Aurelio De Laurentiis', 'year' => 2004],
            ['name' => 'Claudio Lotito', 'year' => 2004],
            ['name' => 'Rocco Commisso', 'year' => 2019],
            ['name' => 'Giuseppe Marotta', 'year' => 2021],
            ['name' => 'Antonio Percassi', 'year' => 2010],
            ['name' => 'Joey Saputo', 'year' => 2014],
        ];

        foreach ($presidents as $president) {
            President::create($president);
        }
    }
}