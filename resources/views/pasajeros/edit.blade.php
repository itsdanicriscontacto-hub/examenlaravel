@extends('layouts.app')

@section('content')
<div class="container-fluid py-2">
    <div class="row">
        <div class="col-12 col-md-8 offset-md-2">
            <div class="card my-4">
                <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                    <div class="bg-gradient-primary shadow-primary border-radius-lg pt-4 pb-3">
                        <h6 class="text-white text-capitalize ps-3">Editar Pasajero</h6>
                    </div>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <h6 class="alert-heading"><i class="fas fa-exclamation-circle"></i> Errores de Validación</h6>
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form action="{{ route('pasajeros.update', $pasajero)}}" method="post" novalidate>
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre:</label>
                            <input type="text" name="nombre" id="nombre" value="{{ old('nombre', $pasajero->nombre) }}" class="form-control border border-2 @error('nombre') border-danger is-invalid @else border-primary @enderror" minlength="3" maxlength="50" required>
                            @error('nombre')
                                <div class="invalid-feedback d-block">
                                    <i class="fas fa-times-circle"></i> {{ $message }}
                                </div>
                            @else
                                <small class="form-text text-muted">Mínimo 3 caracteres, máximo 50</small>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="apellido" class="form-label">Apellido:</label>
                            <input type="text" name="apellido" id="apellido" value="{{ old('apellido', $pasajero->apellido) }}" class="form-control border border-2 @error('apellido') border-danger is-invalid @else border-primary @enderror" minlength="3" maxlength="50" required>
                            @error('apellido')
                                <div class="invalid-feedback d-block">
                                    <i class="fas fa-times-circle"></i> {{ $message }}
                                </div>
                            @else
                                <small class="form-text text-muted">Mínimo 3 caracteres, máximo 50</small>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email:</label>
                            <input type="email" name="email" id="email" value="{{ old('email', $pasajero->email) }}" class="form-control border border-2 @error('email') border-danger is-invalid @else border-primary @enderror" maxlength="100" required>
                            @error('email')
                                <div class="invalid-feedback d-block">
                                    <i class="fas fa-times-circle"></i> {{ $message }}
                                </div>
                            @else
                                <small class="form-text text-muted">Ingrese un email válido</small>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="celular" class="form-label">Celular:</label>
                            <input type="text" name="celular" id="celular" value="{{ old('celular', $pasajero->celular) }}" class="form-control border border-2 @error('celular') border-danger is-invalid @else border-primary @enderror" minlength="8" maxlength="12" pattern="[0-9]+" required>
                            @error('celular')
                                <div class="invalid-feedback d-block">
                                    <i class="fas fa-times-circle"></i> {{ $message }}
                                </div>
                            @else
                                <small class="form-text text-muted">Solo números, 8-12 dígitos</small>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="tipo_pasajero" class="form-label">Tipo de Pasajero:</label>
                            <select name="tipo_pasajero" id="tipo_pasajero" class="form-select border border-2 @error('tipo_pasajero') border-danger is-invalid @else border-primary @enderror" required>
                                <option value="Estudiante" {{ old('tipo_pasajero', $pasajero->tipo_pasajero) == 'Estudiante' ? 'selected' : '' }}>Estudiante</option>
                                <option value="Escolar" {{ old('tipo_pasajero', $pasajero->tipo_pasajero) == 'Escolar' ? 'selected' : '' }}>Escolar</option>
                                <option value="Discapacitado" {{ old('tipo_pasajero', $pasajero->tipo_pasajero) == 'Discapacitado' ? 'selected' : '' }}>Discapacitado</option>
                                <option value="Adulto Mayor" {{ old('tipo_pasajero', $pasajero->tipo_pasajero) == 'Adulto Mayor' ? 'selected' : '' }}>Adulto Mayor</option>
                                <option value="General" {{ old('tipo_pasajero', $pasajero->tipo_pasajero) == 'General' ? 'selected' : '' }}>General</option>
                            </select>
                            @error('tipo_pasajero')
                                <div class="invalid-feedback d-block">
                                    <i class="fas fa-times-circle"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Actualizar Pasajero
                            </button>
                            <a href="{{ route('pasajeros.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Cancelar
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Validación HTML5 mejorada
    (function() {
        const form = document.querySelector('form');
        
        form.addEventListener('submit', function(event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        });

        // Limpiar error cuando se empieza a escribir
        const inputs = form.querySelectorAll('input, select');
        inputs.forEach(input => {
            input.addEventListener('input', function() {
                if (this.classList.contains('is-invalid')) {
                    if (this.checkValidity()) {
                        this.classList.remove('border-danger');
                        this.classList.add('border-primary');
                    }
                }
            });
        });
    })();
</script>
@endsection