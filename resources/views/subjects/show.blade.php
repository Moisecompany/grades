@extends('layout')
@section('content')
    <h2>Materia: {{ $subject->name }}</h2>
    <p>{{ $subject->description }}</p>
    <a href="{{ route('subjects.index') }}" class="btn btn-secondary mb-3">Volver a Materias</a>
    
    <hr>
    <h4>Calificaciones y Actividades</h4>
    <a href="{{ route('subjects.activities.create', $subject->id) }}" class="btn btn-success mb-3">Agregar Actividad</a>

    <table class="table table-striped">
        <tr>
            <th>Tipo</th>
            <th>Calificación</th>
            <th>Fecha</th>
            <th>Nota (Opcional)</th>
            <th>Acciones</th>
        </tr>
        @foreach ($subject->activities as $activity)
        <tr>
            <td>{{ $activity->activity_type }}</td>
            <td>{{ $activity->grade ?? 'Sin calificar' }}</td>
            <td>{{ $activity->activity_date }}</td>
            <td>{{ $activity->note }}</td>
            <td>
                <a href="{{ route('subjects.activities.edit', [$subject->id, $activity->id]) }}" class="btn btn-warning btn-sm">Editar</a>
                <form action="{{ route('subjects.activities.destroy', [$subject->id, $activity->id]) }}" method="POST" style="display:inline;">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
@endsection