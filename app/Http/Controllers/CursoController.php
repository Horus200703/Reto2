<?php

namespace App\Http\Controllers;

use App\Models\Curso;
use App\Models\Profesor;
use Illuminate\Http\Request;

class CursoController extends Controller
{
    public function index()
    {
        $cursos = Curso::with('profesor')->get();
        return view('cursos.index', compact('cursos'));
    }

    public function create()
    {
        $profesores = Profesor::all();
        return view('cursos.create', compact('profesores'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255|min:3',
            'profesor_id' => 'required|exists:profesors,id',
        ]);

        Curso::create($validated);
        return redirect()->route('cursos.index')->with('success', 'Curso creado correctamente');
    }

    public function show(string $id)
    {
        $curso = Curso::with(['profesor', 'estudiantes'])->findOrFail($id);
        return view('cursos.show', compact('curso'));
    }

    public function edit(string $id)
    {
        $curso = Curso::findOrFail($id);
        $profesores = Profesor::all();
        return view('cursos.edit', compact('curso', 'profesores'));
    }

    public function update(Request $request, string $id)
    {
        $curso = Curso::findOrFail($id);

        $validated = $request->validate([
            'nombre' => 'required|string|max:255|min:3',
            'profesor_id' => 'required|exists:profesors,id',
        ]);

        $curso->update($validated);
        return redirect()->route('cursos.index')->with('success', 'Curso actualizado correctamente');
    }

    public function destroy(string $id)
    {
        Curso::destroy($id);
        return redirect()->route('cursos.index')->with('success', 'Curso eliminado correctamente');
    }
}