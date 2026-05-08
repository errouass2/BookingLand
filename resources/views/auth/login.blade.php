<x-guest-layout>
    {{-- ✅ Plus de min-h-screen ici, c'est géré par guest.blade.php --}}
    <div class="w-full max-w-md bg-white rounded-2xl shadow-xl overflow-hidden">

        {{-- Header vert --}}
        <div style="background: linear-gradient(135deg, #16a34a, #4ade80)" 
             class="px-8 py-8 text-center">
            <h2 class="text-3xl font-bold text-white">Login Form</h2>
        </div>

        {{-- Body --}}
        <div class="px-8 py-8">

            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}">
                @csrf

                {{-- Email --}}
                <div class="mb-4">
                    <input
                        id="email" type="email" name="email"
                        value="{{ old('email') }}"
                        placeholder="Email Address"
                        required autofocus
                        class="w-full px-5 py-3 rounded-full border border-gray-200 bg-gray-50 focus:outline-none focus:ring-2 focus:ring-green-400 text-gray-700 placeholder-gray-400"
                    />
                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-sm text-red-500" />
                </div>

                {{-- Password --}}
                <div class="mb-4">
                    <input
                        id="password" type="password" name="password"
                        placeholder="Password"
                        required
                        class="w-full px-5 py-3 rounded-full border border-gray-200 bg-gray-50 focus:outline-none focus:ring-2 focus:ring-green-400 text-gray-700 placeholder-gray-400"
                    />
                    <x-input-error :messages="$errors->get('password')" class="mt-2 text-sm text-red-500" />
                </div>

                {{-- Remember me + Forgot --}}
                <div class="flex items-center justify-between mb-6">
                    <label class="flex items-center gap-2 text-sm text-gray-600">
                        <input type="checkbox" name="remember"
                            class="rounded border-gray-300 text-green-600 focus:ring-green-500" />
                        Remember me
                    </label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}"
                            class="text-sm text-green-600 hover:text-green-800 font-medium">
                            Forgot password?
                        </a>
                    @endif
                </div>

                {{-- Bouton Login --}}
                <button type="submit"
                    style="background: linear-gradient(135deg, #16a34a, #4ade80)"
                    class="w-full py-3 rounded-full text-white font-bold text-lg hover:opacity-90 transition">
                    Login
                </button>

                {{-- Signup --}}
                <p class="text-center text-sm text-gray-500 mt-6">
                    Not a member?
                    <a href="{{ route('register') }}"
                        class="text-green-600 font-semibold hover:underline">
                        Signup now
                    </a>
                </p>

            </form>
        </div>
    </div>
</x-guest-layout>