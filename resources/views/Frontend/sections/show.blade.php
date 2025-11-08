<x-app-layout>
    <main class="min-h-screen bg-gray-900 text-gray-100 py-10">
        <div class="max-w-6xl mx-auto px-6">

            <a href="{{ route('courses.show', $course->slug) }}" class="text-sm text-gray-400 hover:text-gray-200">⬅ عودة إلى الكورس</a>

            <h1 class="text-3xl font-bold mt-2 mb-2 text-green-400">{{ $course->title }}</h1>
            <p class="text-gray-400 mb-6">القسم: {{ $section->title }}</p>

            @if ($section->description ?? false)
                <div class="bg-gray-800 p-5 rounded-xl mb-8">
                    {!! nl2br(e($section->description)) !!}
                </div>
            @endif

            <div class="bg-gray-800 rounded-xl border border-gray-700">
                <div class="p-4 border-b border-gray-700 flex items-center justify-between">
                    <h2 class="text-xl font-semibold text-green-300">دروس هذا القسم</h2>
                    <span class="text-sm text-gray-400">{{ $lessons->count() }} درس</span>
                </div>

                <ul class="divide-y divide-gray-700">
                    @forelse ($lessons as $lesson)
                    @if($lesson->in_preview == true)
                        <li class="p-4 flex items-center justify-between cursor-not-allowed">
                            <div class="flex items-center gap-3">
                                <span class="text-red-400">▶</span>
                                <span class="font-medium text-red-600"> <del>{{ $lesson->title }}</del></span>
                            </div>
                            {{-- <div class="flex items-center gap-3">
                                <a href="{{ route('lessons.show', $lesson->id) }}" class="text-sm bg-gray-700 hover:bg-gray-600 px-3 py-1 rounded">عرض</a>
                                <a href="{{ route('lessons.watch', $lesson->id) }}" class="text-sm  bg-green-600 hover:bg-green-500 px-3 py-1 rounded">مشاهدة</a>
                            </div> --}}
                        </li>
                        @else
                                                <li class="p-4 flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <span class="text-green-400">▶</span>
                                <span class="font-medium">{{ $lesson->title }}</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <a href="{{ route('lessons.show', $lesson->id) }}" class="text-sm bg-gray-700 hover:bg-gray-600 px-3 py-1 rounded">عرض</a>
                                <a href="{{ route('lessons.watch', $lesson->id) }}" class="text-sm bg-green-600 hover:bg-green-500 px-3 py-1 rounded">مشاهدة</a>
                            </div>
                        </li>
                        @endif
                    @empty
                        <li class="p-6 text-center text-gray-400">لا توجد دروس في هذا القسم بعد.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </main>
</x-app-layout>


