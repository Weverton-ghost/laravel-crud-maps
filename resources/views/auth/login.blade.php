@extends('layouts.auth')

@section('content')
<div class="card shadow border-light" style="width: 100%; max-width: 420px;">
    <div class="card-header text-center fs-5 py-3">Login</div>
    <div class="card-body p-4">
        <x-alert />

        <form action="{{ route('login.perform') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label">E-mail</label>
                <input type="email" name="email" class="form-control" id="email" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Senha</label>
                <input type="password" name="password" class="form-control" id="password" required>
            </div>
            <button type="submit" class="btn btn-primary w-100 py-2">Entrar</button>
        </form>
    </div>
</div>
@endsection
