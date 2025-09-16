@extends('layouts.app')

@section('content')
<h2>Ajouter un but</h2>

<form action="{{ route('goals.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label>Minute</label>
        <input type="number" name="minute" class="form-control @error('minute') is-invalid @enderror" required>
        @error('minute') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
        <label>Seconde</label>
        <input type="number" name="sec" class="form-control">
    </div>

    <div class="mb-3">
        <label>Type (ex: penalty, tête...)</label>
        <input type="text" name="type" class="form-control">
    </div>

    <div class="mb-3">
        <label>Joueur</label>
        <select name="player_id" class="form-control @error('player_id') is-invalid @enderror" required>
            <option value="">-- Choisir un joueur --</option>
            @foreach($players as $player)
                <option value="{{ $player->id }}">{{ $player->full_name }}</option>
            @endforeach
        </select>
        @error('player_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
        <label>Match</label>
        <select name="game_id" class="form-control @error('game_id') is-invalid @enderror" required>
            <option value="">-- Choisir un match --</option>
            @foreach($games as $game)
                <option value="{{ $game->id }}">
                    {{ \Carbon\Carbon::parse($game->date)->format('d/m/Y H:i') }} - {{ $game->location }}
                </option>
            @endforeach
        </select>
        @error('game_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <button class="btn btn-primary">Enregistrer</button>
    <a href="{{ route('goals.index') }}" class="btn btn-secondary">Annuler</a>
</form>
@endsection
