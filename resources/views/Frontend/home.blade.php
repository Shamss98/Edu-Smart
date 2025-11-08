<x-app-layout>
    @push('title')
    <title>home</title>
    @endpush
    @push('styles')
        @vite(['resources/css/home.css'])
    @endpush
    <main>
        <form action="{{ route('search.index') }}" method="GET" class="flex items-center max-w-md mx-auto mt-8 mb-1">
            <input type="text" name="q" placeholder="Search..." value="{{ request('q') }}"
                class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring focus:ring-blue-300">
            <button type="submit"
                class="ml-2   text-blue-600 border border-blue-600 hover:bg-blue-600 hover:text-white px-4 py-2 rounded-lg">
                <x-heroicon-o-magnifying-glass class="w-5 h-5" />

            </button>
        </form>

        <!-- Hero Section -->
        <section class="py-20 bg-blue-50">
            <div class="max-w-7xl mx-auto px-6 lg:px-8 grid md:grid-cols-2 gap-12 items-center">

                <!-- Image -->
                <div class="relative">
                    <img src="https://www.brookings.edu/wp-content/uploads/2022/01/CUE_international-day-of-ed2.jpg"
                        alt="Students learning" class="rounded-2xl shadow-lg w-full object-cover">
                    <div
                        class="absolute -bottom-4 -right-4 bg-yellow-400 text-blue-900 font-bold px-5 py-2 rounded-lg shadow">
                        10K+ Students
                    </div>
                </div>

                <!-- Text -->
                <div>
                    <h2 class="text-3xl font-bold text-gray-800 mb-4 font-mono">{{ __('heroSection.welcome') }} <span
                            class="text-blue-600">{{ __('heroSection.title') }}</span></h2>
                    <p class="text-gray-600 mb-6 leading-relaxed">
                        {{ __('heroSection.description') }}
                        <hr class="my-4 mb-3">
                    </p>
                    <a href="{{ route('about') }}"
                        class="inline-block px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg shadow
                        hover:bg-blue-700 transition">
                        {{ __('heroSection.button') }}
                    </a>
                </div>
            </div>
        </section>
        <!-- End Hero Section -->

        <!-- Categories Section -->
        <section class="py-16 bg-gray-50">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">
                <h2 class="text-3xl font-bold text-gray-800 mb-10 text-center font-mono">
                    {{ __('heroSection.categories') }}</h2>
                <hr class="my-4 mb-3 border-gray-200">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($categories as $category)
                        <div
                            class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300">
                            <a href="{{ route('categories.show', $category->slug) }}">
                                <div class="h-48 overflow-hidden">
                                    <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->title }}"
                                        class="w-full h-full object-contain hover:scale-105 transition-transform duration-300">
                                </div>
                            </a>
                            <div class="p-6">
                                <h3 class="text-xl font-semibold text-gray-800 mb-2">{{ $category->name }}</h3>
                                <p class="text-gray-600 mb-4">{{ Str::limit($category->description, 30) }}</p>
                                <p class="text-blue-600 font-medium">{{ $category->courses()->count() }}
                                    {{ __('heroSection.courses') }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
        <!-- End Categories Section -->
        <section class="py-16 bg-blue-200">
            <div class="max-w-7xl mx-auto px-6 lg:px-8 flex flex-col lg:flex-row items-center justify-between gap-10">

                <div class="flex-1">
                    <h1 class="text-3xl font-bold text-gray-800 mb-6 font-mono">
                        {{ __('herosection.courseSectionTitle') }}
                    </h1>
                    <p class="text-gray-700 mb-6 font-serif text-lg leading-relaxed">
                        {{ __('herosection.courseSectionDescription') }}
                    </p>
                    <hr class="my-4 border-gray-600">

                    <a href="#"
                        class="inline-block px-6 py-3 bg-gray-800 text-white font-semibold rounded-lg shadow
                        hover:bg-gray-900 transition">
                        {{ __('herosection.courseSectionButton') }}
                    </a>
                </div>

                <div class="flex-1 flex justify-center">
                    <img src="https://spotlightr.com/wp-content/uploads/2025/02/Online-Learning-You-Can-Access-Anywhere-Easily.png"
                        alt="Edu-Smart Preview" class="w-full max-w-sm rounded-lg shadow-lg object-contain">
                </div>

            </div>
        </section>
        <section class="py-16 bg-gray-50">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">
                <h2 class="text-3xl  font-bold text-gray-800 mb-6 font-mono">Courses</h2>
                <hr class="my-4 border-gray-200">
                <div class="grid grid-cols-1 md:grid-cols-4 lg:grid-cols-3 gap-6">
                    @foreach ($courses as $course)
                        <div
                            class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300">
                            <a href="{{ route('courses.show', $course->slug) }}">
                                <div class="h-48 overflow-hidden m-1 ">
                                    <img src="{{ asset('storage/' . $course->image) }}" alt="{{ $course->title }}"
                                        class="w-full h-full object-contain hover:scale-105 transition-transform duration-300">
                                </div>
                            </a>
                            <div class="p-6">
                                <h3 class="text-xl font-semibold text-gray-800 mb-2">{{ $course->title }}</h3>
                                <p class="text-gray-600 mb-4">{{ Str::limit($course->description, 30) }}</p>
                            </div>
                            <a class="inline-block px-6 py-3 m-4 text-center bg-blue-600 text-white font-semibold
                            rounded-lg shadow hover:bg-blue-700 transition"
                                href="{{ route('courses.show', $course->id) }}">View Course</a>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>


    </main>
</x-app-layout>
