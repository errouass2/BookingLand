{{-- resources/views/auth/complete-cin.blade.php --}}
<x-guest-layout>
    <div class="w-full max-w-md bg-white rounded-2xl shadow-xl overflow-hidden">

        {{-- Header --}}
        <div style="background: linear-gradient(135deg, #16a34a, #4ade80)"
             class="px-8 py-8 text-center">
            <div class="text-5xl mb-3">🪪</div>
            <h2 class="text-2xl font-bold text-white">Vérification d'identité</h2>
            <p class="text-green-100 text-sm mt-2">
                Bienvenue {{ Auth::user()->name }} ! <br>
                Veuillez compléter votre profil pour continuer.
            </p>
        </div>

        {{-- Body --}}
        <div class="px-8 py-8">

            {{-- Info banner --}}
            <div class="flex items-start gap-3 bg-blue-50 border border-blue-200 rounded-2xl p-4 mb-6">
                <svg class="w-5 h-5 text-blue-500 mt-0.5 shrink-0" fill="none" stroke="currentColor"
                     stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z"/>
                </svg>
                <p class="text-sm text-blue-700">
                    Pour sécuriser votre compte et accéder à la plateforme,
                    nous avons besoin de quelques informations supplémentaires.
                </p>
            </div>

            <form method="POST" action="{{ route('cin.store') }}" enctype="multipart/form-data">
                @csrf

                {{-- ====== CHOIX DU RÔLE ====== --}}
                <div class="mb-6">
                    <p class="text-sm text-gray-500 mb-3 text-center font-medium">Je suis :</p>
                    <div class="flex gap-3">
                        <label class="flex-1 cursor-pointer">
                            <input type="radio" name="role" value="student" id="role_student"
                                class="hidden peer" {{ Auth::user()->role === 'student' ? 'checked' : '' }} />
                            <div class="text-center py-3 rounded-full border-2 border-gray-200 text-gray-500 font-semibold text-sm
                                peer-checked:border-green-500 peer-checked:text-green-600 peer-checked:bg-green-50 transition">
                                🎓 Étudiant
                            </div>
                        </label>
                        <label class="flex-1 cursor-pointer">
                            <input type="radio" name="role" value="owner" id="role_owner"
                                class="hidden peer" {{ Auth::user()->role === 'owner' ? 'checked' : '' }} />
                            <div class="text-center py-3 rounded-full border-2 border-gray-200 text-gray-500 font-semibold text-sm
                                peer-checked:border-green-500 peer-checked:text-green-600 peer-checked:bg-green-50 transition">
                                🏠 Propriétaire
                            </div>
                        </label>
                    </div>
                    <x-input-error :messages="$errors->get('role')" class="mt-2 text-sm text-red-500" />
                </div>

                {{-- ====== PHOTO CIN ====== --}}
                <p class="text-sm text-gray-500 mb-3 text-center font-medium">
                    Photo de la CIN <span class="text-red-400">*</span>
                </p>

                <div class="grid grid-cols-2 gap-3 mb-5">

                    {{-- Recto --}}
                    <div>
                        <p class="text-xs text-gray-400 text-center mb-1">Recto</p>
                        <label for="cin_recto"
                               class="flex flex-col items-center justify-center gap-1 w-full px-3 py-5
                                      rounded-2xl border-2 border-dashed border-gray-300 bg-gray-50
                                      hover:border-green-400 hover:bg-green-50 transition cursor-pointer group">
                            <svg class="w-8 h-8 text-gray-400 group-hover:text-green-500 transition"
                                 fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M15 9h3.75M15 12h3.75M15 15h3.75M4.5 19.5h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5zm6-10.125a1.875 1.875 0 11-3.75 0 1.875 1.875 0 013.75 0zm1.294 6.336a6.721 6.721 0 01-3.17.789 6.721 6.721 0 01-3.168-.789 3.376 3.376 0 016.338 0z"/>
                            </svg>
                            <span id="recto-label"
                                  class="text-xs text-gray-500 group-hover:text-green-600 font-medium text-center transition">
                                Face avant
                            </span>
                            <span class="text-xs text-gray-400">JPG, PNG</span>
                            <input id="cin_recto" type="file" name="cin_recto"
                                   accept=".jpg,.jpeg,.png" class="hidden" required />
                        </label>
                        <x-input-error :messages="$errors->get('cin_recto')" class="mt-1 text-xs text-red-500" />
                    </div>

                    {{-- Verso --}}
                    <div>
                        <p class="text-xs text-gray-400 text-center mb-1">Verso</p>
                        <label for="cin_verso"
                               class="flex flex-col items-center justify-center gap-1 w-full px-3 py-5
                                      rounded-2xl border-2 border-dashed border-gray-300 bg-gray-50
                                      hover:border-green-400 hover:bg-green-50 transition cursor-pointer group">
                            <svg class="w-8 h-8 text-gray-400 group-hover:text-green-500 transition"
                                 fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M15 9h3.75M15 12h3.75M15 15h3.75M4.5 19.5h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5zm6-10.125a1.875 1.875 0 11-3.75 0 1.875 1.875 0 013.75 0zm1.294 6.336a6.721 6.721 0 01-3.17.789 6.721 6.721 0 01-3.168-.789 3.376 3.376 0 016.338 0z"/>
                            </svg>
                            <span id="verso-label"
                                  class="text-xs text-gray-500 group-hover:text-green-600 font-medium text-center transition">
                                Face arrière
                            </span>
                            <span class="text-xs text-gray-400">JPG, PNG</span>
                            <input id="cin_verso" type="file" name="cin_verso"
                                   accept=".jpg,.jpeg,.png" class="hidden" required />
                        </label>
                        <x-input-error :messages="$errors->get('cin_verso')" class="mt-1 text-xs text-red-500" />
                    </div>

                </div>

                {{-- Document justificatif (propriétaire uniquement) --}}
                <div id="document-section" class="mb-5 hidden">
                    <p class="text-sm text-gray-500 mb-2 text-center">
                        Document justificatif
                        <span class="text-gray-400 font-normal">(optionnel)</span>
                    </p>
                    <label for="document"
                           class="flex flex-col items-center justify-center gap-2 w-full px-5 py-5
                                  rounded-2xl border-2 border-dashed border-gray-300 bg-gray-50
                                  hover:border-green-400 hover:bg-green-50 transition cursor-pointer group">
                        <svg class="w-8 h-8 text-gray-400 group-hover:text-green-500 transition" fill="none"
                             stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/>
                        </svg>
                        <span id="doc-label" class="text-sm text-gray-500 group-hover:text-green-600 font-medium transition">
                            Cliquez pour choisir un fichier
                        </span>
                        <span class="text-xs text-gray-400">PDF, JPG, PNG — max 5 Mo</span>
                        <input id="document" type="file" name="document"
                               accept=".pdf,.jpg,.jpeg,.png" class="hidden" />
                    </label>
                    <x-input-error :messages="$errors->get('document')" class="mt-2 text-sm text-red-500" />
                </div>

                <button type="submit"
                    style="background: linear-gradient(135deg, #16a34a, #4ade80)"
                    class="w-full py-3 rounded-full text-white font-bold text-lg hover:opacity-90 transition">
                    Confirmer et continuer →
                </button>

            </form>

            {{-- Logout (hors du form principal) --}}
            <form method="POST" action="{{ route('logout') }}" class="mt-4 text-center">
                @csrf
                <button type="submit" class="text-sm text-gray-400 hover:text-gray-600 hover:underline transition">
                    Se déconnecter
                </button>
            </form>

        </div>
    </div>

    <script>
        const ownerRadio   = document.getElementById('role_owner');
        const studentRadio = document.getElementById('role_student');
        const docSection   = document.getElementById('document-section');
        const docInput     = document.getElementById('document');
        const docLabel     = document.getElementById('doc-label');

        function toggleDocSection() {
            if (ownerRadio.checked) {
                docSection.classList.remove('hidden');
            } else {
                docSection.classList.add('hidden');
                docInput.value = '';
                docLabel.textContent = 'Cliquez pour choisir un fichier';
            }
        }

        ownerRadio.addEventListener('change', toggleDocSection);
        studentRadio.addEventListener('change', toggleDocSection);

        // Initialiser au chargement si rôle owner déjà sélectionné
        toggleDocSection();

        document.getElementById('cin_recto').addEventListener('change', function () {
            document.getElementById('recto-label').textContent = this.files?.[0]?.name || 'Face avant';
        });
        document.getElementById('cin_verso').addEventListener('change', function () {
            document.getElementById('verso-label').textContent = this.files?.[0]?.name || 'Face arrière';
        });

        document.getElementById('document').addEventListener('change', function () {
            docLabel.textContent = this.files?.[0]?.name || 'Cliquez pour choisir un fichier';
        });
    </script>
</x-guest-layout>