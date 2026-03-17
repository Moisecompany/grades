@extends('layout')
@section('content')
    <h2>Editar Actividad de: {{ $subject->name }}</h2>
    <form action="{{ route('subjects.activities.update', [$subject->id, $activity->id]) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3">
            <label>Tipo de Actividad</label>
            <input type="text" name="activity_type" class="form-control" value="{{ $activity->activity_type }}" required>
        </div>
        <div class="mb-3">
            <label>Calificación</label>
            <input type="number" step="0.01" name="grade" class="form-control" value="{{ $activity->grade }}">
        </div>
        <div class="mb-3">
            <label>Fecha</label>
            <input type="date" name="activity_date" class="form-control" value="{{ $activity->activity_date }}" required>
        </div>
        <div class="mb-3">
            <label>Espacio para nota</label>
            <textarea name="note" class="form-control">{{ $activity->note }}</textarea>
        </div>
        <button type="submit" class="btn btn-warning">Actualizar Actividad</button>
    </form>
@endsection