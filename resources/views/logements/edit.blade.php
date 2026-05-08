<x-app-layout>
    <div class="min-h-screen bg-gray-100 py-8">
        <div class="max-w-5xl mx-auto px-4">

            {{-- Header --}}
            <div class="mb-6">
                <a href="{{ route('logements.show', $logement) }}"
                   class="text-sm text-blue-600 hover:underline flex items-center gap-1 mb-2">
                    ← Retour au logement
                </a>
                <h1 class="text-2xl font-bold text-gray-900">Modifier votre annonce</h1>
                <p class="text-sm text-gray-500 mt-1">Les champs marqués d'un <span class="text-red-500">*</span> sont obligatoires.</p>
            </div>

            {{-- Alertes --}}
            @if($errors->any())
                <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-lg">
                    <div class="flex items-center gap-2 mb-2">
                        <svg class="w-5 h-5 text-red-500 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                        </svg>
                        <p class="font-semibold text-red-700">Veuillez corriger les erreurs suivantes :</p>
                    </div>
                    <ul class="list-disc list-inside text-sm text-red-600 space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if(session('success'))
                <div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded-lg flex items-center gap-2">
                    <svg class="w-5 h-5 text-green-500 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <p class="text-green-700 font-medium">{{ session('success') }}</p>
                </div>
            @endif

            {{-- Formulaire principal --}}
            <form id="edit-form"
                  action="{{ route('logements.update', $logement) }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="flex flex-col lg:flex-row gap-6">

                    {{-- COLONNE GAUCHE --}}
                    <div class="flex-1 flex flex-col gap-6">

                        {{-- Informations de base --}}
                        <div class="bg-white rounded-lg border border-gray-200 shadow-sm">
                            <div class="px-6 py-4 border-b border-gray-200 bg-gray-50 rounded-t-lg">
                                <h2 class="font-semibold text-gray-800">Informations de base</h2>
                            </div>
                            <div class="p-6 flex flex-col gap-5">

                                {{-- Titre --}}
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        Titre de l'annonce <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" name="titre"
                                           value="{{ old('titre', $logement->titre) }}"
                                           required maxlength="255"
                                           placeholder="Ex: Studio meublé centre-ville Rabat"
                                           class="w-full border {{ $errors->has('titre') ? 'border-red-400 bg-red-50' : 'border-gray-300 bg-white' }} rounded-lg py-2.5 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                                    <div class="flex justify-between mt-1">
                                        @error('titre')
                                            <p class="text-red-500 text-xs">{{ $message }}</p>
                                        @else
                                            <p class="text-gray-400 text-xs">Max 255 caractères</p>
                                        @enderror
                                        <p class="text-gray-400 text-xs" id="titre-count">{{ strlen(old('titre', $logement->titre)) }}/255</p>
                                    </div>
                                </div>

                                {{-- Description --}}
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        Description <span class="text-red-500">*</span>
                                    </label>
                                    <textarea name="description" rows="5" required
                                              placeholder="Décrivez votre logement en détail..."
                                              class="w-full border {{ $errors->has('description') ? 'border-red-400 bg-red-50' : 'border-gray-300 bg-white' }} rounded-lg py-2.5 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none transition">{{ old('description', $logement->description) }}</textarea>
                                    @error('description')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                            </div>
                        </div>

                        {{-- Localisation --}}
                        <div class="bg-white rounded-lg border border-gray-200 shadow-sm">
                            <div class="px-6 py-4 border-b border-gray-200 bg-gray-50 rounded-t-lg">
                                <h2 class="font-semibold text-gray-800">Localisation</h2>
                            </div>
                            <div class="p-6">
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">
                                            Ville <span class="text-red-500">*</span>
                                        </label>
                                        <input type="text" name="ville"
                                               value="{{ old('ville', $logement->ville) }}"
                                               required placeholder="Ex: Rabat"
                                               class="w-full border {{ $errors->has('ville') ? 'border-red-400 bg-red-50' : 'border-gray-300' }} rounded-lg py-2.5 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                                        @error('ville') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">
                                            Adresse <span class="text-red-500">*</span>
                                        </label>
                                        <input type="text" name="adresse"
                                               value="{{ old('adresse', $logement->adresse) }}"
                                               required placeholder="Ex: 12 Rue Hassan II"
                                               class="w-full border {{ $errors->has('adresse') ? 'border-red-400 bg-red-50' : 'border-gray-300' }} rounded-lg py-2.5 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                                        @error('adresse') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Photos --}}
                        <div class="bg-white rounded-lg border border-gray-200 shadow-sm">
                            <div class="px-6 py-4 border-b border-gray-200 bg-gray-50 rounded-t-lg">
                                <h2 class="font-semibold text-gray-800">Photos</h2>
                                <p class="text-xs text-gray-500 mt-0.5">La première photo sera la photo principale.</p>
                            </div>
                            <div class="p-6 flex flex-col gap-4">

                                {{-- Photos existantes --}}
                                @if($logement->photos->count())
                                    <div>
                                        <p class="text-sm font-medium text-gray-700 mb-3">
                                            Photos actuelles
                                            <span class="text-gray-400 font-normal" id="photos-count">({{ $logement->photos->count() }})</span>
                                        </p>
                                        <div class="grid grid-cols-3 sm:grid-cols-4 gap-3" id="photos-container">
                                            @foreach($logement->photos as $index => $photo)
                                                <div class="relative group rounded-lg overflow-hidden border border-gray-200"
                                                     id="photo-{{ $photo->id }}">
                                                    <img src="{{ asset('storage/'.$photo->path) }}"
                                                         alt="photo {{ $index + 1 }}"
                                                         class="w-full h-24 object-cover">
                                                    @if($index === 0)
                                                        <div class="badge-principale absolute top-1 left-1 bg-blue-600 text-white text-xs px-1.5 py-0.5 rounded font-medium">
                                                            Principale
                                                        </div>
                                                    @endif
                                                    <div class="absolute inset-0 bg-black/0 group-hover:bg-black/50 transition flex items-center justify-center">
                                                        <button type="button"
                                                                onclick="markDeletePhoto({{ $photo->id }})"
                                                                class="btn-delete-{{ $photo->id }} opacity-0 group-hover:opacity-100 transition bg-red-500 hover:bg-red-600 text-white px-2 py-1 rounded text-xs font-medium flex items-center gap-1">
                                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                            </svg>
                                                            Supprimer
                                                        </button>
                                                    </div>
                                                    {{-- Overlay "sera supprimée" (caché par défaut) --}}
                                                    <div class="delete-overlay-{{ $photo->id }} hidden absolute inset-0 bg-red-500/70 flex items-center justify-center flex-col gap-1 p-1">
                                                        <p class="text-white text-xs font-bold text-center leading-tight">Sera supprimée</p>
                                                        <button type="button"
                                                                onclick="cancelDeletePhoto({{ $photo->id }})"
                                                                class="bg-white text-red-600 text-xs font-semibold px-2 py-0.5 rounded hover:bg-red-50 transition">
                                                            Annuler
                                                        </button>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif

                                {{-- Upload nouvelles photos --}}
                                <div>
                                    <p class="text-sm font-medium text-gray-700 mb-2">Ajouter des photos</p>
                                    <div class="border-2 border-dashed border-gray-300 hover:border-blue-400 rounded-lg p-6 text-center transition cursor-pointer"
                                         onclick="document.getElementById('photos-input').click()">
                                        <svg class="w-8 h-8 mx-auto text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                        <p class="text-sm text-gray-600 font-medium">Cliquez pour uploader</p>
                                        <p class="text-xs text-gray-400 mt-1">JPG, PNG — max 2MB par photo</p>
                                        <input type="file" name="photos[]" multiple
                                               accept="image/jpeg,image/png,image/jpg"
                                               class="hidden" id="photos-input"
                                               onchange="previewPhotos(event)">
                                    </div>
                                    <div id="photos-preview" class="grid grid-cols-3 sm:grid-cols-4 gap-3 mt-3"></div>
                                    @error('photos.*')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                            </div>
                        </div>

                    </div>

                    {{-- COLONNE DROITE --}}
                    <div class="lg:w-72 shrink-0 flex flex-col gap-6">

                        {{-- Prix --}}
                        <div class="bg-white rounded-lg border border-gray-200 shadow-sm">
                            <div class="px-5 py-4 border-b border-gray-200 bg-gray-50 rounded-t-lg">
                                <h2 class="font-semibold text-gray-800">Prix</h2>
                            </div>
                            <div class="p-5">
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Prix mensuel (MAD) <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <input type="number" name="prix"
                                           value="{{ old('prix', $logement->prix) }}"
                                           min="0" required
                                           class="w-full border {{ $errors->has('prix') ? 'border-red-400 bg-red-50' : 'border-gray-300' }} rounded-lg py-2.5 pl-3 pr-12 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                                    <span class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm font-medium">MAD</span>
                                </div>
                                @error('prix') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        {{-- Détails --}}
                        <div class="bg-white rounded-lg border border-gray-200 shadow-sm">
                            <div class="px-5 py-4 border-b border-gray-200 bg-gray-50 rounded-t-lg">
                                <h2 class="font-semibold text-gray-800">Détails</h2>
                            </div>
                            <div class="p-5 flex flex-col gap-4">

                                {{-- Catégorie --}}
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        Type de logement <span class="text-red-500">*</span>
                                    </label>
                                    <select name="category_id" required
                                            class="w-full border {{ $errors->has('category_id') ? 'border-red-400 bg-red-50' : 'border-gray-300' }} rounded-lg py-2.5 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                                        <option value="">Sélectionner...</option>
                                        @foreach($categories as $cat)
                                            <option value="{{ $cat->id }}"
                                                {{ old('category_id', $logement->category_id) == $cat->id ? 'selected' : '' }}>
                                                {{ $cat->nom }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('category_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                                </div>

                                {{-- Capacité --}}
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        Capacité <span class="text-red-500">*</span>
                                    </label>
                                    <select name="capacite_personnes"
                                            class="w-full border border-gray-300 rounded-lg py-2.5 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                                        @foreach([1,2,3,4,5] as $n)
                                            <option value="{{ $n }}"
                                                {{ old('capacite_personnes', $logement->capacite_personnes) == $n ? 'selected' : '' }}>
                                                {{ $n }} personne{{ $n > 1 ? 's' : '' }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                </div>

                                {{-- Disponibilité --}}
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Disponibilité</label>
                                    <div class="flex flex-col gap-2">
                                        <label class="flex items-center gap-3 p-3 border rounded-lg cursor-pointer hover:bg-gray-50 transition
                                            {{ old('disponible', $logement->disponible ? '1' : '0') == '1' ? 'border-green-400 bg-green-50' : 'border-gray-200' }}">
                                            <input type="radio" name="disponible" value="1"
                                                   {{ old('disponible', $logement->disponible ? '1' : '0') == '1' ? 'checked' : '' }}
                                                   class="accent-green-600"
                                                   onchange="updateDispoStyle(this)">
                                            <div>
                                                <p class="text-sm font-medium text-gray-800">Disponible</p>
                                                <p class="text-xs text-gray-500">Visible dans les recherches</p>
                                            </div>
                                        </label>
                                        <label class="flex items-center gap-3 p-3 border rounded-lg cursor-pointer hover:bg-gray-50 transition
                                            {{ old('disponible', $logement->disponible ? '1' : '0') == '0' ? 'border-red-400 bg-red-50' : 'border-gray-200' }}">
                                            <input type="radio" name="disponible" value="0"
                                                   {{ old('disponible', $logement->disponible ? '1' : '0') == '0' ? 'checked' : '' }}
                                                   class="accent-red-500"
                                                   onchange="updateDispoStyle(this)">
                                            <div>
                                                <p class="text-sm font-medium text-gray-800">Indisponible</p>
                                                <p class="text-xs text-gray-500">Masqué des recherches</p>
                                            </div>
                                        </label>
                                    </div>
                                </div>

                            </div>
                        </div>

                        {{-- Actions --}}
                        <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-5 flex flex-col gap-3">
                            <button type="submit" form="edit-form"
                                    class="w-full bg-yellow-400 hover:bg-yellow-500 text-gray-900 font-bold py-2.5 rounded-lg transition text-sm shadow-sm">
                                Enregistrer les modifications
                            </button>
                            <a href="{{ route('logements.show', $logement) }}"
                               class="block w-full text-center border border-gray-300 hover:bg-gray-50 text-gray-700 font-medium py-2.5 rounded-lg transition text-sm">
                                Annuler
                            </a>
                            <div class="border-t border-gray-100 pt-3">
                                <button type="button"
                                        onclick="confirmDelete()"
                                        class="w-full text-red-500 hover:text-red-700 text-sm font-medium py-2 transition">
                                    Supprimer l'annonce
                                </button>
                            </div>
                        </div>

                    </div>
                </div>
            </form>

        </div>
    </div>

    {{-- Formulaire destroy SÉPARÉ en dehors du formulaire principal --}}
    <form id="delete-form"
          action="{{ route('logements.destroy', $logement) }}"
          method="POST"
          class="hidden">
        @csrf
        @method('DELETE')
    </form>

    <script>
        // ─── Compteur titre ───────────────────────────────────────────────────
        const titreInput = document.querySelector('input[name="titre"]');
        const titreCount = document.getElementById('titre-count');
        if (titreInput && titreCount) {
            titreInput.addEventListener('input', () => {
                titreCount.textContent = titreInput.value.length + '/255';
            });
        }

        // ─── Suppression logement ─────────────────────────────────────────────
        function confirmDelete() {
            if (confirm('Êtes-vous sûr de vouloir supprimer ce logement ? Cette action est irréversible.')) {
                document.getElementById('delete-form').submit();
            }
        }

        // ─── Marquer une photo existante pour suppression (SANS appel AJAX) ───
        function markDeletePhoto(photoId) {
            // Afficher l'overlay "Sera supprimée"
            const overlay = document.querySelector('.delete-overlay-' + photoId);
            if (overlay) overlay.classList.remove('hidden');

            // Griser la photo
            const card = document.getElementById('photo-' + photoId);
            if (card) card.style.opacity = '0.45';

            // Ajouter un input hidden dans le formulaire principal
            const existingInput = document.querySelector('input[name="delete_photos[]"][value="' + photoId + '"]');
            if (!existingInput) {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'delete_photos[]';
                input.value = photoId;
                document.getElementById('edit-form').appendChild(input);
            }
        }

        // ─── Annuler le marquage suppression d'une photo ─────────────────────
        function cancelDeletePhoto(photoId) {
            // Cacher l'overlay
            const overlay = document.querySelector('.delete-overlay-' + photoId);
            if (overlay) overlay.classList.add('hidden');

            // Rétablir l'opacité
            const card = document.getElementById('photo-' + photoId);
            if (card) card.style.opacity = '1';

            // Retirer l'input hidden
            const input = document.querySelector('input[name="delete_photos[]"][value="' + photoId + '"]');
            if (input) input.remove();
        }

        // ─── Preview nouvelles photos ─────────────────────────────────────────
        function previewPhotos(event) {
            const preview = document.getElementById('photos-preview');
            preview.innerHTML = '';

            const dt = new DataTransfer();
            const files = Array.from(event.target.files);

            files.forEach((file, index) => {
                if (file.size > 2 * 1024 * 1024) {
                    alert(`"${file.name}" dépasse 2MB et sera ignoré.`);
                    return;
                }
                dt.items.add(file);

                const reader = new FileReader();
                reader.onload = e => {
                    const div = document.createElement('div');
                    div.className = 'relative rounded-lg overflow-hidden border border-gray-200';
                    div.id = 'new-photo-' + index;
                    div.innerHTML = `
                        <img src="${e.target.result}" class="w-full h-24 object-cover">
                        <div class="absolute top-1 right-1 bg-blue-600 text-white text-xs px-1.5 py-0.5 rounded font-medium">
                            Nouvelle
                        </div>
                        <button type="button"
                                onclick="removeNewPhoto(${index})"
                                class="absolute bottom-1 right-1 bg-red-500 hover:bg-red-600 text-white p-1 rounded transition">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    `;
                    preview.appendChild(div);
                };
                reader.readAsDataURL(file);
            });

            document.getElementById('photos-input').files = dt.files;
        }

        // ─── Retirer une nouvelle photo du preview ────────────────────────────
        function removeNewPhoto(index) {
            const preview = document.getElementById('photos-preview');
            const input = document.getElementById('photos-input');

            const dt = new DataTransfer();
            Array.from(input.files).forEach((file, i) => {
                if (i !== index) dt.items.add(file);
            });
            input.files = dt.files;

            preview.innerHTML = '';
            Array.from(dt.files).forEach((file, newIndex) => {
                const reader = new FileReader();
                reader.onload = e => {
                    const div = document.createElement('div');
                    div.className = 'relative rounded-lg overflow-hidden border border-gray-200';
                    div.innerHTML = `
                        <img src="${e.target.result}" class="w-full h-24 object-cover">
                        <div class="absolute top-1 right-1 bg-blue-600 text-white text-xs px-1.5 py-0.5 rounded font-medium">
                            Nouvelle
                        </div>
                        <button type="button"
                                onclick="removeNewPhoto(${newIndex})"
                                class="absolute bottom-1 right-1 bg-red-500 hover:bg-red-600 text-white p-1 rounded transition">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    `;
                    preview.appendChild(div);
                };
                reader.readAsDataURL(file);
            });
        }

        // ─── Style disponibilité dynamique ────────────────────────────────────
        function updateDispoStyle(radio) {
            document.querySelectorAll('input[name="disponible"]').forEach(r => {
                const label = r.closest('label');
                label.classList.remove('border-green-400', 'bg-green-50', 'border-red-400', 'bg-red-50');
                label.classList.add('border-gray-200');
            });
            const selectedLabel = radio.closest('label');
            if (radio.value === '1') {
                selectedLabel.classList.remove('border-gray-200');
                selectedLabel.classList.add('border-green-400', 'bg-green-50');
            } else {
                selectedLabel.classList.remove('border-gray-200');
                selectedLabel.classList.add('border-red-400', 'bg-red-50');
            }
        }
    </script>

</x-app-layout>