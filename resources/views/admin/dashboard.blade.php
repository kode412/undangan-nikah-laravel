@extends('layouts.admin', [
    'title' => 'Admin Overview',
    'heading' => 'Dashboard',
    'breadcrumb' => 'Admin / Dashboard'
])

@section('content')
<div class="space-y-10 animate-fade-in">
    <!-- Welcome Section -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 p-10 rounded-[3rem] bg-indigo-600 text-white shadow-2xl shadow-indigo-500/30 relative overflow-hidden group">
            <div class="relative z-10">
                <div class="flex items-center gap-3 mb-6">
                     <span class="px-3 py-1 bg-white/20 backdrop-blur-md rounded-full text-[10px] font-black uppercase tracking-widest border border-white/20">Welcome Back</span>
                </div>
                <h3 class="text-4xl font-extrabold tracking-tight">Halo, {{ $user->name }}!</h3>
                <p class="mt-4 text-indigo-100 font-medium opacity-90 max-w-lg leading-relaxed">Persiapan hari spesial pelangganmu dimulai dari sini. Mari bantu mereka mewujudkan undangan digital impian dengan koleksi tema mewah kami.</p>
                
                <div class="mt-10 flex flex-wrap gap-4">
                    <a href="{{ route('admin.invitations.create') }}" class="px-8 py-4 bg-white text-indigo-600 font-black rounded-2xl shadow-xl hover:scale-105 transition-all transform active:scale-95 text-sm flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Buat Undangan Baru
                    </a>
                </div>
            </div>
            
            <!-- Graphic elements -->
            <div class="absolute -right-16 -top-16 w-80 h-80 bg-white/10 rounded-full blur-[80px] group-hover:bg-white/20 transition-all duration-1000"></div>
            <div class="absolute right-20 bottom-10 w-48 h-48 bg-indigo-400/20 rounded-full blur-[60px]"></div>
            
            <!-- Icon floating -->
            <div class="absolute right-12 top-12 opacity-20 transform -rotate-12 scale-150 hidden md:block">
                 <svg class="w-40 h-40" fill="currentColor" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
            </div>
        </div>

        <div class="p-10 rounded-[3rem] bg-white border border-zinc-200 shadow-sm flex flex-col justify-between hover:shadow-xl transition-shadow group">
            <div>
                <div class="flex items-center justify-between mb-8">
                     <span class="text-[10px] font-black uppercase text-zinc-400 tracking-widest">Status Paket</span>
                     @if($package)
                        <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center border border-indigo-100 group-hover:bg-indigo-600 group-hover:text-white transition-all">
                             <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-7.714 2.143L11 21l-2.286-6.857L1 12l7.714-2.143L11 3z"/></svg>
                        </div>
                     @endif
                </div>
                
                @if($package)
                    <h4 class="text-3xl font-black text-zinc-900 tracking-tighter">{{ $package->name }}</h4>
                    <div class="mt-4 flex items-center gap-2">
                        <span class="text-xs font-bold text-indigo-600 bg-indigo-50 px-3 py-1 rounded-lg border border-indigo-100">{{ $package->invitation_quota - $invitationCount }} Sisa Kuota</span>
                        <span class="text-xs font-bold text-zinc-400">dari {{ $package->invitation_quota }}</span>
                    </div>
                @else
                    <h4 class="text-3xl font-black text-zinc-300 tracking-tighter">No Active Pack</h4>
                    <p class="text-sm text-zinc-400 mt-2 font-medium italic">Silakan hubungi kami untuk aktivasi paket.</p>
                @endif
            </div>
            
            <div class="mt-10">
                <div class="flex justify-between items-center text-xs font-bold uppercase tracking-widest text-zinc-400 mb-3">
                    <span>Masa Berlangganan</span>
                    <span class="text-zinc-900">{{ $user->package_expires_at ? $user->package_expires_at->format('d M Y') : '-' }}</span>
                </div>
                <div class="w-full bg-zinc-100 h-3 rounded-full overflow-hidden border border-zinc-200/50 p-[2px]">
                    @php
                        $daysLeft = $user->package_expires_at ? now()->diffInDays($user->package_expires_at, false) : 0;
                        $percent = $package ? clamp(($daysLeft / $package->active_days) * 100, 0, 100) : 0;
                    @endphp
                    <div class="bg-gradient-to-r from-indigo-500 to-purple-600 h-full rounded-full transition-all duration-1000 shadow-[0_0_10px_rgba(99,102,241,0.5)]" style="width: {{ $percent }}%"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Features / Quick Links -->
    <div>
        <div class="flex items-center gap-3 mb-8">
             <div class="w-8 h-1 bg-indigo-600 rounded-full"></div>
             <h3 class="text-xl font-bold text-zinc-900 tracking-tight">Akses Cepat</h3>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <x-dashboard-action-card 
                title="Undangan Saya" 
                desc="Manajemen lengkap desain pernikahan klien." 
                :href="route('admin.invitations')" 
                icon="invitation" 
                color="indigo" />

            <x-dashboard-action-card 
                title="Katalog Tema" 
                desc="Pilih inspirasi layout mewah terbaru." 
                :href="route('admin.templates')" 
                icon="layout" 
                color="purple" />

            <x-dashboard-action-card 
                title="Edit Aset" 
                desc="Optimalkan foto & aset media digital." 
                :href="route('admin.tools')" 
                icon="tools" 
                color="pink" />

            <div class="p-8 rounded-[2.5rem] bg-zinc-50 border border-zinc-200 border-dashed flex flex-col items-center justify-center text-center group hover:bg-zinc-100/50 transition-all">
                <div class="w-16 h-16 bg-white rounded-full border border-zinc-200 flex items-center justify-center mb-4 shadow-sm group-hover:scale-110 transition-transform">
                     <svg class="w-8 h-8 text-zinc-400 group-hover:text-emerald-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <h5 class="font-bold text-zinc-900">Bantuan Expert</h5>
                <a href="https://wa.me/628123456789" class="mt-2 px-6 py-2 bg-white text-zinc-900 border border-zinc-200 rounded-xl text-xs font-black uppercase tracking-widest hover:bg-emerald-500 hover:text-white hover:border-emerald-600 transition-all">Live Chat</a>
            </div>
        </div>
    </div>
</div>
@endsection
