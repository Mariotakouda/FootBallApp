@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <h3>{{ $player->full_name }}</h3>
        <ul>
            <li>Âge : {{ $player->age }}</li>
            <li>Numéro : {{ $player->bib }}</li>
            <li>Poste : {{ $player->position }}</li>
            <li>Équipe : {{ $player->team?->name }}</li>
        </ul>
        <a href="{{ route('players.index') }}" class="btn btn-secondary">⬅ Retour</a>
    </div>
</div>
@endsection
