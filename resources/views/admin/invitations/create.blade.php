@extends('layouts.admin', [
    'title' => 'Buat Undangan',
    'heading' => 'Buat Undangan',
    'breadcrumb' => 'Buat Undangan'
])

@section('content')
<div class="max-w-4xl mx-auto space-y-8">
    <div class="text-center space-y-2">
        <h3 class="text-3xl font-bold">Pilih Template & Nama Undangan</h3>
        <p class="text-zinc-500">Langkah pertama untuk membuat undangan digital impianmu.</p>
    </div>

    <form action="{{ route('admin.invitations.store') }}" method="POST" class="space-y-8">
        @csrf
        
        <div class="space-y-4">
            <h4 class="text-lg font-bold flex items-center gap-2">
                <span class="w-8 h-8 bg-indigo-600 text-white rounded-full flex items-center justify-center text-sm">1</span>
                Informasi Dasar
            </h4>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 bg-white p-8 rounded-3xl border border-zinc-200">
                <div class="space-y-1">
                    <label for="title" class="text-sm font-bold text-zinc-700">Judul Undangan</label>
                    <input type="text" name="title" id="title" placeholder="Contoh: Santo & Cempluk" class="w-full px-4 py-3 rounded-xl border-zinc-200 focus:ring-indigo-500 focus:border-indigo-500 transition-all shadow-sm" required>
                    <p class="text-[10px] text-zinc-500 mt-1">Gunakan nama panggilan mempelai sebagai judul.</p>
                </div>
                <div class="space-y-1">
                    <label for="slug" class="text-sm font-bold text-zinc-700">Slug / URL Undangan</label>
                    <div class="flex">
                        <span class="px-4 py-3 bg-zinc-50 border border-r-0 border-zinc-200 rounded-l-xl text-zinc-500 text-sm">mehnikah.com/</span>
                        <input type="text" name="slug" id="slug" placeholder="santo-cempluk" class="flex-1 px-4 py-3 rounded-r-xl border-zinc-200 focus:ring-indigo-500 focus:border-indigo-500 transition-all shadow-sm" required>
                    </div>
                    <p class="text-[10px] text-zinc-500 mt-1">Ini akan menjadi alamat link undangan Anda.</p>
                </div>
            </div>
        </div>

        <div class="space-y-4">
            <h4 class="text-lg font-bold flex items-center gap-2">
                <span class="w-8 h-8 bg-indigo-600 text-white rounded-full flex items-center justify-center text-sm">2</span>
                Pilih Template
            </h4>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                @foreach($templates as $template)
                    <div class="group relative">
                        <input type="radio" name="template_id" value="{{ $template->id }}" id="template_{{ $template->id }}" class="peer hidden" {{ $loop->first ? 'checked' : '' }}>
                        <label for="template_{{ $template->id }}" class="block cursor-pointer bg-white rounded-[2rem] border-2 border-zinc-100 peer-checked:border-indigo-600 transition-all overflow-hidden shadow-sm hover:shadow-md peer-checked:ring-4 peer-checked:ring-indigo-500/10 active:scale-95 transition-transform duration-300">
                            <div class="aspect-video relative overflow-hidden">
                                <img src="{{ $template->preview_url }}" alt="{{ $template->name }}" class="w-full h-full object-cover">
                                <div class="absolute inset-0 bg-indigo-600/20 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                    <span class="px-4 py-2 bg-white text-zinc-900 text-xs font-bold rounded-full shadow-lg">Pilih Tema Ini</span>
                                </div>
                            </div>
                            <div class="p-4 flex justify-between items-center">
                                <div>
                                    <h5 class="font-bold text-zinc-900">{{ $template->name }}</h5>
                                    <p class="text-[10px] text-zinc-500 uppercase font-black tracking-widest">{{ $template->category }}</p>
                                </div>
                                <div class="w-6 h-6 border-2 border-zinc-200 rounded-full flex items-center justify-center peer-checked:bg-indigo-600 peer-checked:border-indigo-600 transition-all">
                                    <svg class="w-4 h-4 text-white opacity-0 peer-checked:opacity-100" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                </div>
                            </div>
                        </label>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="pt-8 flex justify-center">
            <button type="submit" class="px-10 py-4 bg-indigo-600 text-white font-bold rounded-2xl shadow-xl hover:bg-indigo-700 transition-all transform hover:-translate-y-1 active:scale-95 flex items-center gap-3">
                Lanjutkan ke Pengisian Detail
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </button>
        </div>
    </form>
</div>
@endsection
