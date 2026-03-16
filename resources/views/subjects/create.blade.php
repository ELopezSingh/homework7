<!DOCTYPE html>
<html>
<head>
    <title>Crear Nueva Materia</title>
</head>
<body>
    <a href="{{ route('subjects.index') }}">Cancelar y volver a la lista</a>
    
    <h1>Registrar Nueva Materia</h1>

    <form action="{{ route('subjects.store') }}" method="POST">
        @csrf <div>
            <label for="name">Nombre de la Materia:</label><br>
            <input type="text" name="name" id="name" required>
        </div>
        <br>

        <div>
            <label for="description">Descripción (Opcional):</label><br>
            <textarea name="description" id="description" rows="3" cols="30"></textarea>
        </div>
        <br>

        <button type="submit">Guardar Materia</button>
    </form>
</body>
</html>