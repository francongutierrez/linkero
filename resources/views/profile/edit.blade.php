<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Personalizar perfil
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PATCH')

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Biografía</label>
                        <textarea name="bio" class="w-full rounded border-gray-300 dark:bg-gray-700 dark:text-gray-200">{{ old('bio', auth()->user()->bio) }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Foto de perfil</label>
                        <input type="file" name="profile_image" class="block w-full text-sm text-gray-900 dark:text-gray-300">
                        @if (auth()->user()->profile_image)
                            <img src="{{ asset('storage/' . auth()->user()->profile_image) }}" class="mt-2 w-24 h-24 rounded-full object-cover border-2">
                        @endif
                    </div>


                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Color del tema</label>
                        <input type="color" name="theme_color" value="{{ old('theme_color', auth()->user()->theme_color) }}" class="w-16 h-8">
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Tema
                        </label>

                        <select name="theme" class="w-full mt-1 rounded border-gray-300 dark:bg-gray-700 dark:text-gray-200">
                            <option value="default" {{ auth()->user()->theme == 'default' ? 'selected' : '' }}>Default</option>
                            <option value="dark" {{ auth()->user()->theme == 'dark' ? 'selected' : '' }}>Dark</option>
                            <option value="ocean" {{ auth()->user()->theme == 'ocean' ? 'selected' : '' }}>Ocean</option>
                            <option value="sunset" {{ auth()->user()->theme == 'sunset' ? 'selected' : '' }}>Sunset</option>
                            <option value="pastel" {{ auth()->user()->theme == 'pastel' ? 'selected' : '' }}>Pastel</option>
                        </select>
                    </div>


                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                        Guardar cambios
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
