@extends('layouts.app')

@section('title', 'Habilidades')

@section('content')
<h1 class="h3 mb-3">Panel de administración</h1>

@include('admin._nav')

@if ($errors->any())
    <div class="alert alert-danger">
        @foreach ($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<form method="POST" action="{{ route('admin.skills.store') }}" class="card card-body shadow-sm mb-4">
    @csrf
    <div class="row g-2">
        <div class="col-md-9">
            <input type="text" name="name" value="{{ old('name') }}" class="form-control" placeholder="Nueva habilidad" required>
        </div>
        <div class="col-md-3 d-grid">
            <button class="btn btn-primary">Añadir</button>
        </div>
    </div>
</form>

<div class="card shadow-sm">
    <ul class="list-group list-group-flush">
        @foreach ($skills as $skill)
            <li class="list-group-item d-flex justify-content-between align-items-center">
                {{ $skill->name }}
                <form method="POST" action="{{ route('admin.skills.destroy', $skill) }}"
                      onsubmit="return confirm('¿Eliminar esta habilidad? Se quitará de perfiles y ofertas.')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-outline-danger btn-sm">Eliminar</button>
                </form>
            </li>
        @endforeach
    </ul>
</div>
@endsection