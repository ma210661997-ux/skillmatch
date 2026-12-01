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
@endsection