@extends('layouts.app')

@section('content')

<style>
     body {
            background-image: url('https://africa.simplonline.co/_next/image?url=https%3A%2F%2Fsimplonline-v3-prod.s3.eu-west-3.amazonaws.com%2Fmedia%2Fimage%2Fjpg%2Fphoto-1486286701208-1d58e9338013-689441181d447426960626.jpg&w=1280&q=75');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            min-height: 100vh;
            position: relative;
        }

</style>

<div class="container">
    <h1 class="mb-4 text-center">TABLEAU DES ACTIVITES</h1>

    <!-- Statistiques principales -->
    <div class="row text-center mb-4">
        <div class="col-md-3 mb-3">
            <div class="card shadow-sm text-white bg-primary p-3 rounded-3">
                <h4 class="mb-0">{{ $teams->count() }}</h4>
                <small>Équipes</small>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card shadow-sm text-white bg-success p-3 rounded-3">
                <h4 class="mb-0">{{ $players->count() }}</h4>
                <small>Joueurs</small>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card shadow-sm text-dark bg-warning p-3 rounded-3">
                <h4 class="mb-0">{{ $games->count() }}</h4>
                <small>Matchs</small>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card shadow-sm text-white bg-danger p-3 rounded-3">
                <h4 class="mb-0">{{ $goals->count() }}</h4>
                <small>Buts</small>
            </div>
        </div>
    </div>

    <!-- Section gestion rapide -->
    <div class="row">
        <div class="col-md-6 mb-3">
            <div class="card shadow-sm p-3">
                <h5 class="card-title">Gestion des Équipes</h5>
                <p class="card-text">Ajoutez, modifiez ou supprimez vos équipes.</p>
                <a href="{{ route('teams.index') }}" class="btn btn-primary">Voir les équipes</a>
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <div class="card shadow-sm p-3">
                <h5 class="card-title">Gestion des Joueurs</h5>
                <p class="card-text">Ajoutez et gérez les joueurs.</p>
                <a href="{{ route('players.index') }}" class="btn btn-success">Voir les joueurs</a>
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <div class="card shadow-sm p-3">
                <h5 class="card-title">Gestion des Matchs</h5>
                <p class="card-text">Suivez les matchs programmés et joués.</p>
                <a href="{{ route('games.index') }}" class="btn btn-warning">Voir les matchs</a>
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <div class="card shadow-sm p-3">
                <h5 class="card-title">Gestion des Buts</h5>
                <p class="card-text">Suivez les statistiques des buts.</p>
                <a href="{{ route('goals.index') }}" class="btn btn-danger">Voir les buts</a>
            </div>
        </div>
    </div>
</div>
@endsection
