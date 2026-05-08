<x-app-layout>
    <div class="min-h-screen bg-gray-50">

        {{-- Hero / Search Bar --}}
        <div class="bg-white border-b border-gray-200 shadow-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <h1 class="text-2xl font-extrabold text-gray-900">
                            Logements disponibles
                        </h1>
                        <p class="text-sm text-gray-500 mt-1">
                            {{ $logements->total() }} annonce{{ $logements->total() > 1 ? 's' : '' }} trouvée{{ $logements->total() > 1 ? 's' : '' }}
                        </p>
                    </div>
                    @auth
                        @if(auth()->user()->isOwner())
                            <a href="{{ route('logements.create') }}"
                               class="inline-flex items-center gap-2 bg-green-600 hover:bg-green-700 text-white font-bold px-5 py-2.5 rounded-xl transition shadow-sm shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                </svg>
                                Publier une annonce
                            </a>
                        @endif
                    @endauth
                </div>

                {{-- Filtres --}}
                <form method="GET" action="{{ route('logements.index') }}" class="mt-6">
                    <div class="flex flex-wrap gap-3">

                        {{-- Recherche texte --}}
                        <div class="relative flex-1 min-w-[200px]">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                            </div>
                            <input type="text" name="search"
                                   value="{{ request('search') }}"
                                   placeholder="Ville, titre..."
                                   class="w-full bg-gray-50 border border-gray-300 rounded-xl py-2.5 pl-9 pr-4 text-sm focus:outline-none focus:ring-2 focus:ring-green-500 transition">
                        </div>

                        {{-- Catégorie --}}
                        <select name="category"
                                class="bg-gray-50 border border-gray-300 rounded-xl py-2.5 px-4 text-sm focus:outline-none focus:ring-2 focus:ring-green-500 transition">
                            <option value="">Tous les types</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->nom }}
                                </option>
                            @endforeach
                        </select>

                        {{-- Prix max --}}
                        <div class="relative">
                            <input type="number" name="prix_max"
                                   value="{{ request('prix_max') }}"
                                   placeholder="Prix max (MAD)"
                                   min="0"
                                   class="bg-gray-50 border border-gray-300 rounded-xl py-2.5 pl-4 pr-4 text-sm w-40 focus:outline-none focus:ring-2 focus:ring-green-500 transition">
                        </div>

                        {{-- Disponible uniquement --}}
                        <label class="flex items-center gap-2 bg-gray-50 border border-gray-300 rounded-xl px-4 py-2.5 cursor-pointer hover:bg-gray-100 transition">
                            <input type="checkbox" name="disponible" value="1"
                                   {{ request('disponible') ? 'checked' : '' }}
                                   class="accent-green-600 w-4 h-4">
                            <span class="text-sm text-gray-700">Disponible</span>
                        </label>

                        {{-- Bouton Filtrer --}}
                        <button type="submit"
                                class="bg-green-600 hover:bg-green-700 text-white font-semibold px-5 py-2.5 rounded-xl text-sm transition">
                            Filtrer
                        </button>

                        {{-- Reset --}}
                        @if(request()->hasAny(['search', 'category', 'prix_max', 'disponible']))
                            <a href="{{ route('logements.index') }}"
                               class="flex items-center gap-1 text-sm text-gray-500 hover:text-red-500 px-3 py-2.5 rounded-xl hover:bg-red-50 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                                Réinitialiser
                            </a>
                        @endif

                    </div>
                </form>
            </div>
        </div>

        {{-- Grille de logements --}}
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

            @if($logements->isEmpty())
                <div class="flex flex-col items-center justify-center py-24 text-center">
                    <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                        <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                  d="M3 9.75L12 3l9 6.75V21H3V9.75z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-700">Aucun logement trouvé</h3>
                    <p class="text-gray-400 text-sm mt-1">Essayez de modifier vos filtres de recherche.</p>
                    <a href="{{ route('logements.index') }}"
                       class="mt-4 text-green-600 hover:underline text-sm font-medium">
                        Voir tous les logements
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                    @foreach($logements as $logement)
                        <a href="{{ route('logements.show', $logement) }}"
                           class="group bg-white rounded-2xl shadow-sm hover:shadow-md border border-gray-100 overflow-hidden transition-all duration-200 hover:-translate-y-1 flex flex-col">

                            {{-- Photo --}}
                            <div class="relative h-48 overflow-hidden bg-gray-100">
                                @if($logement->photos->first())
                                    <img src="{{ asset('storage/'.$logement->photos->first()->path) }}"
                                         alt="{{ $logement->titre }}"
                                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-gray-300">
                                        <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                  d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                @endif

                                {{-- Badge disponibilité --}}
                                <div class="absolute top-3 left-3">
                                    @if($logement->disponible)
                                        <span class="bg-green-500 text-white text-xs font-bold px-2.5 py-1 rounded-full shadow">
                                            Disponible
                                        </span>
                                    @else
                                        <span class="bg-gray-500 text-white text-xs font-bold px-2.5 py-1 rounded-full shadow">
                                            Indisponible
                                        </span>
                                    @endif
                                </div>

                                {{-- Badge catégorie --}}
                                @if($logement->category)
                                    <div class="absolute top-3 right-3">
                                        <span class="bg-white/90 backdrop-blur text-gray-700 text-xs font-semibold px-2.5 py-1 rounded-full shadow">
                                            {{ $logement->category->nom }}
                                        </span>
                                    </div>
                                @endif

                                {{-- Nombre de photos --}}
                                @if($logement->photos->count() > 1)
                                    <div class="absolute bottom-3 right-3 bg-black/50 text-white text-xs px-2 py-0.5 rounded-full flex items-center gap-1">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                        {{ $logement->photos->count() }}
                                    </div>
                                @endif
                            </div>

                            {{-- Contenu --}}
                            <div class="p-4 flex flex-col flex-1 gap-2">

                                {{-- Titre --}}
                                <h3 class="font-bold text-gray-900 text-sm leading-snug group-hover:text-green-600 transition line-clamp-2">
                                    {{ $logement->titre }}
                                </h3>

                                {{-- Localisation --}}
                                <p class="text-xs text-gray-400 flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    {{ $logement->ville }}
                                </p>

                                {{-- Infos --}}
                                <div class="flex items-center gap-3 text-xs text-gray-500 mt-1">
                                    <span class="flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                        {{ $logement->capacite_personnes }} pers.
                                    </span>

                                    {{-- Note moyenne --}}
                                    @if($logement->reviews->count() > 0)
                                        <span class="flex items-center gap-1">
                                            <svg class="w-3.5 h-3.5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                            </svg>
                                            {{ number_format($logement->reviews->avg('note'), 1) }}
                                            <span class="text-gray-400">({{ $logement->reviews->count() }})</span>
                                        </span>
                                    @endif
                                </div>

                                {{-- Prix --}}
                                <div class="mt-auto pt-3 border-t border-gray-100 flex items-center justify-between">
                                    <p class="text-green-600 font-extrabold text-base">
                                        {{ number_format($logement->prix, 0, ',', ' ') }}
                                        <span class="text-xs text-gray-400 font-normal">MAD/mois</span>
                                    </p>
                                    <span class="text-xs text-gray-400">{{ $logement->created_at->diffForHumans() }}</span>
                                </div>

                            </div>
                        </a>
                    @endforeach
                </div>

                {{-- Pagination --}}
                @if($logements->hasPages())
                    <div class="mt-10 flex justify-center">
                        {{ $logements->withQueryString()->links() }}
                    </div>
                @endif
            @endif

        </div>
    </div>
</x-app-layout>