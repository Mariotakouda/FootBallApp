@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Liste des joueurs</h2>
    <a href="{{ route('players.create') }}" class="btn btn-success">+ Ajouter un joueur</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-hover table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>Nom</th>
                    <th>Âge</th>
                    <th>Numéro</th>
                    <th>Poste</th>
                    <th>Équipe</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($players as $player)
                <tr>
                    <td>{{ $player->full_name }}</td>
                    <td>{{ $player->age }}</td>
                    <td>{{ $player->bib }}</td>
                    <td>{{ $player->position }}</td>
                    <td>{{ $player->team?->name }}</td>
                    <td>
                        <a href="{{ route('players.show',$player) }}" class="btn btn-info btn-sm">Voir</a>
                        <a href="{{ route('players.edit',$player) }}" class="btn btn-warning btn-sm">Modifier</a>
                        <form action="{{ route('players.destroy',$player) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ce joueur ?')">Supprimer</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
