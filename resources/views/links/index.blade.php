<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Mis Links
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">

                <div class="flex justify-between items-center mb-4">
                    <a href="{{ route('links.create') }}" 
                       class="inline-block px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                       ➕ Agregar Link
                    </a>

                    @if (session('success'))
                        <div class="mb-4 p-3 rounded bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                            {{ session('success') }}
                        </div>
                    @endif

                    <a href="{{ url(Auth::user()->name) }}" 
                       class="text-sm text-gray-600 dark:text-gray-300 hover:underline" target="_blank">
                       👀 Ver perfil público
                    </a>
                </div>

                @if($links->isEmpty())
                    <p class="text-gray-500 dark:text-gray-400">Todavía no tenés links creados.</p>
                @else
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200">
                                <th class="p-2 w-8"></th>
                                <th class="p-2">Título</th>
                                <th class="p-2">URL</th>
                                <th class="p-2 text-center">Activo</th>
                                <th class="p-2 text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody id="link-list">
                            @foreach ($links->sortBy('order') as $link)
                                <tr class="border-b border-gray-200 dark:border-gray-700 link-item cursor-move" data-id="{{ $link->id }}">
                                    <td class="p-2 text-gray-500 dark:text-gray-400">☰</td>
                                    <td class="p-2">{{ $link->title }}</td>
                                    <td class="p-2">
                                        <a href="{{ $link->url }}" target="_blank" class="text-blue-500 underline">
                                            {{ Str::limit($link->url, 40) }}
                                        </a>
                                    </td>
                                    <td class="p-2 text-center">
                                        <form action="{{ route('links.toggle', $link) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" 
                                                class="px-3 py-1 rounded text-white 
                                                    {{ $link->active ? 'bg-green-600 hover:bg-green-700' : 'bg-gray-500 hover:bg-gray-600' }}">
                                                {{ $link->active ? 'Activo' : 'Inactivo' }}
                                            </button>
                                        </form>
                                    </td>
                                    <td class="p-2 text-center flex flex-wrap gap-2 justify-center">
                                        <a href="{{ route('links.edit', $link) }}" 
                                           class="px-3 py-1 bg-yellow-500 text-white rounded hover:bg-yellow-600">Editar</a>

                                        <form action="{{ route('links.destroy', $link) }}" method="POST" onsubmit="return confirm('¿Eliminar este link?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700">
                                                Eliminar
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>
