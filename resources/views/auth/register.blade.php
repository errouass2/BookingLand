<x-guest-layout>
    <div class="w-full max-w-md bg-white rounded-2xl shadow-xl overflow-hidden">

        {{-- Header vert --}}
        <div style="background: linear-gradient(135deg, #16a34a, #4ade80)"
             class="px-8 py-8 text-center">
            <h2 class="text-3xl font-bold text-white">Register Form</h2>
        </div>

        {{-- Body --}}
        <div class="px-8 py-8">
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