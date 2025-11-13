<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Editar Link') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('links.update', $link) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="title" class="block font-medium text-sm text-gray-700 dark:text-gray-300">Título</label>
                        <input type="text" name="title" id="title" value="{{ old('title', $link->title) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    </div>

                    <div class="mb-3">
                        <label for="url" class="block font-medium text-sm text-gray-700 dark:text-gray-300">URL</label>
                        <input type="url" name="url" id="url" value="{{ old('url', $link->url) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    </div>

                    <div class="mb-3">
                        <label class="inline-flex items-center">
                            <input type="checkbox" name="active" value="1" {{ $link->active ? 'checked' : '' }} class="rounded border-gray-300">
                            <span class="ml-2 text-gray-700 dark:text-gray-300">Activo</span>
                        </label>
                    </div>

                    <div class="flex justify-end gap-2">
                        <a href="{{ route('links.index') }}" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Guardar cambios</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
