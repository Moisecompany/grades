@extends('layout')
@section('content')
    <h2>Agregar Actividad a: {{ $subject->name }}</h2>
    <form action="{{ route('subjects.activities.store', $subject->id) }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Tipo de Actividad (Tarea, Examen, etc.)</label>
            <input type="text" name="activity_type" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Calificación (Ej. 10.00)</label>
            <input type="number" step="0.01" name="grade" class="form-control">
        </div>
        <div class="mb-3">
            <label>Fecha</label>
            <input type="date" name="activity_date" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Espacio para nota (Opcional)</label>
            <textarea name="note" class="form-control"></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Guardar Actividad</button>
    </form>
@endsection