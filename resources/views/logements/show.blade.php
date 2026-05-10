<x-app-layout>
    <div class="container mx-auto px-4 py-6 max-w-5xl">

        <a href="{{ route('logements.index') }}"
            class="inline-flex items-center gap-2 text-green-600 font-semibold text-xs mb-4 hover:underline">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" viewBox="0 0 16 16">
                <path fill-rule="evenodd" d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8z"/>
            </svg>
            {{ __('messages.back_to_logements') }}
        </a>

        @if (session('success'))
            <div class="mb-4 bg-green-50 dark:bg-green-900/30 border border-green-200 dark:border-green-700 text-green-800 dark:text-green-300 rounded-xl px-4 py-3 flex items-center gap-2 text-sm">
                <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="mb-4 bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-700 text-red-800 dark:text-red-300 rounded-xl px-4 py-3 flex items-center gap-2 text-sm">
                <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
                {{ session('error') }}
            </div>
        @endif

        <div class="flex flex-col lg:flex-row gap-5 items-start">

            <div class="flex-1 min-w-0 space-y-4">

                <!-- Galerie -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md overflow-hidden">
                    <div class="relative">
                        <img id="mainPhotoImg"
                            src="{{ $logement->photos->first() ? asset('storage/' . $logement->photos->first()->path) : 'https://placehold.co/800x380?text=Aucune+photo' }}"
                            alt="{{ $logement->titre }}"
                            class="w-full h-80 object-cover">
                        @if ($logement->category)
                            <span class="absolute top-3 right-3 bg-green-600 text-white text-xs font-semibold px-3 py-1 rounded-full">
                                {{ $logement->category->nom }}
                            </span>
                        @endif
                    </div>
                    @if ($logement->photos->count() > 1)
                        <div class="p-3 bg-gray-50 dark:bg-gray-700 border-t border-gray-100 dark:border-gray-600">
                            <div class="grid grid-cols-4 gap-2">
                                @foreach ($logement->photos as $photo)
                                    <img src="{{ asset('storage/' . $photo->path) }}"
                                        class="thumb h-16 w-full object-cover rounded-lg border-2 border-transparent hover:border-green-500 cursor-pointer transition"
                                        onclick="changeMainPhoto('{{ asset('storage/' . $photo->path) }}', this)" alt="photo">
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Infos principales -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md p-5">
                    <h1 class="text-xl font-bold text-gray-900 dark:text-white mb-1">{{ $logement->titre }}</h1>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mb-4 flex items-center gap-1">
                        <svg class="w-3 h-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/></svg>
                        {{ $logement->adresse }}@if($logement->ville), {{ $logement->ville->nom }}@endif
                    </p>

                    <div class="grid grid-cols-2 md:grid-cols-4 gap-2 mb-4">
                        <div class="bg-gray-50 dark:bg-gray-700 border border-gray-100 dark:border-gray-600 rounded-lg p-3 text-center">
                            <div class="text-base font-bold text-green-600">{{ number_format($logement->prix, 0) }} DH</div>
                            <div class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">{{ __('messages.per_month') }}</div>
                        </div>
                        <div class="bg-gray-50 dark:bg-gray-700 border border-gray-100 dark:border-gray-600 rounded-lg p-3 text-center">
                            <div class="text-base font-bold text-gray-800 dark:text-white">{{ $logement->capacite_personnes }}</div>
                            <div class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">{{ __('messages.pers') }}</div>
                        </div>
                        @if ($logement->distance_universite)
                        <div class="bg-gray-50 dark:bg-gray-700 border border-gray-100 dark:border-gray-600 rounded-lg p-3 text-center">
                            <div class="text-base font-bold text-gray-800 dark:text-white">{{ $logement->distance_universite }} km</div>
                            <div class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">{{ __('messages.university') }}</div>
                        </div>
                        @endif
                        <div class="bg-gray-50 dark:bg-gray-700 border border-gray-100 dark:border-gray-600 rounded-lg p-3 text-center">
                            @if ($logement->disponible)
                                <div class="text-base font-bold text-green-600">✓</div>
                                <div class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">{{ __('messages.disponible') }}</div>
                            @else
                                <div class="text-base font-bold text-red-500">✕</div>
                                <div class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">{{ __('messages.indisponible') }}</div>
                            @endif
                        </div>
                    </div>

                    <hr class="border-gray-100 dark:border-gray-700 my-4">

                    <div class="mb-4">
                        <p class="text-xs font-bold text-gray-800 dark:text-gray-200 border-l-4 border-green-500 pl-3 mb-3">{{ __('messages.description_label') }}</p>
                        <p class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed" style="white-space: pre-wrap;">{{ $logement->description }}</p>
                    </div>

                    <hr class="border-gray-100 dark:border-gray-700 my-4">

                    <div class="mb-4">
                        <p class="text-xs font-bold text-gray-800 dark:text-gray-200 border-l-4 border-green-500 pl-3 mb-3">{{ __('messages.equipements_services') }}</p>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                            <div class="flex items-center gap-3 p-3 rounded-lg border border-gray-100 dark:border-gray-700">
                                <div class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0 {{ $logement->water_electricity_included ? 'bg-green-100 dark:bg-green-900/30 text-green-600 dark:text-green-400' : 'bg-gray-100 dark:bg-gray-700 text-gray-400' }}">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                </div>
                                <div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400">{{ __('messages.field_eau_elec') }}</div>
                                    <div class="text-sm font-semibold {{ $logement->water_electricity_included ? 'text-green-600 dark:text-green-400' : 'text-gray-400 dark:text-gray-500' }}">
                                        {{ $logement->water_electricity_included ? __('messages.included') : __('messages.not_included') }}
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-center gap-3 p-3 rounded-lg border border-gray-100 dark:border-gray-700">
                                <div class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0 {{ $logement->wifi ? 'bg-blue-100 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400' : 'bg-gray-100 dark:bg-gray-700 text-gray-400' }}">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.141 0M1.394 9.393c5.857-5.857 15.355-5.857 21.213 0"/></svg>
                                </div>
                                <div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400">WiFi</div>
                                    <div class="text-sm font-semibold {{ $logement->wifi ? 'text-blue-600 dark:text-blue-400' : 'text-gray-400 dark:text-gray-500' }}">
                                        {{ $logement->wifi ? __('messages.included') : __('messages.not_included') }}
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-center gap-3 p-3 rounded-lg border border-gray-100 dark:border-gray-700">
                                <div class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0 {{ $logement->cuisine ? 'bg-yellow-100 dark:bg-yellow-900/30 text-yellow-600 dark:text-yellow-400' : 'bg-gray-100 dark:bg-gray-700 text-gray-400' }}">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                </div>
                                <div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400">{{ __('messages.field_cuisine') }}</div>
                                    <div class="text-sm font-semibold {{ $logement->cuisine ? 'text-yellow-600 dark:text-yellow-400' : 'text-gray-400 dark:text-gray-500' }}">
                                        {{ $logement->cuisine ? __('messages.available_f') : __('messages.not_available_f') }}
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-center gap-3 p-3 rounded-lg border border-gray-100 dark:border-gray-700">
                                <div class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0 {{ $logement->chambre_privee ? 'bg-purple-100 dark:bg-purple-900/30 text-purple-600 dark:text-purple-400' : 'bg-gray-100 dark:bg-gray-700 text-gray-400' }}">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                                </div>
                                <div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400">{{ __('messages.field_chambre_privee') }}</div>
                                    <div class="text-sm font-semibold {{ $logement->chambre_privee ? 'text-purple-600 dark:text-purple-400' : 'text-gray-400 dark:text-gray-500' }}">
                                        {{ $logement->chambre_privee ? __('messages.yes') : __('messages.no') }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr class="border-gray-100 dark:border-gray-700 my-4">

                    <div>
                        <p class="text-xs font-bold text-gray-800 dark:text-gray-200 border-l-4 border-green-500 pl-3 mb-3">{{ __('messages.logement_pour') }}</p>
                        @if ($logement->genre_autorise == 'filles')
                            <span class="inline-block bg-pink-50 dark:bg-pink-900/30 text-pink-700 dark:text-pink-300 border border-pink-200 dark:border-pink-700 text-xs font-semibold px-3 py-1.5 rounded-full">
                                {{ __('messages.filles_only') }}
                            </span>
                        @elseif ($logement->genre_autorise == 'garcons')
                            <span class="inline-block bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 border border-blue-200 dark:border-blue-700 text-xs font-semibold px-3 py-1.5 rounded-full">
                                {{ __('messages.garcons_only') }}
                            </span>
                        @else
                            <span class="inline-block bg-green-50 dark:bg-green-900/30 text-green-700 dark:text-green-300 border border-green-200 dark:border-green-700 text-xs font-semibold px-3 py-1.5 rounded-full">
                                {{ __('messages.mixte_label') }}
                            </span>
                        @endif
                    </div>
                </div>

                <!-- Avis -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md p-5">
                    <p class="text-xs font-bold text-gray-800 dark:text-gray-200 border-l-4 border-green-500 pl-3 mb-4">{{ __('messages.student_reviews') }}</p>

                    @if ($logement->reviews->count() > 0)
                        @php $avgNote = $logement->reviews->avg('note'); $totalReviews = $logement->reviews->count(); @endphp
                        <div class="flex items-center gap-3 mb-4 pb-4 border-b border-gray-100 dark:border-gray-700">
                            <div class="text-3xl font-bold text-yellow-500">{{ number_format($avgNote, 1) }}</div>
                            <div>
                                <div class="flex gap-0.5">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <span class="{{ $i <= round($avgNote) ? 'text-yellow-400' : 'text-gray-300 dark:text-gray-600' }} text-lg">★</span>
                                    @endfor
                                </div>
                                <div class="text-xs text-gray-500 dark:text-gray-400">{{ $totalReviews }} {{ __('messages.reviews_count') }}</div>
                            </div>
                        </div>
                        <div class="divide-y divide-gray-100 dark:divide-gray-700">
                            @foreach ($logement->reviews as $review)
                                <div class="py-3">
                                    <div class="flex justify-between items-start mb-1.5">
                                        <div>
                                            <div class="text-sm font-semibold text-gray-800 dark:text-white">{{ $review->user->name ?? 'Anonyme' }}</div>
                                            <div class="text-xs text-gray-400 dark:text-gray-500">{{ $review->created_at->format('d M Y') }}</div>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <div class="flex gap-0.5">
                                                @for ($i = 1; $i <= 5; $i++)
                                                    <span class="{{ $i <= $review->note ? 'text-yellow-400' : 'text-gray-300 dark:text-gray-600' }} text-sm">★</span>
                                                @endfor
                                            </div>
                                            @auth
                                                @if (auth()->id() === $review->user_id)
                                                    <button onclick="toggleEditForm({{ $review->id }})"
                                                        class="text-xs text-gray-400 hover:text-gray-700 dark:hover:text-gray-200 border border-gray-200 dark:border-gray-600 rounded px-1.5 py-0.5 transition">✎</button>
                                                    <form action="{{ route('reviews.destroy', $review->id) }}" method="POST" class="inline"
                                                        onsubmit="return confirm('{{ __('messages.confirm_delete_review') }}')">
                                                        @csrf @method('DELETE')
                                                        <button type="submit" class="text-xs text-red-400 hover:text-red-600 border border-red-200 dark:border-red-800 rounded px-1.5 py-0.5 transition">✕</button>
                                                    </form>
                                                @endif
                                            @endauth
                                        </div>
                                    </div>
                                    <p class="text-sm text-gray-600 dark:text-gray-400">{{ $review->commentaire }}</p>
                                    @auth
                                        @if (auth()->id() === $review->user_id)
                                            <div id="edit-form-{{ $review->id }}" class="hidden mt-3 bg-gray-50 dark:bg-gray-700 rounded-lg p-3">
                                                <form action="{{ route('reviews.update', $review->id) }}" method="POST">
                                                    @csrf @method('PUT')
                                                    <div class="mb-2">
                                                        <label class="text-xs font-semibold text-gray-500 dark:text-gray-400 mb-1 block">{{ __('messages.your_rating') }}</label>
                                                        <div class="flex gap-1">
                                                            @for ($i = 1; $i <= 5; $i++)
                                                                <button type="button"
                                                                    class="star-edit text-xl {{ $i <= $review->note ? 'text-yellow-400' : 'text-gray-300 dark:text-gray-600' }} hover:text-yellow-400 transition"
                                                                    data-review="{{ $review->id }}" data-note="{{ $i }}"
                                                                    onclick="setEditNote({{ $review->id }}, {{ $i }})">★</button>
                                                            @endfor
                                                        </div>
                                                        <input type="hidden" name="note" id="editNoteInput-{{ $review->id }}" value="{{ $review->note }}">
                                                    </div>
                                                    <div class="mb-2">
                                                        <label class="text-xs font-semibold text-gray-500 dark:text-gray-400 mb-1 block">{{ __('messages.comment_label') }}</label>
                                                        <textarea name="commentaire" rows="2"
                                                            class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 dark:bg-gray-600 dark:text-white rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                                            style="resize:none">{{ $review->commentaire }}</textarea>
                                                    </div>
                                                    <div class="flex gap-2">
                                                        <button type="submit" class="bg-green-600 text-white text-xs font-semibold px-3 py-1.5 rounded-lg hover:bg-green-700 transition">{{ __('messages.save_btn') }}</button>
                                                        <button type="button" onclick="toggleEditForm({{ $review->id }})"
                                                            class="bg-gray-200 dark:bg-gray-600 text-gray-700 dark:text-gray-300 text-xs font-semibold px-3 py-1.5 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-500 transition">{{ __('messages.btn_cancel') }}</button>
                                                    </div>
                                                </form>
                                            </div>
                                        @endif
                                    @endauth
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <div class="text-3xl mb-2 opacity-30">💬</div>
                            <p class="text-sm font-semibold text-gray-500 dark:text-gray-400">{{ __('messages.no_reviews') }}</p>
                            <p class="text-xs text-gray-400 dark:text-gray-500">{{ __('messages.be_first_review') }}</p>
                        </div>
                    @endif
                </div>

            </div>

            <!-- Sidebar -->
            <div class="w-full lg:w-72 flex-shrink-0 space-y-4 lg:sticky lg:top-6">

                {{-- ====== BLOC PROPRIÉTAIRE (avec bouton Signaler) ====== --}}
                @if ($logement->owner)
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md p-4">
                    <p class="text-xs font-bold text-gray-800 dark:text-gray-200 border-l-4 border-green-500 pl-3 mb-3">{{ __('messages.owner_label') }}</p>
                    <div class="flex items-center gap-3 mb-4">
                        @if ($logement->owner->avatar)
                            <img src="{{ $logement->owner->avatar }}" class="w-11 h-11 rounded-full object-cover" alt="avatar">
                        @else
                            <div class="w-11 h-11 rounded-full bg-green-600 text-white flex items-center justify-center font-bold text-lg flex-shrink-0">
                                {{ substr($logement->owner->name, 0, 1) }}
                            </div>
                        @endif
                        <div>
                            <div class="text-sm font-semibold text-gray-800 dark:text-white">{{ $logement->owner->name }}</div>
                            <div class="text-xs text-gray-500 dark:text-gray-400">{{ $logement->owner->email }}</div>
                        </div>
                    </div>
                    <div class="space-y-2">
                        @if ($logement->user_phone)
                            <a href="tel:{{ $logement->user_phone }}"
                                class="w-full block text-center border border-green-200 dark:border-green-500 text-gray-600 dark:text-white text-sm font-semibold px-4 py-2 rounded-lg hover:bg-green-500 dark:hover:bg-white/20 transition">
                                {{ __('messages.call') }}
                            </a>
                        @endif
                        @auth
                            @if (auth()->id() !== $logement->user_id)
                                <a href="{{ route('messages.show', ['logement' => $logement->id, 'other' => $logement->user_id]) }}"
                                    class="w-full block text-center border border-green-200 dark:border-green-500 text-gray-600 dark:text-white text-sm font-semibold px-4 py-2 rounded-lg hover:bg-green-500 dark:hover:bg-white/20 transition">
                                    {{ __('messages.contact') }}
                                </a>

                                {{-- ====== BOUTON SIGNALER ====== --}}
                                <div x-data="{ open: false }" class="pt-1">
                                    <button @click="open = true"
                                            class="w-full flex items-center justify-center gap-2 text-xs text-gray-400 hover:text-red-500 border border-gray-200 dark:border-gray-600 hover:border-red-300 rounded-lg px-4 py-2 transition">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M3 3l1.664 1.664M21 21l-1.5-1.5m-5.485-1.242L12 17.25 4.5 21V8.742m.164-4.078a2.15 2.15 0 011.743-1.342 48.507 48.507 0 0111.186 0c1.1.128 1.907 1.077 1.907 2.185V19.5M4.664 4.664L19.5 19.5"/>
                                        </svg>
                                        @if($logement->owner->isReportedBy(Auth::id()))
                                            ✅ Déjà signalé
                                        @else
                                            Signaler ce compte
                                        @endif
                                    </button>

                                    {{-- Modal signalement --}}
                                    <div x-show="open" x-cloak
                                         class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 px-4">
                                        <div @click.outside="open = false"
                                             class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl w-full max-w-md p-6">

                                            <div class="flex items-center justify-between mb-4">
                                                <h3 class="text-base font-bold text-gray-800 dark:text-white">🚩 Signaler ce compte</h3>
                                                <button @click="open = false" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 transition">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                                    </svg>
                                                </button>
                                            </div>

                                            @if($logement->owner->isReportedBy(Auth::id()))
                                                <p class="text-sm text-gray-500 dark:text-gray-400 text-center py-4">
                                                    ✅ Vous avez déjà signalé ce compte.
                                                </p>
                                            @else
                                                <form method="POST" action="{{ route('users.report', $logement->owner) }}">
                                                    @csrf
                                                    <div class="mb-4">
                                                        <label class="block text-xs font-semibold text-gray-600 dark:text-gray-300 mb-1.5">
                                                            Raison <span class="text-red-400">*</span>
                                                        </label>
                                                        <select name="reason" required
                                                                class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-red-300">
                                                            <option value="">-- Choisir une raison --</option>
                                                            <option value="fake_profile">Faux profil</option>
                                                            <option value="inappropriate_content">Contenu inapproprié</option>
                                                            <option value="spam">Spam</option>
                                                            <option value="harassment">Harcèlement</option>
                                                            <option value="fraud">Arnaque / Fraude</option>
                                                            <option value="other">Autre</option>
                                                        </select>
                                                    </div>
                                                    <div class="mb-5">
                                                        <label class="block text-xs font-semibold text-gray-600 dark:text-gray-300 mb-1.5">
                                                            Description <span class="text-gray-400 font-normal">(optionnel)</span>
                                                        </label>
                                                        <textarea name="description" rows="3" maxlength="500"
                                                                  placeholder="Décrivez le problème..."
                                                                  class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-red-300 resize-none"></textarea>
                                                    </div>
                                                    <div class="flex gap-3">
                                                        <button type="button" @click="open = false"
                                                                class="flex-1 py-2.5 rounded-full border border-gray-200 dark:border-gray-600 text-gray-600 dark:text-gray-300 text-sm font-medium hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                                                            Annuler
                                                        </button>
                                                        <button type="submit"
                                                                class="flex-1 py-2.5 rounded-full bg-red-500 hover:bg-red-600 text-white text-sm font-semibold transition">
                                                            Envoyer 🚩
                                                        </button>
                                                    </div>
                                                </form>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                {{-- ====== FIN BOUTON SIGNALER ====== --}}

                            @else
                                <a href="{{ route('logements.edit', $logement->id) }}"
                                    class="w-full block text-center border border-green-200 dark:border-green-500 text-gray-600 dark:text-white text-sm font-semibold px-4 py-2 rounded-lg hover:bg-green-500 dark:hover:bg-white/20 transition">
                                    {{ __('messages.edit_my_listing') }}
                                </a>
                            @endif
                        @else
                            <a href="{{ route('login') }}"
                                class="w-full block text-center border border-blue-400 dark:border-blue-500 text-blue-600 dark:text-blue-400 text-sm font-semibold px-4 py-2 rounded-lg hover:bg-blue-50 dark:hover:bg-blue-900/20 transition">
                                {{ __('messages.login_to_contact') }}
                            </a>
                        @endauth
                    </div>
                </div>
                @endif
                {{-- ====== FIN BLOC PROPRIÉTAIRE ====== --}}

                @auth
                    @if (auth()->id() !== $logement->user_id)
                        @php $userAlreadyReviewed = $logement->reviews->contains('user_id', auth()->id()); @endphp
                        @if (!$userAlreadyReviewed)
                            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md p-4">
                                <p class="text-xs font-bold text-gray-800 dark:text-gray-200 border-l-4 border-green-500 pl-3 mb-3">{{ __('messages.leave_review') }}</p>
                                <form action="{{ route('reviews.store', $logement->id) }}" method="POST">
                                    @csrf
                                    <div class="mb-3">
                                        <label class="text-xs font-semibold text-gray-500 dark:text-gray-400 mb-1 block">{{ __('messages.your_rating') }}</label>
                                        <div class="flex gap-1">
                                            @for ($i = 1; $i <= 5; $i++)
                                                <button type="button" class="star text-2xl text-gray-300 dark:text-gray-600 hover:text-yellow-400 transition"
                                                    data-note="{{ $i }}" onclick="setNote({{ $i }})">★</button>
                                            @endfor
                                        </div>
                                        <input type="hidden" name="note" id="noteInput" value="0">
                                        @error('note') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label class="text-xs font-semibold text-gray-500 dark:text-gray-400 mb-1 block">{{ __('messages.comment_label') }}</label>
                                        <textarea name="commentaire" rows="3"
                                            placeholder="{{ __('messages.comment_placeholder') }}"
                                            class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent @error('commentaire') border-red-500 @enderror"
                                            style="resize:none">{{ old('commentaire') }}</textarea>
                                        @error('commentaire') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                                    </div>
                                    <button type="submit" class="w-full bg-green-600 text-white text-sm font-semibold px-4 py-2 rounded-lg hover:bg-green-700 transition">
                                        {{ __('messages.send_review') }}
                                    </button>
                                </form>
                            </div>
                        @else
                            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md p-4 text-center">
                                <div class="text-2xl mb-2">✅</div>
                                <p class="text-sm font-semibold text-gray-700 dark:text-white mb-1">{{ __('messages.review_published') }}</p>
                                <p class="text-xs text-gray-400 dark:text-gray-500">{{ __('messages.review_edit_tip') }}</p>
                            </div>
                        @endif
                    @endif
                @else
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md p-4 text-center">
                        <div class="text-2xl mb-2">⭐</div>
                        <p class="text-sm font-semibold text-gray-700 dark:text-white mb-1">{{ __('messages.give_review') }}</p>
                        <p class="text-xs text-gray-400 dark:text-gray-500 mb-3">{{ __('messages.login_for_review') }}</p>
                        <a href="{{ route('login') }}"
                            class="inline-block border border-green-500 text-green-600 dark:text-green-400 text-xs font-semibold px-4 py-1.5 rounded-lg hover:bg-green-50 dark:hover:bg-green-900/20 transition">
                            {{ __('messages.login_btn') }}
                        </a>
                    </div>
                @endauth
            </div>
        </div>
    </div>

    <script>
        function changeMainPhoto(url, el) {
            document.getElementById('mainPhotoImg').src = url;
            document.querySelectorAll('.thumb').forEach(t => t.classList.remove('border-green-500'));
            if (el) el.classList.add('border-green-500');
        }
        function setNote(note) {
            document.getElementById('noteInput').value = note;
            document.querySelectorAll('.star').forEach((star, i) => {
                if (i < note) { star.classList.add('text-yellow-400'); star.classList.remove('text-gray-300', 'dark:text-gray-600'); }
                else { star.classList.remove('text-yellow-400'); star.classList.add('text-gray-300'); }
            });
        }
        function toggleEditForm(id) { document.getElementById('edit-form-' + id).classList.toggle('hidden'); }
        function setEditNote(reviewId, note) {
            document.getElementById('editNoteInput-' + reviewId).value = note;
            document.querySelectorAll(`.star-edit[data-review="${reviewId}"]`).forEach((star, i) => {
                if (i < note) { star.classList.add('text-yellow-400'); star.classList.remove('text-gray-300', 'dark:text-gray-600'); }
                else { star.classList.remove('text-yellow-400'); star.classList.add('text-gray-300'); }
            });
        }
    </script>
</x-app-layout>