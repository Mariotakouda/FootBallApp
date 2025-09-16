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


    .overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        /* background: rgba(232, 235, 232, 0.6); filtre vert foncé transparent */
    }

    header {
        position: relative;
        z-index: 2;
        text-align: center;
        padding: 100px 20px;
    }

    header h1 {
        font-size: 3rem;
        font-weight: bold;
    }

    header p {
        font-size: 1.2rem;
    }

    .btn-connexion {
        background-color: #228B22;
        color: white;
        padding: 12px 30px;
        font-size: 1.1rem;
        border-radius: 8px;
        text-decoration: none;
        transition: background 0.3s;
    }

    .btn-connexion:hover {
        background-color: #32CD32;
    }
</style>

<div class="overlay"></div>

<header>
    <h1>Bienvenue sur notre Web Application VIVA-FOOT</h1>
    <p>Gérez vos équipes, joueurs, matchs et buts comme un vrai entraîneur !</p>
    <a href="{{ route('login') }}" class="btn-connexion">Connexion</a>
</header>
@endsection
