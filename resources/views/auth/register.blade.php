<x-guest-layout>
    <div class="w-full max-w-md bg-white rounded-2xl shadow-xl overflow-hidden">

        {{-- Header vert --}}
        <div style="background: linear-gradient(135deg, #16a34a, #4ade80)"
             class="px-8 py-8 text-center">
            <h2 class="text-3xl font-bold text-white">Register Form</h2>
        </div>

        {{-- Body --}}
        <div class="px-8 py-8">
            
            {{-- Google Sign-in Button --}}
            <a href="{{ route('google.redirect') }}"
                class="w-full flex items-center justify-center gap-3 px-5 py-3 mb-6 rounded-full border-2 border-gray-300 bg-white hover:bg-gray-50 transition duration-300 cursor-pointer group">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                    <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                    <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
                    <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                </svg>
                <span class="font-semibold text-gray-700 group-hover:text-gray-900">S'inscrire avec Google</span>
            </a>

            {{-- Divider --}}
            <div class="flex items-center gap-4 mb-6">
                <div class="flex-1 h-px bg-gray-300"></div>
                <span class="text-xs text-gray-500 font-medium">OU</span>
                <div class="flex-1 h-px bg-gray-300"></div>
            </div>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                {{-- Name --}}
                <div class="mb-4">
                    <input id="name" type="text" name="name"
                        value="{{ old('name') }}"
                        placeholder="Full Name"
                        required autofocus
                        class="w-full px-5 py-3 rounded-full border border-gray-200 bg-gray-50 focus:outline-none focus:ring-2 focus:ring-green-400 text-gray-700 placeholder-gray-400" />
                    <x-input-error :messages="$errors->get('name')" class="mt-2 text-sm text-red-500" />
                </div>

                {{-- Email --}}
                <div class="mb-4">
                    <input id="email" type="email" name="email"
                        value="{{ old('email') }}"
                        placeholder="Email Address"
                        required
                        class="w-full px-5 py-3 rounded-full border border-gray-200 bg-gray-50 focus:outline-none focus:ring-2 focus:ring-green-400 text-gray-700 placeholder-gray-400" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-sm text-red-500" />
                </div>

                {{-- Phone --}}
                <div class="mb-4">
                    <input id="phone" type="text" name="phone"
                        value="{{ old('phone') }}"
                        placeholder="Phone Number (optionnel)"
                        class="w-full px-5 py-3 rounded-full border border-gray-200 bg-gray-50 focus:outline-none focus:ring-2 focus:ring-green-400 text-gray-700 placeholder-gray-400" />
                    <x-input-error :messages="$errors->get('phone')" class="mt-2 text-sm text-red-500" />
                </div>

                {{-- Password --}}
                <div class="mb-4">
                    <input id="password" type="password" name="password"
                        placeholder="Password"
                        required
                        class="w-full px-5 py-3 rounded-full border border-gray-200 bg-gray-50 focus:outline-none focus:ring-2 focus:ring-green-400 text-gray-700 placeholder-gray-400" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2 text-sm text-red-500" />
                </div>

                {{-- Confirm Password --}}
                <div class="mb-4">
                    <input id="password_confirmation" type="password" name="password_confirmation"
                        placeholder="Confirm Password"
                        required
                        class="w-full px-5 py-3 rounded-full border border-gray-200 bg-gray-50 focus:outline-none focus:ring-2 focus:ring-green-400 text-gray-700 placeholder-gray-400" />
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-sm text-red-500" />
                </div>

                {{-- Rôle --}}
                <div class="mb-6">
                    <p class="text-sm text-gray-500 mb-2 text-center">Je suis :</p>
                    <div class="flex gap-3">
                        <label class="flex-1 cursor-pointer">
                            <input type="radio" name="role" value="student"
                                class="hidden peer" {{ old('role', 'student') === 'student' ? 'checked' : '' }} />
                            <div class="text-center py-3 rounded-full border-2 border-gray-200 text-gray-500 font-semibold text-sm
                                peer-checked:border-green-500 peer-checked:text-green-600 peer-checked:bg-green-50 transition">
                                🎓 Étudiant
                            </div>
                        </label>
                        <label class="flex-1 cursor-pointer">
                            <input type="radio" name="role" value="owner"
                                class="hidden peer" {{ old('role') === 'owner' ? 'checked' : '' }} />
                            <div class="text-center py-3 rounded-full border-2 border-gray-200 text-gray-500 font-semibold text-sm
                                peer-checked:border-green-500 peer-checked:text-green-600 peer-checked:bg-green-50 transition">
                                🏠 Propriétaire
                            </div>
                        </label>
                    </div>
                    <x-input-error :messages="$errors->get('role')" class="mt-2 text-sm text-red-500" />
                </div>

                {{-- Bouton Register --}}
                <button type="submit"
                    style="background: linear-gradient(135deg, #16a34a, #4ade80)"
                    class="w-full py-3 rounded-full text-white font-bold text-lg hover:opacity-90 transition">
                    Register
                </button>

                {{-- Login link --}}
                <p class="text-center text-sm text-gray-500 mt-6">
                    Already registered?
                    <a href="{{ route('login') }}"
                        class="text-green-600 font-semibold hover:underline">
                        Login now
                    </a>
                </p>

            </form>
        </div>
    </div>
</x-guest-layout>