@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-success text-white">
        <h3 class="mb-0">Ajouter un joueur</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('players.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nom complet</label>
                <input type="text" name="full_name" class="form-control @error('full_name') is-invalid @enderror">
                @error('full_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Âge</label>
                <input type="number" name="age" class="form-control @error('age') is-invalid @enderror">
                @error('age') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Numéro (Bib)</label>
                <input type="number" name="bib" class="form-control @error('bib') is-invalid @enderror">
                @error('bib') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Poste</label>
                <input type="text" name="position" class="form-control @error('position') is-invalid @enderror">
                @error('position') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Équipe</label>
                <select name="team_id" class="form-select @error('team_id') is-invalid @enderror">
                    <option value="">-- Choisir une équipe --</option>
                    @foreach($teams as $team)
                        <option value="{{ $team->id }}">{{ $team->name }}</option>
                    @endforeach
                </select>
                @error('team_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="d-flex justify-content-end">
                <a href="{{ route('players.index') }}" class="btn btn-secondary me-2">Annuler</a>
                <button class="btn btn-success">Enregistrer</button>
            </div>
        </form>
    </div>
</div>
@endsection
