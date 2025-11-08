<x-app-layout>
    <main class="min-h-screen bg-gray-900 text-gray-100 py-10">
        <div class="max-w-6xl mx-auto px-6">

            <h1 class="text-4xl font-bold mb-2 text-green-400">{{ $course->title }}</h1>
            <p class="text-gray-400 mb-6">
                الفئة: {{ $course->category?->name ?? 'غير محددة' }}
            </p>
            @if ($course->sections->count() > 0)
                <p class="text-gray-400 mb-6">
                    القسم: {{ $course->category?->name ?? 'غير محددة' }}
                </p>
            @else
                <div
                    class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded-xl mb-6 text-center">
                    لا يوجد دروس بعد في هذا الكورس 📚
                </div>
            @endif



            <div class="space-y-5">
                @foreach ($course->sections as $section)
                    @if ($section->is_locked)
                        <div
                            class="block bg-gray-800 opacity-60 pointer-events-none cursor-not-allowed p-5 rounded-xl border border-gray-700">
                            <h2 class="text-2xl font-bold text-green-300">🔒 {{ $section->title }}</h2>
                            <p class="text-sm text-gray-400">هذا القسم مقفل</p>
                        </div>
                    @else
                        <a href="{{ route('sections.show', $section->id) }}"
                            class="block bg-gray-800 hover:bg-gray-700 transition-all p-5 rounded-xl border border-gray-700">
                            <div class="flex justify-between items-center">
                                <h2 class="text-2xl font-bold text-green-300">📘 {{ $section->title }}</h2>
                                <span class="text-sm text-gray-400">اضغط لعرض الدروس ➜</span>
                            </div>
                        </a>
                    @endif
                @endforeach

            </div>

        </div>
    </main>
</x-app-layout>
