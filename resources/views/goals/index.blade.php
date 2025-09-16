@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Liste des buts</h2>
    <a href="{{ route('goals.create') }}" class="btn btn-success">+ Ajouter un but</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">
    <thead class="table-dark">
        <tr>
            <th>Minute</th>
            <th>Joueur</th>
            <th>Match</th>
            <th>Type</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($goals as $goal)
        <tr>
            <td>{{ $goal->minute }}'</td>
            <td>{{ $goal->player?->full_name }}</td>
            <td>{{ \Carbon\Carbon::parse($goal->game->date)->format('d/m/Y H:i') }} - {{ $goal->game->location }}</td>
            <td>{{ $goal->type }}</td>
            <td>
                <a href="{{ route('goals.show',$goal) }}" class="btn btn-info btn-sm">Voir</a>
                <a href="{{ route('goals.edit',$goal) }}" class="btn btn-warning btn-sm">Modifier</a>
                <form action="{{ route('goals.destroy',$goal) }}" method="POST" class="d-inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ce but ?')">Supprimer</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
