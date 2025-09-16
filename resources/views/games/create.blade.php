@extends('layouts.app')

@section('content')
<h2>Ajouter un match</h2>

<form action="{{ route('games.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>Date</label>
        <input type="datetime-local" name="date" class="form-control @error('date') is-invalid @enderror" required>
        @error('date') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
        <label>Lieu</label>
        <input type="text" name="location" class="form-control @error('location') is-invalid @enderror" required>
        @error('location') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
        <label>Compétition</label>
        <input type="text" name="competition" class="form-control">
    </div>

    <div class="mb-3">
        <label>Arbitre</label>
        <input type="text" name="referee" class="form-control">
    </div>

    <button class="btn btn-primary">Enregistrer</button>
    <a href="{{ route('games.index') }}" class="btn btn-secondary">Annuler</a>
</form>
@endsection
