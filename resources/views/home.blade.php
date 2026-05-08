<x-app-layout>
    <div class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Hero + Search --}}
            <div class="relative mb-16">
                <div class="relative h-[450px] overflow-hidden rounded-3xl shadow-2xl">
                    <img src="{{ asset('image/booking.png') }}" alt="Hero" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-black/20"></div>
                    <div class="absolute inset-0 flex flex-col items-center justify-center text-white text-center p-4">
                        <h1 class="text-4xl md:text-6xl font-extrabold mb-4 drop-shadow-lg">
                            Découvrez votre prochain séjour
                        </h1>
                        <p class="text-lg md:text-xl opacity-90 drop-shadow-md">
                            Trouvez facilement votre logement idéal pour vos études.
                        </p>
                    </div>
                </div>

                {{-- Search Card --}}
                <div class="relative w-full flex justify-center -mt-20 px-4 z-10">
                    <div class="w-full max-w-5xl">
                        <div class="bg-white/95 backdrop-blur-md p-6 md:p-8 rounded-2xl shadow-2xl border border-white/30">
                            
                            <div class="flex gap-6 mb-6 px-2 border-b border-gray-200 pb-4">
                                <button class="text-green-700 font-bold border-b-2 border-green-700 pb-2 -mb-4">
                                    Logement
                                </button>
                            </div>

                            <form action="{{ route('logements.index') }}" method="GET">
                                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">

                                    {{-- Ville --}}
                                    <div>
                                        <label class="block text-xs uppercase font-bold text-gray-500 mb-2 ml-1">
                                            Ville d'études
                                        </label>
                                        <input
                                            type="text"
                                            name="ville"
                                            value="{{ request('ville') }}"
                                            placeholder="Ex: Casa, Rabat..."
                                            class="w-full bg-gray-50 border border-gray-300 rounded-lg py-3 px-4 focus:outline-none focus:ring-2 focus:ring-green-500 text-gray-800 placeholder-gray-400 transition"
                                        >
                                    </div>

                                    {{-- Type --}}
                                    <div>
                                        <label class="block text-xs uppercase font-bold text-gray-500 mb-2 ml-1">
                                            Type de logement
                                        </label>
                                        <select name="category_id" class="w-full bg-gray-50 border border-gray-300 rounded-lg py-3 px-4 focus:outline-none focus:ring-2 focus:ring-green-500 text-gray-800 transition">
                                            <option value="">Sélectionner...</option>
                                            @foreach($categories as $cat)
                                                <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                                                    {{ $cat->nom }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    {{-- Personnes --}}
                                    <div>
                                        <label class="block text-xs uppercase font-bold text-gray-500 mb-2 ml-1">
                                            Nombre de personnes
                                        </label>
                                        <select name="capacite_personnes" class="w-full bg-gray-50 border border-gray-300 rounded-lg py-3 px-4 focus:outline-none focus:ring-2 focus:ring-green-500 text-gray-800 transition">
                                            <option value="">Tous</option>
                                            @foreach([1,2,3,4,5] as $n)
                                                <option value="{{ $n }}" {{ request('capacite_personnes') == $n ? 'selected' : '' }}>
                                                    {{ $n }}{{ $n == 5 ? '+' : '' }} personne{{ $n > 1 ? 's' : '' }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    {{-- Prix max --}}
                                    <div>
                                        <label class="block text-xs uppercase font-bold text-gray-500 mb-2 ml-1">
                                            Prix max (MAD)
                                        </label>
                                        <input
                                            type="number"
                                            name="prix_max"
                                            value="{{ request('prix_max') }}"
                                            placeholder="Ex: 3000"
                                            class="w-full bg-gray-50 border border-gray-300 rounded-lg py-3 px-4 focus:outline-none focus:ring-2 focus:ring-green-500 text-gray-800 transition"
                                        >
                                    </div>

                                    {{-- Bouton --}}
                                    <div class="flex items-end">
                                        <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 rounded-lg transition-all shadow-md hover:shadow-lg active:scale-95 flex items-center justify-center gap-2">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                            </svg>
                                            Rechercher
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
           class="inline-flex items-center gap-2 bg-green-600 hover:bg-green-700 text-white font-bold px-6 py-3 rounded-xl transition shadow-md hover:shadow-lg">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Ajouter un logement
        </a>
    </div>
@endauth

{{-- Section logements --}}
<div class="mt-12">
            {{-- Section logements --}}
            <div class="mt-12">
                <h2 class="text-2xl font-bold text-gray-800 mb-6">Logements récents</h2>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @forelse($logements as $logement)
                        <a href="{{ route('logements.show', $logement) }}"
                           class="block bg-white rounded-2xl shadow hover:shadow-lg transition overflow-hidden group">

                            @if($logement->photos->first())
                                <img src="{{ asset('storage/'.$logement->photos->first()->path) }}"
                                     alt="{{ $logement->titre }}"
                                     class="w-full h-48 object-cover group-hover:scale-105 transition-transform duration-300">
                            @else
                                <div class="w-full h-48 bg-gray-100 flex items-center justify-center text-gray-400">
                                    <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 9.75L12 3l9 6.75V21H3V9.75z"/>
                                    </svg>
                                </div>
                            @endif

                            <div class="p-4">
                                <span class="text-xs bg-green-100 text-green-700 font-semibold px-2 py-1 rounded-full">
                                    {{ $logement->category->nom ?? '—' }}
                                </span>
                                <h3 class="font-bold text-gray-800 mt-2 text-lg leading-tight">
                                    {{ $logement->titre }}
                                </h3>
                                <p class="text-gray-500 text-sm mt-1 flex items-center gap-1">
                                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    {{ $logement->ville }} — {{ $logement->adresse }}
                                </p>
                                <div class="flex justify-between items-center mt-4 pt-3 border-t border-gray-100">
                                    <span class="text-green-600 font-bold text-lg">
                                        {{ number_format($logement->prix, 0, ',', ' ') }}
                                        <span class="text-sm font-normal text-gray-400">MAD / mois</span>
                                    </span>
                                    <span class="text-xs text-gray-400 flex items-center gap-1">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2h5"/>
                                            <circle cx="12" cy="7" r="4" stroke="currentColor" stroke-width="2"/>
                                        </svg>
                                        {{ $logement->capacite_personnes }} pers.
                                    </span>
                                </div>
                            </div>
                        </a>
                    @empty
                        <div class="col-span-3 text-center py-20 text-gray-400">
                            <svg class="w-16 h-16 mx-auto mb-4 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 9.75L12 3l9 6.75V21H3V9.75z"/>
                            </svg>
                            <p class="text-xl font-medium">Aucun logement disponible.</p>
                            <p class="text-sm mt-1">Revenez bientôt !</p>
                        </div>
                    @endforelse
                </div>

                {{-- Voir tous --}}
                <div class="text-center mt-10">
                    <a href="{{ route('logements.index') }}"
                       class="inline-block bg-green-600 hover:bg-green-700 text-white font-bold px-8 py-3 rounded-xl transition shadow-md hover:shadow-lg">
                        Voir tous les logements →
                    </a>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>