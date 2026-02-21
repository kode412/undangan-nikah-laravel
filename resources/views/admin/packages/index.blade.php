@extends('layouts.admin', [
    'title' => 'Paket Layanan',
    'heading' => 'Manajemen Paket',
    'breadcrumb' => 'Admin / Paket'
])

@section('content')
<div class="space-y-10 animate-fade-in">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div>
            <h3 class="text-xl font-bold text-zinc-900 tracking-tight">Daftar Paket</h3>
            <p class="text-sm font-medium text-zinc-500 mt-1">Kelola harga, durasi, dan fitur untuk setiap tingkat layanan.</p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8">
        @foreach($packages as $p)
        <div class="bg-white p-10 rounded-[3rem] border border-zinc-200 shadow-sm hover:shadow-2xl hover:shadow-indigo-500/10 transition-all duration-500 group relative flex flex-col overflow-hidden">
            <div class="absolute top-0 right-0 p-8">
                 <div class="w-12 h-12 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center border border-indigo-100 group-hover:bg-indigo-600 group-hover:text-white transition-all">
                      <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                 </div>
            </div>

            <div class="mb-8">
                <h4 class="text-2xl font-black text-zinc-900 tracking-tight">{{ $p->name }}</h4>
                <div class="mt-4 flex items-baseline gap-1">
                     <span class="text-4xl font-black text-zinc-900 tracking-tighter">Rp {{ number_format($p->price, 0, ',', '.') }}</span>
                     <span class="text-xs font-bold text-zinc-400 uppercase tracking-widest">/ {{ $p->active_days }} Hari</span>
                </div>
            </div>

            <div class="space-y-4 mb-10 text-sm font-bold text-zinc-500">
                <div class="flex items-center gap-3">
                    <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <span>{{ $p->invitation_quota }} Kuota Undangan</span>
                </div>
                @foreach($p->features as $feature)
                <div class="flex items-center gap-3">
                    <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <span>{{ $feature }}</span>
                </div>
                @endforeach
            </div>

            <div class="mt-auto pt-8 border-t border-zinc-50">
                <button class="w-full py-4 bg-zinc-900 text-white font-bold rounded-2xl shadow-xl hover:bg-zinc-800 transition-all flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    Edit Paket
                </button>
            </div>
        </div>
        @endforeach
        
        <!-- Add New Package Placeholder -->
        <button class="p-10 rounded-[3rem] border-4 border-dashed border-zinc-100 hover:border-indigo-200 hover:bg-indigo-50/20 transition-all group flex flex-col items-center justify-center text-center">
             <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center mb-4 shadow-sm group-hover:scale-110 transition-transform">
                  <svg class="w-8 h-8 text-zinc-300 group-hover:text-indigo-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
             </div>
             <h4 class="text-lg font-bold text-zinc-400 group-hover:text-zinc-900 transition-colors">Tambah Paket Baru</h4>
        </button>
    </div>
</div>
@endsection
