<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario</title>
</head>

<body>
    <h1>Formulario de Registro</h1>
    <form action="{{route('post.formulario')}}" method="POST" >
        @csrf

        <button type="button" onclick="window.location.href='/'">Volver al inicio</button><br><br>

        <label for="name">Nombre:</label>
        <input type="text" id="name" name="name" required><br><br>

        <label for="description">Descripción</label>
        <textarea id="description" name="description" rows="4" cols="50" required></textarea><br><br>

        <label for="price">Precio:</label><br>
        <input type="number" id="price" name="price" step="0.01" required><br><br>

        <label for="stock">Stock:</label><br>
        <input type="number" id="stock" name="stock" required><br>

        <label for="category">Categoría:</label><br>
        <select id="category" name="category" required>
            <option value="electronica">Electrónica</option>
            <option value="ropa">Ropa</option>
            <option value="hogar">Hogar</option>
            <option value="juguetes">Juguetes</option>

        <input type="submit" value="Enviar">
    </form>
</body>
