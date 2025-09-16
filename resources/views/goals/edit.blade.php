@extends('layouts.app')

@section('content')
<h2>Modifier un but</h2>

<form action="{{ route('goals.update',$goal) }}" method="POST">
    @csrf @method('PUT')

    <div class="mb-3">
        <label>Minute</label>
        <input type="number" name="minute" value="{{ $goal->minute }}" class="form-control">
    </div>

    <div class="mb-3">
        <label>Seconde</label>
        <input type="number" name="sec" value="{{ $goal->sec }}" class="form-control">
    </div>

    <div class="mb-3">
        <label>Type</label>
        <input type="text" name="type" value="{{ $goal->type }}" class="form-control">
    </div>

    <div class="mb-3">
        <label>Joueur</label>
        <select name="player_id" class="form-control">
            @foreach($players as $player)
                <option value="{{ $player->id }}" {{ $goal->player_id == $player->id ? 'selected' : '' }}>
                    {{ $player->full_name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Match</label>
        <select name="game_id" class="form-control">
            @foreach($games as $game)
                <option value="{{ $game->id }}" {{ $goal->game_id == $game->id ? 'selected' : '' }}>
                    {{ \Carbon\Carbon::parse($game->date)->format('d/m/Y H:i') }} - {{ $game->location }}
                </option>
            @endforeach
        </select>
    </div>

    <button class="btn btn-primary">Mettre à jour</button>
    <a href="{{ route('goals.index') }}" class="btn btn-secondary">Annuler</a>
</form>
@endsection
