@extends('layouts.app')

@section('title', 'Mis inscripciones')

@section('content')
<h1 class="h3 mb-3">Mis inscripciones</h1>

@if ($applications->isEmpty())
    <div class="alert alert-info">
        Todavía no te has inscrito en ninguna oferta.
        <a href="{{ route('recommendations.index') }}" class="alert-link">Mira tus recomendaciones</a>.
    </div>
@else
    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Oferta</th>
                        <th>Empresa</th>
                        <th>Fecha</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($applications as $application)
                        <tr>
                            <td><a href="{{ route('offers.show', $application->jobOffer) }}">{{ $application->jobOffer->title }}</a></td>
                            <td>{{ $application->jobOffer->company->company_name }}</td>
                            <td>{{ $application->created_at->format('d/m/Y') }}</td>
                            <td>
                                @switch($application->status)
                                    @case('accepted') <span class="badge text-bg-success">Aceptada</span> @break
                                    @case('rejected') <span class="badge text-bg-danger">Rechazada</span> @break
                                    @default <span class="badge text-bg-secondary">Pendiente</span>
                                @endswitch
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif
@endsection