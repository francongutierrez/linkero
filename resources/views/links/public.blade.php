<x-guest-layout>
    <div class="max-w-2xl mx-auto py-10 text-center">
        <h1 class="text-3xl font-bold mb-6">{{ $user->name }}</h1>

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
                       class="bg-blue-600 hover:bg-blue-700 text-white py-3 px-6 rounded-lg transition">
                        {{ $link->title }}
                    </a>
                @endforeach
            </div>
        @else
            <p class="text-gray-500 mt-6">Este usuario aún no tiene enlaces publicados.</p>
        @endif

        <p class="mt-10 text-gray-400 text-sm">Made with ❤️ using Linkero</p>
    </div>
</x-guest-layout>
