<x-app-layout>
    <main class="container bg-blue-50 mx-auto px-4 py-8">

        <div id="default-carousel" class="relative max-w-8xl mx-auto shadow-xl/30 ring-2 ring-blue-500/50 rounded-3xl overflow-hidden"
            data-carousel="slide">
            <!-- Carousel wrapper -->
            <div class="relative h-64 md:h-96 lg:h-[500px] overflow-hidden">
                <!-- Item 1 -->
                <div class="hidden duration-700 ease-in-out" data-carousel-item>
                    <img src="https://s3.envato.com/files/342610160/195-01.jpg"
                        class="absolute block w-full h-full object-cover" alt="التعليم الإلكتروني">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/20 to-transparent"></div>
                </div>

                <!-- Item 2 -->
                <div class="hidden duration-700 ease-in-out" data-carousel-item>
                    <img src="https://assets.dochipo.com/media/companies/dochipo/templates/5eb07aa136ef0f9a4d434421/screenshot.png"
                        class="absolute block w-full h-full object-cover" alt="العودة للمدرسة">
                    <div class="absolute inset-0 bg-gradient-to-t from-blue-900/60 via-blue-500/20 to-transparent">
                    </div>
                </div>

                <!-- Item 3 -->
                <div class="hidden duration-700 ease-in-out" data-carousel-item>
                    <img src="https://assets.dochipo.com/media/companies/dochipo/templates/6221c8a30fd815dce2dc95b9/screenshot.png"
                        class="absolute block w-full h-full object-cover" alt="يوم التعليم العالمي">
                    <div class="absolute inset-0 bg-gradient-to-t from-purple-900/60 via-purple-500/20 to-transparent">
                    </div>
                </div>

                <!-- Item 4 -->
                <div class="hidden duration-700 ease-in-out" data-carousel-item>
                    <img src="https://imgv3.fotor.com/images/blog-richtext-image/Career-Training-Facebook-Cover-Template.png"
                        class="absolute block w-full h-full object-cover" alt="موارد تعليمية">
                    <div class="absolute inset-0 bg-gradient-to-t from-green-900/60 via-green-500/20 to-transparent">
                    </div>
                </div>
            </div>

            <!-- Slider indicators - محسّنة -->
            <div class="absolute z-30 flex gap-2 -translate-x-1/2 bottom-5 left-1/2">
                <button type="button"
                    class="w-3 h-3 rounded-full bg-white/50 hover:bg-white transition-all duration-300 hover:w-8"
                    aria-current="true" aria-label="Slide 1" data-carousel-slide-to="0"></button>
                <button type="button"
                    class="w-3 h-3 rounded-full bg-white/50 hover:bg-white transition-all duration-300 hover:w-8"
                    aria-current="false" aria-label="Slide 2" data-carousel-slide-to="1"></button>
                <button type="button"
                    class="w-3 h-3 rounded-full bg-white/50 hover:bg-white transition-all duration-300 hover:w-8"
                    aria-current="false" aria-label="Slide 3" data-carousel-slide-to="2"></button>
                <button type="button"
                    class="w-3 h-3 rounded-full bg-white/50 hover:bg-white transition-all duration-300 hover:w-8"
                    aria-current="false" aria-label="Slide 4" data-carousel-slide-to="3"></button>
            </div>

            <!-- Slider controls - محسّنة -->
            <button type="button"
                class="absolute top-0 start-0 z-30 flex items-center justify-center h-full px-4 cursor-pointer group focus:outline-none"
                data-carousel-prev>
                <span
                    class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-white/20 backdrop-blur-sm group-hover:bg-white/40 transition-all duration-300 group-hover:scale-110 shadow-lg">
                    <svg class="w-6 h-6 text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                        viewBox="0 0 6 10">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M5 1 1 5l4 4" />
                    </svg>
                    <span class="sr-only">السابق</span>
                </span>
            </button>
            <button type="button"
                class="absolute top-0 end-0 z-30 flex items-center justify-center h-full px-4 cursor-pointer group focus:outline-none"
                data-carousel-next>
                <span
                    class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-white/20 backdrop-blur-sm group-hover:bg-white/40 transition-all duration-300 group-hover:scale-110 shadow-lg">
                    <svg class="w-6 h-6 text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                        viewBox="0 0 6 10">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="m1 9 4-4-4-4" />
                    </svg>
                    <span class="sr-only">التالي</span>
                </span>
            </button>
        </div>
                <div class="text-center mb-8 mt-5">
            <h1
                class="text-4xl md:text-5xl font-bold bg-gradient-to-r from-purple-600 to-blue-600 bg-clip-text text-transparent mb-2">
                Courses
            </h1>
            <p class="text-gray-600 text-lg">Start your educational journey with us</p>
        </div>
        <!-- End Carousel Section -->

        <hr class="my-4 border-gray-300">

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mt-8">
    @foreach ($courses as $course)
        <div class="group bg-gray-100 shadow-lg hover:shadow-2xl rounded-2xl overflow-hidden transition-all duration-300 hover:-translate-y-2">
            <a href="{{ route('courses.show', $course->slug) }}" class="block relative overflow-hidden">
                <img src="{{ asset('storage/' . $course->image) }}" alt="{{ $course->title }}"
                    class="w-full h-56 object-cover transition-transform duration-500 group-hover:scale-110">
                <!-- تدرج لوني فوق الصورة -->
                <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>

                <!-- شارة الفئة فوق الصورة -->
                <div class="absolute top-4 right-4">
                    <span class="bg-blue-600 text-white px-4 py-2 rounded-full text-sm font-medium shadow-lg backdrop-blur-sm">
                        {{ $course->category->name }}
                    </span>
                </div>
            </a>

            <div class="p-6">
                <!-- العنوان -->
                <a href="{{ route('courses.show', $course->slug) }}">
                    <h3 class="text-xl font-bold text-gray-800 mb-3 hover:text-blue-600 transition-colors duration-300 line-clamp-2">
                        {{ $course->title }}
                    </h3>
                </a>

                <!-- الوصف -->
                <p class="text-gray-600 mb-4 text-sm leading-relaxed line-clamp-2">
                    {{ Str::limit($course->description, 100) }}
                </p>

                <!-- معلومات إضافية -->
                <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                    <div class="flex items-center gap-2 text-gray-500 text-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                        <span>{{ $course->lessons_count ?? '12' }} lessons</span>
                    </div>

                    <a href="{{ route('courses.show', $course->slug) }}"
                       class="inline-flex items-center gap-2 text-blue-600 font-medium hover:text-blue-700 transition-colors duration-300 group/link">
                        <span>عرض التفاصيل</span>
                        <svg class="w-4 h-4 transition-transform duration-300 group-hover/link:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    @endforeach
</div>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/flowbite@2.5.0/dist/flowbite.min.js"></script>
</x-app-layout>
