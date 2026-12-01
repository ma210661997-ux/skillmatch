@extends('layouts.app')

@section('content')
<div class="text-center py-5">
    <h1 class="display-5 fw-bold">Encuentra tu trabajo ideal</h1>
    <p class="lead text-muted">SkillMatch analiza tus habilidades y te recomienda las ofertas que mejor encajan contigo.</p>
    @guest
        <a href="{{ route('register') }}" class="btn btn-primary btn-lg">Crear cuenta</a>
        <a href="{{ route('login') }}" class="btn btn-outline-primary btn-lg">Entrar</a>
    @endguest
</div>
@endsection