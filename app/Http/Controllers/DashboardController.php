<?php

namespace App\Http\Controllers;

use App\Models\Team;
use App\Models\Player;
use App\Models\Game;
use App\Models\Goal;

class DashboardController extends Controller
{
    public function index()
    {
        $teams   = Team::all();
        $players = Player::all();
        $games   = Game::all();
        $goals   = Goal::all();

        return view('dashboard', compact('teams', 'players', 'games', 'goals'));
    }
}
