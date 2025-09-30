@extends('layouts.front')

@section('title', 'Mot de passe oublié')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header" style="background: #ff9100; color: #fff;">
                    <h3 class="mb-0"><i class="fas fa-unlock-alt"></i> Réinitialiser le mot de passe</h3>
                </div>
                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success">{{ session('status') }}</div>
                    @endif

                    <form method="POST" action="{{ route('password.email') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="email" class="form-label">Adresse e-mail</label>
                            <input id="email" type="email" class="form-control" name="email" required autofocus>
                        </div>
                        <button type="submit" class="btn w-100" style="background: #ff9100; color: #fff; border: none;">
                            <i class="fas fa-paper-plane"></i> Envoyer le lien de réinitialisation
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
