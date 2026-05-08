<x-app-layout>
    <div class="min-h-screen bg-gray-50 py-12">
        <div class="max-w-3xl mx-auto px-4">
            <div class="bg-white rounded-2xl shadow p-8">
                <h1 class="text-2xl font-bold text-gray-800 mb-6">Ajouter un logement</h1>

                <form action="{{ route('logements.store') }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-6">
                    @csrf

                    {{-- Titre --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Titre</label>
                        <input type="text" name="titre" value="{{ old('titre') }}" required
                               class="w-full bg-gray-50 border border-gray-300 rounded-xl py-3 px-4 focus:outline-none focus:ring-2 focus:ring-green-500">
                        @error('titre') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- Description --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                        <textarea name="description" rows="4" required
                                  class="w-full bg-gray-50 border border-gray-300 rounded-xl py-3 px-4 focus:outline-none focus:ring-2 focus:ring-green-500 resize-none">{{ old('description') }}</textarea>
                        @error('description') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- Ville + Adresse --}}
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Ville</label>
                            <input type="text" name="ville" value="{{ old('ville') }}" required
                                   class="w-full bg-gray-50 border border-gray-300 rounded-xl py-3 px-4 focus:outline-none focus:ring-2 focus:ring-green-500">
                            @error('ville') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Adresse</label>
                            <input type="text" name="adresse" value="{{ old('adresse') }}" required
                                   class="w-full bg-gray-50 border border-gray-300 rounded-xl py-3 px-4 focus:outline-none focus:ring-2 focus:ring-green-500">
                            @error('adresse') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    {{-- Prix + Capacité --}}
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Prix (MAD/mois)</label>
                            <input type="number" name="prix" value="{{ old('prix') }}" min="0" required
                                   class="w-full bg-gray-50 border border-gray-300 rounded-xl py-3 px-4 focus:outline-none focus:ring-2 focus:ring-green-500">
                            @error('prix') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Capacité (personnes)</label>
                            <select name="capacite_personnes"
                                    class="w-full bg-gray-50 border border-gray-300 rounded-xl py-3 px-4 focus:outline-none focus:ring-2 focus:ring-green-500">
                                @foreach([1,2,3,4,5] as $n)
                                    <option value="{{ $n }}" {{ old('capacite_personnes') == $n ? 'selected' : '' }}>
                                        {{ $n }} personne{{ $n > 1 ? 's' : '' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    {{-- Catégorie --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Type de logement</label>
                        <select name="category_id" required
                                class="w-full bg-gray-50 border border-gray-300 rounded-xl py-3 px-4 focus:outline-none focus:ring-2 focus:ring-green-500">
                            <option value="">Sélectionner...</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->nom }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    </div>

                    {{-- Photos --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Photos</label>
                        <div class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center hover:border-green-400 transition">
                            <input type="file" name="photos[]" multiple accept="image/*" required
                                   class="hidden" id="photos-input"
                                   onchange="previewPhotos(event)">
                            <label for="photos-input" class="cursor-pointer">
                                <svg class="w-10 h-10 mx-auto text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <p class="text-gray-500 text-sm">Cliquez pour ajouter des photos</p>
                                <p class="text-gray-400 text-xs mt-1">JPG, PNG — max 2MB par photo</p>
                            </label>
                        </div>

                        {{-- Preview --}}
                        <div id="photos-preview" class="grid grid-cols-3 gap-3 mt-4"></div>

                        @error('photos') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                        @error('photos.*') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- Submit --}}
                    <div class="flex gap-4 pt-2">
                        <a href="{{ route('logements.index') }}"
                           class="px-6 py-3 rounded-xl border border-gray-300 text-gray-600 hover:bg-gray-50 transition font-medium">
                            Annuler
                        </a>
                        <button type="submit"
                                class="flex-1 bg-green-600 hover:bg-green-700 text-white font-bold py-3 rounded-xl transition">
                            Publier le logement
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <script>
        function previewPhotos(event) {
            const preview = document.getElementById('photos-preview');
            preview.innerHTML = '';
            const files = event.target.files;
            Array.from(files).forEach(file => {
                const reader = new FileReader();
                reader.onload = e => {
                    const div = document.createElement('div');
                    div.className = 'relative';
                    div.innerHTML = `<img src="${e.target.result}" class="w-full h-28 object-cover rounded-xl">`;
                    preview.appendChild(div);
                };
                reader.readAsDataURL(file);
            });
        }
    </script>
</x-app-layout>