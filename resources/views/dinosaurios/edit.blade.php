@extends('layouts.app')

@section('content')
<div class="container-fluid py-2">
    <div class="row">
        <div class="col-12 col-md-8 offset-md-2">
            <div class="card my-4">
                <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                    <div class="bg-gradient-primary shadow-primary border-radius-lg pt-4 pb-3">
                        <h6 class="text-white text-capitalize ps-3">Editar Dinosaurio</h6>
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
                    
                    <form action="{{ route('dinosaurios.update', $dinosaurio) }}" method="POST" novalidate>
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre:</label>
                            <input type="text" name="nombre" id="nombre" class="form-control border border-2 @error('nombre') border-danger is-invalid @else border-primary @enderror" minlength="3" maxlength="50" value="{{ old('nombre', $dinosaurio->nombre) }}" required>
                            @error('nombre')
                                <div class="invalid-feedback d-block">
                                    <i class="fas fa-times-circle"></i> {{ $message }}
                                </div>
                            @else
                                <small class="form-text text-muted">Mínimo 3 caracteres, máximo 50</small>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="especie" class="form-label">Especie:</label>
                            <input type="text" name="especie" id="especie" class="form-control border border-2 @error('especie') border-danger is-invalid @else border-primary @enderror" minlength="3" maxlength="50" value="{{ old('especie', $dinosaurio->especie) }}" required>
                            @error('especie')
                                <div class="invalid-feedback d-block">
                                    <i class="fas fa-times-circle"></i> {{ $message }}
                                </div>
                            @else
                                <small class="form-text text-muted">Mínimo 3 caracteres, máximo 50</small>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="peso" class="form-label">Peso:</label>
                            <input type="number" name="peso" id="peso" class="form-control border border-2 @error('peso') border-danger is-invalid @else border-primary @enderror" step="0.01" value="{{ old('peso', $dinosaurio->peso) }}" required>
                            @error('peso')
                                <div class="invalid-feedback d-block">
                                    <i class="fas fa-times-circle"></i> {{ $message }}
                                </div>
                            @else
                                <small class="form-text text-muted">Ingrese el peso del dinosaurio</small>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="peligro" class="form-label">Nivel de Peligro:</label>
                            <select name="peligro" id="peligro" class="form-control border border-2 @error('peligro') border-danger is-invalid @else border-primary @enderror" required>
                                <option value="">Seleccione un nivel</option>
                                <option value="Bajo" {{ old('peligro', $dinosaurio->peligro) == 'Bajo' ? 'selected' : '' }}>Bajo</option>
                                <option value="Medio" {{ old('peligro', $dinosaurio->peligro) == 'Medio' ? 'selected' : '' }}>Medio</option>
                                <option value="Alto" {{ old('peligro', $dinosaurio->peligro) == 'Alto' ? 'selected' : '' }}>Alto</option>
                            </select>
                            @error('peligro')
                                <div class="invalid-feedback d-block">
                                    <i class="fas fa-times-circle"></i> {{ $message }}
                                </div>
                            @else
                                <small class="form-text text-muted">Seleccione el nivel de peligro del dinosaurio</small>
                            @enderror
                        </div>
                            
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Actualizar Dinosaurio
                            </button>
                            <a href="{{ route('dinosaurios.index') }}" class="btn btn-secondary">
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