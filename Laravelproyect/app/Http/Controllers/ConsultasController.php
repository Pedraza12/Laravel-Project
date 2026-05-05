<?php

namespace App\Http\Controllers;

use App\Models\Team;
use App\Models\Player;
use App\Models\Game;
use App\Models\President;
use Illuminate\Http\Request;

class ConsultasController extends Controller
{
    public function consulta1()
    {
        return response()->json(Team::with('president')->get());
    }
    
    public function consulta2()
    {
        return response()->json(Player::with('goals')->get());
    }
    
    public function consulta3()
    {
        return response()->json(Game::with(['goals.player'])->get());
    }
    
    public function consulta4()
    {
        return response()->json(Game::with(['teams', 'goals.player'])->get());
    }
    
    public function consulta5()
    {
        return response()->json(President::with('team.players.goals.game')->get());
    }
}
