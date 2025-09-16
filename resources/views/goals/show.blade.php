@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <h3>But à la {{ $goal->minute }}'</h3>
        <p><strong>Joueur :</strong> {{ $goal->player->full_name }}</p>
        <p><strong>Match :</strong> {{ $goal->game->competition }} - {{ $goal->game->location }} ({{ $goal->game->date }})</p>
        <p><strong>Type :</strong> {{ $goal->type }}</p>
        <a href="{{ route('goals.index') }}" class="btn btn-secondary">⬅ Retour</a>
    </div>
</div>
@endsection
