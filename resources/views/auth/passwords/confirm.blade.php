@extends('layouts.front')

@section('title', 'Confirmer le mot de passe')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header" style="background: #ff9100; color: #fff;">
                    <h3 class="mb-0"><i class="fas fa-lock"></i> Confirmer le mot de passe</h3>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('password.confirm') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="password" class="form-label">Mot de passe</label>
                            <input id="password" type="password" class="form-control" name="password" required autofocus>
                        </div>
                        <button type="submit" class="btn w-100" style="background: #ff9100; color: #fff; border: none;">
                            <i class="fas fa-check"></i> Confirmer
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
