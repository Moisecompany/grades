@extends('layout')
@section('content')
    <h2>Mis Materias</h2>
    <a href="{{ route('subjects.create') }}" class="btn btn-primary mb-3">Agregar Materia</a>
    <table class="table table-bordered">
        <tr>
            <th>Nombre</th>
            <th>Descripción</th>
            <th>Acciones</th>
        </tr>
        @foreach ($subjects as $subject)
        <tr>
            <td>{{ $subject->name }}</td>
            <td>{{ $subject->description }}</td>
            <td>
                <a href="{{ route('subjects.show', $subject->id) }}" class="btn btn-info btn-sm">Ver Calificaciones</a>
                <a href="{{ route('subjects.edit', $subject->id) }}" class="btn btn-warning btn-sm">Editar</a>
                <form action="{{ route('subjects.destroy', $subject->id) }}" method="POST" style="display:inline;">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
@endsection