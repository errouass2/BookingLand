<nav x-data="{ open: false, dropOpen: false }"
     class="bg-white dark:bg-gray-900 border-b border-gray-100 dark:border-gray-800">

    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="flex items-center h-[60px] gap-0">

            {{-- Logo --}}
            <x-application-logo />

            {{-- Liens nav --}}
            <nav class="hidden sm:flex items-center flex-1 h-full">
                <a href="{{ route('home') }}"
                   class="nav-item h-full flex items-center px-4 text-[13.5px] font-medium border-b-2 transition-colors
                          {{ request()->routeIs('home')
                              ? 'text-green-600 border-green-600'
                              : 'text-gray-500 border-transparent hover:text-gray-900 dark:hover:text-white dark:text-gray-400' }}">
                    {{ __('messages.home') }}
                </a>

                @auth
                <a href="{{ route('dashboard') }}"
                   class="nav-item h-full flex items-center px-4 text-[13.5px] font-medium border-b-2 transition-colors
                          {{ request()->routeIs('dashboard')
                              ? 'text-green-600 border-green-600'
                              : 'text-gray-500 border-transparent hover:text-gray-900 dark:hover:text-white dark:text-gray-400' }}">
                    {{ __('messages.dashboard') }}
                </a>
                @endauth
            </nav>

            {{-- Right side --}}
            <div class="hidden sm:flex items-center gap-2 ml-auto">

                {{-- Sélecteur langue --}}
                <div class="flex items-center bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-[3px] gap-[2px]">
                    @foreach (['fr' => '🇫🇷 FR', 'ar' => '🇲🇦 AR', 'en' => '🇬🇧 EN'] as $locale => $label)
                        <a href="{{ route('lang.switch', $locale) }}"
                           class="text-[11px] font-semibold px-2 py-1 rounded-[5px] transition-all
                                  {{ app()->getLocale() == $locale
                                      ? 'bg-white dark:bg-gray-700 text-green-600 border border-gray-200 dark:border-gray-600'
                                      : 'text-gray-500 hover:text-gray-900 dark:text-gray-400' }}">
                            {{ $label }}
                        </a>
                    @endforeach
                </div>

                <div class="w-px h-5 bg-gray-200 dark:bg-gray-700 mx-1"></div>

                {{-- Thème --}}
                <button id="theme-toggle"
                        class="w-[34px] h-[34px] flex items-center justify-center rounded-lg border border-gray-200 dark:border-gray-700 text-gray-500 hover:bg-gray-50 dark:hover:bg-gray-800 hover:text-gray-900 dark:hover:text-white transition-all">
                    <span id="theme-icon"><i data-lucide="moon" class="w-4 h-4"></i></span>
                </button>

                @auth
                {{-- Messages avec badge non-lus --}}
                @php
                    $unreadCount = \App\Models\Message::where('receiver_id', auth()->id())
                                    ->where('lu', false)
                                    ->count();
                @endphp
                <a href="{{ route('messages.index') }}"
                   class="relative w-[34px] h-[34px] flex items-center justify-center rounded-lg border border-gray-200 dark:border-gray-700 text-gray-500 hover:bg-gray-50 dark:hover:bg-gray-800 hover:text-gray-900 dark:hover:text-white transition-all"
                   title="{{ __('messages.messages') }}">
                    <i data-lucide="message-square" class="w-4 h-4"></i>
                    @if ($unreadCount > 0)
                        <span class="absolute -top-1 -right-1 min-w-[16px] h-4 px-1 bg-green-500 text-white text-[10px] font-bold rounded-full flex items-center justify-center ring-2 ring-white dark:ring-gray-900">
                            {{ $unreadCount > 99 ? '99+' : $unreadCount }}
                        </span>
                    @endif
                </a>

                <div class="w-px h-5 bg-gray-200 dark:bg-gray-700 mx-1"></div>

                {{-- User dropdown --}}
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open"
                            class="flex items-center gap-2 pl-[5px] pr-3 py-1 rounded-lg border border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-800 transition-all">
                        <div class="w-[26px] h-[26px] rounded-md bg-green-100 dark:bg-green-900/40 flex items-center justify-center text-[11px] font-semibold text-green-700 dark:text-green-400">
                            {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                        </div>
                        <span class="text-[13px] font-medium text-gray-900 dark:text-white">
                            {{ Auth::user()->name }}
                        </span>
                        <svg class="w-3 h-3 text-gray-400 transition-transform" :class="{ 'rotate-180': open }" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"/>
                        </svg>
                    </button>

                    <div x-show="open" @click.outside="open = false" x-transition
                         class="absolute right-0 mt-2 w-48 bg-white dark:bg-gray-900 border border-gray-100 dark:border-gray-800 rounded-xl shadow-lg shadow-gray-100/50 dark:shadow-none z-50 py-1 overflow-hidden">
                        <div class="px-3 py-2 border-b border-gray-100 dark:border-gray-800">
                            <p class="text-xs text-gray-500 dark:text-gray-400 truncate">{{ Auth::user()->email }}</p>
                        </div>
                        <a href="{{ route('profile.edit') }}"
                           class="flex items-center gap-2 px-3 py-2 text-[13px] text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800 transition">
                            <i data-lucide="user" class="w-4 h-4 text-gray-400"></i>
                            {{ __('messages.profile') }}
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                    class="w-full flex items-center gap-2 px-3 py-2 text-[13px] text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800 transition text-left">
                                <i data-lucide="log-out" class="w-4 h-4 text-gray-400"></i>
                                {{ __('messages.logout') }}
                            </button>
                        </form>
                    </div>
                </div>

                @else
                {{-- Guest --}}
                <a href="{{ route('login') }}"
                   class="h-[34px] flex items-center px-4 text-[13px] font-medium text-gray-600 dark:text-gray-300 border border-gray-200 dark:border-gray-700 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-800 transition-all">
                    {{ __('messages.login') }}
                </a>
                <a href="{{ route('register') }}"
                   class="h-[34px] flex items-center px-4 text-[13px] font-semibold text-white bg-green-600 hover:bg-green-700 rounded-lg transition-colors">
                    {{ __('messages.register') }}
                </a>
                @endauth
            </div>

            {{-- Mobile burger --}}
            <button @click="open = !open"
                    class="sm:hidden ml-auto w-9 h-9 flex items-center justify-center rounded-lg border border-gray-200 dark:border-gray-700 text-gray-600 dark:text-gray-300">
                <i data-lucide="menu" class="w-5 h-5"></i>
            </button>
        </div>
    </div>

    {{-- Mobile menu --}}
    <div x-show="open" x-transition
         class="sm:hidden border-t border-gray-100 dark:border-gray-800 bg-white dark:bg-gray-900">
        <div class="px-4 py-3 space-y-1">
            <a href="{{ route('home') }}"
               class="flex items-center h-10 px-3 rounded-lg text-[14px] font-medium
                      {{ request()->routeIs('home') ? 'bg-green-50 text-green-700 dark:bg-green-900/20 dark:text-green-400' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800' }}">
                {{ __('messages.home') }}
            </a>
            @auth
            <a href="{{ route('dashboard') }}"
               class="flex items-center h-10 px-3 rounded-lg text-[14px] font-medium
                      {{ request()->routeIs('dashboard') ? 'bg-green-50 text-green-700 dark:bg-green-900/20 dark:text-green-400' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800' }}">
                {{ __('messages.dashboard') }}
            </a>
            <a href="{{ route('messages.index') }}"
               class="flex items-center justify-between h-10 px-3 rounded-lg text-[14px] font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800">
                {{ __('messages.messages') }}
                @if (!empty($unreadCount) && $unreadCount > 0)
                    <span class="min-w-[18px] h-[18px] px-1 bg-green-500 text-white text-[10px] font-bold rounded-full flex items-center justify-center">
                        {{ $unreadCount > 99 ? '99+' : $unreadCount }}
                    </span>
                @endif
            </a>
            @endauth
        </div>

        <div class="px-4 py-3 border-t border-gray-100 dark:border-gray-800 flex items-center gap-2">
            @foreach (['fr' => '🇫🇷 FR', 'ar' => '🇲🇦 AR', 'en' => '🇬🇧 EN'] as $locale => $label)
                <a href="{{ route('lang.switch', $locale) }}"
                   class="text-xs font-semibold px-2.5 py-1 rounded-md transition
                          {{ app()->getLocale() == $locale
                              ? 'bg-green-600 text-white'
                              : 'text-gray-500 border border-gray-200 dark:border-gray-700 hover:text-gray-900 dark:text-gray-400' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        @auth
        <div class="px-4 pb-4 border-t border-gray-100 dark:border-gray-800 pt-3 flex items-center justify-between">
            <div>
                <p class="text-[14px] font-medium text-gray-900 dark:text-white">{{ Auth::user()->name }}</p>
                <p class="text-xs text-gray-500 dark:text-gray-400">{{ Auth::user()->email }}</p>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-xs text-gray-500 hover:text-red-600 transition">
                    {{ __('messages.logout') }}
                </button>
            </form>
        </div>
        @endauth
    </div>
</nav>