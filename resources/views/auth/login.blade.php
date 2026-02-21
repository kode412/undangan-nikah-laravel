<x-guest-layout>
    <div class="space-y-6">
        <div class="text-center space-y-2">
            <h1 class="text-3xl font-serif font-bold">Selamat Datang</h1>
            <p class="text-sm text-zinc-500">Silakan masuk untuk mengelola undangan Anda.</p>
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            <!-- Email Address -->
            <div class="space-y-1">
                <label class="text-[10px] font-black uppercase text-zinc-400 tracking-widest ml-1">Email Address</label>
                <input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" 
                    class="w-full px-5 py-4 bg-zinc-50 border-zinc-100 rounded-2xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all shadow-sm"
                    placeholder="nama@email.com">
                <x-input-error :messages="$errors->get('email')" class="mt-1" />
            </div>

            <!-- Password -->
            <div class="space-y-1">
                <div class="flex justify-between items-center px-1">
                    <label class="text-[10px] font-black uppercase text-zinc-400 tracking-widest">Password</label>
                    @if (Route::has('password.request'))
                        <a class="text-[10px] font-bold text-indigo-600 hover:text-indigo-700 underline underline-offset-4" href="{{ route('password.request') }}">
                            Lupa Password?
                        </a>
                    @endif
                </div>
                <input id="password" type="password" name="password" required autocomplete="current-password"
                    class="w-full px-5 py-4 bg-zinc-50 border-zinc-100 rounded-2xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all shadow-sm"
                    placeholder="••••••••">
                <x-input-error :messages="$errors->get('password')" class="mt-1" />
            </div>

            <!-- Remember Me -->
            <div class="flex items-center ml-1">
                <label for="remember_me" class="inline-flex items-center cursor-pointer group">
                    <input id="remember_me" type="checkbox" class="w-5 h-5 rounded-lg border-zinc-200 text-indigo-600 shadow-sm focus:ring-indigo-500 transition-all" name="remember">
                    <span class="ms-3 text-xs font-bold text-zinc-500 group-hover:text-zinc-700 transition-colors uppercase tracking-wider">Ingat Saya</span>
                </label>
            </div>

            <div class="pt-4">
                <button type="submit" class="w-full py-4 bg-zinc-900 text-white font-bold rounded-2xl shadow-xl hover:bg-zinc-800 transition-all transform hover:-translate-y-1 active:scale-95 flex items-center justify-center gap-2">
                    Masuk Sekarang
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </button>
            </div>
        </form>

        <div class="pt-6 border-t border-zinc-100 text-center">
            <p class="text-xs text-zinc-500 font-medium">Belum punya akun? <a href="{{ route('register') }}" class="text-indigo-600 font-bold hover:underline">Daftar Gratis</a></p>
        </div>
    </div>
</x-guest-layout>
