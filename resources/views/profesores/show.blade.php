<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detalles del Profesor') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="mb-4">
                        <span class="text-gray-500">ID:</span> {{ $profesor->id }}
                    </div>
                    <div class="mb-4">
                        <span class="text-gray-500">Nombre:</span> {{ $profesor->nombre }}
                    </div>
                    <div class="mb-4">
                        <span class="text-gray-500">Email:</span> {{ $profesor->email }}
                    </div>
                    <div class="mb-4">
                        <span class="text-gray-500">Cursos:</span>
                        <ul class="list-disc list-inside mt-2">
                            @forelse($profesor->cursos as $curso)
                                <li>{{ $curso->nombre }}</li>
                            @empty
                                <li class="text-gray-400">No tiene cursos asignados</li>
                            @endforelse
                        </ul>
                    </div>
                    <div class="mt-6 flex space-x-4">
                        <a href="{{ route('profesores.index') }}" class="text-gray-600 hover:text-gray-900">Volver</a>
                        <a href="{{ route('profesores.edit', $profesor) }}" class="text-indigo-600 hover:text-indigo-900">Editar</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>