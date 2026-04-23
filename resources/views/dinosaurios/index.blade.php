@extends('layouts.app')

@section('content')
<div class="container-fluid py-2">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="h2 font-weight-bold text-dark">Dinosaurios</h1>
                <a href="{{ route('dinosaurios.create') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus"></i> Crear Nuevo Dinosaurio
                </a>
            </div>
        </div>
    </div>

<div class="row">
        <div class="col-12">
          <div class="card my-4">
            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
              <div class="bg-gradient-primary shadow-primary border-radius-lg pt-4 pb-3">
                <h6 class="text-white text-capitalize ps-3">Dinosaurios</h6>
              </div>
            </div>
            <div class="card-body px-0 pb-2">
              <div class="table-responsive p-0">
                <table class="table align-items-center mb-0">
                  <thead>
                    <tr>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Nombre</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Especie</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Peso</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Peligro</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Fecha de Creacion</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Acciones</th>
                    </tr>
                  </thead>
                  <tbody>
                     @foreach ($dinosaurios as $dinosaurio)
            <tr>
                <td>
                     <p class="text-sm font-weight-bold mb-0">{{ $dinosaurio->nombre }}</p>
                </td>
                <td>
                    <p class="text-sm font-weight-bold mb-0">{{ $dinosaurio->especie }}</p>
                </td>
                <td>
                    <p class="text-sm font-weight-bold mb-0">{{ $dinosaurio->peso }}</p>
                </td>
                <td>
                    <p class="text-sm font-weight-bold mb-0">{{ $dinosaurio->peligro }}</p>
                </td>
                <td>
                    <p class="text-sm font-weight-bold mb-0">{{ $dinosaurio->created_at }}</p>
                </td>
                <td>
                    <div class="btn-group btn-group-sm" role="group">
                        <a href="{{ route('dinosaurios.edit', $dinosaurio) }}" class="btn btn-warning btn-sm text-white" data-toggle="tooltip" data-original-title="Editar dinosaurio">
                            <i class="fas fa-edit"></i> Editar
                        </a>
                        <form action="{{ route('dinosaurios.destroy', $dinosaurio) }}" method="POST" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" type="submit" onclick="return confirm('¿Estás seguro?')">
                                <i class="fas fa-trash"></i> Eliminar
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
        @endforeach
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
</div>
@endsection