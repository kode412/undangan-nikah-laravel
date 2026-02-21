@props(['title', 'desc', 'href', 'icon', 'color' => 'indigo'])

@php
    $colors = [
        'indigo' => 'bg-indigo-50 text-indigo-600 border-indigo-100 hover:border-indigo-500 group-hover:bg-indigo-600 group-hover:text-white shadow-indigo-500/10',
        'purple' => 'bg-purple-50 text-purple-600 border-purple-100 hover:border-purple-500 group-hover:bg-purple-600 group-hover:text-white shadow-purple-500/10',
        'pink'   => 'bg-pink-50 text-pink-600 border-pink-100 hover:border-pink-500 group-hover:bg-pink-600 group-hover:text-white shadow-pink-500/10',
        'emerald'=> 'bg-emerald-50 text-emerald-600 border-emerald-100 hover:border-emerald-500 group-hover:bg-emerald-600 group-hover:text-white shadow-emerald-500/10',
    ];
    $activeColor = $colors[$color] ?? $colors['indigo'];
@endphp

<a href="{{ $href }}" class="group p-8 rounded-[2.5rem] bg-white border border-zinc-200 hover:border-{{ $color }}-500 transition-all duration-300 shadow-sm hover:shadow-2xl hover:shadow-{{ $color }}-500/10 transform hover:-translate-y-2">
    <div class="w-14 h-14 rounded-2xl flex items-center justify-center transition-all duration-300 {{ $activeColor }} mb-6 border shrink-0">
        @if($icon == 'invitation')
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
        @elseif($icon == 'layout')
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z"/></svg>
        @elseif($icon == 'tools')
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
        @else
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
        @endif
    </div>
    <h5 class="text-xl font-bold text-zinc-900 leading-tight">{{ $title }}</h5>
    <p class="text-[13px] font-medium text-zinc-500 mt-2 leading-relaxed opacity-80 group-hover:opacity-100 transition-opacity">{{ $desc }}</p>
    
    <div class="mt-6 flex items-center gap-2 text-{{ $color }}-600 font-black text-[10px] uppercase tracking-[0.2em] transform translate-x-0 group-hover:translate-x-2 transition-transform">
        <span>Buka Menu</span>
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4 4H3"/></svg>
    </div>
</a>
