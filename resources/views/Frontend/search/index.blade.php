<x-app-layout>
    <div class="max-w-6xl mx-auto py-10 px-6">
        <h2 class="text-2xl font-bold text-blue-700 mb-8">
            نتائج البحث عن: "{{ $query }}"
        </h2>


        <hr class="my-4 border-gray-200">
        @if ($courses->count())
            <h3 class="text-xl font-semibold text-green-600 mb-3">📘 الدورات</h3>
            <div class="grid grid-cols-1  md:grid-cols-4 gap-6 mb-10">
                @foreach ($courses as $course)
                    <div class="bg-white rounded-xl p-3 border hover:shadow-md transition">
                        <img src="{{ asset('storage/' . $course->image) }}" alt="{{ $course->title }}"
                            class="w-full h-48 object-contain mb-2">
                        <h4 class="font-semibold">{{ $course->title }}</h4>
                        <p class="text-gray-500">{{ Str::limit($course->description, 100) }}</p>
                        <a href="{{ route('courses.show', $course->slug) }}" class="text-blue-600 mt-2 inline-block">عرض
                            الدورة →</a>
                    </div>
                @endforeach
            </div>
        @endif
            <hr class="my-4 border-gray-200">
        @if ($lessons->count())
            <h3 class="text-xl font-semibold text-yellow-600 mb-3">📖 الدروس</h3>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">
                @foreach ($lessons as $lesson)
                    <div class="bg-white rounded-xl p-3 border hover:shadow-md transition">
                        <img src="{{ asset('storage/' . $lesson->image) }}" alt="{{ $lesson->title }}"
                            class="w-full h-48 object-contain mb-2">

                        <h4 class="font-semibold">{{ $lesson->title }}</h4>
                        <a href="{{ route('lessons.watch', $lesson->id) }}" class="text-blue-600 mt-2 inline-block">عرض
                            الدرس →</a>
                    </div>
                @endforeach
            </div>
        @endif

        @if ($exercises->count())
            <h3 class="text-xl font-semibold text-purple-600 mb-3">🧩 التمارين</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach ($exercises as $exercise)
                    <div class="bg-white rounded-xl p-5 border hover:shadow-md transition">
                        <h4 class="font-semibold">{{ $exercise->question['ar'] ?? ($exercise->question['en'] ?? '') }}
                        </h4>
                        <a href="#" class="text-blue-600 mt-2 inline-block">عرض التمرين →</a>
                    </div>
                @endforeach
            </div>
        @endif

        @if (!$courses->count() && !$lessons->count() && !$exercises->count())
            <p class="text-gray-500 text-center text-lg mt-10">🚫 لا توجد نتائج مطابقة لكلمة البحث.</p>
        @endif
    </div>
</x-app-layout>
