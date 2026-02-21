<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mehnikah - Undangan Website Digital Modern & Elegan</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

    @vite(['resources/css/landing.css', 'resources/js/app.js'])
    
    <style>
        body { font-family: 'Inter', sans-serif; }
        h1, h2, h3, h4, .font-display { font-family: 'Outfit', sans-serif; }
    </style>
</head>
<body class="bg-white text-zinc-900 antialiased selection:bg-indigo-500 selection:text-white">

    <!-- Header / Navbar -->
    <header class="fixed top-0 w-full z-50 transition-all duration-300 bg-white/80 backdrop-blur-lg border-b border-zinc-100" id="navbar">
        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
            <a href="/" class="text-2xl font-black tracking-tighter text-zinc-900">Mehnikah</a>
            
            <nav class="hidden md:flex items-center gap-8">
                <a href="#features" class="text-sm font-medium hover:text-indigo-500 transition-colors">Fitur</a>
                <a href="#templates" class="text-sm font-medium hover:text-indigo-500 transition-colors">Tema</a>
                <a href="#pricing" class="text-sm font-medium hover:text-indigo-500 transition-colors">Harga</a>
            </nav>

            <div class="flex items-center gap-4">
                @auth
                    <a href="{{ route('admin.dashboard') }}" class="text-sm font-black text-indigo-600 uppercase tracking-widest">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-bold text-zinc-500 hover:text-indigo-600 transition-colors">Masuk</a>
                    <a href="{{ route('register') }}" class="px-6 py-3 bg-zinc-900 text-white text-sm font-bold rounded-2xl hover:scale-105 transition-transform active:scale-95 shadow-xl shadow-zinc-200">Mulai Sekarang</a>
                @endauth
            </div>
        </div>
    </header>

    <main>
        <!-- Hero Section -->
        <section class="relative pt-32 pb-20 md:pt-48 md:pb-32 overflow-hidden">
            <!-- Background Decorative Elements -->
            <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full max-w-7xl h-full -z-10 pointer-events-none">
                <div class="absolute top-20 left-0 w-72 h-72 bg-indigo-500/20 rounded-full blur-[120px]"></div>
                <div class="absolute bottom-0 right-0 w-96 h-96 bg-purple-500/20 rounded-full blur-[120px]"></div>
            </div>

            <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-12 items-center">
                <div class="space-y-8 text-center md:text-left">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-indigo-500/10 border border-indigo-500/20 text-indigo-600 dark:text-indigo-400 text-xs font-bold uppercase tracking-wider">
                        ✨ #1 Digital Invitation Platform
                    </div>
                    <h1 class="text-5xl md:text-8xl font-black leading-[0.9] tracking-tight text-zinc-900">
                        Undangan Digital <br>
                        <span class="text-indigo-600 underline decoration-indigo-200 underline-offset-8">Naik Kelas.</span>
                    </h1>
                    <p class="text-lg md:text-xl text-zinc-500 max-w-xl mx-auto md:mx-0 font-medium leading-relaxed">
                        Buat momen spesialmu lebih berkesan dengan undangan website modern, interaktif, dan mudah dibagikan. Hanya dalam hitungan menit.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center md:justify-start">
                        <a href="{{ route('register') }}" class="btn-primary flex items-center justify-center gap-2 shadow-2xl">
                            Buat Undangan Gratis
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </a>
                        <a href="#templates" class="btn-secondary flex items-center justify-center gap-2">
                            Lihat Katalog Tema
                        </a>
                    </div>
                    <div class="flex items-center justify-center md:justify-start gap-4 text-sm text-zinc-500">
                        <div class="flex -space-x-2">
                            <img src="https://ui-avatars.com/api/?name=A&background=random" class="w-8 h-8 rounded-full border-2 border-white dark:border-zinc-950" alt="Avatar">
                            <img src="https://ui-avatars.com/api/?name=B&background=random" class="w-8 h-8 rounded-full border-2 border-white dark:border-zinc-950" alt="Avatar">
                            <img src="https://ui-avatars.com/api/?name=C&background=random" class="w-8 h-8 rounded-full border-2 border-white dark:border-zinc-950" alt="Avatar">
                        </div>
                        <span>Bergabung dengan 1,200+ pasangan bahagia</span>
                    </div>
                </div>

                <div class="relative group">
                    <div class="absolute -inset-10 bg-indigo-500/10 rounded-full blur-[100px] group-hover:bg-indigo-500/20 transition-all"></div>
                    <div class="relative bg-white p-4 rounded-[2.5rem] shadow-2xl shadow-indigo-500/10 border border-zinc-100 animate-float translate-y-0 group-hover:-translate-y-4 transition-transform duration-700">
                        <img src="https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&q=80&w=1200" alt="Wedding Showcase" class="w-full h-auto rounded-[2rem]">
                        <div class="absolute bottom-10 left-10 right-10 p-8 glass-card rounded-[2rem]">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-[10px] font-black text-indigo-500 uppercase tracking-[0.2em] mb-1">Tema Terpopuler</p>
                                    <h3 class="text-2xl font-black text-zinc-900">Luxury Floral White</h3>
                                </div>
                                <div class="w-12 h-12 rounded-2xl bg-zinc-900 text-white flex items-center justify-center shadow-xl">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Features Section -->
        <section id="features" class="py-32 bg-white">
            <div class="max-w-7xl mx-auto px-6 text-center space-y-4 mb-24">
                <h2 class="text-indigo-600 font-black uppercase tracking-[0.3em] text-[10px]">Fitur Unggulan</h2>
                <h3 class="text-4xl md:text-6xl font-black text-zinc-900 tracking-tight">Semua yang Anda Butuhkan</h3>
                <p class="text-zinc-500 max-w-2xl mx-auto font-medium">Fitur lengkap untuk memudahkan tamu dan memeriahkan hari pernikahanmu.</p>
            </div>

            <div class="max-w-7xl mx-auto px-6 grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @php
                    $features = [
                        ['icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z', 'title' => 'Countdown Timer', 'desc' => 'Tampilan hitung mundur real-time menuju hari H acara.'],
                        ['icon' => 'M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z', 'title' => 'Navigasi Maps', 'desc' => 'Tamu lebih mudah menemukan lokasi akad dan resepsi.'],
                        ['icon' => 'M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z M15 13a3 3 0 11-6 0 3 3 0 016 0z', 'title' => 'Galeri Foto & Video', 'desc' => 'Share momen pre-wedding terbaikmu dalam grid yang rapi.'],
                        ['icon' => 'M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z', 'title' => 'Buku Tamu (RSVP)', 'desc' => 'Kelola konfirmasi kehadiran dan ucapan dari tamu terdata.'],
                        ['icon' => 'M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3', 'title' => 'Musik Auto-play', 'desc' => 'Backsound musik romantis yang langsung memutar saat dibuka.'],
                        ['icon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z', 'title' => 'Wedding Gifts', 'desc' => 'Kirim kado digital via rekening atau e-wallet lebih mudah.'],
                    ];
                @endphp

                @foreach($features as $f)
                    <div class="p-10 bg-white rounded-[2.5rem] border border-zinc-100 hover:border-indigo-100 shadow-sm hover:shadow-2xl hover:shadow-indigo-500/5 transition-all duration-500 group">
                        <div class="w-16 h-16 bg-zinc-50 text-zinc-900 rounded-2xl flex items-center justify-center mb-8 group-hover:bg-indigo-600 group-hover:text-white transition-all">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $f['icon'] }}" />
                            </svg>
                        </div>
                        <h4 class="text-2xl font-black mb-4 text-zinc-900">{{ $f['title'] }}</h4>
                        <p class="text-zinc-500 text-sm leading-relaxed font-medium">{{ $f['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- Templates Section -->
        <section id="templates" class="py-32 bg-white">
            <div class="max-w-7xl mx-auto px-6 text-center space-y-4 mb-24">
                <h2 class="text-indigo-600 font-black uppercase tracking-[0.3em] text-[10px]">Katalog Tema</h2>
                <h3 class="text-4xl md:text-6xl font-black text-zinc-900 tracking-tight">Desain Eksklusif</h3>
                <p class="text-zinc-500 max-w-2xl mx-auto font-medium">Pilih dari koleksi tema modern yang dirancang khusus oleh desainer profesional.</p>
            </div>

        <div class="max-w-7xl mx-auto px-6 grid sm:grid-cols-2 lg:grid-cols-3 gap-10">
                @foreach($templates as $t)
                    <div class="group relative bg-white rounded-[3rem] overflow-hidden shadow-sm hover:shadow-2xl transition-all duration-700 border border-zinc-100">
                        <div class="aspect-[4/5] overflow-hidden relative">
                            <img src="{{ $t->preview_url ?? 'https://placehold.co/800x1000/f4f4f5/6366f1?text='.$t->name }}" alt="{{ $t->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-[2s]">
                            <div class="absolute inset-x-0 bottom-0 p-8 glass-card rounded-t-[3rem] translate-y-full group-hover:translate-y-0 transition-transform duration-500">
                                <a href="{{ route('register') }}" class="w-full py-4 bg-zinc-900 text-white font-black rounded-2xl text-center shadow-xl block text-sm tracking-widest">Gunakan Tema</a>
                            </div>
                        </div>
                        <div class="p-10">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h4 class="text-2xl font-black text-zinc-900 leading-tight">{{ $t->name }}</h4>
                                    <p class="text-xs font-black text-zinc-400 uppercase tracking-widest mt-1">{{ $t->category ?? 'Premium' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-16 text-center">
                <a href="{{ route('register') }}" class="inline-flex items-center gap-2 text-indigo-600 font-bold hover:underline">
                    Lihat Semua Tema
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
            </div>
        </section>

        <!-- Pricing Section -->
        <section id="pricing" class="py-32 bg-zinc-50">
            <div class="max-w-7xl mx-auto px-6 text-center space-y-4 mb-24">
                <h2 class="text-indigo-600 font-black uppercase tracking-[0.3em] text-[10px]">Pilihan Paket</h2>
                <h3 class="text-4xl md:text-6xl font-black text-zinc-900 tracking-tight">Pilih Sesuai Kebutuhanmu</h3>
                <p class="text-zinc-500 max-w-2xl mx-auto font-medium">Investasi terbaik untuk kenangan seumur hidup.</p>
            </div>

            <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-3 gap-10">
                @foreach($packages as $p)
                    <div class="relative bg-white p-12 rounded-[3.5rem] border border-zinc-100 flex flex-col hover:shadow-2xl transition-all duration-500 {{ $loop->index == 1 ? 'md:-translate-y-8 ring-4 ring-indigo-500/10 shadow-indigo-500/20 shadow-2xl scale-105 z-10' : '' }}">
                        @if($loop->index == 1)
                            <div class="absolute -top-6 left-1/2 -translate-x-1/2 px-6 py-2 bg-indigo-600 text-white text-[10px] font-black uppercase tracking-widest rounded-full shadow-xl">Rekomendasi</div>
                        @endif
                        
                        <div class="mb-10">
                            <h4 class="text-2xl font-black mb-4 text-zinc-900">{{ $p->name }}</h4>
                            <div class="flex items-baseline gap-1">
                                <span class="text-5xl font-black text-zinc-900 tracking-tighter">Rp{{ number_format($p->price/1000, 0) }}k</span>
                                <span class="text-zinc-400 font-bold text-xs uppercase tracking-widest">/ paket</span>
                            </div>
                            <p class="text-[10px] font-black text-zinc-400 uppercase tracking-widest mt-4">Aktif {{ $p->active_days }} Hari</p>
                        </div>

                        <ul class="space-y-4 mb-10 flex-1">
                            <li class="flex items-center gap-3 text-sm">
                                <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                <span>{{ $p->invitation_quota }} Undangan</span>
                            </li>
                            @foreach($p->features as $feat)
                                <li class="flex items-center gap-3 text-sm">
                                    <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                    <span>{{ $feat }}</span>
                                </li>
                            @endforeach
                            <li class="flex items-center gap-3 text-sm">
                                <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                <span>Export RSVP (Excel/PDF)</span>
                            </li>
                        </ul>

                        <a href="{{ route('register') }}" class="w-full py-4 rounded-2xl font-black transition-all text-center bg-zinc-100 text-zinc-900 hover:bg-zinc-200">
                            Pilih Paket
                        </a>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- CTA Section -->
        <section class="py-24 px-6">
            <div class="max-w-5xl mx-auto glass-card rounded-[3rem] p-12 md:p-20 text-center relative overflow-hidden">
                <div class="absolute -top-24 -left-24 w-64 h-64 bg-indigo-500/10 rounded-full blur-3xl"></div>
                <div class="absolute -bottom-24 -right-24 w-64 h-64 bg-purple-500/10 rounded-full blur-3xl"></div>
                
                <h3 class="text-4xl md:text-6xl font-bold mb-8 leading-tight">Siap Untuk Membuat Undangan Impianmu?</h3>
                <p class="text-zinc-500 dark:text-zinc-400 mb-12 max-w-xl mx-auto text-lg underline underline-offset-8 decoration-indigo-500/30">Coba gratis sekarang, bayar nanti setelah kamu puas dengan hasilnya.</p>
                <div class="flex flex-col sm:flex-row gap-6 justify-center">
                    <a href="{{ route('register') }}" class="btn-primary">Mulai Sekarang</a>
                    <a href="https://wa.me/yournumber" class="btn-secondary flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                        Hubungi via WhatsApp
                    </a>
                </div>
            </div>
        </section>
    </main>

    <footer class="py-24 bg-white border-t border-zinc-100">
        <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-4 gap-16">
            <div class="md:col-span-2">
                <a href="/" class="text-3xl font-black tracking-tighter text-zinc-900">Mehnikah.</a>
                <p class="text-zinc-400 mt-6 max-w-sm leading-relaxed font-medium">Platform undangan digital #1 yang membantu ribuan pasangan mewujudkan momen spesial mereka dengan elegan dan modern.</p>
            </div>
            <div>
                <h4 class="text-xs font-black uppercase tracking-widest text-zinc-900 mb-6">Menu</h4>
                <ul class="space-y-4 text-sm font-bold text-zinc-500">
                    <li><a href="#features" class="hover:text-indigo-600 transition-colors">Fitur</a></li>
                    <li><a href="#templates" class="hover:text-indigo-600 transition-colors">Tema</a></li>
                    <li><a href="#pricing" class="hover:text-indigo-600 transition-colors">Paket & Harga</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-xs font-black uppercase tracking-widest text-zinc-900 mb-6">Support</h4>
                <ul class="space-y-4 text-sm font-bold text-zinc-500">
                    <li><a href="#" class="hover:text-indigo-600 transition-colors">Pusat Bantuan</a></li>
                    <li><a href="#" class="hover:text-indigo-600 transition-colors">Kontak Kami</a></li>
                    <li><a href="https://wa.me/yournumber" class="hover:text-emerald-600 transition-colors flex items-center gap-2">WhatsApp</a></li>
                </ul>
            </div>
        </div>
        <div class="max-w-7xl mx-auto px-6 mt-24 pt-12 border-t border-zinc-50 flex flex-col md:flex-row justify-between items-center gap-6">
            <p class="text-[10px] font-black uppercase tracking-widest text-zinc-400">&copy; 2026 Mehnikah Platform. All rights reserved.</p>
            <div class="flex gap-8 text-[10px] font-black uppercase tracking-widest text-zinc-400">
                <a href="#" class="hover:text-zinc-900 transition-colors">Terms</a>
                <a href="#" class="hover:text-zinc-900 transition-colors">Privacy</a>
            </div>
        </div>
    </footer>

    <script>
        const navbar = document.getElementById('navbar');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                navbar.classList.add('bg-white/95', 'shadow-xl', 'shadow-zinc-900/5', 'py-3');
                navbar.classList.remove('bg-white/80', 'py-4');
            } else {
                navbar.classList.remove('bg-white/95', 'shadow-xl', 'shadow-zinc-900/5', 'py-3');
                navbar.classList.add('bg-white/80', 'py-4');
            }
        });
    </script>
</body>
</html>
