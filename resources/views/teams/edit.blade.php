@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-warning text-dark">
        <h3 class="mb-0">Modifier l'équipe</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('teams.update',$team) }}" method="POST">
            @csrf @method('PUT')
            <div class="mb-3">
                <label class="form-label">Nom</label>
                <input type="text" name="name" value="{{ $team->name }}" class="form-control @error('name') is-invalid @enderror">
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Pays</label>
                <input type="text" name="country" value="{{ $team->country }}" class="form-control @error('country') is-invalid @enderror">
                @error('country') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Ville</label>
                <input type="text" name="city" value="{{ $team->city }}" class="form-control @error('city') is-invalid @enderror">
                @error('city') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Date de création</label>
                <input type="date" name="creation_date" value="{{ $team->creation_date }}" class="form-control @error('creation_date') is-invalid @enderror">
                @error('creation_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="d-flex justify-content-end">
                <a href="{{ route('teams.index') }}" class="btn btn-secondary me-2">Annuler</a>
                <button class="btn btn-warning">Mettre à jour</button>
            </div>
        </form>
    </div>
</div>
@endsection
