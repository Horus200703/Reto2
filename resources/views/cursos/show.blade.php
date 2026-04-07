<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detalles del Curso') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="mb-4">
                        <span class="text-gray-500">ID:</span> {{ $curso->id }}
                    </div>
                    <div class="mb-4">
                        <span class="text-gray-500">Nombre:</span> {{ $curso->nombre }}
                    </div>
                    <div class="mb-4">
                        <span class="text-gray-500">Profesor:</span> {{ $curso->profesor->nombre }}
                    </div>
                    <div class="mb-4">
                        <span class="text-gray-500">Estudiantes:</span>
                        <ul class="list-disc list-inside mt-2">
                            @forelse($curso->estudiantes as $estudiante)
                                <li>{{ $estudiante->nombre }} ({{ $estudiante->email }})</li>
                            @empty
                                <li class="text-gray-400">No hay estudiantes inscritos</li>
                            @endforelse
                        </ul>
                    </div>
                    <div class="mt-6 flex space-x-4">
                        <a href="{{ route('cursos.index') }}" class="text-gray-600 hover:text-gray-900">Volver</a>
                        <a href="{{ route('cursos.edit', $curso) }}" class="text-indigo-600 hover:text-indigo-900">Editar</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>