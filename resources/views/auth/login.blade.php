<x-guest-layout>
    <div class="mb-6">
        <h1 class="text-xl font-extrabold text-stone-900">Masuk ke Akunmu</h1>
        <p class="text-xs text-stone-500 mt-1">Gunakan email yang sudah terdaftar di BinsVent.</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="block text-xs font-bold text-stone-700 mb-1.5">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                   placeholder="nama@email.com"
                   class="w-full px-4 py-2.5 text-sm rounded-xl border-stone-200 focus:border-amber-500 focus:ring-amber-500">
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <div>
            <div class="flex items-center justify-between mb-1.5">
                <label for="password" class="block text-xs font-bold text-stone-700">Password</label>
                @if (Route::has('password.request'))
                    <a class="text-xs font-semibold text-amber-600 hover:text-amber-700" href="{{ route('password.request') }}">
                        Lupa password?
                    </a>
                @endif
            </div>
            <input id="password" type="password" name="password" required autocomplete="current-password"
                   placeholder="Masukkan password"
                   class="w-full px-4 py-2.5 text-sm rounded-xl border-stone-200 focus:border-amber-500 focus:ring-amber-500">
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        <label for="remember_me" class="inline-flex items-center gap-2 cursor-pointer">
            <input id="remember_me" type="checkbox" name="remember"
                   class="rounded border-stone-300 text-amber-600 focus:ring-amber-500">
            <span class="text-xs text-stone-600">Ingat saya di perangkat ini</span>
        </label>

        <button type="submit"
                class="w-full py-3 px-4 rounded-xl bg-gradient-to-r from-amber-500 to-orange-600 text-white font-bold text-sm hover:from-amber-600 hover:to-orange-700 shadow-md shadow-amber-500/25 transition">
            Masuk Sekarang
        </button>

        <p class="text-center text-xs text-stone-500 pt-2">
            Belum punya akun pembeli?
            <a href="{{ route('register') }}" class="font-bold text-amber-600 hover:text-amber-700">Daftar di sini</a>
        </p>
    </form>
</x-guest-layout>