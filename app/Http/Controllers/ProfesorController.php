<?php

namespace App\Http\Controllers;

use App\Models\Profesor;
use Illuminate\Http\Request;

class ProfesorController extends Controller
{
    public function index()
    {
        $profesores = Profesor::all();
        return view('profesores.index', compact('profesores'));
    }

    public function create()
    {
        return view('profesores.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255|min:3|regex:/^[a-zA-Z\s]+$/',
            'email' => 'required|email|unique:profesors,email',
        ]);

        Profesor::create($validated);
        return redirect()->route('profesores.index')->with('success', 'Profesor creado correctamente');
    }

    public function show(string $id)
    {
        $profesor = Profesor::with('cursos')->findOrFail($id);
        return view('profesores.show', compact('profesor'));
    }

    public function edit(string $id)
    {
        $profesor = Profesor::findOrFail($id);
        return view('profesores.edit', compact('profesor'));
    }

    public function update(Request $request, string $id)
    {
        $profesor = Profesor::findOrFail($id);

        $validated = $request->validate([
            'nombre' => 'required|string|max:255|min:3|regex:/^[a-zA-Z\s]+$/',
            'email' => 'required|email|unique:profesors,email,' . $id,
        ]);

        $profesor->update($validated);
        return redirect()->route('profesores.index')->with('success', 'Profesor actualizado correctamente');
    }

    public function destroy(string $id)
    {
        Profesor::destroy($id);
        return redirect()->route('profesores.index')->with('success', 'Profesor eliminado correctamente');
    }
}