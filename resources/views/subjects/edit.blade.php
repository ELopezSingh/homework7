<!DOCTYPE html>
<html>
<head>
    <title>Editar Materia</title>
</head>
<body>
    <a href="{{ route('subjects.index') }}">Cancelar y volver a la lista</a>
    
    <h1>Editar Materia: {{ $subject->name }}</h1>

    <form action="{{ route('subjects.update', $subject->id) }}" method="POST">
        @csrf
        @method('PUT') <div>
            <label for="name">Nombre de la Materia:</label><br>
            <input type="text" name="name" id="name" value="{{ $subject->name }}" required>
        </div>
        <br>

        <div>
            <label for="description">Descripción (Opcional):</label><br>
            <textarea name="description" id="description" rows="3" cols="30">{{ $subject->description }}</textarea>
        </div>
        <br>

        <button type="submit">Actualizar Materia</button>
    </form>
</body>
</html>