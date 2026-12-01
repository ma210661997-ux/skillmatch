@extends('layouts.app')

@section('title', 'Usuarios')

@section('content')
<h1 class="h3 mb-3">Panel de administración</h1>

@include('admin._nav')

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Correo</th>
                    <th>Rol</th>
                    <th>Registro</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $u)
                    <tr>
                        <td>{{ $u->name }}</td>
                        <td>{{ $u->email }}</td>
                        <td>
                            @switch($u->role)
                                @case('admin') <span class="badge text-bg-dark">Admin</span> @break
                                @case('company') <span class="badge text-bg-info">Empresa</span> @break
                                @default <span class="badge text-bg-secondary">Candidato</span>
                            @endswitch
                        </td>
                        <td>{{ $u->created_at->format('d/m/Y') }}</td>
                        <td class="text-end">
                            @if ($u->role !== 'admin')
                                <form method="POST" action="{{ route('admin.users.destroy', $u) }}" class="d-inline"
                                      onsubmit="return confirm('¿Eliminar a este usuario y todos sus datos?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-outline-danger btn-sm">Eliminar</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection