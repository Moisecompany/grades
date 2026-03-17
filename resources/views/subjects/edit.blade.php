@extends('layout')
@section('content')
    <h2>Editar Materia</h2>
    <form action="{{ route('subjects.update', $subject->id) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3">
            <label>Nombre de la Materia</label>
            <input type="text" name="name" class="form-control" value="{{ $subject->name }}" required>
        </div>
        <div class="mb-3">
            <label>Descripción</label>
            <textarea name="description" class="form-control">{{ $subject->description }}</textarea>
        </div>
        <button type="submit" class="btn btn-warning">Actualizar</button>
    </form>
@endsection