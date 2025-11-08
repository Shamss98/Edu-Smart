<x-app-layout>
    <main class="min-h-screen bg-gray-900 text-gray-100 py-10">
        <div class="max-w-6xl mx-auto px-6 space-y-8">
            <div class="bg-black rounded-2xl overflow-hidden shadow-2xl">
                <div class="aspect-video relative">
                    @if ($lesson->video)
                        <video class="w-full h-full" controls controlsList="nodownload">
                            <source src="{{ asset('storage/' . $lesson->video) }}" type="video/mp4">
                            متصفحك لا يدعم تشغيل الفيديو.
                        </video>
                    @elseif ($lesson->video_url)
                        <iframe class="w-full h-full" src="{{ $lesson->video_url }}" title="Lesson video" frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                            allowfullscreen>
                        </iframe>
                    @else
                        <div class="flex flex-col items-center justify-center h-full text-gray-500 bg-gray-800">
                            <div class="text-6xl mb-4">📹</div>
                            <p class="text-xl font-semibold">لا يوجد فيديو متاح لهذا الدرس</p>
                        </div>
                    @endif
                </div>
            </div>

            <div x-show="open" x-transition class="divide-y divide-gray-700">
                @foreach ($allLessons as $item)
                    @php

                        $inpreview = $item->in_preview ?? false;
                    @endphp

                    @if ($inpreview)

                        <div
                            class="block px-6 py-3 bg-red-900/40 text-red-400 cursor-not-allowed flex items-center justify-between
                {{ $item->id == $lesson->id ? 'bg-red-700 text-white' : '' }}">
                            <div class="flex items-center gap-3">
                                <span class="text-lg">{{ $loop->iteration }}.</span>
                                <span class="line-through">{{ $item->title }}</span>
                            </div>
                            <span class="text-sm text-red-300">🔒 غير متاح</span>
                        </div>
                    @else
                        <a href="{{ route('lessons.watch', $item->id) }}"
                            class="block px-6 py-3 hover:bg-gray-700 transition-all flex items-center justify-between
                {{ $item->id == $lesson->id ? 'bg-blue-600 text-white' : '' }}">
                            <div class="flex items-center gap-3">
                                <span class="text-lg">{{ $loop->iteration }}.</span>
                                <span>{{ $item->title }}</span>
                            </div>

                            @if ($item->id == $lesson->id)
                                <span class="text-sm text-blue-200 font-bold">الدرس الحالي</span>
                            @endif
                        </a>
                    @endif
                @endforeach
                    </div>

                    <div class="bg-gray-800 rounded-xl p-4 text-gray-600 border border-gray-800">
                        <h4 class="font-bold mb-2 font-mono ">description :</h4>
                        <p>{{$item->content}}</p>
                    </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @if ($previousLesson)
                    <a href="{{ route('lessons.watch', $previousLesson->id) }}"
                        class="bg-gray-800 hover:bg-gray-700 rounded-xl p-4 border border-gray-700 text-left transition">
                        ← {{ $previousLesson->title }}
                    </a>
                @else
                    <div class="bg-gray-900 rounded-xl p-4 text-gray-600 border border-gray-800">لا يوجد درس سابق</div>
                @endif
                @if ($inpreview)
                    @if ($nextLesson)
                        <div
                            class="bg-red-700 text-white rounded-xl p-4 border border-red-500 text-right opacity-70 cursor-not-allowed select-none">
                            {{ $nextLesson->title }} → (غير متاح في المعاينة)
                        </div>
                    @else
                        <div class="bg-gray-900 rounded-xl p-4 text-gray-600 border border-gray-800 text-right">
                            انتهيت من القسم 🎉
                        </div>
                    @endif
                @else

                    @if ($nextLesson)
                        <a href="{{ route('lessons.watch', $nextLesson->id) }}"
                            class="bg-green-700 hover:bg-green-600 rounded-xl p-4 border border-green-500 text-right transition text-white font-semibold">
                            {{ $nextLesson->title }} →
                        </a>
                    @else
                        <div class="bg-gray-900 rounded-xl p-4 text-gray-600 border border-gray-800 text-right">
                            انتهيت من القسم 🎉
                        </div>
                    @endif
                @endif

                @if ($lesson->exercises->count() > 0)
                    <a href="{{ route('lessons.exercise', $lesson->id) }}"
                        class="bg-green-700 hover:bg-green-600 rounded-xl p-4 border border-green-500 text-right transition">
                        الاختبارات 🎉
                    </a>
                @endif
            </div>

        </div>
    </main>

    {{-- Alpine.js للـ dropdown --}}
    <script src="//unpkg.com/alpinejs" defer></script>
</x-app-layout>
