@extends('layouts.app')

@section('title', 'Ofertas (admin)')

@section('content')
<h1 class="h3 mb-3">Panel de administración</h1>

@include('admin._nav')

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>Título</th>
                    <th>Empresa</th>
                    <th>Estado</th>
                    <th>Inscritos</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($offers as $offer)
                    <tr>
                        <td><a href="{{ route('offers.show', $offer) }}">{{ $offer->title }}</a></td>
                        <td>{{ $offer->company->company_name }}</td>
                        <td>
                            @if ($offer->is_active)
                                <span class="badge text-bg-success">Activa</span>
                            @else
                                <span class="badge text-bg-secondary">Pausada</span>
                            @endif
                        </td>
                        <td>{{ $offer->applications_count }}</td>
                        <td class="text-end">
                            <form method="POST" action="{{ route('admin.offers.toggle', $offer) }}" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <button class="btn btn-outline-secondary btn-sm">{{ $offer->is_active ? 'Pausar' : 'Activar' }}</button>
                            </form>
                            <form method="POST" action="{{ route('admin.offers.destroy', $offer) }}" class="d-inline"
                                  onsubmit="return confirm('¿Eliminar esta oferta?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-outline-danger btn-sm">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-muted">Todavía no hay ofertas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection