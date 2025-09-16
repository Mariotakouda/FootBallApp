<?php

namespace App\Http\Controllers;

use App\Models\Goal;
use App\Models\Player;
use App\Models\Game;
use Illuminate\Http\Request;

class GoalController extends Controller
{
    public function index()
    {
        $goals = Goal::with(['player','game'])->get();
        return view('goals.index', compact('goals'));
    }

    public function create()
    {
        $players = Player::all();
        $games = Game::all();
        return view('goals.create', compact('players','games'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'minute' => 'required|integer|min:1|max:120',
            'player_id' => 'required|exists:players,id',
            'game_id' => 'required|exists:games,id'
        ]);

        Goal::create($request->all());

        return redirect()->route('goals.index')->with('success', 'But ajouté');
    }

    public function edit(Goal $goal)
    {
        $players = Player::all();
        $games = Game::all();
        return view('goals.edit', compact('goal','players','games'));
    }

    public function update(Request $request, Goal $goal)
    {
        $request->validate([
            'minute' => 'required|integer|min:1|max:120',
            'player_id' => 'required|exists:players,id',
            'game_id' => 'required|exists:games,id'
        ]);

        $goal->update($request->all());

        return redirect()->route('goals.index')->with('success', 'But mis à jour');
    }

    public function destroy(Goal $goal)
    {
        $goal->delete();
        return redirect()->route('goals.index')->with('success', 'But supprimé');
    }
}
