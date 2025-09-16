@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Liste des matchs</h2>
    <a href="{{ route('games.create') }}" class="btn btn-success">+ Ajouter un match</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">
    <thead class="table-dark">
        <tr>
            <th>Date</th>
            <th>Lieu</th>
            <th>Compétition</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($games as $game)
        <tr>
            <td>{{ \Carbon\Carbon::parse($game->date)->format('d/m/Y H:i') }}</td>
            <td>{{ $game->location }}</td>
            <td>{{ $game->competition }}</td>
            <td>
                <a href="{{ route('games.edit',$game) }}" class="btn btn-warning btn-sm">Modifier</a>
                <form action="{{ route('games.destroy',$game) }}" method="POST" class="d-inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ce match ?')">Supprimer</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
