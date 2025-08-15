@extends('layouts.base')

@section('content')

<div class="row">
    <div class="col-12">
        <div>
            <h2 class="text-white">CRUD de Tareas</h2>
        </div>
        <div>
            <a href="{{ route('tasks.create') }}" class="btn btn-primary">Crear tarea</a>
        </div>
    </div>

    {{-- esta linea de codigo permite mostrar el mensaje de tarea exitosa --}}
@if (Session::get ('success'))
    <div class="alert alert-success mt-2">
        <strong>{{ Session::get ('success') }} <br>
    </div>
@endif
{{-- Fin del mensaje--}}

    <div class="col-12 mt-4">
        <table class="table table-bordered text-white">
            <tr class="text-secondary">
                <th>Tarea</th>
                <th>Descripción</th>
                <th>Fecha</th>
                <th>Estado</th>
                <th>Acción</th>
            </tr>
            @foreach ($tasks as $task)
            <tr>
            
                <td class="fw-bold">{{$task->titulo}}</td>
                <td>{{$task->descripcion}}</td>
                <td>
                    {{$task->due_date}}
                </td>
                                 <td>
                     @if($task->estado == 'pendiente')
                         <span class="badge bg-warning fs-6">{{$task->estado}}</span>
                     @elseif($task->estado == 'en_progreso')
                         <span class="badge bg-orange fs-6">{{$task->estado}}</span>
                     @elseif($task->estado == 'completada')
                         <span class="badge bg-success fs-6">{{$task->estado}}</span>
                     @else
                         <span class="badge bg-secondary fs-6">{{$task->estado ?? 'Sin estado'}}</span>
                     @endif
                 </td>
                <td>
                                         <a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-warning">Editar</a>

                                         <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" class="d-inline delete-form">
                         @csrf
                         @method('DELETE')
                         <button type="submit" class="btn btn-danger">Eliminar</button>
                     </form>
                </td>
            </tr>
            @endforeach
        </table>
       {{$tasks->links()}}
     </div>
 </div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Manejar formularios de eliminación
    const deleteForms = document.querySelectorAll('.delete-form');
    
    deleteForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            Swal.fire({
                title: '¿Estás seguro?',
                text: "Esta acción no se puede deshacer",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
});
</script>
@endsection