<x-guest-layout>
    <div class="w-full max-w-md bg-white rounded-2xl shadow-xl overflow-hidden">

        {{-- Header vert --}}
        <div style="background: linear-gradient(135deg, #16a34a, #4ade80)"
             class="px-8 py-8 text-center">
            <h2 class="text-3xl font-bold text-white">Forgot Password</h2>
        </div>

        {{-- Body --}}
        <div class="px-8 py-8">

            <p class="text-sm text-gray-500 text-center mb-6">
                No problem ! Enter your email and we will send you a reset link.
            </p>

            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('password.email') }}">
                @csrf

                {{-- Email --}}
                <div class="mb-6">
                    <input id="email" type="email" name="email"
                        value="{{ old('email') }}"
                        placeholder="Email Address"
                        required autofocus
                        class="w-full px-5 py-3 rounded-full border border-gray-200 bg-gray-50 focus:outline-none focus:ring-2 focus:ring-green-400 text-gray-700 placeholder-gray-400" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-sm text-red-500" />
                </div>

                {{-- Bouton --}}
                <button type="submit"
                    style="background: linear-gradient(135deg, #16a34a, #4ade80)"
                    class="w-full py-3 rounded-full text-white font-bold text-lg hover:opacity-90 transition">
                    Send Reset Link
                </button>

                {{-- Retour login --}}
                <p class="text-center text-sm text-gray-500 mt-6">
                    Remember your password?
                    <a href="{{ route('login') }}"
                        class="text-green-600 font-semibold hover:underline">
                        Login now
                    </a>
                </p>

            </form>
        </div>
    </div>
</x-guest-layout>