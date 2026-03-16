<!DOCTYPE html>
<html>
<head>
    <title>Detalles de {{ $subject->name }}</title>
</head>
<body>
    <a href="{{ route('subjects.index') }}">Volver a la lista de materias</a>
    
    <h1>Materia: {{ $subject->name }}</h1>
    <p>{{ $subject->description }}</p>

    @if (session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <hr>

    <h2>Añadir Nueva Actividad Evaluable</h2>
    <form action="{{ route('activities.store') }}" method="POST">
        @csrf
        <input type="hidden" name="subject_id" value="{{ $subject->id }}">

        <label>Tipo (Tarea, Examen, etc.):</label>
        <input type="text" name="type" required><br><br>

        <label>Calificación:</label>
        <input type="number" step="0.01" name="score" required><br><br>

        <label>Fecha:</label>
        <input type="date" name="date" required><br><br>

        <label>Notas (Opcional):</label>
        <textarea name="notes"></textarea><br><br>

        <button type="submit">Guardar Actividad</button>
    </form>

    <hr>

    <h2>Actividades Registradas</h2>
    <ul>
        @forelse($subject->activities as $activity)
            <li>
                <strong>{{ $activity->type }}</strong> - Calificación: {{ $activity->score }} - Fecha: {{ $activity->date }}
                <p><em>Notas: {{ $activity->notes }}</em></p>

                <a href="{{ route('activities.edit', $activity->id) }}">Modificar</a>
                
                <form action="{{ route('activities.destroy', $activity->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Eliminar</button>
                </form>
            </li>
        @empty
            <p>No hay actividades registradas aún para esta materia.</p>
        @endforelse
    </ul>
</body>
</html>