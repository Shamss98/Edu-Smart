<x-app-layout>
    @push('styles')
        @vite(['resources/css/categories/index.css'])
    @endpush
    <main>
        <section class="categories-section">
            <div class="categories-container">
                <h2 class="categories-title">{{ __('heroSection.categories') }}</h2>
                <hr class="my-4 border-gray-300">
                <div class="categories-grid">
                    @foreach ($categories as $category)
                        <div class="category-card">
                            <div class="category-image">
                                <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->title }}">
                            </div>
                            <div class="category-content">
                                <h3 class="category-name">{{ $category->name }}</h3>
                                <p class="category-description">{{ $category->description }}</p>
                                <a href="#" class="category-button">{{ __('heroSection.categoryButton') }}</a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- ✅ Pagination Links --}}
            <hr class="my-4 border-gray-300">
            <div class="flex justify-center">
                {{ $categories->links('pagination::bootstrap-5') }}
            </div>

        </section>

    </main>
    @push('scripts')
    @endpush
</x-app-layout>
