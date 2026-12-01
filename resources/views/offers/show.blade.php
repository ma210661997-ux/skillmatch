@extends('layouts.app')

@section('title', $offer->title)

@section('content')
<a href="{{ route('offers.index') }}" class="btn btn-link px-0">&larr; Volver a las ofertas</a>

<div class="card shadow-sm">
    <div class="card-body p-4">
        <h1 class="h3">{{ $offer->title }}</h1>
        <div class="text-muted mb-3">
            {{ $offer->company->company_name }}
            @if ($offer->location) · {{ $offer->location }} @endif
            @if ($offer->contract_type) · {{ $offer->contract_type }} @endif
            @if ($offer->salary) · {{ number_format($offer->salary, 0, ',', '.') }} € @endif
        </div>

        <h2 class="h6">Descripción</h2>
        <p style="white-space: pre-line">{{ $offer->description }}</p>

        <h2 class="h6">Habilidades requeridas</h2>
        @foreach ($offer->skills as $skill)
            <span class="badge text-bg-primary">{{ $skill->name }}</span>
        @endforeach
    </div>
</div>
@endsection