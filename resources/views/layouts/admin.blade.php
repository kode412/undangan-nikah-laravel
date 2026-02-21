<!doctype html>
<html lang="id" x-data="{ sidebarOpen: true, sidebarMinimized: $persist(false) }">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>{{ $title ?? 'Admin' }} - Mehnikah</title>
  
  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

  @vite(['resources/css/app.css', 'resources/js/app.js'])
  
  <style>
    [x-cloak] { display: none !important; }
    body { font-family: 'Plus Jakarta Sans', sans-serif; }
    .sidebar-transition { transition: width 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
    
    @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
    @keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
    @keyframes slideUp { from { transform: translateY(10px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
    
    .animate-fade-in { animation: fadeIn 0.5s ease-out forwards; }
    .animate-fade-in-up { animation: fadeInUp 0.5s ease-out forwards; }
    .animate-slide-up { animation: slideUp 0.4s ease-out forwards; }
  </style>
</head>
<body class="bg-zinc-50 text-zinc-900 antialiased overflow-x-hidden">
  <div class="flex min-h-screen">
    
    <!-- Sidebar -->
    <aside 
        class="sidebar-transition flex-shrink-0 bg-white border-r border-zinc-200 z-40 fixed lg:sticky top-0 h-screen inset-y-0 left-0 transform transition-all duration-300"
        :class="{ 
            'w-72': !sidebarMinimized, 
            'w-20': sidebarMinimized,
            '-translate-x-full lg:translate-x-0': !sidebarOpen
        }">
      
      <div class="h-full flex flex-col">
        <!-- Brand -->
        <div class="h-20 flex items-center px-6 border-b border-zinc-100 overflow-hidden shrink-0">
          <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center shrink-0">
            <span class="text-white font-bold text-xl uppercase">M</span>
          </div>
          <div class="ml-3 transition-opacity duration-300" :class="{ 'opacity-0 invisible w-0': sidebarMinimized, 'opacity-100': !sidebarMinimized }">
            <span class="font-extrabold text-xl tracking-tight">Mehnikah</span>
          </div>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 overflow-y-auto py-6 px-4 space-y-8 scrollbar-hide">
          <!-- Main Menu -->
          <div>
            <div class="px-3 mb-4 flex items-center justify-between" x-show="!sidebarMinimized">
                <span class="text-[10px] font-black tracking-[0.2em] text-zinc-400 uppercase" :class="{ 'sr-only': sidebarMinimized }">Utama</span>
            </div>
            <div class="space-y-1">
              <x-nav-link-sidebar :active="request()->routeIs('admin.dashboard')" :href="route('admin.dashboard')" icon="dashboard">
                Dashboard
              </x-nav-link-sidebar>
              
              <x-nav-link-sidebar :active="request()->routeIs('admin.invitations*')" :href="route('admin.invitations')" icon="invitation">
                Undangan
              </x-nav-link-sidebar>

              <x-nav-link-sidebar :active="request()->routeIs('admin.templates*')" :href="route('admin.templates')" icon="layout">
                Katalog Tema
              </x-nav-link-sidebar>
            </div>
          </div>

          <!-- Tools -->
          <div>
            <div class="px-3 mb-4" :class="{ 'text-center': sidebarMinimized }">
                <span class="text-[10px] font-black tracking-[0.2em] text-zinc-400 uppercase" :class="{ 'sr-only': sidebarMinimized }">Alat & Aset</span>
                <span x-show="sidebarMinimized" class="inline-block w-4 h-[1px] bg-zinc-200"></span>
            </div>
            <div class="space-y-1">
              <x-nav-link-sidebar :active="request()->routeIs('admin.tools*')" :href="route('admin.tools')" icon="tools">
                Image Tools
              </x-nav-link-sidebar>
            </div>
          </div>

          @if(auth()->user()->role === 'admin')
          <!-- Super Admin Section -->
          <div>
            <div class="px-3 mb-4">
                <span class="text-[10px] font-black tracking-[0.2em] text-rose-400 uppercase" :class="{ 'sr-only': sidebarMinimized }">Management</span>
            </div>
            <div class="space-y-1">
                <x-nav-link-sidebar :active="request()->url() === route('admin.users.index')" :href="route('admin.users.index')" icon="users">
                    Data Klien
                </x-nav-link-sidebar>
                <x-nav-link-sidebar :active="request()->routeIs('admin.packages.index')" :href="route('admin.packages.index')" icon="package">
                    Paket Layanan
                </x-nav-link-sidebar>
            </div>
          </div>
          @endif
        </nav>

        <!-- Sidebar Footer -->
        <div class="p-4 border-t border-zinc-100 transition-all duration-300">
          <button 
            @click="sidebarMinimized = !sidebarMinimized"
            class="w-full h-12 flex items-center justify-center rounded-xl bg-zinc-50 text-zinc-500 hover:bg-zinc-100 hover:text-zinc-900 transition-all">
            <svg x-show="!sidebarMinimized" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"/></svg>
            <svg x-show="sidebarMinimized" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7M5 5l7 7-7 7"/></svg>
            <span x-show="!sidebarMinimized" class="ml-3 font-bold text-sm">Sembunyikan</span>
          </button>
        </div>
      </div>
    </aside>

    <!-- Content Area -->
    <div class="flex-1 flex flex-col min-w-0">
      <!-- Navbar -->
      <header class="h-20 bg-white/80 backdrop-blur-md border-b border-zinc-200 sticky top-0 z-30 px-6 sm:px-10 flex items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <button @click="sidebarOpen = !sidebarOpen" class="lg:hidden p-2 rounded-xl bg-zinc-50 text-zinc-900 border border-zinc-100">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>

            <div class="hidden sm:flex items-center gap-3">
                 <div class="text-xs font-bold text-zinc-400 uppercase tracking-widest">Administrator</div>
                 <div class="w-1 h-1 rounded-full bg-zinc-300"></div>
                 <div class="text-xs font-bold text-indigo-600 uppercase tracking-widest">{{ $title ?? 'Overview' }}</div>
            </div>
            
            <div class="hidden xl:flex items-center gap-2 ml-4">
                <a href="{{ route('admin.templates') }}" class="px-4 py-2 bg-indigo-50 text-indigo-600 hover:bg-indigo-600 hover:text-white rounded-xl text-xs font-black uppercase tracking-widest transition-all">Tema</a>
                <a href="#" class="px-4 py-2 bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white rounded-xl text-xs font-black uppercase tracking-widest transition-all">Upgrade</a>
            </div>
        </div>

        <div class="flex items-center gap-4 ml-auto">
            <div class="hidden md:flex flex-col items-end text-right">
                <span class="text-sm font-bold text-zinc-900 leading-tight">{{ auth()->user()->name }}</span>
                <span class="text-[10px] font-black uppercase text-zinc-400 tracking-tighter">{{ auth()->user()->role === 'admin' ? 'Master Admin' : 'Premium Member' }}</span>
            </div>
            
            <div x-data="{ open: false }" class="relative">
                <button @click="open = !open" class="group relative w-12 h-12 flex items-center justify-center rounded-2xl bg-zinc-100 hover:ring-2 hover:ring-indigo-500/20 transition-all">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=6366f1&color=fff&bold=true" class="w-12 h-12 rounded-2xl object-cover" alt="User profile">
                </button>
                
                <div x-show="open" @click.away="open = false" x-cloak
                    class="absolute right-0 mt-3 w-56 bg-white border border-zinc-200 rounded-3xl shadow-2xl p-2 z-50 overflow-hidden transform origin-top-right transition-all">
                    <a href="#" class="flex items-center gap-3 p-3 rounded-2xl hover:bg-zinc-50 text-zinc-600 hover:text-zinc-900 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        <span class="text-sm font-bold">Profil Saya</span>
                    </a>
                    <a href="#" class="flex items-center gap-3 p-3 rounded-2xl hover:bg-zinc-50 text-zinc-600 hover:text-zinc-900 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <span class="text-sm font-bold">Pengaturan</span>
                    </a>
                    <hr class="my-2 border-zinc-100">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="w-full flex items-center gap-3 p-3 rounded-2xl hover:bg-rose-50 text-zinc-600 hover:text-rose-600 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                            <span class="text-sm font-bold">Keluar</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
      </header>

      <!-- Page Content -->
      <main class="flex-1 p-6 sm:p-10 max-w-[1600px] w-full mx-auto">
        <div class="mb-8 overflow-hidden">
             <div class="flex items-center gap-3 mb-2 animate-fade-in">
                  <span class="h-2 w-2 rounded-full bg-indigo-500"></span>
                  <span class="text-xs font-black uppercase text-zinc-400 tracking-widest">{{ $breadcrumb ?? 'Admin' }}</span>
             </div>
             <h1 class="text-4xl font-extrabold text-zinc-900 tracking-tight leading-none">{{ $heading ?? 'Dashboard' }}</h1>
        </div>

        @if(session('success'))
          <div class="mb-6 animate-slide-up">
            <div class="px-6 py-4 rounded-3xl bg-emerald-50 border border-emerald-100 text-emerald-800 flex items-center gap-3">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span class="text-sm font-bold">{{ session('success') }}</span>
            </div>
          </div>
        @endif

        @if($errors->any())
          <div class="mb-6 animate-slide-up">
            <div class="px-6 py-4 rounded-3xl bg-rose-50 border border-rose-100 text-rose-800">
                <div class="flex items-center gap-3 mb-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span class="text-sm font-black uppercase tracking-widest">Terdapat Kesalahan</span>
                </div>
                <ul class="list-disc pl-8 space-y-1">
                  @foreach($errors->all() as $e)<li class="text-sm font-medium">{{ $e }}</li>@endforeach
                </ul>
            </div>
          </div>
        @endif

        <div class="">
            @yield('content')
        </div>
      </main>
    </div>
  </div>
</body>
</html>
