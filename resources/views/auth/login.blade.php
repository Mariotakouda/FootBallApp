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

    .card-header {
        background-color: #006400 !important; /* Vert foncé */
        color: white !important;
    }

    button.btn {
        background-color: #228B22 !important; /* Vert plus clair */
        color: white !important;
        transition: background-color 0.3s;
    }

    button.btn:hover {
        background-color: #32CD32 !important; /* Vert vif au hover */
    }
</style>

<body>
<div class="row justify-content-center">
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-header">
                <h4 class="mb-0">Connexion</h4>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $e)
                                <li>{{ $e }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('login') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" required autofocus>
                    </div>

                    <div class="mb-3">
                        <label>Mot de passe</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <button class="btn w-100">Se connecter</button>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
@endsection
