<x-app-layout>
    <main>
        <section class="max-w-6xl mx-auto py-10 px-4">
            <h1 class="text-4xl font-bold text-blue-700 mb-4">{{ $section->title }}</h1>
        </section>
        <section class="max-w-6xl mx-auto py-10 px-4">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($section->lessons as $lesson)
                    <div class="border border-gray-200 rounded-xl shadow-sm overflow-hidden hover:shadow-lg transition-shadow duration-200">
                        <a href="{{ route('lessons.show', $lesson->id) }}">
                            <img src="{{ asset('storage/' . $lesson->image) }}" alt="{{ $lesson->title }}" class="w-full h-48 object-cover">
                        </a>
                        <div class="p-6">
                            <h3 class="text-xl font-semibold text-gray-800 mb-2">{{ $lesson->title }}</h3>
                            <p class="text-gray-600 text-sm mb-4 line-clamp-2">{{ Str::limit($lesson->description, 100) }}</p>
                            <a href="{{ route('lessons.show', $lesson->id) }}" class="text-blue-600 hover:text-blue-800">View Lesson</a>
                            <a href="{{ route('lessons.watch', $lesson->id) }}" class="text-green-600 hover:text-green-800">Watch Lesson</a>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    </main>
</x-app-layout>