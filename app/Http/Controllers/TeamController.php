<?php
namespace App\Http\Controllers;

use App\Models\Team;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    public function index()
    {
        $teams = Team::all();
        return view('teams.index', compact('teams'));
    }

    public function create()
    {
        return view('teams.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'country' => 'required|string|max:100',
            'city' => 'required|string|max:100',
            'creation_date' => 'required|date',
            'description' => 'nullable|string',
            'logo' => 'nullable|string|max:255'
        ]);

        Team::create($request->only([
            'name','logo','country','city','description','creation_date'
        ]));

        return redirect()->route('teams.index')->with('success', 'Équipe ajoutée avec succès');
    }

    public function edit(Team $team)
    {
        return view('teams.edit', compact('team'));
    }

    public function update(Request $request, Team $team)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'country' => 'required|string|max:100',
            'city' => 'required|string|max:100',
            'creation_date' => 'required|date',
            'description' => 'nullable|string',
            'logo' => 'nullable|string|max:255'
        ]);

        $team->update($request->only([
            'name','logo','country','city','description','creation_date'
        ]));

        return redirect()->route('teams.index')->with('success', 'Équipe mise à jour');
    }

    public function destroy(Team $team)
    {
        $team->delete();
        return redirect()->route('teams.index')->with('success', 'Équipe supprimée');
    }
}
