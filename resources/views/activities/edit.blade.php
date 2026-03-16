<!DOCTYPE html>
<html>
<head>
    <title>Editar Actividad</title>
</head>
<body>
    <a href="{{ route('subjects.show', $activity->subject_id) }}">Cancelar y volver a la materia</a>
    
    <h1>Editar Actividad</h1>

    <form action="{{ route('activities.update', $activity->id) }}" method="POST">
        @csrf
        @method('PUT') <label>Tipo:</label>
        <input type="text" name="type" value="{{ $activity->type }}" required><br><br>

        <label>Calificación:</label>
        <input type="number" step="0.01" name="score" value="{{ $activity->score }}" required><br><br>

        <label>Fecha:</label>
        <input type="date" name="date" value="{{ $activity->date }}" required><br><br>

        <label>Notas (Opcional):</label>
        <textarea name="notes">{{ $activity->notes }}</textarea><br><br>

        <button type="submit">Actualizar Actividad</button>
    </form>
</body>
</html>