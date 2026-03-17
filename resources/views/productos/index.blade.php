<h1>Lista de Productos</h1>

@if(session('success'))
    <p style="color: green;">{{ session('success') }}</p>
@endif

{{-- Cambié 'posts.create' por 'productos.create' --}}
<a href="{{ route('productos.create') }}"> + Crear Nuevo Producto</a>
<br><br>

<table border="1" cellpadding="10">
    <thead>
        <tr>
            <th>Código</th>
            <th>Nombre</th>
            <th>Categoría</th>
            <th>Precio</th>
            <th>Stock</th>
        </tr>
    </thead>
    <tbody>
        @foreach($productos as $producto)
            <tr>
                <td>{{ $producto->codigo }}</td>
                <td>{{ $producto->nombre }}</td>
                <td>{{ $producto->categoria }}</td>
                <td>{{ $producto->precio }}</td>
                <td>{{ $producto->stock }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
