<x-app-layout>
    <div class="container mx-auto px-4 py-6 max-w-2xl">
        <div class="mb-5">
            <a href="{{ route('logements.show', $logement->id) }}"
                class="inline-flex items-center gap-2 text-green-600 font-semibold text-xs mb-3 hover:underline">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" viewBox="0 0 16 16">
                    <path fill-rule="evenodd" d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8z"/>
                </svg>
                {{ __('messages.back_to_listing') }}
            </a>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white mb-1">{{ __('messages.edit_title') }}</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('messages.edit_subtitle') }}</p>
        </div>

        @if (session('success'))
            <div class="mb-4 bg-green-50 dark:bg-green-900/30 border border-green-200 dark:border-green-700 text-green-800 dark:text-green-300 rounded-xl px-4 py-3 flex items-center gap-3 text-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-green-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md p-6">
            <form action="{{ route('logements.update', $logement->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-xs font-semibold text-gray-600 dark:text-gray-300 mb-1">{{ __('messages.field_titre') }}</label>
                    <input type="text" name="titre" placeholder="{{ __('messages.placeholder_titre') }}"
                        value="{{ old('titre', $logement->titre) }}"
                        class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent @error('titre') border-red-500 @enderror">
                    @error('titre') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-600 dark:text-gray-300 mb-1">{{ __('messages.field_description') }}</label>
                    <textarea name="description" rows="3" placeholder="{{ __('messages.placeholder_desc') }}"
                        class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent @error('description') border-red-500 @enderror">{{ old('description', $logement->description) }}</textarea>
                    @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-600 dark:text-gray-300 mb-1">{{ __('messages.field_adresse') }}</label>
                    <input type="text" name="adresse" placeholder="{{ __('messages.placeholder_adresse') }}"
                        value="{{ old('adresse', $logement->adresse) }}"
                        class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent @error('adresse') border-red-500 @enderror">
                    @error('adresse') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 dark:text-gray-300 mb-1">{{ __('messages.field_ville') }}</label>
                        <select name="ville_id" class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent @error('ville_id') border-red-500 @enderror">
                            <option value="">{{ __('messages.select') }}</option>
                            @foreach ($villes as $ville)
                                <option value="{{ $ville->id }}" {{ old('ville_id', $logement->ville_id) == $ville->id ? 'selected' : '' }}>{{ $ville->nom }}</option>
                            @endforeach
                        </select>
                        @error('ville_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 dark:text-gray-300 mb-1">{{ __('messages.field_categorie') }}</label>
                        <select name="category_id" class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent @error('category_id') border-red-500 @enderror">
                            <option value="">{{ __('messages.select') }}</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $logement->category_id) == $category->id ? 'selected' : '' }}>{{ $category->nom }}</option>
                            @endforeach
                        </select>
                        @error('category_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 dark:text-gray-300 mb-1">{{ __('messages.field_prix') }}</label>
                        <input type="number" name="prix" placeholder="0" value="{{ old('prix', $logement->prix) }}" min="0" step="0.01"
                            class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent @error('prix') border-red-500 @enderror">
                        @error('prix') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 dark:text-gray-300 mb-1">{{ __('messages.field_capacite') }}</label>
                        <input type="number" name="capacite_personnes" placeholder="1" value="{{ old('capacite_personnes', $logement->capacite_personnes) }}" min="1"
                            class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent @error('capacite_personnes') border-red-500 @enderror">
                        @error('capacite_personnes') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 dark:text-gray-300 mb-1">{{ __('messages.field_distance') }}</label>
                        <input type="number" name="distance_universite" placeholder="0" value="{{ old('distance_universite', $logement->distance_universite) }}" step="0.1"
                            class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 dark:text-gray-300 mb-1">{{ __('messages.field_pour') }}</label>
                        <select name="genre_autorise" class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent @error('genre_autorise') border-red-500 @enderror">
                            <option value="">{{ __('messages.select') }}</option>
                            <option value="filles"  {{ old('genre_autorise', $logement->genre_autorise) == 'filles'  ? 'selected' : '' }}>{{ __('messages.genre_filles') }}</option>
                            <option value="garcons" {{ old('genre_autorise', $logement->genre_autorise) == 'garcons' ? 'selected' : '' }}>{{ __('messages.genre_garcons') }}</option>
                            <option value="mixte"   {{ old('genre_autorise', $logement->genre_autorise) == 'mixte'   ? 'selected' : '' }}>{{ __('messages.genre_mixte') }}</option>
                        </select>
                        @error('genre_autorise') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                    <h3 class="text-sm font-bold text-gray-800 dark:text-gray-200 mb-3">{{ __('messages.field_equipements') }}</h3>
                    <div class="grid grid-cols-2 gap-2">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="water_electricity_included" value="1"
                                {{ old('water_electricity_included', $logement->water_electricity_included) ? 'checked' : '' }}
                                class="w-4 h-4 text-green-600 rounded border-gray-300 dark:border-gray-500 dark:bg-gray-600">
                            <span class="text-sm text-gray-700 dark:text-gray-300">{{ __('messages.field_eau_elec') }}</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="wifi" value="1"
                                {{ old('wifi', $logement->wifi) ? 'checked' : '' }}
                                class="w-4 h-4 text-green-600 rounded border-gray-300 dark:border-gray-500 dark:bg-gray-600">
                            <span class="text-sm text-gray-700 dark:text-gray-300">WiFi</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="cuisine" value="1"
                                {{ old('cuisine', $logement->cuisine) ? 'checked' : '' }}
                                class="w-4 h-4 text-green-600 rounded border-gray-300 dark:border-gray-500 dark:bg-gray-600">
                            <span class="text-sm text-gray-700 dark:text-gray-300">{{ __('messages.field_cuisine') }}</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="chambre_privee" value="1"
                                {{ old('chambre_privee', $logement->chambre_privee) ? 'checked' : '' }}
                                class="w-4 h-4 text-green-600 rounded border-gray-300 dark:border-gray-500 dark:bg-gray-600">
                            <span class="text-sm text-gray-700 dark:text-gray-300">{{ __('messages.field_chambre_privee') }}</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="disponible" value="1"
                                {{ old('disponible', $logement->disponible) ? 'checked' : '' }}
                                class="w-4 h-4 text-green-600 rounded border-gray-300 dark:border-gray-500 dark:bg-gray-600">
                            <span class="text-sm text-gray-700 dark:text-gray-300">{{ __('messages.disponible') }}</span>
                        </label>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-600 dark:text-gray-300 mb-1">{{ __('messages.field_telephone') }}</label>
                    <input type="tel" name="user_phone" placeholder="{{ __('messages.placeholder_phone') }}"
                        value="{{ old('user_phone', $logement->user_phone) }}"
                        class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                </div>

                @if ($logement->photos->count() > 0)
                <div>
                    <label class="block text-xs font-semibold text-gray-600 dark:text-gray-300 mb-1">
                        {{ __('messages.current_photos') }}
                        <span class="text-gray-400 font-normal">— {{ __('messages.check_to_delete') }}</span>
                    </label>
                    <div class="grid grid-cols-4 gap-2">
                        @foreach ($logement->photos as $photo)
                            <div class="relative" id="photo-wrapper-{{ $photo->id }}">
                                <img src="{{ asset('storage/' . $photo->path) }}"
                                    id="photo-img-{{ $photo->id }}"
                                    class="h-20 w-full object-cover rounded-lg border-2 border-gray-200 dark:border-gray-600 transition">
                                <label class="absolute bottom-1 right-1 flex items-center gap-1 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-md px-1.5 py-0.5 cursor-pointer shadow-sm"
                                    onclick="toggleDeletePhoto({{ $photo->id }})">
                                    <input type="checkbox" name="delete_photos[]" value="{{ $photo->id }}"
                                        id="del-{{ $photo->id }}" class="w-3 h-3 accent-red-500">
                                    <span class="text-red-500 text-xs font-semibold">✕</span>
                                </label>
                            </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <div>
                    <label class="block text-xs font-semibold text-gray-600 dark:text-gray-300 mb-1">
                        {{ $logement->photos->count() > 0 ? __('messages.field_photos_add') : __('messages.field_photos') }}
                    </label>
                    <div class="border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-lg p-4 text-center cursor-pointer hover:border-green-500 dark:hover:border-green-400 transition"
                        onclick="document.getElementById('photos').click()">
                        <input type="file" id="photos" name="photos[]" multiple accept="image/*" class="hidden"
                            onchange="previewPhotos(event)">
                        <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('messages.placeholder_photos') }} <span class="text-xs">{{ __('messages.photos_max') }}</span></p>
                    </div>
                    <div id="photoPreview" class="grid grid-cols-4 gap-2 mt-2"></div>
                    @error('photos.*') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="flex gap-3 pt-2">
                    <button type="submit" class="flex-1 bg-green-600 text-white px-4 py-2.5 text-sm rounded-lg hover:bg-green-700 transition font-semibold">
                        {{ __('messages.btn_save') }}
                    </button>
                    <a href="{{ route('logements.show', $logement->id) }}"
                        class="flex-1 bg-gray-200 dark:bg-gray-600 text-gray-800 dark:text-gray-200 px-4 py-2.5 text-sm rounded-lg hover:bg-gray-300 dark:hover:bg-gray-500 transition font-semibold text-center">
                        {{ __('messages.btn_cancel') }}
                    </a>
                </div>
            </form>

            <div class="mt-8 pt-6 border-t border-red-100 dark:border-red-900/30">
                <h3 class="text-xs font-semibold text-red-600 mb-3 uppercase tracking-wide">{{ __('messages.danger_zone') }}</h3>
                <form action="{{ route('logements.destroy', $logement->id) }}" method="POST"
                    onsubmit="return confirm('{{ __('messages.confirm_delete_listing') }}')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="w-full border border-red-300 dark:border-red-700 text-red-600 dark:text-red-400 px-4 py-2.5 text-sm rounded-lg hover:bg-red-50 dark:hover:bg-red-900/20 transition font-semibold">
                        {{ __('messages.delete_listing') }}
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function toggleDeletePhoto(id) {
            const checkbox = document.getElementById('del-' + id);
            const img      = document.getElementById('photo-img-' + id);
            if (checkbox.checked) {
                img.classList.add('opacity-40', 'border-red-400');
                img.classList.remove('border-gray-200', 'dark:border-gray-600');
            } else {
                img.classList.remove('opacity-40', 'border-red-400');
                img.classList.add('border-gray-200', 'dark:border-gray-600');
            }
        }
        function previewPhotos(event) {
            const preview = document.getElementById('photoPreview');
            preview.innerHTML = '';
            Array.from(event.target.files).forEach(file => {
                const reader = new FileReader();
                reader.onload = (e) => {
                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.classList.add('h-20', 'w-full', 'object-cover', 'rounded-lg', 'border', 'border-gray-200', 'dark:border-gray-600');
                    preview.appendChild(img);
                };
                reader.readAsDataURL(file);
            });
        }
    </script>
</x-app-layout>