<x-app-layout>
    <div class="min-h-screen bg-gray-50">

        {{-- Hero Image Full Width --}}
        <div class="relative h-[500px] w-full overflow-hidden cursor-pointer" onclick="openLightbox(0)">
            @if($logement->photos->first())
                <img src="{{ asset('storage/'.$logement->photos->first()->path) }}"
                     alt="{{ $logement->titre }}"
                     class="gallery-photo w-full h-full object-cover hover:scale-105 transition-transform duration-500">
            @else
                <div class="w-full h-full bg-gray-200 flex items-center justify-center text-gray-400">
                    <svg class="w-24 h-24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 9.75L12 3l9 6.75V21H3V9.75z"/>
                    </svg>
                </div>
            @endif
            <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>

            {{-- Icône zoom --}}
            @if($logement->photos->first())
                <div class="absolute top-4 right-4 bg-black/40 text-white p-2 rounded-xl backdrop-blur">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/>
                    </svg>
                </div>
            @endif

            <div class="absolute bottom-6 left-8">
                <span class="text-xs bg-green-500 text-white font-semibold px-3 py-1 rounded-full">
                    {{ $logement->category->nom ?? '—' }}
                </span>
                <h1 class="text-4xl font-extrabold text-white mt-2 drop-shadow-lg">
                    {{ $logement->titre }}
                </h1>
                <p class="text-white/80 mt-1 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    {{ $logement->ville }} — {{ $logement->adresse }}
                </p>
            </div>
            <div class="absolute top-6 left-8">
                <a href="{{ url()->previous() }}"
                   class="inline-flex items-center gap-2 bg-white/20 backdrop-blur text-white px-4 py-2 rounded-xl hover:bg-white/30 transition font-medium"
                   onclick="event.stopPropagation()">
                    ← Retour
                </a>
            </div>
        </div>

        {{-- Main Content --}}
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
            <div class="flex flex-col lg:flex-row gap-8">

                {{-- LEFT --}}
                <div class="flex-1 flex flex-col gap-8">

                    {{-- Description --}}
                    <div class="bg-white rounded-2xl shadow p-8">
                        <h2 class="text-xl font-bold text-gray-800 mb-4">Description</h2>
                        <p class="text-gray-600 leading-relaxed">{{ $logement->description }}</p>
                    </div>

                    {{-- Galerie --}}
                    @if($logement->photos->count() > 1)
                        <div class="bg-white rounded-2xl shadow p-8">
                            <h2 class="text-xl font-bold text-gray-800 mb-4">
                                Photos
                                <span class="text-sm font-normal text-gray-400 ml-1">({{ $logement->photos->count() }})</span>
                            </h2>
                            <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                                @foreach($logement->photos as $index => $photo)
                                    <div class="relative overflow-hidden rounded-xl cursor-pointer group"
                                         onclick="openLightbox({{ $index }})">
                                        <img src="{{ asset('storage/'.$photo->path) }}"
                                             alt="photo"
                                             class="gallery-photo w-full h-48 object-cover group-hover:scale-110 transition-transform duration-300">
                                        <div class="absolute inset-0 bg-black/0 group-hover:bg-black/20 transition flex items-center justify-center">
                                            <svg class="w-8 h-8 text-white opacity-0 group-hover:opacity-100 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/>
                                            </svg>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Avis --}}
                    <div class="bg-white rounded-2xl shadow p-8">
                        <h2 class="text-xl font-bold text-gray-800 mb-6">
                            Avis
                            <span class="text-sm font-normal text-gray-400 ml-2">({{ $logement->reviews->count() }})</span>
                        </h2>

                        @forelse($logement->reviews as $review)
                            <div class="flex gap-4 py-5 border-b border-gray-100 last:border-0">
                                <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center text-green-700 font-bold shrink-0">
                                    {{ strtoupper(substr($review->student->name ?? 'A', 0, 1)) }}
                                </div>
                                <div class="flex-1">
                                    <div class="flex items-center justify-between">
                                        <p class="font-semibold text-gray-800">{{ $review->student->name ?? 'Anonyme' }}</p>
                                        <p class="text-xs text-gray-400">{{ $review->created_at->diffForHumans() }}</p>
                                    </div>
                                    <div class="flex gap-1 mt-1">
                                        @for($i = 1; $i <= 5; $i++)
                                            <svg class="w-4 h-4 {{ $i <= $review->note ? 'text-yellow-400' : 'text-gray-200' }}"
                                                 fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                            </svg>
                                        @endfor
                                    </div>
                                    <p class="text-gray-600 text-sm mt-2">{{ $review->commentaire }}</p>
                                </div>
                            </div>
                        @empty
                            <p class="text-gray-400 text-sm">Aucun avis pour ce logement.</p>
                        @endforelse

                        {{-- Formulaire avis --}}
                        @auth
                            <div class="mt-8 pt-6 border-t border-gray-100">
                                <h3 class="text-lg font-bold text-gray-800 mb-4">Laisser un avis</h3>

                                @if(session('success'))
                                    <div class="mb-4 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl text-sm">
                                        {{ session('success') }}
                                    </div>
                                @endif

                                <form action="{{ route('reviews.store', $logement) }}" method="POST" class="flex flex-col gap-4">
                                    @csrf
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Note</label>
                                        <div class="flex gap-2">
                                            @for($i = 1; $i <= 5; $i++)
                                                <label class="cursor-pointer">
                                                    <input type="radio" name="note" value="{{ $i }}" class="hidden peer" required>
                                                    <svg class="w-8 h-8 text-gray-300 peer-checked:text-yellow-400 hover:text-yellow-400 transition"
                                                         fill="currentColor" viewBox="0 0 20 20">
                                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                                    </svg>
                                                </label>
                                            @endfor
                                        </div>
                                        @error('note') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Commentaire</label>
                                        <textarea name="commentaire" rows="4" required
                                                  placeholder="Partagez votre expérience..."
                                                  class="w-full bg-gray-50 border border-gray-300 rounded-xl py-3 px-4 focus:outline-none focus:ring-2 focus:ring-green-500 text-gray-800 resize-none">{{ old('commentaire') }}</textarea>
                                        @error('commentaire') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                                    </div>
                                    <button type="submit"
                                            class="self-start bg-green-600 hover:bg-green-700 text-white font-bold px-8 py-3 rounded-xl transition">
                                        Publier l'avis
                                    </button>
                                </form>
                            </div>
                        @else
                            <p class="mt-6 text-sm text-gray-400">
                                <a href="{{ route('login') }}" class="text-green-600 underline">Connectez-vous</a> pour laisser un avis.
                            </p>
                        @endauth
                    </div>

                </div>

                {{-- RIGHT : Sticky Card --}}
                <div class="lg:w-80 shrink-0">
                    <div class="bg-white rounded-2xl shadow p-6 sticky top-6">

                        <p class="text-green-600 font-extrabold text-3xl">
                            {{ number_format($logement->prix, 0, ',', ' ') }}
                            <span class="text-base font-normal text-gray-400">MAD / mois</span>
                        </p>

                        <div class="mt-6 flex flex-col gap-3">
                            <div class="flex justify-between py-3 border-b border-gray-100">
                                <span class="text-gray-500 text-sm">Type</span>
                                <span class="font-semibold text-gray-800 text-sm">{{ $logement->category->nom ?? '—' }}</span>
                            </div>
                            <div class="flex justify-between py-3 border-b border-gray-100">
                                <span class="text-gray-500 text-sm">Capacité</span>
                                <span class="font-semibold text-gray-800 text-sm">
                                    {{ $logement->capacite_personnes }} personne{{ $logement->capacite_personnes > 1 ? 's' : '' }}
                                </span>
                            </div>
                            <div class="flex justify-between py-3 border-b border-gray-100">
                                <span class="text-gray-500 text-sm">Ville</span>
                                <span class="font-semibold text-gray-800 text-sm">{{ $logement->ville }}</span>
                            </div>
                            <div class="flex justify-between py-3 border-b border-gray-100">
                                <span class="text-gray-500 text-sm">Disponibilité</span>
                                @if($logement->disponible)
                                    <span class="text-green-600 font-bold text-sm">✓ Disponible</span>
                                @else
                                    <span class="text-red-500 font-bold text-sm">✗ Indisponible</span>
                                @endif
                            </div>
                            <div class="flex justify-between py-3 border-b border-gray-100">
                                <span class="text-gray-500 text-sm">Propriétaire</span>
                                <span class="font-semibold text-gray-800 text-sm">{{ $logement->owner->name ?? '—' }}</span>
                            </div>

                            {{-- Téléphone --}}
                            @if($logement->owner->phone)
                                <div class="flex justify-between items-center py-3">
                                    <span class="text-gray-500 text-sm">Téléphone</span>
                                    <a href="tel:{{ $logement->owner->phone }}"
                                       class="flex items-center gap-1.5 text-green-600 hover:text-green-700 font-semibold text-sm transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                        </svg>
                                        {{ $logement->owner->phone }}
                                    </a>
                                </div>
                            @endif
                        </div>

                        @auth
                            @if(auth()->id() !== $logement->user_id)
                                {{-- Bouton appeler si téléphone disponible, sinon contacter --}}
                                @if($logement->owner->phone)
                                    <a href="tel:{{ $logement->owner->phone }}"
                                       class="flex items-center justify-center gap-2 w-full mt-6 bg-green-600 hover:bg-green-700 text-white font-bold py-3 rounded-xl transition">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                        </svg>
                                        Appeler le propriétaire
                                    </a>
                                @else
                                    <button class="w-full mt-6 bg-green-600 hover:bg-green-700 text-white font-bold py-3 rounded-xl transition">
                                        Contacter le propriétaire
                                    </button>
                                @endif
                            @else
                                <a href="{{ route('logements.edit', $logement) }}"
                                   class="block w-full mt-6 text-center bg-green-600 hover:bg-green-700 text-white font-bold py-3 rounded-xl transition">
                                    Modifier le logement
                                </a>
                                <form action="{{ route('logements.destroy', $logement) }}" method="POST"
                                      onsubmit="return confirm('Supprimer ce logement ?')" class="mt-3">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="w-full bg-red-50 hover:bg-red-100 text-red-500 font-bold py-3 rounded-xl transition">
                                        Supprimer
                                    </button>
                                </form>
                            @endif
                        @endauth

                    </div>
                </div>

            </div>
        </div>

    </div>

    {{-- Lightbox --}}
    <div id="lightbox" class="hidden fixed inset-0 z-50 bg-black/90 flex items-center justify-center"
         onclick="closeLightbox()">

        <img id="lightbox-img" src="" alt=""
             class="max-h-[85vh] max-w-[85vw] object-contain rounded-xl shadow-2xl"
             onclick="event.stopPropagation()">

        <button onclick="closeLightbox()"
                class="absolute top-4 right-4 text-white bg-white/10 hover:bg-white/20 p-2 rounded-xl transition">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>

        @if($logement->photos->count() > 1)
            <button onclick="event.stopPropagation(); prevPhoto()"
                    class="absolute left-4 text-white bg-white/10 hover:bg-white/20 p-3 rounded-xl transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </button>
            <button onclick="event.stopPropagation(); nextPhoto()"
                    class="absolute right-16 text-white bg-white/10 hover:bg-white/20 p-3 rounded-xl transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </button>
            <div id="lightbox-counter"
                 class="absolute bottom-4 left-1/2 -translate-x-1/2 text-white/70 text-sm bg-black/40 px-4 py-1 rounded-full">
            </div>
        @endif
    </div>

    <script>
        const photos = @json($logement->photos->pluck('path'));
        let currentIndex = 0;

        document.querySelectorAll('.gallery-photo').forEach((img, index) => {
            img.style.cursor = 'zoom-in';
        });

        function openLightbox(index) {
            currentIndex = index;
            const lightbox = document.getElementById('lightbox');
            document.getElementById('lightbox-img').src = '/storage/' + photos[index];
            lightbox.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
            updateCounter();
        }

        function closeLightbox() {
            document.getElementById('lightbox').classList.add('hidden');
            document.body.style.overflow = '';
        }

        function prevPhoto() {
            currentIndex = (currentIndex - 1 + photos.length) % photos.length;
            document.getElementById('lightbox-img').src = '/storage/' + photos[currentIndex];
            updateCounter();
        }

        function nextPhoto() {
            currentIndex = (currentIndex + 1) % photos.length;
            document.getElementById('lightbox-img').src = '/storage/' + photos[currentIndex];
            updateCounter();
        }

        function updateCounter() {
            const counter = document.getElementById('lightbox-counter');
            if (counter) counter.textContent = (currentIndex + 1) + ' / ' + photos.length;
        }

        document.addEventListener('keydown', e => {
            if (e.key === 'Escape') closeLightbox();
            if (e.key === 'ArrowLeft') prevPhoto();
            if (e.key === 'ArrowRight') nextPhoto();
        });
    </script>

</x-app-layout>