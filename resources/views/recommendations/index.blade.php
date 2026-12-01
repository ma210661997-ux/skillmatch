@extends('layouts.app')

@section('title', 'Recomendaciones')

@section('content')
<h1 class="h3 mb-1">Ofertas recomendadas para ti</h1>
<p class="text-muted">Ordenadas según lo bien que encajan tus habilidades con lo que pide cada oferta.</p>

@if (! $hasSkills)
    <div class="alert alert-warning">
        Aún no has indicado tus habilidades, así que no podemos recomendarte nada.
        <a href="{{ route('profile.edit') }}" class="alert-link">Completa tu perfil</a>.
    </div>
@endif

@forelse ($offers as $offer)
    @php
        $score = $offer->match_score;
        $color = $score >= 70 ? 'success' : ($score >= 40 ? 'warning' : 'secondary');
    @endphp
    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <h2 class="h5 mb-1">
                        <a href="{{ route('offers.show', $offer) }}" class="text-decoration-none">{{ $offer->title }}</a>
                    </h2>
                    <div class="text-muted mb-2">
                        {{ $offer->company->company_name }}
                        @if ($offer->location) · {{ $offer->location }} @endif
                    </div>
                </div>
                <span class="badge text-bg-{{ $color }} fs-6">{{ $score }}%</span>
            </div>

            <div class="progress mb-3" style="height: 8px">
                <div class="progress-bar bg-{{ $color }}" style="width: {{ $score }}%"></div>
            </div>

            @foreach ($offer->matched_skills as $skill)
                <span class="badge text-bg-success">{{ $skill->name }}</span>
            @endforeach
            @foreach ($offer->missing_skills as $skill)
                <span class="badge text-bg-light border text-muted">{{ $skill->name }} (te falta)</span>
            @endforeach
        </div>
    </div>
@empty
    <div class="alert alert-info">Todavía no hay ofertas publicadas.</div>
@endforelse
@endsection