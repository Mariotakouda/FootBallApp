@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-success text-white">
        <h3 class="mb-0">Ajouter une équipe</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('teams.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Nom</label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror">
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Pays</label>
                <input type="text" name="country" class="form-control @error('country') is-invalid @enderror">
                @error('country') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Ville</label>
                <input type="text" name="city" class="form-control @error('city') is-invalid @enderror">
                @error('city') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Date de création</label>
                <input type="date" name="creation_date" class="form-control @error('creation_date') is-invalid @enderror">
                @error('creation_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="d-flex justify-content-end">
                <a href="{{ route('teams.index') }}" class="btn btn-secondary me-2">Annuler</a>
                <button class="btn btn-success">Enregistrer</button>
            </div>
        </form>
    </div>
</div>
@endsection
