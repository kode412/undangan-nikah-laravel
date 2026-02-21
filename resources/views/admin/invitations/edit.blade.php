@extends('layouts.admin', [
    'title' => 'Edit Undangan - ' . $invitation->title,
    'heading' => 'Edit Undangan',
    'breadcrumb' => 'Undangan · Edit'
])

@section('content')
<div x-data="{ tab: 'mempelai' }" class="space-y-6">
    <!-- Tab Navigation -->
    <div class="flex overflow-x-auto pb-2 gap-2 no-scrollbar">
        <button @click="tab = 'mempelai'" :class="tab === 'mempelai' ? 'bg-indigo-600 text-white shadow-indigo-200' : 'bg-white text-zinc-600 hover:bg-zinc-50'" class="px-6 py-3 rounded-2xl font-bold text-sm transition-all shadow-sm whitespace-nowrap">
            Mempelai
        </button>
        <button @click="tab = 'acara'" :class="tab === 'acara' ? 'bg-indigo-600 text-white shadow-indigo-200' : 'bg-white text-zinc-600 hover:bg-zinc-50'" class="px-6 py-3 rounded-2xl font-bold text-sm transition-all shadow-sm whitespace-nowrap">
            Acara & Lokasi
        </button>
        <button @click="tab = 'cerita'" :class="tab === 'cerita' ? 'bg-indigo-600 text-white shadow-indigo-200' : 'bg-white text-zinc-600 hover:bg-zinc-50'" class="px-6 py-3 rounded-2xl font-bold text-sm transition-all shadow-sm whitespace-nowrap">
            Cerita & Galeri
        </button>
        <button @click="tab = 'kado'" :class="tab === 'kado' ? 'bg-indigo-600 text-white shadow-indigo-200' : 'bg-white text-zinc-600 hover:bg-zinc-50'" class="px-6 py-3 rounded-2xl font-bold text-sm transition-all shadow-sm whitespace-nowrap">
            Kado & RSVP
        </button>
        <button @click="tab = 'pengaturan'" :class="tab === 'pengaturan' ? 'bg-indigo-600 text-white shadow-indigo-200' : 'bg-white text-zinc-600 hover:bg-zinc-50'" class="px-6 py-3 rounded-2xl font-bold text-sm transition-all shadow-sm whitespace-nowrap">
            Tema & URL
        </button>
    </div>

    <!-- Tab Contents -->
    <form action="{{ route('admin.invitations.update', $invitation) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- Mempelai Tab -->
        <div x-show="tab === 'mempelai'" class="grid grid-cols-1 lg:grid-cols-2 gap-8 animate-in fade-in slide-in-from-bottom-4 duration-300">
            <!-- Pengantin Pria -->
            <div class="bg-white p-8 rounded-[2rem] border border-zinc-200 shadow-sm space-y-6">
                <h4 class="text-lg font-bold text-indigo-600 flex items-center gap-2">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" /></svg>
                    Mempelai Pria
                </h4>
                <div class="space-y-4">
                    <div class="space-y-1">
                        <label class="text-xs font-black uppercase text-zinc-400">Nama Lengkap</label>
                        <input type="text" name="mempelai_pria_nama" value="{{ $invitation->summary_counts['pria']['nama'] ?? '' }}" class="w-full px-4 py-3 rounded-xl border-zinc-200 focus:ring-indigo-500 shadow-sm">
                    </div>
                    <div class="space-y-1">
                        <label class="text-xs font-black uppercase text-zinc-400">Nama Panggilan</label>
                        <input type="text" name="mempelai_pria_panggilan" value="{{ $invitation->summary_counts['pria']['panggilan'] ?? '' }}" class="w-full px-4 py-3 rounded-xl border-zinc-200 focus:ring-indigo-500 shadow-sm">
                    </div>
                    <div class="space-y-1">
                        <label class="text-xs font-black uppercase text-zinc-400">Nama Ayah</label>
                        <input type="text" name="mempelai_pria_ayah" value="{{ $invitation->summary_counts['pria']['ayah'] ?? '' }}" class="w-full px-4 py-3 rounded-xl border-zinc-200 focus:ring-indigo-500 shadow-sm">
                    </div>
                    <div class="space-y-1">
                        <label class="text-xs font-black uppercase text-zinc-400">Nama Ibu</label>
                        <input type="text" name="mempelai_pria_ibu" value="{{ $invitation->summary_counts['pria']['ibu'] ?? '' }}" class="w-full px-4 py-3 rounded-xl border-zinc-200 focus:ring-indigo-500 shadow-sm">
                    </div>
                </div>
            </div>

            <!-- Pengantin Wanita -->
            <div class="bg-white p-8 rounded-[2rem] border border-zinc-200 shadow-sm space-y-6">
                <h4 class="text-lg font-bold text-pink-600 flex items-center gap-2">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" /></svg>
                    Mempelai Wanita
                </h4>
                <div class="space-y-4">
                    <div class="space-y-1">
                        <label class="text-xs font-black uppercase text-zinc-400">Nama Lengkap</label>
                        <input type="text" name="mempelai_wanita_nama" value="{{ $invitation->summary_counts['wanita']['nama'] ?? '' }}" class="w-full px-4 py-3 rounded-xl border-zinc-200 focus:ring-pink-500 shadow-sm">
                    </div>
                    <div class="space-y-1">
                        <label class="text-xs font-black uppercase text-zinc-400">Nama Panggilan</label>
                        <input type="text" name="mempelai_wanita_panggilan" value="{{ $invitation->summary_counts['wanita']['panggilan'] ?? '' }}" class="w-full px-4 py-3 rounded-xl border-zinc-200 focus:ring-pink-500 shadow-sm">
                    </div>
                    <div class="space-y-1">
                        <label class="text-xs font-black uppercase text-zinc-400">Nama Ayah</label>
                        <input type="text" name="mempelai_wanita_ayah" value="{{ $invitation->summary_counts['wanita']['ayah'] ?? '' }}" class="w-full px-4 py-3 rounded-xl border-zinc-200 focus:ring-pink-500 shadow-sm">
                    </div>
                    <div class="space-y-1">
                        <label class="text-xs font-black uppercase text-zinc-400">Nama Ibu</label>
                        <input type="text" name="mempelai_wanita_ibu" value="{{ $invitation->summary_counts['wanita']['ibu'] ?? '' }}" class="w-full px-4 py-3 rounded-xl border-zinc-200 focus:ring-pink-500 shadow-sm">
                    </div>
                </div>
            </div>
        </div>

        <!-- Acara Tab (Complex, maybe manage via separate AJAX but here as part of form) -->
        <div x-show="tab === 'acara'" class="space-y-6 animate-in fade-in slide-in-from-bottom-4 duration-300">
            <div class="bg-white p-8 rounded-[2rem] border border-zinc-200 shadow-sm">
                <div class="flex justify-between items-center mb-6">
                    <h4 class="text-lg font-bold">Daftar Acara</h4>
                    <button type="button" class="px-4 py-2 bg-zinc-900 text-white text-xs font-bold rounded-xl hover:scale-105 transition-transform">Tambah Acara</button>
                </div>
                
                @if($invitation->events->isEmpty())
                    <div class="py-12 text-center text-zinc-500 italic text-sm">Belum ada acara yang ditambahkan.</div>
                @else
                    <div class="space-y-4">
                        @foreach($invitation->events as $event)
                            <div class="p-4 rounded-2xl bg-zinc-50 border border-zinc-100 flex items-center justify-between">
                                <div>
                                    <h5 class="font-bold">{{ $event->type }}</h5>
                                    <p class="text-xs text-zinc-500">{{ $event->date->format('d M Y') }} · {{ $event->start_time }} - {{ $event->end_time ?? 'Selesai' }}</p>
                                    <p class="text-xs text-zinc-400 mt-1 italic">{{ $event->location_name }}</p>
                                </div>
                                <div class="flex gap-2">
                                    <button type="button" class="p-2 text-indigo-600 hover:bg-indigo-50 rounded-lg"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg></button>
                                    <button type="button" class="p-2 text-rose-600 hover:bg-rose-50 rounded-lg"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
            
            <div class="bg-indigo-50/50 p-6 rounded-2xl border border-indigo-100 flex items-start gap-3">
                <svg class="w-5 h-5 text-indigo-500 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" /></svg>
                <div class="text-xs text-indigo-700 leading-relaxed">
                    <strong>Tip:</strong> Anda bisa menambahkan Nama Lokasi dan Alamat lengkap beserta URL Google Maps agar tamu tidak tersesat. Pastikan koordinat di Maps sudah benar.
                </div>
            </div>
        </div>

        <!-- Cerita & Galeri Tab -->
        <div x-show="tab === 'cerita'" class="space-y-8 animate-in fade-in slide-in-from-bottom-4 duration-300">
            <div class="bg-white p-8 rounded-[2rem] border border-zinc-200 shadow-sm space-y-6">
                <h4 class="text-lg font-bold">Love Story</h4>
                <div class="space-y-4">
                    @forelse($invitation->loveStories as $story)
                        <!-- Story Item -->
                    @empty
                        <div class="p-8 border-2 border-dashed border-zinc-200 rounded-2xl text-center text-sm text-zinc-400">Cerita perjalanan cinta anda akan muncul di sini.</div>
                    @endforelse
                    <button type="button" class="w-full py-4 border-2 border-dashed border-zinc-200 rounded-2xl text-zinc-500 hover:border-indigo-400 hover:text-indigo-600 transition-all font-bold">+ Tambah Cerita</button>
                </div>
            </div>
        </div>

        <!-- Hidden inputs / Global saves -->
        <div class="sticky bottom-6 flex justify-between items-center bg-white/80 backdrop-blur-xl p-4 rounded-3xl border border-zinc-200 shadow-2xl z-40">
            <div class="flex items-center gap-4">
                <div class="flex items-center gap-2">
                    <span class="text-sm font-bold">Status:</span>
                    <select name="is_published" class="text-xs font-bold rounded-lg border-zinc-200 pr-8">
                        <option value="0" {{ !$invitation->is_published ? 'selected' : '' }}>Draft</option>
                        <option value="1" {{ $invitation->is_published ? 'selected' : '' }}>Published</option>
                    </select>
                </div>
                <div class="h-6 w-px bg-zinc-200"></div>
                <a href="{{ url('/' . $invitation->slug) }}" target="_blank" class="text-xs font-bold text-indigo-600 hover:underline flex items-center gap-1">
                    Preview Undangan
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" /></svg>
                </a>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('admin.invitations') }}" class="px-6 py-3 text-zinc-600 font-bold text-sm">Batal</a>
                <button type="submit" class="px-8 py-3 bg-indigo-600 text-white font-bold rounded-2xl shadow-lg hover:shadow-indigo-500/50 transition-all transform hover:-translate-y-1 active:scale-95 text-sm flex items-center gap-2">
                    Simpan Perubahan
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                </button>
            </div>
        </div>
    </form>
</div>

<style>
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
</style>
@endsection
