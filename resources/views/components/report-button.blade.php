{{-- resources/views/components/report-button.blade.php --}}
@auth
    @if(Auth::id() !== $user->id)
        <div x-data="{ open: false }">

            <button @click="open = true"
                    class="flex items-center gap-1 text-xs text-gray-400 hover:text-red-500 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M3 3l1.664 1.664M21 21l-1.5-1.5m-5.485-1.242L12 17.25 4.5 21V8.742m.164-4.078a2.15 2.15 0 011.743-1.342 48.507 48.507 0 0111.186 0c1.1.128 1.907 1.077 1.907 2.185V19.5M4.664 4.664L19.5 19.5"/>
                </svg>
                {{ $user->isReportedBy(Auth::id()) ? '✅ Déjà signalé' : 'Signaler ce compte' }}
            </button>

            {{-- Overlay modal --}}
            <div x-show="open" x-cloak
                 style="position:fixed;inset:0;z-index:50;display:flex;align-items:center;justify-content:center;background:rgba(0,0,0,0.45);padding:1rem">
                <div @click.outside="open = false"
                     style="background:white;border-radius:1rem;padding:1.5rem;width:100%;max-width:420px;box-shadow:0 20px 60px rgba(0,0,0,0.2)">

                    {{-- Header modal --}}
                    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1rem">
                        <h3 style="font-size:1.1rem;font-weight:700;color:#1f2937">🚩 Signaler ce compte</h3>
                        <button @click="open = false" style="color:#9ca3af;background:none;border:none;cursor:pointer;font-size:1.2rem">✕</button>
                    </div>

                    @if($user->isReportedBy(Auth::id()))
                        <p style="text-align:center;color:#6b7280;padding:1rem 0">
                            Vous avez déjà signalé ce compte.
                        </p>
                    @else
                        <form method="POST" action="{{ route('users.report', $user) }}">
                            @csrf

                            {{-- Raison --}}
                            <div style="margin-bottom:1rem">
                                <label style="display:block;font-size:0.875rem;font-weight:500;color:#374151;margin-bottom:0.5rem">
                                    Raison <span style="color:#ef4444">*</span>
                                </label>
                                <select name="reason" required
                                        style="width:100%;padding:0.6rem 1rem;border-radius:0.75rem;border:1px solid #e5e7eb;background:#f9fafb;font-size:0.875rem;outline:none">
                                    <option value="">-- Choisir --</option>
                                    <option value="fake_profile">Faux profil</option>
                                    <option value="inappropriate_content">Contenu inapproprié</option>
                                    <option value="spam">Spam</option>
                                    <option value="harassment">Harcèlement</option>
                                    <option value="fraud">Arnaque / Fraude</option>
                                    <option value="other">Autre</option>
                                </select>
                            </div>

                            {{-- Description --}}
                            <div style="margin-bottom:1.25rem">
                                <label style="display:block;font-size:0.875rem;font-weight:500;color:#374151;margin-bottom:0.5rem">
                                    Description <span style="color:#9ca3af;font-weight:400">(optionnel)</span>
                                </label>
                                <textarea name="description" rows="3" maxlength="500"
                                          placeholder="Décrivez le problème..."
                                          style="width:100%;padding:0.6rem 1rem;border-radius:0.75rem;border:1px solid #e5e7eb;background:#f9fafb;font-size:0.875rem;outline:none;resize:none"></textarea>
                            </div>

                            {{-- Actions --}}
                            <div style="display:flex;gap:0.75rem">
                                <button type="button" @click="open = false"
                                        style="flex:1;padding:0.65rem;border-radius:50px;border:1px solid #e5e7eb;background:white;color:#6b7280;font-size:0.875rem;font-weight:500;cursor:pointer">
                                    Annuler
                                </button>
                                <button type="submit"
                                        style="flex:1;padding:0.65rem;border-radius:50px;border:none;background:#ef4444;color:white;font-size:0.875rem;font-weight:600;cursor:pointer">
                                    Envoyer 🚩
                                </button>
                            </div>
                        </form>
                    @endif

                </div>
            </div>
        </div>
    @endif
@endauth