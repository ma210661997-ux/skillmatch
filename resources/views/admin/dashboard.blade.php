@extends('layouts.app')

@section('title', 'Administración')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Panel de administración</h1>
    <a href="{{ route('admin.reports.offers') }}" class="btn btn-outline-primary btn-sm">Descargar informe de ofertas (CSV)</a>
</div>

@include('admin._nav')

<div class="row g-3 mb-4">
    @foreach ([
        ['Candidatos', $stats['candidates']],
        ['Empresas', $stats['companies']],
        ['Ofertas activas', $stats['active_offers'] . ' / ' . $stats['offers']],
        ['Inscripciones', $stats['applications']],
    ] as [$label, $value])
        <div class="col-6 col-md-3">
            <div class="card shadow-sm text-center">
                <div class="card-body">
                    <div class="display-6">{{ $value }}</div>
                    <div class="text-muted">{{ $label }}</div>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="row g-3 mb-4">
    <div class="col-md-7">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <h2 class="h6">Habilidades más pedidas en las ofertas</h2>
                @if ($topSkills->isEmpty())
                    <p class="text-muted small mb-0">Todavía no hay datos.</p>
                @else
                    <canvas id="skillsChart" height="140"></canvas>
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-5">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <h2 class="h6">Estado de las inscripciones</h2>
                @if ($stats['applications'] === 0)
                    <p class="text-muted small mb-0">Todavía no hay inscripciones.</p>
                @else
                    <canvas id="statusChart" height="200"></canvas>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-body">
                <h2 class="h6">Ofertas con más inscritos</h2>
                <table class="table table-sm mb-0">
                    <tbody>
                        @forelse ($topOffers as $offer)
                            <tr>
                                <td>{{ $offer->title }}<div class="text-muted small">{{ $offer->company->company_name }}</div></td>
                                <td class="text-end">{{ $offer->applications_count }}</td>
                            </tr>
                        @empty
                            <tr><td class="text-muted">Todavía no hay ofertas.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-body">
                <h2 class="h6">Últimos usuarios registrados</h2>
                <table class="table table-sm mb-0">
                    <tbody>
                        @foreach ($latestUsers as $u)
                            <tr>
                                <td>{{ $u->name }}<div class="text-muted small">{{ $u->email }}</div></td>
                                <td class="text-end">
                                    @switch($u->role)
                                        @case('admin') <span class="badge text-bg-dark">Admin</span> @break
                                        @case('company') <span class="badge text-bg-info">Empresa</span> @break
                                        @default <span class="badge text-bg-secondary">Candidato</span>
                                    @endswitch
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
    const skillsCanvas = document.getElementById('skillsChart');
    if (skillsCanvas) {
        new Chart(skillsCanvas, {
            type: 'bar',
            data: {
                labels: @json($topSkills->pluck('name')),
                datasets: [{
                    label: 'Ofertas que la piden',
                    data: @json($topSkills->pluck('total')),
                    backgroundColor: '#0d6efd'
                }]
            },
            options: {
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
            }
        });
    }

    const statusCanvas = document.getElementById('statusChart');
    if (statusCanvas) {
        new Chart(statusCanvas, {
            type: 'doughnut',
            data: {
                labels: ['Pendientes', 'Aceptadas', 'Rechazadas'],
                datasets: [{
                    data: [
                        {{ $byStatus['pending'] ?? 0 }},
                        {{ $byStatus['accepted'] ?? 0 }},
                        {{ $byStatus['rejected'] ?? 0 }}
                    ],
                    backgroundColor: ['#6c757d', '#198754', '#dc3545']
                }]
            }
        });
    }
</script>
@endsection