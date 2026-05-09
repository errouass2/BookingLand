<x-app-layout>
    <div class="container mx-auto px-4 py-6">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white mb-1">{{ __('messages.logements_title') }}</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('messages.logements_subtitle') }}</p>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md p-5 mb-6 border border-gray-100 dark:border-gray-700">
            <h2 class="text-base font-bold text-gray-900 dark:text-white mb-4">{{ __('messages.filter_title') }}</h2>

            <form method="GET" action="{{ route('logements.index') }}" class="space-y-3">
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 dark:text-gray-300 mb-1">{{ __('messages.field_ville') }}</label>
                        <select name="ville" class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                            <option value="">{{ __('messages.all_villes') }}</option>
                            @foreach ($villes as $ville)
                                <option value="{{ $ville->id }}" {{ request('ville') == $ville->id ? 'selected' : '' }}>{{ $ville->nom }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 dark:text-gray-300 mb-1">{{ __('messages.field_categorie') }}</label>
                        <select name="category" class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                            <option value="">{{ __('messages.all_types') }}</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>{{ $category->nom }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 dark:text-gray-300 mb-1">{{ __('messages.prix_min') }}</label>
                        <input type="number" name="prix_min" placeholder="0" value="{{ request('prix_min') }}" min="0"
                            class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 dark:text-gray-300 mb-1">{{ __('messages.prix_max_label') }}</label>
                        <input type="number" name="prix_max" placeholder="∞" value="{{ request('prix_max') }}" min="0"
                            class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 dark:text-gray-300 mb-1">{{ __('messages.distance_label') }}</label>
                        <input type="number" name="distance" placeholder="max" value="{{ request('distance') }}" step="0.5" min="0"
                            class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 dark:text-gray-300 mb-1">{{ __('messages.field_pour') }}</label>
                        <select name="genre" class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                            <option value="">{{ __('messages.all') }}</option>
                            <option value="filles"  {{ request('genre') == 'filles'  ? 'selected' : '' }}>{{ __('messages.genre_filles') }}</option>
                            <option value="garcons" {{ request('genre') == 'garcons' ? 'selected' : '' }}>{{ __('messages.genre_garcons') }}</option>
                            <option value="mixte"   {{ request('genre') == 'mixte'   ? 'selected' : '' }}>{{ __('messages.genre_mixte') }}</option>
                        </select>
                    </div>
                </div>

                <div class="bg-gray-50 dark:bg-gray-700 px-4 py-3 rounded-lg">
                    <h3 class="text-xs font-semibold text-gray-600 dark:text-gray-300 mb-2">{{ __('messages.equipements') }}</h3>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-2">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="water_electricity" value="1" {{ request('water_electricity') ? 'checked' : '' }}
                                class="w-4 h-4 text-green-600 rounded border-gray-300 dark:border-gray-500 dark:bg-gray-600">
                            <span class="text-xs text-gray-700 dark:text-gray-300">{{ __('messages.field_eau_elec') }}</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="wifi" value="1" {{ request('wifi') ? 'checked' : '' }}
                                class="w-4 h-4 text-green-600 rounded border-gray-300 dark:border-gray-500 dark:bg-gray-600">
                            <span class="text-xs text-gray-700 dark:text-gray-300">WiFi</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="cuisine" value="1" {{ request('cuisine') ? 'checked' : '' }}
                                class="w-4 h-4 text-green-600 rounded border-gray-300 dark:border-gray-500 dark:bg-gray-600">
                            <span class="text-xs text-gray-700 dark:text-gray-300">{{ __('messages.field_cuisine') }}</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="chambre_privee" value="1" {{ request('chambre_privee') ? 'checked' : '' }}
                                class="w-4 h-4 text-green-600 rounded border-gray-300 dark:border-gray-500 dark:bg-gray-600">
                            <span class="text-xs text-gray-700 dark:text-gray-300">{{ __('messages.field_chambre_privee') }}</span>
                        </label>
                    </div>
                </div>

                <div class="flex gap-3">
                    <button type="submit" class="flex-1 bg-green-600 text-white px-4 py-2 text-sm rounded-lg hover:bg-green-700 transition font-semibold shadow-sm">
                        {{ __('messages.btn_filter') }}
                    </button>
                    <a href="{{ route('logements.index') }}" class="flex-1 bg-gray-200 dark:bg-gray-600 text-gray-800 dark:text-gray-200 px-4 py-2 text-sm rounded-lg hover:bg-gray-300 dark:hover:bg-gray-500 transition font-semibold text-center">
                        {{ __('messages.btn_reset') }}
                    </a>
                </div>
            </form>
        </div>

        <div>
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-bold text-gray-900 dark:text-white">
                    @php $total = $logements->total(); @endphp
                    {{ $total }} {{ $total > 1 ? __('messages.founds') : __('messages.found') }}
                    {{ $total > 1 ? __('messages.founds_suffix') : __('messages.found_suffix') }}
                </h3>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                @forelse ($logements as $logement)
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md overflow-hidden hover:shadow-xl transition-shadow">
                        <div class="relative h-44 bg-gray-200 dark:bg-gray-700 overflow-hidden">
                            <img src="{{ asset('storage/' . $logement->photos->first()->path) }}"
                                alt="{{ $logement->titre }}" class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
                            @if ($logement->category)
                                <span class="absolute top-2 right-2 bg-green-600 text-white text-xs font-semibold px-2 py-0.5 rounded-full">
                                    {{ $logement->category->nom }}
                                </span>
                            @endif
                        </div>
                        <div class="p-4">
                            <h3 class="text-sm font-bold text-gray-900 dark:text-white mb-1 line-clamp-2">{{ $logement->titre }}</h3>
                            <p class="text-gray-500 dark:text-gray-400 text-xs mb-2">{{ $logement->adresse }}</p>
                            <div class="flex items-center justify-between mb-3">
                                <span class="text-xs text-gray-600 dark:text-gray-400 font-medium">{{ $logement->ville->nom ?? 'N/A' }}</span>
                                <span class="text-lg font-bold text-green-600">{{ number_format($logement->prix, 0) }} DH</span>
                            </div>
                            <div class="space-y-1 mb-3 pb-3 border-b border-gray-100 dark:border-gray-700">
                                <div class="flex items-center gap-2 text-xs text-gray-600 dark:text-gray-400">
                                    <span class="font-semibold">{{ __('messages.capacity') }}:</span>
                                    <span>{{ $logement->capacite_personnes }} {{ __('messages.pers') }}</span>
                                </div>
                                @if ($logement->distance_universite)
                                    <div class="flex items-center gap-2 text-xs text-gray-600 dark:text-gray-400">
                                        <span class="font-semibold">{{ __('messages.university') }}:</span>
                                        <span>{{ $logement->distance_universite }} km</span>
                                    </div>
                                @endif
                            </div>
                            <div class="flex flex-wrap gap-1 mb-3">
                                @if ($logement->water_electricity_included)
                                    <span class="bg-indigo-50 dark:bg-indigo-900/40 text-indigo-700 dark:text-indigo-300 text-xs font-medium px-2 py-0.5 rounded-full border border-indigo-200 dark:border-indigo-700">{{ __('messages.field_eau_elec') }}</span>
                                @endif
                                @if ($logement->wifi)
                                    <span class="bg-blue-50 dark:bg-blue-900/40 text-blue-700 dark:text-blue-300 text-xs font-medium px-2 py-0.5 rounded-full border border-blue-200 dark:border-blue-700">WiFi</span>
                                @endif
                                @if ($logement->cuisine)
                                    <span class="bg-orange-50 dark:bg-orange-900/40 text-orange-700 dark:text-orange-300 text-xs font-medium px-2 py-0.5 rounded-full border border-orange-200 dark:border-orange-700">{{ __('messages.field_cuisine') }}</span>
                                @endif
                                @if ($logement->chambre_privee)
                                    <span class="bg-purple-50 dark:bg-purple-900/40 text-purple-700 dark:text-purple-300 text-xs font-medium px-2 py-0.5 rounded-full border border-purple-200 dark:border-purple-700">{{ __('messages.field_chambre_privee') }}</span>
                                @endif
                                @if ($logement->genre_autorise != 'mixte')
                                    <span class="bg-pink-50 dark:bg-pink-900/40 text-pink-700 dark:text-pink-300 text-xs font-medium px-2 py-0.5 rounded-full border border-pink-200 dark:border-pink-700">{{ ucfirst($logement->genre_autorise) }}</span>
                                @endif
                                @if ($logement->disponible)
                                    <span class="bg-green-50 dark:bg-green-900/40 text-green-700 dark:text-green-300 text-xs font-medium px-2 py-0.5 rounded-full border border-green-200 dark:border-green-700">{{ __('messages.disponible') }}</span>
                                @endif
                            </div>
                            @if ($logement->reviews->count() > 0)
                                @php $avgNote = round($logement->reviews->avg('note')); @endphp
                                <div class="flex items-center gap-1 mb-3 text-xs">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <span class="{{ $i <= $avgNote ? 'text-yellow-400' : 'text-gray-300 dark:text-gray-600' }}">★</span>
                                    @endfor
                                    <span class="text-gray-500 dark:text-gray-400 ml-1">({{ $logement->reviews->count() }})</span>
                                </div>
                            @endif
                            <a href="{{ route('logements.show', $logement->id) }}"
                                class="w-full block text-center bg-green-600 text-white px-3 py-2 text-sm rounded-lg hover:bg-green-700 transition font-semibold">
                                {{ __('messages.see_details') }}
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 text-center py-12">
                        <p class="text-gray-500 dark:text-gray-400 mb-3">{{ __('messages.no_criteria') }}</p>
                        <a href="{{ route('logements.index') }}" class="text-green-600 hover:text-green-700 font-semibold text-sm">
                            {{ __('messages.reset_filters') }}
                        </a>
                    </div>
                @endforelse
            </div>

            @if ($logements->hasPages())
                <div class="mt-8">{{ $logements->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>