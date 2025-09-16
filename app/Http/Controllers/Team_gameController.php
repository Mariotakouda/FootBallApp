<?php

namespace App\Http\Controllers;

use App\Models\Team_game;
use App\Models\Team;
use App\Models\Game;
use Illuminate\Http\Request;

class TeamGameController extends Controller
{
    public function index()
    {
        $teamGames = Team_game::with(['team', 'game'])->get();
        return view('team_games.index', compact('team_games'));
    }

    public function create()
    {
        $teams = Team::all();
        $games = Game::all();
        return view('team_games.create', compact('teams', 'games'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'team_id' => 'required|exists:teams,id',
            'game_id' => 'required|exists:games,id',
        ]);

        Team_game::create($request->all());

        return redirect()->route('team_games.index')
                         ->with('success', 'Équipe ajoutée au match avec succès');
    }

    public function show(Team_game $team_game)
    {
        return view('team_games.show', compact('team_game'));
    }

    public function edit(Team_game $team_game)
    {
        $teams = Team::all();
        $games = Game::all();
        return view('team_games.edit', compact('team_game', 'teams', 'games'));
    }

    public function update(Request $request, Team_game $team_game)
    {
        $request->validate([
            'team_id' => 'required|exists:teams,id',
            'game_id' => 'required|exists:games,id',
        ]);

        $team_game->update($request->all());

        return redirect()->route('team_games.index')
                         ->with('success', 'Association équipe/match mise à jour');
    }

    public function destroy(Team_game $team_game)
    {
        $team_game->delete();

        return redirect()->route('team_games.index')
                         ->with('success', 'Association supprimée avec succès');
    }
}
