@extends('layouts.app')

@section('title', 'Inscritos')

@section('content')
<a href="{{ route('offers.mine') }}" class="btn btn-link px-0">&larr; Volver a mis ofertas</a>
<h1 class="h3 mb-3">Inscritos en: {{ $offer->title }}</h1>

@forelse ($applications as $application)
    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                <div>
                    <h2 class="h5 mb-0">{{ $application->user->name }}</h2>
                    <div class="text-muted">{{ $application->user->email }}</div>
                    @if ($application->user->candidateProfile?->headline)
                        <div class="mt-1">{{ $application->user->candidateProfile->headline }}</div>
                    @endif
                </div>

                <form method="POST" action="{{ route('applications.update', $application) }}" class="d-flex gap-2">
                    @csrf
                    @method('PATCH')
                    <select name="status" class="form-select form-select-sm">
                        <option value="pending" @selected($application->status === 'pending')>Pendiente</option>
                        <option value="accepted" @selected($application->status === 'accepted')>Aceptada</option>
                        <option value="rejected" @selected($application->status === 'rejected')>Rechazada</option>
                    </select>
                    <button class="btn btn-primary btn-sm">Guardar</button>
                </form>
            </div>

            <div class="mt-3">
                @forelse ($application->user->skills as $skill)
                    <span class="badge text-bg-secondary">{{ $skill->name }} (nivel {{ $skill->pivot->level }})</span>
                @empty
                    <span class="text-muted small">Este candidato no ha indicado habilidades.</span>
                @endforelse
            </div>
        </div>
    </div>
@empty
    <div class="alert alert-info">Todavía no hay inscritos en esta oferta.</div>
@endforelse
@endsection