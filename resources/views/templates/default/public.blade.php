<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Undangan Pernikahan - {{ $invitation->title }}</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Montserrat:wght@300;400;500;600&family=Great+Vibes&display=swap" rel="stylesheet">
    
    <!-- Scripts & Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />

    <style>
        body { font-family: 'Montserrat', sans-serif; overflow-x: hidden; }
        .font-serif { font-family: 'Playfair Display', serif; }
        .font-accent { font-family: 'Great Vibes', cursive; }
        
        .bg-luxury {
            background-color: #fcfbf7;
            background-image: url("https://www.transparenttextures.com/patterns/natural-paper.png");
        }
        
        .section-padding { @apply py-20 px-6; }
        
        .floral-decoration {
            @apply absolute pointer-events-none -z-10 opacity-40;
        }

        @keyframes float {
            0% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-10px) rotate(2deg); }
            100% { transform: translateY(0px) rotate(0deg); }
        }

        .animate-float { animation: float 6s ease-in-out infinite; }
        
        .glass-dark {
            @apply bg-zinc-900/80 backdrop-blur-md border border-white/10;
        }
    </style>
</head>
<body class="bg-luxury text-zinc-900 selection:bg-rose-200" x-data="{ open: false }">

    <!-- Opener / Cover -->
    <div x-show="!open" x-transition.opacity.duration.800ms class="fixed inset-0 z-[100] flex items-center justify-center bg-zinc-900 text-white overflow-hidden">
        <div class="absolute inset-0 opacity-40">
            <img src="https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&q=80&w=2000" alt="Cover Image" class="w-full h-full object-cover grayscale">
        </div>
        <div class="relative z-10 text-center space-y-8 px-6" data-aos="zoom-in">
            <p class="text-xs uppercase font-bold tracking-[0.3em] text-rose-300">Wedding Invitation</p>
            <h1 class="text-6xl md:text-8xl font-accent">{{ $invitation->title }}</h1>
            <div class="space-y-4">
                <p class="text-sm italic opacity-80">Kepada Yth. Bapak/Ibu/Saudara/i</p>
                <h2 class="text-3xl font-serif font-bold">{{ $guestName ?? 'Tamu Undangan' }}</h2>
            </div>
            <button @click="open = true" class="px-10 py-4 bg-rose-400 text-white font-bold rounded-full shadow-2xl hover:bg-rose-500 transition-all transform active:scale-95 flex items-center gap-3 mx-auto">
                <svg class="w-5 h-5 animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 19v-8.93a2 2 0 01.89-1.664l7-4.666a2 2 0 012.22 0l7 4.666A2 2 0 0121 10.07V19M3 19a2 2 0 002 2h14a2 2 0 002-2M3 19l6.75-4.5M21 19l-6.75-4.5M3 10l6.75 4.5M21 10l-6.75 4.5m0 0l-1.14.76a2 2 0 01-2.22 0l-1.14-.76" /></svg>
                Buka Undangan
            </button>
        </div>
    </div>

    <!-- Main Content -->
    <main x-show="open" class="animate-in fade-in duration-1000">
        
        <!-- Hero Section -->
        <section class="min-h-screen relative flex items-center justify-center text-center px-6 overflow-hidden">
            <div class="floral-decoration top-0 left-0 w-64 md:w-96">
                <img src="https://png.pngtree.com/png-vector/20220623/ourmid/pngtree-vintage-luxury-floral-frame-border-corner-wedding-decoration-png-image_5323565.png" class="w-full h-auto">
            </div>
            <div class="floral-decoration bottom-0 right-0 w-64 md:w-96 rotate-180">
                <img src="https://png.pngtree.com/png-vector/20220623/ourmid/pngtree-vintage-luxury-floral-frame-border-corner-wedding-decoration-png-image_5323565.png" class="w-full h-auto">
            </div>
            
            <div class="space-y-12" data-aos="fade-up">
                <div class="inline-block px-12 py-14 border-4 border-rose-100 rounded-full animate-float relative">
                    <h2 class="text-4xl md:text-5xl font-accent leading-tight text-rose-400 mb-2">The Wedding of</h2>
                    <h1 class="text-6xl md:text-8xl font-serif font-bold uppercase tracking-widest text-zinc-900">{{ $invitation->title }}</h1>
                    <div class="mt-8 flex items-center justify-center gap-4">
                        <div class="h-px w-12 bg-zinc-300"></div>
                        <p class="text-sm font-bold text-zinc-500 uppercase tracking-widest">{{ optional($invitation->event_date)->format('d . m . Y') ?? '-- . -- . ----' }}</p>
                        <div class="h-px w-12 bg-zinc-300"></div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Quotes Section -->
        <section class="section-padding bg-zinc-50 overflow-hidden">
            <div class="max-w-3xl mx-auto text-center space-y-8" data-aos="zoom-in">
                <div class="w-12 h-12 bg-rose-100 text-rose-500 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z" /></svg>
                </div>
                <p class="text-lg md:text-2xl font-serif italic text-zinc-700 leading-relaxed">
                    "Dan di antara tanda-tanda kekuasaan-Nya ialah Dia menciptakan untukmu isteri-isteri dari jenismu sendiri, supaya kamu cenderung dan merasa tenteram kepadanya, dan dijadikan-Nya diantaramu rasa kasih dan sayang."
                </p>
                <p class="font-bold text-sm uppercase tracking-widest text-zinc-400">— Ar-Rum: 21</p>
            </div>
        </section>

        <!-- Mempelai Section -->
        <section class="section-padding relative overflow-hidden">
            @php($pria = $invitation->summary_counts['pria'] ?? [])
            @php($wanita = $invitation->summary_counts['wanita'] ?? [])
            
            <div class="max-w-5xl mx-auto grid md:grid-cols-2 gap-16 items-center">
                <!-- Pria -->
                <div class="text-center space-y-6" data-aos="fade-right">
                    <div class="relative inline-block group">
                        <div class="absolute inset-0 bg-rose-200 rounded-[3rem] rotate-6 group-hover:rotate-0 transition-transform"></div>
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($pria['nama'] ?? 'P') }}&background=rose&color=fff&size=512" alt="Pria" class="relative z-10 w-64 h-80 object-cover rounded-[3rem] shadow-xl border-4 border-white">
                    </div>
                    <div class="space-y-2">
                        <h3 class="text-4xl font-accent text-rose-400">{{ $pria['nama'] ?? 'Mempelai Pria' }}</h3>
                        <p class="text-sm font-black uppercase text-zinc-400">Putra dari Pasangan</p>
                        <p class="text-zinc-600 font-medium">Bpk. {{ $pria['ayah'] ?? '-' }} & Ibu {{ $pria['ibu'] ?? '-' }}</p>
                    </div>
                </div>

                <!-- Wanita -->
                <div class="text-center space-y-6 md:mt-24" data-aos="fade-left">
                    <div class="relative inline-block group">
                        <div class="absolute inset-0 bg-rose-200 rounded-[3rem] -rotate-6 group-hover:rotate-0 transition-transform"></div>
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($wanita['nama'] ?? 'W') }}&background=rose&color=fff&size=512" alt="Wanita" class="relative z-10 w-64 h-80 object-cover rounded-[3rem] shadow-xl border-4 border-white">
                    </div>
                    <div class="space-y-2">
                        <h3 class="text-4xl font-accent text-rose-400">{{ $wanita['nama'] ?? 'Mempelai Wanita' }}</h3>
                        <p class="text-sm font-black uppercase text-zinc-400">Putri dari Pasangan</p>
                        <p class="text-zinc-600 font-medium">Bpk. {{ $wanita['ayah'] ?? '-' }} & Ibu {{ $wanita['ibu'] ?? '-' }}</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Acara Section -->
        <section class="section-padding bg-zinc-900 text-white relative overflow-hidden">
            <div class="absolute inset-0 opacity-10 grayscale">
                <img src="https://images.unsplash.com/photo-1511285560929-80b456fea0bc?auto=format&fit=crop&q=80&w=2000" class="w-full h-full object-cover">
            </div>
            
            <div class="max-w-7xl mx-auto relative z-10">
                <div class="text-center mb-16 space-y-4" data-aos="fade-up">
                    <p class="text-xs font-bold uppercase tracking-[0.4em] text-rose-300">Save the Date</p>
                    <h2 class="text-5xl font-serif font-bold italic">Agenda Acara</h2>
                </div>

                <div class="grid md:grid-cols-2 gap-12">
                    @forelse($invitation->events as $event)
                        <div class="glass-dark p-12 rounded-[3rem] space-y-6 text-center" data-aos="zoom-in">
                            <h3 class="text-3xl font-accent text-rose-300">{{ $event->type }}</h3>
                            <div class="space-y-2">
                                <p class="text-2xl font-serif font-bold">{{ $event->date->format('l, d F Y') }}</p>
                                <p class="text-lg opacity-80">{{ $event->start_time }} - {{ $event->end_time ?? 'Selesai' }}</p>
                            </div>
                            <div class="space-y-1">
                                <p class="font-bold text-rose-200">{{ $event->location_name }}</p>
                                <p class="text-sm opacity-60 leading-relaxed">{{ $event->location_address }}</p>
                            </div>
                            @if($event->location_url)
                                <a href="{{ $event->location_url }}" target="_blank" class="inline-flex items-center gap-2 px-8 py-3 bg-white text-zinc-900 font-bold rounded-full text-xs shadow-lg hover:bg-rose-100 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                                    Lihat Lokasi di Maps
                                </a>
                            @endif
                        </div>
                    @empty
                        <div class="col-span-2 text-center opacity-40 italic">Detail acara segera menyusul.</div>
                    @endforelse
                </div>
            </div>
        </section>

        <!-- Galeri Section -->
        <section class="section-padding">
            <div class="max-w-7xl mx-auto">
                <div class="text-center mb-16 space-y-4" data-aos="fade-up">
                    <p class="text-xs font-bold uppercase tracking-[0.4em] text-rose-400">Our Moments</p>
                    <h2 class="text-5xl font-serif font-bold italic">Galeri Bahagia</h2>
                </div>

                <div class="columns-1 sm:columns-2 lg:columns-3 gap-6 space-y-6">
                    @foreach([
                        'https://images.unsplash.com/photo-1519741497674-611481863552',
                        'https://images.unsplash.com/photo-1511285560929-80b456fea0bc',
                        'https://images.unsplash.com/photo-1522673607200-16484824232f',
                        'https://images.unsplash.com/photo-1515934751635-c81c6bc9a2d8',
                        'https://images.unsplash.com/photo-1465495910484-c4bfa24acb4c'
                    ] as $img)
                        <div class="overflow-hidden rounded-3xl" data-aos="fade-up">
                            <img src="{{ $img }}?auto=format&fit=crop&q=80&w=800" class="w-full hover:scale-110 transition-transform duration-700">
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- RSVP & Wishes -->
        <section class="section-padding bg-zinc-50 border-t border-zinc-100">
            <div class="max-w-5xl mx-auto grid lg:grid-cols-2 gap-16">
                <!-- Form -->
                <div class="space-y-8" data-aos="fade-right">
                    <div class="space-y-4">
                        <h2 class="text-4xl font-serif font-bold italic">RSVP & Wishes</h2>
                        <p class="text-zinc-500 text-sm">Berikan konfirmasi kehadiran dan ucapan doa terbaik untuk kedua mempelai.</p>
                    </div>

                    <form action="{{ route('wishes.store', $invitation->slug) }}" method="POST" class="space-y-4">
                        @csrf
                        <div class="space-y-1">
                            <label class="text-[10px] font-black uppercase text-zinc-400 tracking-widest">Nama Lengkap</label>
                            <input type="text" name="name" class="w-full px-6 py-4 bg-white border-none rounded-2xl shadow-sm focus:ring-rose-400" placeholder="Contoh: Bpk. Suhardi">
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div class="space-y-1">
                                <label class="text-[10px] font-black uppercase text-zinc-400 tracking-widest">Kehadiran</label>
                                <select name="attendance" class="w-full px-6 py-4 bg-white border-none rounded-2xl shadow-sm focus:ring-rose-400">
                                    <option value="HADIR">Hadir</option>
                                    <option value="TIDAK_HADIR">Tidak Hadir</option>
                                </select>
                            </div>
                            <div class="space-y-1">
                                <label class="text-[10px] font-black uppercase text-zinc-400 tracking-widest">Jumlah Tamu</label>
                                <select name="pax" class="w-full px-6 py-4 bg-white border-none rounded-2xl shadow-sm focus:ring-rose-400">
                                    <option value="1">1 Orang</option>
                                    <option value="2">2 Orang</option>
                                </select>
                            </div>
                        </div>
                        <div class="space-y-1">
                            <label class="text-[10px] font-black uppercase text-zinc-400 tracking-widest">Ucapan Doa</label>
                            <textarea name="message" rows="4" class="w-full px-6 py-4 bg-white border-none rounded-2xl shadow-sm focus:ring-rose-400" placeholder="Tuliskan ucapan dan doa terbaikmu..."></textarea>
                        </div>
                        <button type="submit" class="w-full py-4 bg-zinc-900 text-white font-bold rounded-2xl shadow-xl hover:bg-zinc-800 transition-all transform active:scale-95">Kirim Konfirmasi</button>
                    </form>
                </div>

                <!-- Wishes Feed -->
                <div class="space-y-8" data-aos="fade-left">
                    <h3 class="text-xl font-bold border-b border-zinc-200 pb-4">Ucapan Terakhir ({{ $invitation->wishes->count() }})</h3>
                    <div class="space-y-6 max-h-[600px] overflow-y-auto pr-4 no-scrollbar">
                        @foreach($invitation->wishes as $wish)
                            <div class="bg-white p-6 rounded-3xl shadow-sm border border-zinc-50 space-y-3">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <p class="font-bold text-zinc-900">{{ $wish->name }}</p>
                                        <p class="text-[10px] font-bold text-rose-400 uppercase tracking-widest">{{ $wish->attendance == 'HADIR' ? 'Hadir' : 'Absen' }} · {{ $wish->created_at->diffForHumans() }}</p>
                                    </div>
                                    <div class="w-8 h-8 bg-zinc-50 rounded-full flex items-center justify-center text-zinc-300">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M18 10c0 3.866-3.582 7-8 7a8.841 8.841 0 01-4.083-.98L2 17l1.338-3.123C2.493 12.752 2 11.425 2 10c0-3.866 3.582-7 8-7s8 3.134 8 7z" /></svg>
                                    </div>
                                </div>
                                <p class="text-sm text-zinc-600 leading-relaxed italic">"{{ $wish->message }}"</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        <footer class="section-padding text-center bg-white">
            <div class="max-w-xl mx-auto space-y-8">
                <h3 class="text-4xl font-accent text-zinc-300">Merci.</h3>
                <p class="text-sm text-zinc-400">&copy; 2026 Crafted with love by <span class="font-bold text-zinc-900">Mehnikah</span></p>
            </div>
        </footer>

    </main>

    <!-- UI Scripts -->
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            AOS.init({
                duration: 1000,
                once: true,
                offset: 100
            });
        });
    </script>
</body>
</html>
