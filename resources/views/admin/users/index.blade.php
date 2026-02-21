@extends('layouts.admin', [
    'title' => 'Data Klien',
    'heading' => 'Manajemen Klien',
    'breadcrumb' => 'Admin / Klien'
])

@section('content')
<div class="bg-white rounded-[2.5rem] border border-zinc-200 shadow-sm overflow-hidden">
    <div class="p-8 border-b border-zinc-100 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h3 class="text-xl font-bold text-zinc-900">Daftar Pengguna</h3>
            <p class="text-sm text-zinc-500 mt-1">Total terdapat {{ $users->total() }} pengguna terdaftar.</p>
        </div>

        <form action="{{ route('admin.users.index') }}" method="GET" class="relative group">
            <input type="text" name="q" value="{{ $q }}" placeholder="Cari nama atau email..." 
                class="w-full md:w-80 pl-12 pr-4 py-3 bg-zinc-50 border-zinc-100 rounded-2xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all shadow-sm">
            <div class="absolute left-4 top-1/2 -translate-y-1/2 text-zinc-400 group-focus-within:text-indigo-500 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-zinc-50/50">
                    <th class="px-8 py-5 text-[10px] font-black uppercase text-zinc-400 tracking-[0.2em] border-b border-zinc-100">User</th>
                    <th class="px-8 py-5 text-[10px] font-black uppercase text-zinc-400 tracking-[0.2em] border-b border-zinc-100">Role</th>
                    <th class="px-8 py-5 text-[10px] font-black uppercase text-zinc-400 tracking-[0.2em] border-b border-zinc-100">Paket Saat Ini</th>
                    <th class="px-8 py-5 text-[10px] font-black uppercase text-zinc-400 tracking-[0.2em] border-b border-zinc-100">Terdaftar</th>
                    <th class="px-8 py-5 text-[10px] font-black uppercase text-zinc-400 tracking-[0.2em] border-b border-zinc-100 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-100">
                @foreach($users as $user)
                <tr class="hover:bg-zinc-50/50 transition-colors group">
                    <td class="px-8 py-6 whitespace-nowrap">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold text-lg overflow-hidden shrink-0 border border-indigo-100 shadow-sm">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=e0e7ff&color=4338ca&bold=true" class="w-full h-full object-cover">
                            </div>
                            <div>
                                <div class="font-bold text-zinc-900">{{ $user->name }}</div>
                                <div class="text-xs font-medium text-zinc-500 uppercase tracking-tighter">{{ $user->email }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-8 py-6 whitespace-nowrap">
                        @if($user->role === 'admin')
                            <span class="px-3 py-1 bg-rose-50 text-rose-600 rounded-full text-[10px] font-black uppercase tracking-widest border border-rose-100">Admin</span>
                        @else
                            <span class="px-3 py-1 bg-sky-50 text-sky-600 rounded-full text-[10px] font-black uppercase tracking-widest border border-sky-100">User</span>
                        @endif
                    </td>
                    <td class="px-8 py-6 whitespace-nowrap">
                        @if($user->package)
                            <div>
                                <div class="text-sm font-bold text-zinc-900">{{ $user->package->name }}</div>
                                <div class="text-[10px] font-bold text-zinc-400 uppercase tracking-widest">Hingga {{ $user->package_expires_at->format('d M Y') }}</div>
                            </div>
                        @else
                            <span class="text-zinc-300 italic text-sm">-</span>
                        @endif
                    </td>
                    <td class="px-8 py-6 whitespace-nowrap text-sm font-medium text-zinc-500">
                        {{ $user->created_at->diffForHumans() }}
                    </td>
                    <td class="px-8 py-6 whitespace-nowrap text-right">
                        <div class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                            <button class="p-2 rounded-xl bg-zinc-50 text-zinc-400 hover:text-indigo-600 hover:bg-indigo-50 transition-all" title="Edit User">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </button>
                            @if($user->id !== auth()->id())
                            <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus user ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="p-2 rounded-xl bg-zinc-50 text-zinc-400 hover:text-rose-600 hover:bg-rose-50 transition-all" title="Hapus User">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="px-8 py-6 bg-zinc-50/50 border-t border-zinc-100">
        {{ $users->links() }}
    </div>
</div>
@endsection
