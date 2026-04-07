<?php

namespace App\Http\Controllers;

use App\Models\Estudiante;
use Illuminate\Http\Request;

class EstudianteController extends Controller
{
    public function index()
    {
        $estudiantes = Estudiante::all();
        return view('estudiantes.index', compact('estudiantes'));
    }

    public function create()
    {
        return view('estudiantes.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255|min:3|regex:/^[a-zA-Z\s]+$/',
            'email' => 'required|email|unique:estudiantes,email',
        ]);

        Estudiante::create($validated);
        return redirect()->route('estudiantes.index')->with('success', 'Estudiante creado correctamente');
    }

    public function show(string $id)
    {
        $estudiante = Estudiante::with('cursos')->findOrFail($id);
        return view('estudiantes.show', compact('estudiante'));
    }

    public function edit(string $id)
    {
        $estudiante = Estudiante::findOrFail($id);
        return view('estudiantes.edit', compact('estudiante'));
    }

    public function update(Request $request, string $id)
    {
        $estudiante = Estudiante::findOrFail($id);

        $validated = $request->validate([
            'nombre' => 'required|string|max:255|min:3|regex:/^[a-zA-Z\s]+$/',
            'email' => 'required|email|unique:estudiantes,email,' . $id,
        ]);

        $estudiante->update($validated);
        return redirect()->route('estudiantes.index')->with('success', 'Estudiante actualizado correctamente');
    }

    public function destroy(string $id)
    {
        Estudiante::destroy($id);
        return redirect()->route('estudiantes.index')->with('success', 'Estudiante eliminado correctamente');
    }
}