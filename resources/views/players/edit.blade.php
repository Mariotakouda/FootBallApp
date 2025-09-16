@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-warning text-dark">
        <h3 class="mb-0">Modifier le joueur</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('players.update',$player) }}" method="POST">
            @csrf @method('PUT')

            <div class="mb-3">
                <label>Nom complet</label>
                <input type="text" name="full_name" value="{{ $player->full_name }}" class="form-control">
            </div>

            <div class="mb-3">
                <label>Âge</label>
                <input type="number" name="age" value="{{ $player->age }}" class="form-control">
            </div>

            <div class="mb-3">
                <label>Numéro</label>
                <input type="number" name="bib" value="{{ $player->bib }}" class="form-control">
            </div>

            <div class="mb-3">
                <label>Poste</label>
                <input type="text" name="position" value="{{ $player->position }}" class="form-control">
            </div>

            <div class="mb-3">
                <label>Équipe</label>
                <select name="team_id" class="form-select">
                    @foreach($teams as $team)
                        <option value="{{ $team->id }}" {{ $player->team_id == $team->id ? 'selected' : '' }}>
                            {{ $team->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="d-flex justify-content-end">
                <a href="{{ route('players.index') }}" class="btn btn-secondary me-2">Annuler</a>
                <button class="btn btn-warning">Mettre à jour</button>
            </div>
        </form>
    </div>
</div>
@endsection
