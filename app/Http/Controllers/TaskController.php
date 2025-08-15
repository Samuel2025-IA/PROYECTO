<?php

namespace App\Http\Controllers;


use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\Task;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View 
    {
        $tasks = Task::latest()->paginate(3);
        return view ('index' , ['tasks' => $tasks]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'due_date' => 'nullable|date',
            'estado' => 'nullable|in:pendiente,en_progreso,completada',
        ]);
      Task::create($request->all());
      return redirect()->route('tasks.index')
            ->with('success', 'Tarea creada exitosamente');  
            
           
    }

    /**
     * Display the specified resource.
     */
    public function show(Task $task)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Task $task): View 
    {
        return view('edit', compact('task'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Task $task): RedirectResponse
    {
        // Validar los datos de entrada
        $request->validate([
            'titulo' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'due_date' => 'nullable|date',
            'estado' => 'nullable|in:pendiente,en_progreso,completada'
        ]);

        // Actualizar la tarea
        $task->update($request->all());
        
        return redirect()->route('tasks.index')
              ->with('success', 'Tarea actualizada exitosamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task): RedirectResponse
    {
        // Eliminar la tarea
        $task->delete();
        
        return redirect()->route('tasks.index')
              ->with('success', 'Tarea eliminada exitosamente');
    }
}
