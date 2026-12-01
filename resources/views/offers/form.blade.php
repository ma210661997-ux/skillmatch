@extends('layouts.app')

@section('title', $offer ? 'Editar oferta' : 'Publicar oferta')

@section('content')
@php
    $selected = old('skills', $offer ? $offer->skills->pluck('id')->all() : []);
@endphp

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h1 class="h4 mb-3">{{ $offer ? 'Editar oferta' : 'Publicar oferta' }}</h1>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ $offer ? route('offers.update', $offer) : route('offers.store') }}">
                    @csrf
                    @if ($offer)
                        @method('PUT')
                    @endif

                    <div class="mb-3">
                        <label class="form-label">Título</label>
                        <input type="text" name="title" value="{{ old('title', $offer?->title) }}" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Descripción</label>
                        <textarea name="description" rows="6" class="form-control" required>{{ old('description', $offer?->description) }}</textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Ubicación</label>
                            <input type="text" name="location" value="{{ old('location', $offer?->location) }}" class="form-control">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Tipo de contrato</label>
                            <input type="text" name="contract_type" value="{{ old('contract_type', $offer?->contract_type) }}" class="form-control" placeholder="Indefinido, prácticas...">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Salario anual (€)</label>
                            <input type="number" name="salary" value="{{ old('salary', $offer?->salary) }}" class="form-control" min="0">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Habilidades requeridas (marca al menos una)</label>
                        <div class="row">
                            @foreach ($skills as $skill)
                                <div class="col-6 col-md-4">
                                    <div class="form-check">
                                        <input type="checkbox" name="skills[]" value="{{ $skill->id }}"
                                               id="skill{{ $skill->id }}" class="form-check-input"
                                               @checked(in_array($skill->id, $selected))>
                                        <label for="skill{{ $skill->id }}" class="form-check-label">{{ $skill->name }}</label>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="form-check mb-3">
                        <input type="checkbox" name="is_active" value="1" id="is_active" class="form-check-input"
                               @checked(old('is_active', $offer?->is_active ?? true))>
                        <label for="is_active" class="form-check-label">Oferta activa (visible para los candidatos)</label>
                    </div>

                    <button class="btn btn-primary">{{ $offer ? 'Guardar cambios' : 'Publicar' }}</button>
                    <a href="{{ route('offers.mine') }}" class="btn btn-outline-secondary">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection