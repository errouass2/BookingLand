<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Mon Dashboard
            </h2>
            <a href="{{ route('logements.create') }}"
               class="inline-flex items-center gap-2 bg-green-600 hover:bg-green-700 text-white font-bold px-4 py-2 rounded-xl transition text-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Ajouter un logement
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 flex flex-col gap-8">

            {{-- Stats --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white rounded-2xl shadow p-6">
                    <p class="text-xs uppercase font-bold text-gray-400 mb-1">Mes logements</p>
                    <p class="text-3xl font-extrabold text-gray-800">{{ auth()->user()->logements->count() }}</p>
                </div>
                <div class="bg-white rounded-2xl shadow p-6">
                    <p class="text-xs uppercase font-bold text-gray-400 mb-1">Disponibles</p>
                    <p class="text-3xl font-extrabold text-green-600">
                        {{ auth()->user()->logements->where('disponible', true)->count() }}
                    </p>
                </div>
                <div class="bg-white rounded-2xl shadow p-6">
                    <p class="text-xs uppercase font-bold text-gray-400 mb-1">Indisponibles</p>
                    <p class="text-3xl font-extrabold text-red-500">
                        {{ auth()->user()->logements->where('disponible', false)->count() }}
                    </p>
                </div>
            </div>

            {{-- Mes logements --}}
            <div class="bg-white rounded-2xl shadow p-8">
                <h2 class="text-xl font-bold text-gray-800 mb-6">Mes logements</h2>

                @if(auth()->user()->logements->isEmpty())
                    <div class="text-center py-16 text-gray-400">
                        <svg class="w-16 h-16 mx-auto mb-4 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 9.75L12 3l9 6.75V21H3V9.75z"/>
                        </svg>
                        <p class="text-lg font-medium">Vous n'avez pas encore de logement.</p>
                        <a href="{{ route('logements.create') }}" class="mt-4 inline-block text-green-600 underline text-sm">
                            Ajouter votre premier logement
                        </a>
                    </div>
                @else
                    <div class="flex flex-col gap-4">
                        @foreach(auth()->user()->logements()->with(['photos', 'category', 'reviews'])->get() as $logement)
                            <div class="flex gap-4 p-4 border border-gray-100 rounded-2xl hover:shadow-md transition">

                                {{-- Photo --}}
                                <div class="w-28 h-24 shrink-0 rounded-xl overflow-hidden bg-gray-100">
                                    @if($logement->photos->first())
                                        <img src="{{ asset('storage/'.$logement->photos->first()->path) }}"
                                             alt="{{ $logement->titre }}"
                                             class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-gray-300">
                                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 9.75L12 3l9 6.75V21H3V9.75z"/>
                                            </svg>
                                        </div>
                                    @endif
                                </div>

                                {{-- Infos --}}
                                <div class="flex-1 flex flex-col justify-between">
                                    <div>
                                        <div class="flex items-center gap-2 flex-wrap">
                                            <h3 class="font-bold text-gray-800">{{ $logement->titre }}</h3>
                                            <span class="text-xs bg-green-100 text-green-700 font-semibold px-2 py-0.5 rounded-full">
                                                {{ $logement->category->nom ?? '—' }}
                                            </span>
                                            @if($logement->disponible)
                                                <span class="text-xs bg-green-50 text-green-600 font-semibold px-2 py-0.5 rounded-full">
                                                    ✓ Disponible
                                                </span>
                                            @else
                                                <span class="text-xs bg-red-50 text-red-500 font-semibold px-2 py-0.5 rounded-full">
                                                    ✗ Indisponible
                                                </span>
                                            @endif
                                        </div>
                                        <p class="text-gray-500 text-sm mt-1">
                                            📍 {{ $logement->ville }} — {{ $logement->adresse }}
                                        </p>
                                    </div>
                                    <div class="flex items-center gap-4 mt-2">
                                        <span class="text-green-600 font-bold">
                                            {{ number_format($logement->prix, 0, ',', ' ') }} MAD/mois
                                        </span>
                                        <span class="text-gray-400 text-sm">
                                            {{ $logement->reviews->count() }} avis
                                        </span>
                                    </div>
                                </div>

                                {{-- Actions --}}
                                <div class="flex flex-col gap-2 justify-center shrink-0">
                                    <a href="{{ route('logements.show', $logement) }}"
                                       class="text-center text-sm bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium px-4 py-2 rounded-xl transition">
                                        Voir
                                    </a>
                                    <a href="{{ route('logements.edit', $logement) }}"
                                       class="text-center text-sm bg-green-100 hover:bg-green-200 text-green-700 font-medium px-4 py-2 rounded-xl transition">
                                        Modifier
                                    </a>
                                    <form action="{{ route('logements.destroy', $logement) }}" method="POST"
                                          onsubmit="return confirm('Supprimer ce logement ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="w-full text-sm bg-red-50 hover:bg-red-100 text-red-500 font-medium px-4 py-2 rounded-xl transition">
                                            Supprimer
                                        </button>
                                    </form>
                                </div>

                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>