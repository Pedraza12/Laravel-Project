<?php

namespace Database\Seeders;

use App\Models\Player;
use Illuminate\Database\Seeder;

class PlayerSeeder extends Seeder
{
    public function run(): void
    {
        $players = [
            ['name' => 'Lautaro Martínez', 'position' => 'Delantero', 'team_id' => 1],
            ['name' => 'Marcus Thuram', 'position' => 'Delantero', 'team_id' => 1],
            ['name' => 'Nicolò Barella', 'position' => 'Centrocampista', 'team_id' => 1],
            ['name' => 'Hakan Çalhanoğlu', 'position' => 'Centrocampista', 'team_id' => 1],
            ['name' => 'Federico Dimarco', 'position' => 'Defensa', 'team_id' => 1],
            
            ['name' => 'Rafael Leão', 'position' => 'Delantero', 'team_id' => 2],
            ['name' => 'Olivier Giroud', 'position' => 'Delantero', 'team_id' => 2],
            ['name' => 'Theo Hernández', 'position' => 'Defensa', 'team_id' => 2],
            ['name' => 'Christian Pulisic', 'position' => 'Delantero', 'team_id' => 2],
            ['name' => 'Mike Maignan', 'position' => 'Portero', 'team_id' => 2],
            
            ['name' => 'Dušan Vlahović', 'position' => 'Delantero', 'team_id' => 3],
            ['name' => 'Federico Chiesa', 'position' => 'Delantero', 'team_id' => 3],
            ['name' => 'Adrien Rabiot', 'position' => 'Centrocampista', 'team_id' => 3],
            ['name' => 'Manuel Locatelli', 'position' => 'Centrocampista', 'team_id' => 3],
            ['name' => 'Gleison Bremer', 'position' => 'Defensa', 'team_id' => 3],
            
            ['name' => 'Paulo Dybala', 'position' => 'Delantero', 'team_id' => 4],
            ['name' => 'Romelu Lukaku', 'position' => 'Delantero', 'team_id' => 4],
            ['name' => 'Lorenzo Pellegrini', 'position' => 'Centrocampista', 'team_id' => 4],
            ['name' => 'Bryan Cristante', 'position' => 'Centrocampista', 'team_id' => 4],
            ['name' => 'Gianluca Mancini', 'position' => 'Defensa', 'team_id' => 4],
            
            ['name' => 'Victor Osimhen', 'position' => 'Delantero', 'team_id' => 5],
            ['name' => 'Khvicha Kvaratskhelia', 'position' => 'Delantero', 'team_id' => 5],
            ['name' => 'Piotr Zieliński', 'position' => 'Centrocampista', 'team_id' => 5],
            ['name' => 'Stanislav Lobotka', 'position' => 'Centrocampista', 'team_id' => 5],
            ['name' => 'Giovanni Di Lorenzo', 'position' => 'Defensa', 'team_id' => 5],
            
            ['name' => 'Ciro Immobile', 'position' => 'Delantero', 'team_id' => 6],
            ['name' => 'Felipe Anderson', 'position' => 'Delantero', 'team_id' => 6],
            ['name' => 'Luis Alberto', 'position' => 'Centrocampista', 'team_id' => 6],
            ['name' => 'Mattia Zaccagni', 'position' => 'Centrocampista', 'team_id' => 6],
            ['name' => 'Ivan Provedel', 'position' => 'Portero', 'team_id' => 6],
            

            ['name' => 'Nicolás González', 'position' => 'Delantero', 'team_id' => 7],
            ['name' => 'Luka Jović', 'position' => 'Delantero', 'team_id' => 7],
            ['name' => 'Giacomo Bonaventura', 'position' => 'Centrocampista', 'team_id' => 7],
            ['name' => 'Sofyan Amrabat', 'position' => 'Centrocampista', 'team_id' => 7],
            ['name' => 'Cristiano Biraghi', 'position' => 'Defensa', 'team_id' => 7],
            
            ['name' => 'Ademola Lookman', 'position' => 'Delantero', 'team_id' => 8],
            ['name' => 'Teun Koopmeiners', 'position' => 'Centrocampista', 'team_id' => 8],
            ['name' => 'Marten de Roon', 'position' => 'Centrocampista', 'team_id' => 8],
            ['name' => 'Giorgio Scalvini', 'position' => 'Defensa', 'team_id' => 8],
            ['name' => 'Rafael Tolói', 'position' => 'Defensa', 'team_id' => 8],
            
            ['name' => 'Marko Arnautović', 'position' => 'Delantero', 'team_id' => 9],
            ['name' => 'Riccardo Orsolini', 'position' => 'Delantero', 'team_id' => 9],
            ['name' => 'Lewis Ferguson', 'position' => 'Centrocampista', 'team_id' => 9],
            ['name' => 'Nicolás Domínguez', 'position' => 'Centrocampista', 'team_id' => 9],
            ['name' => 'Stefan Posch', 'position' => 'Defensa', 'team_id' => 9],
            
            ['name' => 'Antonio Sanabria', 'position' => 'Delantero', 'team_id' => 10],
            ['name' => 'Nikola Vlašić', 'position' => 'Centrocampista', 'team_id' => 10],
            ['name' => 'Samuele Ricci', 'position' => 'Centrocampista', 'team_id' => 10],
            ['name' => 'Ricardo Rodríguez', 'position' => 'Defensa', 'team_id' => 10],
            ['name' => 'Vanja Milinković-Savić', 'position' => 'Portero', 'team_id' => 10],
        ];

        foreach ($players as $player) {
            Player::create($player);
        }
    }
}