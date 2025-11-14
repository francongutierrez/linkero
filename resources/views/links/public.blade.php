<x-guest-layout>
    @php
        $themeClasses = match($user->theme) {
            'dark' => [
                'background' => 'bg-gray-900',
                'text' => 'text-white',
                'button' => 'bg-gray-700 hover:bg-gray-600 text-white',
            ],
            'ocean' => [
                'background' => 'bg-gradient-to-br from-blue-500 to-teal-400',
                'text' => 'text-white',
                'button' => 'bg-blue-700 hover:bg-blue-800 text-white',
            ],
            'sunset' => [
                'background' => 'bg-gradient-to-br from-orange-500 to-pink-500',
                'text' => 'text-white',
                'button' => 'bg-orange-700 hover:bg-orange-800 text-white',
            ],
            'pastel' => [
                'background' => 'bg-gradient-to-br from-pink-200 to-blue-200',
                'text' => 'text-gray-700',
                'button' => 'bg-white hover:bg-pink-100 text-gray-800 border border-gray-300',
            ],
            default => [
                'background' => 'bg-white dark:bg-gray-900',
                'text' => 'text-gray-900 dark:text-gray-100',
                'button' => 'bg-blue-600 hover:bg-blue-700 text-white',
            ],
        };
    @endphp 


    <div class="max-w-2xl mx-auto py-10 text-center {{ $themeClasses['background'] }}">
        <h1 class="text-3xl font-bold mb-6 {{ $themeClasses['text'] }}">{{ $user->name }}</h1>

        <div class="text-center mb-6">
            @if ($user->profile_image)
                <img src="{{ asset('storage/' . $user->profile_image) }}" class="w-24 h-24 rounded-full mx-auto mb-3 object-cover">
            @endif
            <h1 class="text-2xl font-bold" style="color: {{ $user->theme_color }}">{{ $user->name }}</h1>
            @if ($user->bio)
                <p class="text-gray-600 dark:text-gray-300 mt-2">{{ $user->bio }}</p>
            @endif
        </div>

        @if ($links->count())
            <div class="flex flex-col gap-4">
                @foreach ($links as $link)
                    <a href="{{ $link->url }}" target="_blank"
                       class="bg-blue-600 hover:bg-blue-700 text-white py-3 px-6 rounded-lg transition {{ $themeClasses['button'] }}">
                        {{ $link->title }}
                    </a>
                @endforeach
            </div>
        @else
            <p class="text-gray-500 mt-6">Este usuario aún no tiene enlaces publicados.</p>
        @endif

        <p class="mt-10 text-gray-400 text-sm">Hecho con ❤️ usando Linkero</p>
    </div>
</x-guest-layout>
