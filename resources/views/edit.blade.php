@extends('layouts.base')

@section('content')
<div class="row">
    <div class="col-12">
        <div>
            <h2>Editar Tarea</h2>
        </div>

        {{-- Mensaje de errores de validación --}}
        @if ($errors->any())
            <div class="alert alert-danger mt-2">
                <strong>¡Ups! Algo salió mal...</strong><br><br>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div>
            <a href="{{ route('tasks.index') }}" class="btn btn-primary">Volver</a>
        </div>
    </div>
    
    <form action="{{ route('tasks.update', $task->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="row">
            <div class="col-xs-12 col-sm-12 col-md-12 mt-2">
                <div class="form-group">
                    <strong>Tarea:</strong>
                    <input type="text" name="titulo" class="form-control" placeholder="Tarea" value="{{ $task->titulo }}" required>
                </div>
            </div>
            <div class="col-xs-12 col-sm-12 col-md-12 mt-2">
                <div class="form-group">
                    <strong>Descripción:</strong>
                    <textarea class="form-control" style="height:150px" name="descripcion" placeholder="Descripción...">{{ $task->descripcion }}</textarea>
                </div>
            </div>
            <div class="col-xs-12 col-sm-12 col-md-6 mt-2">
                <div class="form-group">
                    <strong>Fecha límite:</strong>
                    <input type="date" name="due_date" class="form-control" value="{{ $task->due_date ? date('Y-m-d', strtotime($task->due_date)) : '' }}">
                </div>
            </div>
            <div class="col-xs-12 col-sm-12 col-md-6 mt-2">
                <div class="form-group">
                    <strong>Estado:</strong>
                    <select name="estado" class="form-select">
                        <option value="">-- Elige el estado --</option>
                        <option value="pendiente" {{ $task->estado == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                        <option value="en_progreso" {{ $task->estado == 'en_progreso' ? 'selected' : '' }}>En progreso</option>
                        <option value="completada" {{ $task->estado == 'completada' ? 'selected' : '' }}>Completada</option>
                    </select>
                </div>
            </div>
            <div class="col-xs-12 col-sm-12 col-md-12 text-center mt-2">
                <button type="submit" class="btn btn-warning">Actualizar Tarea</button>
            </div>
        </div>
    </form>
</div>
@endsection
