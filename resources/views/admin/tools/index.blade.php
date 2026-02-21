@extends('layouts.admin', [
    'title' => 'Alat & Aset',
    'heading' => 'Pengolah Aset',
    'breadcrumb' => 'Admin / Aset / Tools'
])

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Compress Section -->
    <div class="bg-white p-8 rounded-[2.5rem] border border-zinc-200 shadow-sm">
        <div class="w-12 h-12 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center mb-6 shadow-sm border border-indigo-100">
             <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/></svg>
        </div>
        <h3 class="text-xl font-bold text-zinc-900">Compress Foto</h3>
        <p class="text-xs text-zinc-400 mt-1 mb-6 uppercase tracking-widest font-black">Optimalkan Ukuran</p>
        
        <form method="POST" action="{{ route('admin.tools.compress') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div class="relative group">
                <input type="file" name="image" accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                <div class="p-6 border-2 border-dashed border-zinc-100 rounded-2xl bg-zinc-50 flex flex-col items-center justify-center group-hover:border-indigo-200 group-hover:bg-indigo-50/30 transition-all">
                     <svg class="w-8 h-8 text-zinc-300 group-hover:text-indigo-400 transition-colors mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                     <span class="text-xs font-bold text-zinc-400 group-hover:text-indigo-600">Pilih berkas...</span>
                </div>
            </div>
            <button class="w-full py-4 bg-zinc-900 text-white font-bold rounded-2xl shadow-xl hover:bg-zinc-800 transition-all transform hover:-translate-y-1 active:scale-95">Mulai Compress</button>
        </form>
    </div>

    <!-- Crop Section -->
    <div class="bg-white p-8 rounded-[2.5rem] border border-zinc-200 shadow-sm">
        <div class="w-12 h-12 bg-purple-50 text-purple-600 rounded-2xl flex items-center justify-center mb-6 shadow-sm border border-purple-100">
             <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4h16v16H4V4z M4 4l16 16 M20 4L4 20"/></svg>
        </div>
        <h3 class="text-xl font-bold text-zinc-900">Crop Foto</h3>
        <p class="text-xs text-zinc-400 mt-1 mb-6 uppercase tracking-widest font-black">Sesuaikan Ratio</p>
        
        <form method="POST" action="{{ route('admin.tools.crop') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div class="relative group">
                <input type="file" name="image" accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                <div class="p-6 border-2 border-dashed border-zinc-100 rounded-2xl bg-zinc-50 flex flex-col items-center justify-center group-hover:border-purple-200 group-hover:bg-purple-50/30 transition-all">
                     <svg class="w-8 h-8 text-zinc-300 group-hover:text-purple-400 transition-colors mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                     <span class="text-xs font-bold text-zinc-400 group-hover:text-purple-600">Pilih berkas...</span>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div class="space-y-1">
                    <label class="text-[10px] font-black uppercase text-zinc-400 tracking-widest ml-1">Width</label>
                    <input name="width" type="number" value="800" class="w-full px-4 py-3 bg-zinc-50 border-zinc-100 rounded-2xl focus:ring-2 focus:ring-purple-500/20 focus:border-purple-500 transition-all text-sm font-bold">
                </div>
                <div class="space-y-1">
                    <label class="text-[10px] font-black uppercase text-zinc-400 tracking-widest ml-1">Height</label>
                    <input name="height" type="number" value="800" class="w-full px-4 py-3 bg-zinc-50 border-zinc-100 rounded-2xl focus:ring-2 focus:ring-purple-500/20 focus:border-purple-500 transition-all text-sm font-bold">
                </div>
            </div>
            <button class="w-full py-4 bg-zinc-900 text-white font-bold rounded-2xl shadow-xl hover:bg-zinc-800 transition-all transform hover:-translate-y-1 active:scale-95">Mulai Crop</button>
        </form>
    </div>

    <!-- Rotate Section -->
    <div class="bg-white p-8 rounded-[2.5rem] border border-zinc-200 shadow-sm">
        <div class="w-12 h-12 bg-rose-50 text-rose-600 rounded-2xl flex items-center justify-center mb-6 shadow-sm border border-rose-100">
             <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
        </div>
        <h3 class="text-xl font-bold text-zinc-900">Rotate Foto</h3>
        <p class="text-xs text-zinc-400 mt-1 mb-6 uppercase tracking-widest font-black">Putar Gambar</p>
        
        <form method="POST" action="{{ route('admin.tools.rotate') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div class="relative group">
                <input type="file" name="image" accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                <div class="p-6 border-2 border-dashed border-zinc-100 rounded-2xl bg-zinc-50 flex flex-col items-center justify-center group-hover:border-rose-200 group-hover:bg-rose-50/30 transition-all">
                     <svg class="w-8 h-8 text-zinc-300 group-hover:text-rose-400 transition-colors mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                     <span class="text-xs font-bold text-zinc-400 group-hover:text-rose-600">Pilih berkas...</span>
                </div>
            </div>
            <div class="space-y-1">
                <label class="text-[10px] font-black uppercase text-zinc-400 tracking-widest ml-1">Derajat Putar</label>
                <select name="deg" class="w-full px-4 py-3 bg-zinc-50 border-zinc-100 rounded-2xl focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500 transition-all text-sm font-bold appearance-none">
                    <option value="90">90° (Kanan)</option>
                    <option value="-90">-90° (Kiri)</option>
                    <option value="180">180° (Balik)</option>
                </select>
            </div>
            <button class="w-full py-4 bg-zinc-900 text-white font-bold rounded-2xl shadow-xl hover:bg-zinc-800 transition-all transform hover:-translate-y-1 active:scale-95">Mulai Putar</button>
        </form>
    </div>
</div>

@if(session('result'))
    <div class="mt-12 bg-white rounded-[2.5rem] border border-zinc-200 shadow-2xl overflow-hidden p-8 animate-slide-up">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h3 class="text-2xl font-black text-zinc-900 tracking-tight">Hasil Pengolahan</h3>
                <p class="text-xs font-bold text-zinc-400 uppercase tracking-widest mt-1">Berkas Siap Digunakan</p>
            </div>
            <a href="/{{ session('result') }}" download class="px-6 py-3 bg-indigo-600 text-white font-bold rounded-2xl shadow-lg hover:bg-indigo-700 transition-all flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1h16v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                Unduh Hasil
            </a>
        </div>
        
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            <div class="lg:col-span-8">
                <div class="rounded-3xl border-4 border-zinc-50 overflow-hidden bg-zinc-100 shadow-inner group relative">
                    <img src="/{{ session('result') }}" class="w-full h-auto object-contain max-h-[600px] mx-auto">
                    <div class="absolute inset-0 bg-zinc-900/10 opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none"></div>
                </div>
            </div>
            <div class="lg:col-span-4 space-y-6">
                <div class="bg-zinc-50 p-6 rounded-3xl border border-zinc-100">
                    <h4 class="text-sm font-black uppercase text-zinc-400 tracking-widest mb-4">Detail Berkas</h4>
                    <div class="space-y-4">
                        <div class="flex justify-between items-center">
                            <span class="text-xs font-bold text-zinc-500">Lokasi</span>
                            <code class="text-[10px] font-bold text-indigo-600 bg-white px-2 py-1 rounded-lg border border-indigo-50">{{ session('result') }}</code>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-xs font-bold text-zinc-500">Status</span>
                            <span class="px-2 py-1 bg-emerald-100 text-emerald-600 rounded-lg text-[10px] font-black uppercase border border-emerald-200 tracking-tighter">Processed</span>
                        </div>
                    </div>
                </div>
                
                <div class="p-6 rounded-3xl bg-indigo-50 border border-indigo-100">
                    <p class="text-xs font-bold text-indigo-600 leading-relaxed italic">
                        Tip: Gunakan hasil pengolahan ini untuk mengisi galeri undangan Anda agar memuat lebih cepat di HP tamu.
                    </p>
                </div>
            </div>
        </div>
    </div>
@endif
@endsection
