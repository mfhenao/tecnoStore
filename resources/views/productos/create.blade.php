<h1>Registrar Nuevo Producto</h1>

{{-- Cambié 'posts.store' por 'productos.store' --}}
<form action="{{ route('productos.store') }}" method="POST">
    @csrf
    
    <label>Código:</label><br>
    <input type="text" name="codigo" required><br><br>

    <label>Nombre:</label><br>
    <input type="text" name="nombre" required><br><br>

    <label>Categoría:</label><br>
    <input type="text" name="categoria" required><br><br>

    <label>Precio:</label><br>
    <input type="number" name="precio" step="0.01" required><br><br>

    <label>Stock:</label><br>
    <input type="number" name="stock" required><br><br>

    <button type="submit">Guardar Producto</button>
    <a href="{{ route('productos.index') }}">Cancelar</a>
</form>