<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\Http\Request;

class GameController extends Controller
{
    public function index()
    {
        $games = Game::all();
        return view('games.index', compact('games'));
    }

    public function create()
    {
        return view('games.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'location' => 'required|string|max:255',
            'date' => 'required|date'
        ]);

        Game::create($request->all());

        return redirect()->route('games.index')->with('success', 'Match ajouté');
    }

    public function edit(Game $game)
    {
        return view('games.edit', compact('game'));
    }

    public function update(Request $request, Game $game)
    {
        $request->validate([
            'location' => 'required|string|max:255',
            'date' => 'required|date'
        ]);

        $game->update($request->all());

        return redirect()->route('games.index')->with('success', 'Match mis à jour');
    }

    public function destroy(Game $game)
    {
        $game->delete();
        return redirect()->route('games.index')->with('success', 'Match supprimé');
    }
}
