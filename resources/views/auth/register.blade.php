<x-guest-layout>
    <div class="mb-6">
        <h1 class="text-xl font-extrabold text-stone-900">Daftar Pembeli Baru</h1>
        <p class="text-xs text-stone-500 mt-1">Isi nama, NIM, dan email aktif kampus untuk mulai belanja mandiri.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <div>
            <label for="name" class="block text-xs font-bold text-stone-700 mb-1.5">Nama Lengkap</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                   placeholder="Contoh: Budi Santoso"
                   class="w-full px-4 py-2.5 text-sm rounded-xl border-stone-200 focus:border-amber-500 focus:ring-amber-500">
            <x-input-error :messages="$errors->get('name')" class="mt-1.5" />
        </div>

        <div>
            <label for="nim" class="block text-xs font-bold text-stone-700 mb-1.5">NIM (Nomor Induk Mahasiswa)</label>
            <input id="nim" type="text" name="nim" value="{{ old('nim') }}" required autocomplete="off"
                   placeholder="Contoh: 230101001"
                   class="w-full px-4 py-2.5 text-sm rounded-xl border-stone-200 focus:border-amber-500 focus:ring-amber-500">
            <x-input-error :messages="$errors->get('nim')" class="mt-1.5" />
        </div>

        <div>
            <label for="email" class="block text-xs font-bold text-stone-700 mb-1.5">Email Resmi Kampus</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                   placeholder="nama.mahasiswa.tik25@stu.pnj.ac.id"
                   class="w-full px-4 py-2.5 text-sm rounded-xl border-stone-200 focus:border-amber-500 focus:ring-amber-500">
            <p class="text-[11px] text-stone-400 mt-1">Wajib menggunakan email resmi berakhiran <strong>@stu.pnj.ac.id</strong>.</p>
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <div>
            <label for="password" class="block text-xs font-bold text-stone-700 mb-1.5">Password</label>
            <input id="password" type="password" name="password" required autocomplete="new-password"
                   placeholder="Minimal 8 karakter"
                   class="w-full px-4 py-2.5 text-sm rounded-xl border-stone-200 focus:border-amber-500 focus:ring-amber-500">
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        <div>
            <label for="password_confirmation" class="block text-xs font-bold text-stone-700 mb-1.5">Konfirmasi Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                   placeholder="Ketik ulang password"
                   class="w-full px-4 py-2.5 text-sm rounded-xl border-stone-200 focus:border-amber-500 focus:ring-amber-500">
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1.5" />
        </div>

        <button type="submit"
                class="w-full py-3 px-4 rounded-xl bg-gradient-to-r from-amber-500 to-orange-600 text-white font-bold text-sm hover:from-amber-600 hover:to-orange-700 shadow-md shadow-amber-500/25 transition">
            Daftar Akun BinsVent
        </button>

        <p class="text-center text-xs text-stone-500 pt-2">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="font-bold text-amber-600 hover:text-amber-700">Masuk di sini</a>
        </p>
    </form>
</x-guest-layout>