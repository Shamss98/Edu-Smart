<x-app-layout>
    <main class="min-h-screen bg-blue-50 text-gray-100">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-10">

            <!-- Section Header -->
            <div class="mb-8">
                <div class="bg-gray-50 rounded-3xl p-6 sm:p-8  border-2">
                    <div class="flex items-start gap-4 mb-4">
                        <div
                            class="w-12 h-12 sm:w-16 sm:h-16 flex items-center justify-center rounded-2xle font-black text-xl sm:text-2xl  flex-shrink-0">
                            📚
                        </div>
                        <div class="flex-1 min-w-0">
                            <h1 class="text-2xl sm:text-4xl font-black font-mono text-gray-700 mb-2 leading-tight">
                                {{ $section->title }}
                            </h1>
                            @if ($section->duration)
                                <p class="text-gray-600 font-semibold flex items-center gap-2">
                                    <span class="text-blue-500">⏱️</span>
                                    <span>Time : {{ $section->duration }}</span>
                                </p>
                            @endif
                        </div>
                    </div>

                    @if ($section->is_locked)
                        <div class="bg-gradient-to-r from-red-500 to-red-600 rounded-2xl p-5 shadow-lg">
                            <div class="flex items-center gap-3 text-white">
                                <span class="text-3xl">🔒</span>
                                <div>
                                    <h3 class="font-black text-lg mb-1">القسم مقفول</h3>
                                    <p class="text-red-100 text-sm">هذا القسم غير متاح حالياً. تحتاج إلى فتح القسم
                                        لمشاهدة الدروس.</p>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            @if ($lessons->count() > 0)
                <!-- Lessons Stats -->
                <div class="flex items-center gap-4 mb-6">
                    <div class= "rounded-2xl px-6 py-3  border ">
                        <span class="text-gray-700 font-bold text-sm">
                            📖Lessons :
                            <span class="text-blue-600">{{ $lessons->count() }}</span>
                        </span>
                    </div>
                </div>

                <!-- Lessons List -->
                <div class="space-y-3">
                    @foreach ($lessons as $index => $lesson)
                        <div
                            class="group bg-white rounded-2xl shadow-md hover:shadow-2xl transition-all duration-300 overflow-hidden border-2 {{ $section->is_locked ? 'border-gray-200 opacity-60' : 'border-blue-100 hover:border-blue-300' }}">
                            <div class="p-5 sm:p-6">
                                <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4">

                                    <!-- Lesson Number -->
                                    <div class="flex-shrink-0">
                                        <div
                                            class="w-14 h-14 flex items-center justify-center rounded-xl {{ $section->is_locked ? 'bg-gray-200 text-gray-500' : 'bg-gradient-to-br from-blue-500 to-indigo-500 text-white group-hover:scale-110' }} font-black text-xl shadow-lg transition-transform duration-300">
                                            {{ $index + 1 }}
                                        </div>
                                    </div>

                                    <!-- Lesson Content -->
                                    <div class="flex-1 min-w-0">
                                        <h3 class="text-lg sm:text-xl font-bold text-gray-900 mb-2 leading-tight">
                                            {{ $lesson->title }}
                                        </h3>

                                        <div class="flex flex-wrap items-center gap-3">
                                            @if ($lesson->duration)
                                                <span
                                                    class="inline-flex items-center gap-2 px-3 py-1.5 bg-gray-50 text-gray-700 rounded-lg font-semibold text-sm border border-gray-200">
                                                    <span class="text-blue-500">⏱️</span>
                                                    <span>{{ $lesson->duration }}</span>
                                                </span>
                                            @endif

                                            @if ($lesson->order)
                                                <span
                                                    class="inline-flex items-center gap-2 px-3 py-1.5 bg-purple-50 text-purple-700 rounded-lg font-semibold text-sm border border-purple-200">
                                                    <span>📍</span>
                                                    <span>الترتيب: {{ $lesson->order }}</span>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <!-- Action Button -->
                                    <div class="flex-shrink-0 w-full sm:w-auto">
                                        @if ($lesson->in_preview)
                                            <div
                                                class="flex items-center justify-center gap-2 w-full sm:w-auto px-6 py-3 bg-gray-100 text-gray-500 rounded-xl font-bold text-sm border-2 border-gray-200 cursor-not-allowed">
                                                <span class="text-lg">🔒</span>
                                                <span>مقفول</span>
                                            </div>
                                        @else
                                            <a href="{{ route('lessons.watch', $lesson->id) }}"
                                                class="flex items-center justify-center gap-2 w-full sm:w-auto px-6 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white rounded-xl font-bold text-sm shadow-lg hover:shadow-xl transform hover:-translate-y-1 transition-all duration-300">
                                                <span class="text-lg">▶️</span>
                                                <span>مشاهدة الدرس</span>
                                            </a>
                                        @endif
                                    </div>

                                </div>
                            </div>

                            <!-- Progress Bar -->
                            @if (!$section->is_locked)
                                <div class="h-1.5 bg-gray-100">
                                    <div class="h-full bg-gradient-to-r from-blue-500 to-indigo-500 transition-all duration-500"
                                        style="width: 0%">
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>

                <!-- Back Button -->
                <div class="mt-8 flex justify-center">
                    <a href="{{ route('courses.show', $section->course_id) }}"
                        class="inline-flex items-center gap-3 px-8 py-4 bg-white hover:bg-gray-50 text-gray-700 rounded-2xl font-bold text-lg shadow-lg hover:shadow-xl border-2 border-gray-200 hover:border-gray-300 transition-all duration-300">
                        <span>←</span>
                        <span>العودة للمقرر</span>
                    </a>
                </div>
            @else
                <!-- Empty State -->
                <div class="bg-white rounded-3xl p-16 text-center shadow-lg border-2 border-dashed border-gray-300">
                    <div class="text-8xl mb-6 animate-bounce">📖</div>
                    <h3 class="text-3xl font-black text-gray-400 mb-3">لا توجد دروس بعد</h3>
                    <p class="text-xl text-gray-500 mb-8">سيتم إضافة الدروس قريباً ✨</p>
                    <a href="{{ route('courses.show', $section->course_id) }}"
                        class="inline-flex items-center gap-3 px-8 py-4 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white rounded-2xl font-bold text-lg shadow-lg hover:shadow-xl transition-all duration-300">
                        <span>←</span>
                        <span>العودة للمقرر</span>
                    </a>
                </div>
            @endif

        </div>
    </main>
</x-app-layout>
