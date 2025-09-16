@extends('layouts.app')

@section('content')
<h2>Modifier un match</h2>

<form action="{{ route('games.update',$game) }}" method="POST">
    @csrf @method('PUT')

    <div class="mb-3">
        <label>Date</label>
        <input type="datetime-local" name="date" value="{{ $game->date }}" class="form-control">
    </div>

    <div class="mb-3">
        <label>Lieu</label>
        <input type="text" name="location" value="{{ $game->location }}" class="form-control">
    </div>

    <div class="mb-3">
        <label>Compétition</label>
        <input type="text" name="competition" value="{{ $game->competition }}" class="form-control">
    </div>

    <div class="mb-3">
        <label>Arbitre</label>
        <input type="text" name="referee" value="{{ $game->referee }}" class="form-control">
    </div>

    <button class="btn btn-primary">Mettre à jour</button>
    <a href="{{ route('games.index') }}" class="btn btn-secondary">Annuler</a>
</form>
@endsection
