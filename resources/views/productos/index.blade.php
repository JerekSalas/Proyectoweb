@extends('app')

@section('title', 'Inventario de Productos - TechStore S.A.C.')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Productos — TechStore S.A.C.</h3>
    <a href="{{ route('productos.create') }}" class="btn btn-primary">+ Nuevo producto</a>
</div>

<div class="card shadow-sm">
    <div class="card-body table-responsive">
        <table class="table table-striped table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Código</th>
                    <th>Nombre</th>
                    <th>Categoría</th>
                    <th>Precio</th>
                    <th>Stock</th>
                    <th>Estado</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
          @forelse ($productos as $producto)
    <tr>
        <td>{{ $producto->codigo }}</td>
        <td>{{ $producto->nombre }}</td>
        <td>{{ $producto->categoria }}</td>
        <td>{{ number_format($producto->precio, 2) }}</td>
        <td>{{ $producto->stock }}</td>
        <td>{{ $producto->estado }}</td>
        <td>
            {{-- tus botones de editar / eliminar --}}
        </td>
    </tr>
@empty
    <tr>
        <td colspan="7" class="text-center">No hay productos registrados.</td>
    </tr>
@endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection