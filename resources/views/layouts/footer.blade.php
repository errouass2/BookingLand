<footer class="bg-green-900 border-gray-700 dark:bg-gray-800 border-b dark:border-green-700 py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">

            <!-- About -->
            <div>
                <h4 class="text-white font-bold text-lg mb-4">{{ __('messages.footer_about_title') }}</h4>
                <p class="text-gray-300 text-sm leading-relaxed">
                    {{ __('messages.footer_about_text') }}
                </p>
            </div>

            <!-- Quick Links -->
            <div>
                <h4 class="text-white font-bold text-lg mb-4">{{ __('messages.footer_links_title') }}</h4>
                <ul class="space-y-2 text-gray-300">
                    <li><a href="{{ route('logements.index') }}" class="text-sm hover:text-green-400 transition">{{ __('messages.footer_browse') }}</a></li>
                    <li><a href="#" class="text-sm hover:text-green-400 transition">{{ __('messages.footer_bookings') }}</a></li>
                    <li><a href="#" class="text-sm hover:text-green-400 transition">{{ __('messages.footer_host') }}</a></li>
                    <li><a href="#" class="text-sm hover:text-green-400 transition">{{ __('messages.footer_contact') }}</a></li>
                </ul>
            </div>

            <!-- Support -->
            <div>
                <h4 class="text-white font-bold text-lg mb-4">{{ __('messages.footer_support_title') }}</h4>
                <ul class="space-y-2 text-gray-300">
                    <li><a href="#" class="text-sm hover:text-green-400 transition">{{ __('messages.footer_help') }}</a></li>
                    <li><a href="#" class="text-sm hover:text-green-400 transition">{{ __('messages.footer_safety') }}</a></li>
                    <li><a href="#" class="text-sm hover:text-green-400 transition">{{ __('messages.footer_terms') }}</a></li>
                    <li><a href="#" class="text-sm hover:text-green-400 transition">{{ __('messages.footer_privacy') }}</a></li>
                </ul>
            </div>

            <!-- Newsletter -->
            <div>
                <h4 class="text-white font-bold text-lg mb-4">{{ __('messages.footer_newsletter_title') }}</h4>
                <p class="text-gray-300 text-sm mb-3">{{ __('messages.footer_newsletter_text') }}</p>
                <div class="flex w-full max-w-md">
    <input 
        type="email"
        placeholder="{{ __('messages.footer_email_placeholder') }}"
        class="w-full px-4 py-3 text-gray-700 rounded-s-xl rounded-e-none focus:outline-none"
    >

    <button
        class="bg-green-500 text-white px-6 py-3 rounded-e-xl rounded-s-none hover:bg-green-600">
        {{ __('messages.footer_subscribe') }}
    </button>
</div>
            </div>
        </div>

        <hr class="border-gray-700 mb-8">

        <!-- Copyright + Langue + Réseaux -->
        <div class="flex flex-col md:flex-row justify-between items-center gap-4">

            <p class="text-gray-400 text-sm">{{ __('messages.footer_copyright') }}</p>

            <!-- Sélecteur de langue -->
            <div class="flex items-center gap-2">
                @foreach (['fr' => '🇫🇷 FR', 'ar' => '🇲🇦 AR', 'en' => '🇬🇧 EN'] as $locale => $label)
                    <a href="{{ route('lang.switch', $locale) }}"
                       class="text-xs font-semibold px-3 py-1 rounded-full transition
                              {{ app()->getLocale() == $locale
                                  ? 'bg-green-600 text-white'
                                  : 'text-gray-400 hover:text-green-400 border border-gray-600 hover:border-green-400' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>

            <!-- Réseaux sociaux -->
            <div class="flex space-x-5">
                <a href="#" class="text-gray-400 hover:text-green-400 transition">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                    </svg>
                </a>
                <a href="#" class="text-gray-400 hover:text-green-400 transition">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M23 3a10.9 10.9 0 01-3.14 1.53 4.48 4.48 0 00-7.86 3v1A10.66 10.66 0 013 4s-4 9 5 13a11.64 11.64 0 01-7 2s9 5 20 5a9.5 9.5 0 00-9-5.5c4.75 2.25 7-7 7-7a10.6 10.6 0 01-9.999 4z"/>
                    </svg>
                </a>
                <a href="#" class="text-gray-400 hover:text-green-400 transition">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 0C5.373 0 0 5.373 0 12c0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576C20.566 21.797 24 17.3 24 12c0-6.627-5.373-12-12-12z"/>
                    </svg>
                </a>
                <a href="#" class="text-gray-400 hover:text-green-400 transition">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.474-2.235-1.667-2.235-.909 0-1.45.613-1.687 1.213-.087.216-.109.517-.109.817v5.774h-3.554s.047-9.365 0-10.366h3.554v1.467c-.01.016-.023.032-.033.048h.033v-.048c.467-.72 1.304-1.745 3.171-1.745 2.316 0 4.053 1.514 4.053 4.769v5.925zM5.337 8.855c-1.144 0-1.915-.762-1.915-1.715 0-.955.771-1.715 1.969-1.715 1.199 0 1.914.76 1.939 1.715 0 .953-.74 1.715-1.993 1.715zm-2.007 11.597H7.322V9.086H3.33v11.366zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.225 0z"/>
                    </svg>
                </a>
            </div>
        </div>
    </div>
</footer>