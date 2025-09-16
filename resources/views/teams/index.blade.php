@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Liste des équipes</h2>
    <a href="{{ route('teams.create') }}" class="btn btn-success">+ Ajouter une équipe</a>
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
                    <th>Pays</th>
                    <th>Nombre de joueurs</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($teams as $team)
                <tr>
                    <td>{{ $team->name }}</td>
                    <td>{{ $team->country }}</td>
                    <td>{{ $team->players()->count() }}</td>
                    <td>
                        <a href="{{ route('teams.show',$team) }}" class="btn btn-info btn-sm">Voir</a>
                        <a href="{{ route('teams.edit',$team) }}" class="btn btn-warning btn-sm">Modifier</a>
                        <form action="{{ route('teams.destroy',$team) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('Supprimer cette équipe ?')">Supprimer</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
