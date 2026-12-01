@extends('layouts.app')

@section('title', 'Mi panel')

@section('content')
<h1 class="h3">Hola, {{ auth()->user()->name }}</h1>
<p class="text-muted">
    Tu rol:
    @switch(auth()->user()->role)
        @case('admin') Administrador @break
        @case('company') Empresa @break
        @default Candidato
    @endswitch
</p>

@if (auth()->user()->role === 'admin')
    <a href="{{ route('admin.dashboard') }}" class="btn btn-primary">Panel de administración</a>
    <a href="{{ route('offers.index') }}" class="btn btn-outline-secondary">Ver ofertas</a>
@elseif (auth()->user()->role === 'company')
    <a href="{{ route('offers.mine') }}" class="btn btn-primary">Mis ofertas</a>
    <a href="{{ route('offers.create') }}" class="btn btn-outline-primary">Publicar oferta</a>
@elseif (auth()->user()->role === 'candidate')
    <a href="{{ route('recommendations.index') }}" class="btn btn-primary">Mis recomendaciones</a>
    <a href="{{ route('applications.mine') }}" class="btn btn-outline-primary">Mis inscripciones</a>
    <a href="{{ route('profile.edit') }}" class="btn btn-outline-primary">Mi perfil</a>
    <a href="{{ route('offers.index') }}" class="btn btn-outline-secondary">Ver todas las ofertas</a>
@endif
@endsection