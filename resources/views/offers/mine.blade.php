@extends('layouts.app')

@section('title', 'Mis ofertas')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Mis ofertas</h1>
    <a href="{{ route('offers.create') }}" class="btn btn-primary">Publicar oferta</a>
</div>

@if ($offers->isEmpty())
    <div class="alert alert-info">Todavía no has publicado ninguna oferta.</div>
@else
    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Título</th>
                        <th>Estado</th>
                        <th>Inscritos</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($offers as $offer)
                        <tr>
                            <td><a href="{{ route('offers.show', $offer) }}">{{ $offer->title }}</a></td>
                            <td>
                                @if ($offer->is_active)
                                    <span class="badge text-bg-success">Activa</span>
                                @else
                                    <span class="badge text-bg-secondary">Pausada</span>
                                @endif
                            </td>
                            <td><a href="{{ route('applications.applicants', $offer) }}">{{ $offer->applications_count }} inscritos</a></td>
                            <td class="text-end">
                                <a href="{{ route('offers.edit', $offer) }}" class="btn btn-outline-primary btn-sm">Editar</a>
                                <form method="POST" action="{{ route('offers.destroy', $offer) }}" class="d-inline"
                                      onsubmit="return confirm('¿Seguro que quieres eliminar esta oferta?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-outline-danger btn-sm">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif
@endsection