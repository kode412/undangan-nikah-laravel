@extends('layouts.admin', [
    'title' => 'Tema Undangan',
    'heading' => 'Manajemen Tema',
    'breadcrumb' => 'Admin / Katalog Tema'
])

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
    <!-- Form Section -->
    <div class="lg:col-span-4">
        <div class="bg-white p-8 rounded-[2.5rem] border border-zinc-200 shadow-sm sticky top-28">
            <h3 class="text-xl font-bold text-zinc-900 mb-6">Tambah Tema</h3>
            <form method="POST" action="{{ route('admin.templates.store') }}" class="space-y-5">
                @csrf
                <div class="space-y-1">
                    <label class="text-[10px] font-black uppercase text-zinc-400 tracking-widest ml-1">Key Identifier</label>
                    <input name="key" placeholder="misal: floral-modern" class="w-full px-5 py-3.5 bg-zinc-50 border-zinc-100 rounded-2xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all shadow-sm">
                </div>
                <div class="space-y-1">
                    <label class="text-[10px] font-black uppercase text-zinc-400 tracking-widest ml-1">Nama Tema</label>
                    <input name="name" placeholder="Nama Tampilan" class="w-full px-5 py-3.5 bg-zinc-50 border-zinc-100 rounded-2xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all shadow-sm">
                </div>
                <div class="space-y-1">
                    <label class="text-[10px] font-black uppercase text-zinc-400 tracking-widest ml-1">Kategori</label>
                    <input name="category" placeholder="Premium / Elegant / Simple" class="w-full px-5 py-3.5 bg-zinc-50 border-zinc-100 rounded-2xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all shadow-sm">
                </div>
                <div class="space-y-1">
                    <label class="text-[10px] font-black uppercase text-zinc-400 tracking-widest ml-1">Preview URL</label>
                    <input name="preview_url" placeholder="https://..." class="w-full px-5 py-3.5 bg-zinc-50 border-zinc-100 rounded-2xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all shadow-sm">
                </div>
                
                <label class="flex items-center gap-3 cursor-pointer group px-1">
                    <input type="checkbox" name="is_active" value="1" checked class="w-5 h-5 rounded-lg border-zinc-200 text-indigo-600 focus:ring-indigo-500 transition-all">
                    <span class="text-sm font-bold text-zinc-500 group-hover:text-zinc-900 transition-colors">Aktifkan Segera</span>
                </label>
                
                <button class="w-full py-4 bg-zinc-900 text-white font-bold rounded-2xl shadow-xl hover:bg-zinc-800 transition-all transform hover:-translate-y-1 active:scale-95 flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Simpan Tema
                </button>
            </form>
        </div>
    </div>

    <!-- Data Section -->
    <div class="lg:col-span-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            @foreach($templates as $t)
            <div class="group bg-white rounded-[2.5rem] border border-zinc-200 shadow-sm overflow-hidden hover:shadow-2xl hover:shadow-indigo-500/10 transition-all duration-500 transform hover:-translate-y-2">
                <div class="aspect-[4/3] bg-zinc-100 relative overflow-hidden">
                    <img src="{{ $t->preview_url ?? 'https://placehold.co/800x600/f4f4f5/6366f1?text='.$t->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    <div class="absolute inset-x-0 bottom-0 p-6 bg-gradient-to-t from-zinc-900/50 to-transparent flex items-end justify-between opacity-0 group-hover:opacity-100 transition-opacity">
                         <a href="{{ $t->preview_url }}" target="_blank" class="px-4 py-2 bg-white/20 backdrop-blur-md rounded-xl text-white text-xs font-bold border border-white/30 hover:bg-white hover:text-zinc-900 transition-all">
                             Live Preview
                         </a>
                    </div>
                </div>
                <div class="p-8">
                    <div class="flex items-start justify-between gap-3 mb-4">
                        <div>
                            <h4 class="text-lg font-bold text-zinc-900">{{ $t->name }}</h4>
                            <p class="text-xs font-medium text-zinc-400 mt-1 uppercase tracking-widest">{{ $t->category ?? 'General' }}</p>
                        </div>
                        <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest border {{ $t->is_active ? 'bg-emerald-50 text-emerald-600 border-emerald-100' : 'bg-zinc-50 text-zinc-400 border-zinc-100' }}">
                            {{ $t->is_active ? 'Active' : 'Draft' }}
                        </span>
                    </div>
                    
                    <div class="pt-6 border-t border-zinc-50 flex items-center justify-between">
                         <code class="text-[10px] font-bold text-zinc-400 bg-zinc-50 px-2 py-1 rounded-lg">#{{ $t->key }}</code>
                         <div class="flex gap-2">
                             <button class="p-2 bg-zinc-50 text-zinc-400 hover:text-indigo-600 hover:bg-indigo-50 rounded-xl transition-all">
                                 <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                             </button>
                             <button class="p-2 bg-zinc-50 text-zinc-400 hover:text-rose-600 hover:bg-rose-50 rounded-xl transition-all">
                                 <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                             </button>
                         </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="mt-10">
            {{ $templates->links() }}
        </div>
    </div>
</div>
@endsection
