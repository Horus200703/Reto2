<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detalles del Estudiante') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="mb-4">
                        <span class="text-gray-500">ID:</span> {{ $estudiante->id }}
                    </div>
                    <div class="mb-4">
                        <span class="text-gray-500">Nombre:</span> {{ $estudiante->nombre }}
                    </div>
                    <div class="mb-4">
                        <span class="text-gray-500">Email:</span> {{ $estudiante->email }}
                    </div>
                    <div class="mb-4">
                        <span class="text-gray-500">Cursos:</span>
                        <ul class="list-disc list-inside mt-2">
                            @forelse($estudiante->cursos as $curso)
                                <li>{{ $curso->nombre }}</li>
                            @empty
                                <li class="text-gray-400">No está inscrito en ningún curso</li>
                            @endforelse
                        </ul>
                    </div>
                    <div class="mt-6 flex space-x-4">
                        <a href="{{ route('estudiantes.index') }}" class="text-gray-600 hover:text-gray-900">Volver</a>
                        <a href="{{ route('estudiantes.edit', $estudiante) }}" class="text-indigo-600 hover:text-indigo-900">Editar</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>