<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-white leading-tight">
                {{ __('messages.my_dashboard') }}
            </h2>
            <a href="{{ route('logements.create') }}"
               class="inline-flex items-center gap-2 bg-green-600 hover:bg-green-700 text-white font-bold px-4 py-2 rounded-xl transition text-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                {{ __('messages.add_logement') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50 dark:bg-gray-900 transition-colors duration-300">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 flex flex-col gap-8">

            <!-- Stats -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow p-6">
                    <p class="text-xs uppercase font-bold text-gray-400 dark:text-gray-300 mb-1">
                        {{ __('messages.my_logements') }}
                    </p>
                    <p class="text-3xl font-extrabold text-gray-800 dark:text-white">
                        {{ auth()->user()->logements->count() }}
                    </p>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow p-6">
                    <p class="text-xs uppercase font-bold text-gray-400 dark:text-gray-300 mb-1">
                        {{ __('messages.available') }}
                    </p>
                    <p class="text-3xl font-extrabold text-green-600 dark:text-green-400">
                        {{ auth()->user()->logements->where('disponible', true)->count() }}
                    </p>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow p-6">
                    <p class="text-xs uppercase font-bold text-gray-400 dark:text-gray-300 mb-1">
                        {{ __('messages.unavailable') }}
                    </p>
                    <p class="text-3xl font-extrabold text-red-500 dark:text-red-400">
                        {{ auth()->user()->logements->where('disponible', false)->count() }}
                    </p>
                </div>
            </div>

            <!-- Liste -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow p-8">
                <h2 class="text-xl font-bold text-gray-800 dark:text-white mb-6">
                    {{ __('messages.my_logements') }}
                </h2>

                @if(auth()->user()->logements->isEmpty())
                    <div class="text-center py-16 text-gray-400 dark:text-gray-300">
                        <p class="text-lg font-medium">{{ __('messages.no_logement_yet') }}</p>
                        <a href="{{ route('logements.create') }}"
                           class="mt-4 inline-block text-green-600 dark:text-green-400 underline text-sm">
                            {{ __('messages.add_first') }}
                        </a>
                    </div>
                @else
                    <div class="flex flex-col gap-4">
                        @foreach(auth()->user()->logements()->with(['photos','category','reviews'])->get() as $logement)
                            <div class="flex gap-4 p-4 border border-gray-100 dark:border-gray-700 rounded-2xl hover:shadow-md dark:hover:bg-gray-700 transition">

                                <div class="w-28 h-24 shrink-0 rounded-xl overflow-hidden bg-gray-100 dark:bg-gray-700">
                                    @if($logement->photos->first())
                                        <img src="{{ asset('storage/'.$logement->photos->first()->path) }}"
                                             class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-gray-300">🏠</div>
                                    @endif
                                </div>

                                <div class="flex-1 flex flex-col justify-between">
                                    <div>
                                        <div class="flex items-center gap-2 flex-wrap">
                                            <h3 class="font-bold text-gray-800 dark:text-white">{{ $logement->titre }}</h3>
                                            <span class="text-xs bg-green-100 dark:bg-green-800 text-green-700 dark:text-green-100 px-2 py-0.5 rounded-full">
                                                {{ $logement->category->nom ?? '—' }}
                                            </span>
                                            @if($logement->disponible)
                                                <span class="text-xs bg-green-50 text-green-600 px-2 py-0.5 rounded-full">
                                                    ✓ {{ __('messages.disponible') }}
                                                </span>
                                            @else
                                                <span class="text-xs bg-red-50 text-red-500 px-2 py-0.5 rounded-full">
                                                    ✗ {{ __('messages.indisponible') }}
                                                </span>
                                            @endif
                                        </div>
                                        <p class="text-gray-500 dark:text-gray-300 text-sm mt-1">
                                            {{ $logement->ville?->nom }}
                                            @if ($logement->adresse) — {{ $logement->adresse }} @endif
                                        </p>
                                    </div>
                                    <div class="flex items-center gap-4 mt-2">
                                        <span class="text-green-600 dark:text-green-400 font-bold">
                                            {{ number_format($logement->prix, 0, ',', ' ') }} {{ __('messages.mad_month') }}
                                        </span>
                                        <span class="text-gray-400 text-sm">
                                            {{ $logement->reviews->count() }} {{ __('messages.reviews') }}
                                        </span>
                                    </div>
                                </div>

                                <div class="flex flex-col gap-2 justify-center shrink-0">
                                    <a href="{{ route('logements.show', $logement) }}"
                                       class="text-center text-sm bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-white px-4 py-2 rounded-xl transition">
                                        {{ __('messages.see') }}
                                    </a>
                                    <a href="{{ route('logements.edit', $logement) }}"
                                       class="text-center text-sm bg-green-100 dark:bg-green-800 text-green-700 dark:text-green-100 px-4 py-2 rounded-xl transition">
                                        {{ __('messages.edit') }}
                                    </a>
                                    <form action="{{ route('logements.destroy', $logement) }}" method="POST"
                                          onsubmit="return confirm('{{ __('messages.confirm_delete') }}')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="w-full text-sm bg-red-50 dark:bg-red-900 text-red-500 dark:text-red-200 px-4 py-2 rounded-xl transition">
                                            {{ __('messages.delete') }}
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