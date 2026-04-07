<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Estudiantes') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h1 class="text-3xl font-bold text-gray-800">Estudiantes</h1>
                        <a href="{{ route('estudiantes.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">Nuevo Estudiante</a>
                    </div>

                    <div class="overflow-hidden">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nombre</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Acciones</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach($estudiantes as $estudiante)
                                <tr>
                                    <td class="px-6 py-4">{{ $estudiante->id }}</td>
                                    <td class="px-6 py-4 font-medium">{{ $estudiante->nombre }}</td>
                                    <td class="px-6 py-4">{{ $estudiante->email }}</td>
                                    <td class="px-6 py-4 flex space-x-2">
                                        <a href="{{ route('estudiantes.show', $estudiante) }}" class="text-indigo-600 hover:text-indigo-900">Ver</a>
                                        <a href="{{ route('estudiantes.edit', $estudiante) }}" class="text-yellow-600 hover:text-yellow-900">Editar</a>
                                        <form action="{{ route('estudiantes.destroy', $estudiante) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('¿Eliminar?')">Eliminar</button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>