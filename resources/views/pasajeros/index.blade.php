@extends('layouts.app')

@section('content')
<div class="container-fluid py-2">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="h2 font-weight-bold text-dark">Pasajeros</h1>
                <a href="{{ route('pasajeros.create') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus"></i> Crear Nuevo Pasajero
                </a>
            </div>
        </div>
    </div>

<div class="row">
        <div class="col-12">
          <div class="card my-4">
            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
              <div class="bg-gradient-primary shadow-primary border-radius-lg pt-4 pb-3">
                <h6 class="text-white text-capitalize ps-3">Pasajeros</h6>
              </div>
            </div>
            <div class="card-body px-0 pb-2">
              <div class="table-responsive p-0">
                <table class="table align-items-center mb-0">
                  <thead>
                    <tr>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Nombre</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Apellido</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Email</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Celular</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Tipo de Pasajero</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Fecha de Creacion</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Acciones</th>
                    </tr>
                  </thead>
                  <tbody>
                     @foreach ($pasajeros as $pasajero)
            <tr>
                <td>
                     <p class="text-sm font-weight-bold mb-0">{{ $pasajero->nombre }}</p>
                </td>
                <td>
                    <p class="text-sm font-weight-bold mb-0">{{ $pasajero->apellido }}</p>
                </td>
                <td>
                    <p class="text-sm font-weight-bold mb-0">{{ $pasajero->email }}</p>
                </td>
                <td>
                    <p class="text-sm font-weight-bold mb-0">{{ $pasajero->celular }}</p>
                </td>
                <td>
                    <p class="text-sm font-weight-bold mb-0">{{ $pasajero->tipo_pasajero }}</p>
                </td>
                <td>
                    <p class="text-sm font-weight-bold mb-0">{{ $pasajero->created_at }}</p>
                </td>
                <td>
                    <div class="btn-group btn-group-sm" role="group">
                        <a href="{{ route('pasajeros.edit', $pasajero) }}" class="btn btn-warning btn-sm text-white" data-toggle="tooltip" data-original-title="Editar pasajero">
                            <i class="fas fa-edit"></i> Editar
                        </a>
                        <form action="{{ route('pasajeros.destroy', $pasajero) }}" method="POST" style="display: inline;">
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