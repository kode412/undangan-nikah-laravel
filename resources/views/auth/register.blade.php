<x-guest-layout>
    <div class="space-y-6">
        <div class="text-center space-y-2">
            <h1 class="text-3xl font-serif font-bold">Gabung Sekarang</h1>
            <p class="text-sm text-zinc-500">Mulai buat undangan digital pertama Anda secara gratis.</p>
        </div>

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            <!-- Name -->
            <div class="space-y-1">
                <label class="text-[10px] font-black uppercase text-zinc-400 tracking-widest ml-1">Nama Lengkap</label>
                <input id="name" type="text" name="name" :value="old('name')" required autofocus autocomplete="name"
                    class="w-full px-5 py-3.5 bg-zinc-50 border-zinc-100 rounded-2xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all shadow-sm"
                    placeholder="Nama Anda">
                <x-input-error :messages="$errors->get('name')" class="mt-1" />
            </div>

            <!-- Email Address -->
            <div class="space-y-1">
                <label class="text-[10px] font-black uppercase text-zinc-400 tracking-widest ml-1">Email Address</label>
                <input id="email" type="email" name="email" :value="old('email')" required autocomplete="username"
                    class="w-full px-5 py-3.5 bg-zinc-50 border-zinc-100 rounded-2xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all shadow-sm"
                    placeholder="nama@email.com">
                <x-input-error :messages="$errors->get('email')" class="mt-1" />
            </div>

            <!-- Password -->
            <div class="space-y-1">
                <label class="text-[10px] font-black uppercase text-zinc-400 tracking-widest ml-1">Password</label>
                <input id="password" type="password" name="password" required autocomplete="new-password"
                    class="w-full px-5 py-3.5 bg-zinc-50 border-zinc-100 rounded-2xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all shadow-sm"
                    placeholder="••••••••">
                <x-input-error :messages="$errors->get('password')" class="mt-1" />
            </div>

            <!-- Confirm Password -->
            <div class="space-y-1">
                <label class="text-[10px] font-black uppercase text-zinc-400 tracking-widest ml-1">Konfirmasi Password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                    class="w-full px-5 py-3.5 bg-zinc-50 border-zinc-100 rounded-2xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all shadow-sm"
                    placeholder="••••••••">
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
            </div>

            <div class="pt-4">
                <button type="submit" class="w-full py-4 bg-zinc-900 text-white font-bold rounded-2xl shadow-xl hover:bg-zinc-800 transition-all transform hover:-translate-y-1 active:scale-95 flex items-center justify-center gap-2">
                    Daftar Akun
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                </button>
            </div>
        </form>

        <div class="pt-6 border-t border-zinc-100 text-center">
            <p class="text-xs text-zinc-500 font-medium">Sudah punya akun? <a href="{{ route('login') }}" class="text-indigo-600 font-bold hover:underline">Masuk di sini</a></p>
        </div>
    </div>
</x-guest-layout>
