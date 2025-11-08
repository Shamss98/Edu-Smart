<x-app-layout>
    <section class="max-w-5xl mx-auto py-10 px-6">
        <h1 class="text-3xl font-bold text-blue-700 mb-8">تمارين الدرس: {{ $lesson->title }}</h1>

        @if($exercises->count() > 0)
            <form method="POST" action="{{route('exercises.submit', $lesson->id)}}">
                @csrf
                <div class="space-y-6">
                    @foreach ($exercises as $exercise)
                        <div class="bg-white border border-gray-200 rounded-xl p-6 shadow-sm hover:shadow-md transition">
                            <h3 class="text-lg font-semibold text-blue-700 mb-3">🧩 {{ $exercise->question }}</h3>

                            @php $options = json_decode($exercise->options, true); @endphp

                            @if($exercise->type === 'multiple_choice')
                               @foreach ($exercise->options ?? [] as $option)
                                    <label class="flex items-center space-x-3 space-x-reverse mb-2">
                                        <input type="radio" name="exercise_{{ $exercise->id }}" value="{{ $option }}"
                                            class="text-blue-600 focus:ring-blue-500">
                                        <span>{{ $option }}</span>
                                    </label>
                                @endforeach
                            @elseif($exercise->type === 'true_false')
                                <label class="flex items-center mb-2">
                                    <input type="radio" name="exercise_{{ $exercise->id }}" value="true" class="text-blue-600">
                                    <span class="ml-2">صح ✅</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="radio" name="exercise_{{ $exercise->id }}" value="false" class="text-blue-600">
                                    <span class="ml-2">خطأ ❌</span>
                                </label>
                            @else
                                <textarea name="exercise_{{ $exercise->id }}" rows="3" class="w-full border-gray-300 rounded-lg"></textarea>
                            @endif
                        </div>
                    @endforeach
                </div>

                <button type="submit" class="mt-8 bg-green-600 text-white px-8 py-3 rounded-lg hover:bg-green-700 transition">
                    ✅ إرسال الإجابات
                </button>
            </form>
        @else
            <p class="text-gray-600">لا توجد تمارين لهذا الدرس حالياً.</p>
        @endif

        @if(session('success'))
    <div class="mt-6 p-4 bg-green-100 text-green-800 rounded-lg">
        {{ session('success') }}
    </div>
@endif

    </section>
</x-app-layout>
