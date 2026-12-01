@extends('layouts.app')

@section('title', 'Mi perfil')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h1 class="h4 mb-3">Mi perfil profesional</h1>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Titular (por ejemplo: Desarrollador web junior)</label>
                        <input type="text" name="headline" value="{{ old('headline', $profile->headline) }}" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Sobre mí</label>
                        <textarea name="bio" rows="4" class="form-control">{{ old('bio', $profile->bio) }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Ubicación</label>
                        <input type="text" name="location" value="{{ old('location', $profile->location) }}" class="form-control">
                    </div>

                    <h2 class="h6 mt-4">Mis habilidades</h2>
                    <p class="text-muted small">Elige tu nivel en las que tengas (1 = básico, 5 = experto). Deja "No la tengo" en el resto.</p>

                    <div class="row">
                        @foreach ($skills as $skill)
                            @php $current = old('levels.' . $skill->id, $levels[$skill->id] ?? null); @endphp
                            <div class="col-md-6 mb-2">
                                <div class="input-group">
                                    <span class="input-group-text" style="min-width: 150px">{{ $skill->name }}</span>
                                    <select name="levels[{{ $skill->id }}]" class="form-select">
                                        <option value="">No la tengo</option>
                                        @for ($i = 1; $i <= 5; $i++)
                                            <option value="{{ $i }}" @selected($current == $i)>Nivel {{ $i }}</option>
                                        @endfor
                                    </select>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <button class="btn btn-primary mt-3">Guardar perfil</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection