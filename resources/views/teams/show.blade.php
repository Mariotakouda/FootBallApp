@extends('layouts.app')

@section('title', 'Détails équipe')

@section('content')
<h1>{{ $team->name }}</h1>
<p><strong>Pays :</strong> {{ $team->country }}</p>
<p><strong>Ville :</strong> {{ $team->city }}</p>
<a href="{{ route('teams.index') }}" class="btn btn-secondary">⬅ Retour</a>
@endsection
