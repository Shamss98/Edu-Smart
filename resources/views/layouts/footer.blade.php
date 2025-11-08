<footer class="bg-gray-700 text-gray-300 py-12">
    <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">
        <!-- Logo and About -->
        <div>
            <h2 class="text-2xl font-bold text-white flex items-center gap-2 mb-4">
                <i class="fas fa-graduation-cap text-indigo-500"></i>
                {{ __('footer.title') }}
            </h2>
            <p class="text-gray-400 leading-relaxed">
                {{ __('footer.paragraph') }}
            </p>
        </div>

        <!-- Quick Links -->
        <div>
            <h3 class="text-xl font-semibold text-white mb-4 border-b border-gray-700 pb-2">
                {{ __('footer.quick_links') }}
            </h3>
            <ul class="space-y-2">
                <li><a href="#" class="hover:text-indigo-400 transition">{{ __('footer.home') }}</a></li>
                <li><a href="#" class="hover:text-indigo-400 transition">{{ __('footer.about') }}</a></li>
                <li><a href="#" class="hover:text-indigo-400 transition">{{ __('footer.courses') }}</a></li>
                <li><a href="#" class="hover:text-indigo-400 transition">{{ __('footer.teachers') }}</a></li>
                <li><a href="#" class="hover:text-indigo-400 transition">{{ __('footer.contact') }}</a></li>
            </ul>
        </div>

        <!-- Contact Info -->
        <div>
            <h3 class="text-xl font-semibold text-white mb-4 border-b border-gray-700 pb-2">
                {{ __('footer.contact_us') }}
            </h3>
            <ul class="space-y-3">
                <li class="flex items-start gap-3">
                    <i class="fas fa-map-marker-alt text-indigo-500 mt-1"></i>
                    <span>{{ __('footer.address') }}</span>
                </li>
                <li class="flex items-center gap-3">
                    <i class="fas fa-phone-alt text-indigo-500"></i>
                    <span>{{ __('footer.phone') }}</span>
                </li>
                <li class="flex items-center gap-3">
                    <i class="fas fa-envelope text-indigo-500"></i>
                    <span>{{ __('footer.email') }}</span>
                </li>
            </ul>
        </div>
{{--
        <svg xmlns="http://www.w3.org/2000/svg"
     fill="none" viewBox="0 0 24 24"
     stroke-width="1.5" stroke="currentColor"
     class="w-6 h-6 text-indigo-500">
  <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5zm0 0v7" />
</svg> --}}

        <!-- Social Media -->
        <div>
            <h3 class="text-xl font-semibold text-white mb-4 border-b border-gray-700 pb-2">
                {{ __('footer.follow_us') }}
            </h3>
            <div class="flex space-x-4">
                <a href="#" class="w-9 h-9 flex items-center justify-center bg-indigo-600 rounded-full hover:bg-indigo-500 transition">
                    <i class="fab fa-facebook-f"></i>
                </a>
                <a href="#" class="w-9 h-9 flex items-center justify-center bg-indigo-600 rounded-full hover:bg-indigo-500 transition">
                    <i class="fab fa-twitter"></i>
                </a>
                <a href="#" class="w-9 h-9 flex items-center justify-center bg-indigo-600 rounded-full hover:bg-indigo-500 transition">
                    <i class="fab fa-instagram"></i>
                </a>
                <a href="#" class="w-9 h-9 flex items-center justify-center bg-indigo-600 rounded-full hover:bg-indigo-500 ">
                    <i class="fab fa-linkedin-in"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Bottom bar -->
    <div class="mt-10 border-t border-gray-700 pt-6 text-center text-gray-500">
        <p>© {{ date('Y') }} <span class="text-indigo-400 font-semibold">EduSmart</span>. {{ __('footer.copyright') }}</p>
    </div>
</footer>
