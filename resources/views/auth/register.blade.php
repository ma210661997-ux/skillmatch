@extends('layouts.app')

@section('title', 'Registro')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h2 class="h4 mb-3">Crear cuenta</h2>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Soy...</label>
                        <select name="role" id="role" class="form-select">
                            <option value="candidate" @selected(old('role') === 'candidate')>Candidato (busco empleo)</option>
                            <option value="company" @selected(old('role') === 'company')>Empresa (ofrezco empleo)</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nombre</label>
                        <input type="text" name="name" value="{{ old('name') }}" class="form-control" required>
                    </div>
                    <div class="mb-3 d-none" id="company-field">
                        <label class="form-label">Nombre de la empresa</label>
                        <input type="text" name="company_name" value="{{ old('company_name') }}" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Correo electrónico</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Contraseña (mínimo 8 caracteres)</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Repite la contraseña</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>
                    <button class="btn btn-primary w-100">Registrarme</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    const role = document.getElementById('role');
    const companyField = document.getElementById('company-field');

    function toggleCompany() {
        companyField.classList.toggle('d-none', role.value !== 'company');
    }

    role.addEventListener('change', toggleCompany);
    toggleCompany();
</script>
@endsection