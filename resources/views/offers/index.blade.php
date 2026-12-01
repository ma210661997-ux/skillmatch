@extends('layouts.app')

@section('title', 'Ofertas')

@section('content')
<h1 class="h3 mb-3">Ofertas de empleo</h1>

<form method="GET" action="{{ route('offers.index') }}" class="card card-body shadow-sm mb-4">
    <div class="row g-2">
        <div class="col-md-4">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Puesto o palabra clave">
        </div>
        <div class="col-md-3">
            <input type="text" name="location" value="{{ request('location') }}" class="form-control" placeholder="Ubicación">
        </div>
        <div class="col-md-3">
            <select name="skill" class="form-select">
                <option value="">Cualquier habilidad</option>
                @foreach ($skills as $skill)
                    <option value="{{ $skill->id }}" @selected(request('skill') == $skill->id)>{{ $skill->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 d-grid">
            <button class="btn btn-primary">Buscar</button>
        </div>
    </div>
</form>

@forelse ($offers as $offer)
    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <h2 class="h5 mb-1">
                <a href="{{ route('offers.show', $offer) }}" class="text-decoration-none">{{ $offer->title }}</a>
            </h2>
            <div class="text-muted mb-2">
                {{ $offer->company->company_name }}
                @if ($offer->location) · {{ $offer->location }} @endif
                @if ($offer->contract_type) · {{ $offer->contract_type }} @endif
            </div>
            <p class="mb-2">{{ \Illuminate\Support\Str::limit($offer->description, 160) }}</p>
            @foreach ($offer->skills as $skill)
                <span class="badge text-bg-secondary">{{ $skill->name }}</span>
            @endforeach
        </div>
    </div>
@empty
    <div class="alert alert-info">No hay ofertas que coincidan con la búsqueda.</div>
@endforelse
@endsection