@extends('layouts.app')

@section('title', 'Liste des buts')

@section('content')
<h1>Liste des buts</h1>
<a href="{{ route('goals.create') }}" class="btn btn-primary mb-3">➕ Nouveau but</a>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Joueur</th>
            <th>Match</th>
            <th>Minute</th>
            <th>Seconde</th>
            <th>Type</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($goals as $goal)
        <tr>
            <td>{{ $goal->player?->full_name }}</td>
            <td>{{ $goal->game?->place }} ({{ $goal->game?->date }})</td>
            <td>{{ $goal->min }}</td>
            <td>{{ $goal->sec }}</td>
            <td>{{ $goal->type }}</td>
            <td>
                <a href="{{ route('goals.show', $goal) }}" class="btn btn-info btn-sm">Voir</a>
                <a href="{{ route('goals.edit', $goal) }}" class="btn btn-warning btn-sm">Modifier</a>
                <form action="{{ route('goals.destroy', $goal) }}" method="POST" style="display:inline;">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ce but ?')">Supprimer</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
<h3></h3>