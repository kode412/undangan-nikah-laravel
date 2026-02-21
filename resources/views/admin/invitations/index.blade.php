@extends('layouts.admin', [
    'title' => 'Undangan Saya',
    'heading' => 'Manajemen Undangan',
    'breadcrumb' => 'Admin / Undangan'
])

@section('content')
<div class="space-y-8">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div>
            <h3 class="text-xl font-bold text-zinc-900 tracking-tight">Koleksi Undangan</h3>
            <p class="text-sm font-medium text-zinc-500 mt-1">Daftar semua undangan digital milik klien Anda.</p>
        </div>
        <a href="{{ route('admin.invitations.create') }}" class="px-8 py-4 bg-indigo-600 text-white font-black rounded-2xl shadow-xl shadow-indigo-500/20 hover:scale-105 hover:bg-indigo-700 transition-all transform active:scale-95 text-sm flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Buat Undangan Baru
        </a>
    </div>

    @if($items->isEmpty())
        <div class="p-20 rounded-[3rem] bg-white border border-dashed border-zinc-200 text-center animate-fade-in group hover:border-zinc-300 transition-colors">
            <div class="w-24 h-24 bg-zinc-50 text-zinc-200 rounded-full flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform">
                <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            </div>
            <h4 class="text-2xl font-black text-zinc-900 tracking-tighter">Belum Ada Undangan</h4>
            <p class="text-zinc-500 font-medium max-w-sm mx-auto mt-2 leading-relaxed">Mulai buat undangan digital pertama dan bagikan kebahagiaan dengan klien Anda.</p>
            <div class="mt-8">
                <a href="{{ route('admin.invitations.create') }}" class="inline-flex px-8 py-3.5 bg-zinc-100 text-zinc-900 rounded-2xl font-black text-sm hover:bg-zinc-200 transition-all">Mulai Sekarang</a>
            </div>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8">
            @foreach($items as $item)
                <div class="group bg-white rounded-[2.5rem] border border-zinc-200 shadow-sm hover:shadow-2xl hover:shadow-indigo-500/10 transition-all duration-500 overflow-hidden flex flex-col transform hover:-translate-y-2">
                    <div class="aspect-[16/10] bg-zinc-100 relative overflow-hidden shrink-0">
                        <img src="{{ optional($item->template)->preview_url ?? 'https://placehold.co/800x500/f4f4f5/6366f1?text='.$item->title }}" alt="{{ $item->title }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-1000">
                        <div class="absolute top-6 right-6 flex flex-col gap-2">
                            @if($item->is_published)
                                <span class="px-4 py-1.5 bg-emerald-500/90 backdrop-blur-md text-white text-[10px] font-black uppercase tracking-widest rounded-full shadow-lg">Published</span>
                            @else
                                <span class="px-4 py-1.5 bg-zinc-900/60 backdrop-blur-md text-white text-[10px] font-black uppercase tracking-widest rounded-full shadow-lg">Draft</span>
                            @endif
                        </div>
                    </div>
                    <div class="p-8 flex-1 flex flex-col">
                        <div class="mb-6">
                            <h4 class="font-black text-xl text-zinc-900 group-hover:text-indigo-600 transition-colors leading-snug">{{ $item->title }}</h4>
                            <div class="text-xs font-bold text-zinc-400 mt-2 flex items-center gap-2">
                                <svg class="w-4 h-4 text-zinc-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.826L7.042 9.272" /></svg>
                                <span class="truncate">{{ url('/' . $item->slug) }}</span>
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-3 gap-4 py-5 border-y border-zinc-50 mb-8">
                            <div class="text-center">
                                <p class="text-[10px] font-black text-zinc-400 uppercase tracking-widest mb-1">Views</p>
                                <p class="font-black text-sm text-zinc-900">{{ number_format($item->summary_counts['pengunjung'] ?? 0) }}</p>
                            </div>
                            <div class="text-center">
                                <p class="text-[10px] font-black text-zinc-400 uppercase tracking-widest mb-1">RSVP</p>
                                <p class="font-black text-sm text-zinc-900">{{ number_format($item->summary_counts['rsvp'] ?? 0) }}</p>
                            </div>
                            <div class="text-center">
                                <p class="text-[10px] font-black text-zinc-400 uppercase tracking-widest mb-1">Wishes</p>
                                <p class="font-black text-sm text-zinc-900">{{ number_format($item->summary_counts['ucapan'] ?? 0) }}</p>
                            </div>
                        </div>

                        <div class="mt-auto flex items-center gap-3">
                            <a href="{{ route('admin.invitations.edit', $item) }}" class="flex-1 py-4 bg-zinc-900 text-white font-bold rounded-2xl text-xs flex items-center justify-center gap-2 shadow-lg shadow-zinc-200 transform active:scale-95 transition-all">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                                Kelola Undangan
                            </a>
                            <a href="{{ url('/' . $item->slug) }}" target="_blank" class="w-12 h-12 bg-white text-zinc-400 border border-zinc-100 hover:text-indigo-600 hover:border-indigo-100 hover:bg-indigo-50 rounded-2xl flex items-center justify-center transition-all shadow-sm group/btn" title="Buka Link">
                                <svg class="w-6 h-6 transform group-hover/btn:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" /></svg>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        
        <div class="mt-12">
            {{ $items->links() }}
        </div>
    @endif
</div>
@endsection
