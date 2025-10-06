@extends('brackets/admin-ui::admin.layout.default')

@section('title', 'Listado de Productos')

@section('body')
    <div class="container">
        <div class="card mt-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">Productos</h4>
                <a href="{{ url('admin/productos/create') }}" class="btn btn-primary">
                    Agregar nuevo producto
                </a>
            </div>

            <div class="card-body">
                @if($data->count())
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Descripción</th>
                                <th>Precio</th>
                                <th>Cantidad</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($data as $producto)
                                <tr>
                                    <td>{{ $producto->id }}</td>
                                    <td>{{ $producto->description }}</td>
                                    <td>{{ $producto->precio }}</td>
                                    <td>{{ $producto->cantidad }}</td>
                                    <td>
                                        <a href="{{ url('admin/productos/'.$producto->id.'/edit') }}" class="btn btn-sm btn-warning">Editar</a>
                                        <form action="{{ url('admin/productos/'.$producto->id) }}" method="POST" style="display:inline-block">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger"
                                                onclick="return confirm('¿Seguro que deseas eliminar este producto?')">
                                                Eliminar
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p>No hay productos registrados aún.</p>
                @endif
            </div>
        </div>
    </div>
@endsection
