<x-app-layout>
    <div class="py-12 bg-white dark:bg-gray-900 border-b border-green-200 dark:border-gray-700">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Hero --}}
            <div class="relative mb-16">
                <div class="relative h-[450px] overflow-hidden rounded-3xl shadow-2xl">
                    <img src="{{ asset('image/booking.png') }}" alt="Hero" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-black/20"></div>
                    <div class="absolute inset-0 flex flex-col items-center justify-center text-white text-center p-4">
                        <h1 class="text-4xl md:text-6xl font-extrabold mb-4 drop-shadow-lg">
                            {{ __('messages.hero_title') }}
                        </h1>
                        <p class="text-lg md:text-xl opacity-90 drop-shadow-md">
                            {{ __('messages.hero_subtitle') }}
                        </p>
                    </div>
                </div>

                {{-- Search Card --}}
                <div class="relative w-full flex justify-center -mt-20 px-4 z-10">
                    <div class="w-full max-w-5xl">
                        <div class="bg-white dark:bg-gray-800 p-6 md:p-8 rounded-2xl shadow-2xl">

                            <div class="flex gap-6 mb-6 px-2 border-b border-gray-200 pb-4">
                                <button class="text-green-700 font-bold border-b-2 border-green-700 pb-2 -mb-4">
                                    {{ __('messages.logement_tab') }}
                                </button>
                            </div>

                            <form action="{{ route('logements.index') }}" method="GET">
                                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">

                                    <div>
                                        <label class="block text-xs uppercase font-bold text-gray-500 mb-2 ml-1">
                                            {{ __('messages.search_ville') }}
                                        </label>
                                        <input type="text" name="ville" value="{{ request('ville') }}"
                                            placeholder="Ex: Casa, Rabat..."
                                            class="w-full bg-gray-50 dark:bg-gray-700 dark:text-white border rounded-lg py-3 px-4 focus:outline-none focus:ring-2 focus:ring-green-500 transition">
                                    </div>

                                    <div>
                                        <label class="block text-xs uppercase font-bold text-gray-500 mb-2 ml-1">
                                            {{ __('messages.search_type') }}
                                        </label>
                                        <select name="category_id"
                                            class="w-full bg-gray-50 dark:bg-gray-700 dark:text-white rounded-lg py-3 px-4 focus:outline-none focus:ring-2 focus:ring-green-500 transition">
                                            <option value="">{{ __('messages.select') }}</option>
                                            @foreach($categories as $cat)
                                                <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                                                    {{ $cat->nom }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div>
                                        <label class="block text-xs uppercase font-bold text-gray-500 mb-2 ml-1">
                                            {{ __('messages.search_pers') }}
                                        </label>
                                        <select name="capacite_personnes"
                                            class="w-full bg-gray-50 dark:bg-gray-700 dark:text-white rounded-lg py-3 px-4 focus:outline-none focus:ring-2 focus:ring-green-500 transition">
                                            <option value="">{{ __('messages.all') }}</option>
                                            @foreach([1,2,3,4,5] as $n)
                                                <option value="{{ $n }}" {{ request('capacite_personnes') == $n ? 'selected' : '' }}>
                                                    {{ $n }}{{ $n == 5 ? '+' : '' }} {{ __('messages.pers') }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div>
                                        <label class="block text-xs uppercase font-bold text-gray-500 mb-2 ml-1">
                                            {{ __('messages.search_prix') }}
                                        </label>
                                        <input type="number" name="prix_max" value="{{ request('prix_max') }}"
                                            placeholder="Ex: 3000"
                                            class="w-full bg-gray-50 dark:bg-gray-700 dark:text-white border rounded-lg py-3 px-4 focus:outline-none focus:ring-2 focus:ring-green-500 transition">
                                    </div>

                                    <div class="flex items-end">
                                        <button type="submit"
                                            class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 rounded-lg transition shadow-md flex items-center justify-center gap-2">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                            </svg>
                                            {{ __('messages.search_btn') }}
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Bouton Ajouter --}}
            @auth
                <div class="flex justify-end mb-6">
                    <a href="{{ route('logements.create') }}"
                        class="inline-flex items-center gap-2 bg-green-600 hover:bg-green-700 text-white font-bold px-6 py-3 rounded-xl transition shadow-md">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        {{ __('messages.add_logement') }}
                    </a>
                </div>
            @endauth

            {{-- Logements --}}
            <div class="mt-4">
                <h2 class="text-2xl font-bold text-gray-800 dark:text-white mb-6">
                    {{ __('messages.recent') }}
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 my-4">
                    @forelse($logements as $logement)
                        <a href="{{ route('logements.show', $logement) }}"
                            class="bg-white dark:bg-gray-800 rounded-xl shadow-md overflow-hidden hover:shadow-xl transition-shadow">

                            <div class="relative h-48 overflow-hidden bg-gray-100">
                                @if ($logement->photos->isNotEmpty())
                                    <img src="{{ asset('storage/' . $logement->photos->first()->path) }}"
                                        alt="{{ $logement->titre }}"
                                        class="w-full h-full object-cover transition-transform duration-300">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-gray-300">
                                        <svg class="w-14 h-14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 9.75L12 3l9 6.75V21H3V9.75z"/>
                                        </svg>
                                    </div>
                                @endif

                                @if ($logement->category)
                                    <span class="absolute top-3 left-3 bg-green-600 text-white text-xs font-semibold px-3 py-1 rounded-full shadow">
                                        {{ $logement->category->nom }}
                                    </span>
                                @endif

                                <span class="absolute top-3 right-3 text-xs font-semibold px-3 py-1 rounded-full shadow
                                    {{ $logement->disponible ? 'bg-white text-green-600' : 'bg-white text-red-400' }}">
                                    {{ $logement->disponible ? __('messages.disponible') : __('messages.indisponible') }}
                                </span>
                            </div>

                            <div class="p-4">
                                <h3 class="font-bold text-gray-800 dark:text-white text-base leading-tight line-clamp-1">
                                    {{ $logement->titre }}
                                </h3>

                                <p class="text-gray-500 text-sm mt-1 flex items-center gap-1">
                                    <svg class="w-4 h-4 shrink-0 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    <span class="truncate">
                                        {{ $logement->ville?->nom }}
                                        @if ($logement->adresse) — {{ $logement->adresse }} @endif
                                    </span>
                                </p>

                                <div class="flex gap-2 mt-2 flex-wrap">
                                    @if ($logement->wifi)
                                        <span class="text-xs bg-blue-50 text-blue-600 px-2 py-0.5 rounded-full">WiFi</span>
                                    @endif
                                    @if ($logement->water_electricity_included)
                                        <span class="text-xs bg-green-50 text-green-600 px-2 py-0.5 rounded-full">Eau & Élec.</span>
                                    @endif
                                    @if ($logement->cuisine)
                                        <span class="text-xs bg-yellow-50 text-yellow-600 px-2 py-0.5 rounded-full">Cuisine</span>
                                    @endif
                                    @if ($logement->chambre_privee)
                                        <span class="text-xs bg-indigo-50 text-indigo-600 px-2 py-0.5 rounded-full">Ch. privée</span>
                                    @endif
                                </div>

                                <div class="flex justify-between items-center mt-4 pt-3 border-t border-gray-100">
                                    <span class="text-green-600 font-bold text-lg">
                                        {{ number_format($logement->prix, 0, ',', ' ') }}
                                        <span class="text-sm font-normal text-gray-400">{{ __('messages.mad_month') }}</span>
                                    </span>
                                    <span class="text-xs text-gray-400 flex items-center gap-1">
                                        {{ $logement->capacite_personnes }} {{ __('messages.pers') }}
                                    </span>
                                </div>
                            </div>
                        </a>
                    @empty
                        <div class="col-span-3 text-center py-20 text-gray-400">
                            <p class="text-xl font-medium">{{ __('messages.no_logement') }}</p>
                            <p class="text-sm mt-1">{{ __('messages.come_back') }}</p>
                        </div>
                    @endforelse
                </div>

                @if($logements->count() > 0)
                    <div class="text-center mt-10">
                        <a href="{{ route('logements.index') }}"
                            class="inline-block bg-green-600 hover:bg-green-700 text-white font-bold px-8 py-3 rounded-xl transition shadow-md">
                            {{ __('messages.see_all') }}
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>