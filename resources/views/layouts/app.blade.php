<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'CareerMatch')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>[x-cloak] { display: none !important; }</style>
    <script>
        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark')
        } else {
            document.documentElement.classList.remove('dark')
        }
    </script>
</head>
<body class="bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-100 font-sans antialiased transition-colors duration-200"
      x-data="{ 
          darkMode: localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches),
          toggleTheme() {
              this.darkMode = !this.darkMode;
              if (this.darkMode) {
                  document.documentElement.classList.add('dark');
                  localStorage.theme = 'dark';
              } else {
                  document.documentElement.classList.remove('dark');
                  localStorage.theme = 'light';
              }
          }
      }">
    
    @auth
        @if(Auth::user()->role === 'job_seeker')
        <!-- Navigasi Khusus Job Seeker -->
        <nav class="bg-white dark:bg-gray-900 shadow-sm border-b border-gray-200 dark:border-gray-800 sticky top-0 z-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center space-x-8">
                        <a href="{{ route('job_seeker.dashboard') }}" class="text-2xl font-extrabold text-[#0c1327] dark:text-white tracking-tight">
                            <span class="text-blue-600">kerja</span>match
                        </a>
                        <!-- Menu ala JobStreet (Dinamis) -->
                        <div class="hidden md:flex space-x-6 text-sm font-medium">
                            <a href="{{ route('job_seeker.dashboard') }}" 
                               class="pb-5 mt-5 transition-colors {{ request()->routeIs('job_seeker.dashboard', 'job_seeker.jobs.*') ? 'text-gray-900 dark:text-white border-b-2 border-blue-600' : 'text-gray-500 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white' }}">
                               Cari lowongan
                            </a>
                            <a href="{{ route('job_seeker.profile.edit') }}" 
                               class="pb-5 mt-5 transition-colors {{ request()->routeIs('job_seeker.profile.*') ? 'text-gray-900 dark:text-white border-b-2 border-blue-600' : 'text-gray-500 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white' }}">
                                Profil
                            </a>
                        </div>
                    </div>
                    
                    <div class="flex items-center space-x-4">
                        <button @click="toggleTheme()" class="p-2 text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-full transition-colors">
                            <svg x-show="darkMode" x-cloak class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" clip-rule="evenodd"></path></svg>
                            <svg x-show="!darkMode" x-cloak class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path></svg>
                        </button>
                        
                        <!-- Lonceng Notifikasi Job Seeker -->
                        {{-- 
                        <div x-data="{ open: false }" class="relative">
                            <button @click="open = !open" class="p-2 text-gray-500 dark:text-gray-400 hover:text-blue-600 dark:hover:text-blue-400 relative focus:outline-none transition-colors">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                                @if(Auth::user()->unreadNotifications->count() > 0)
                                    <span class="absolute top-1 right-1 flex h-3 w-3">
                                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                                        <span class="relative inline-flex rounded-full h-3 w-3 bg-red-500"></span>
                                    </span>
                                @endif
                            </button>
                            <div x-show="open" @click.outside="open = false" x-transition x-cloak class="absolute right-0 mt-2 w-80 sm:w-96 bg-white dark:bg-gray-800 rounded-md shadow-lg overflow-hidden z-50 border border-gray-200 dark:border-gray-700">
                                <div class="px-4 py-3 bg-gray-50 dark:bg-gray-900/50 border-b border-gray-200 dark:border-gray-700 flex justify-between items-center">
                                    <span class="text-sm font-bold text-gray-700 dark:text-white">Notifikasi</span>
                                    @if(Auth::user()->unreadNotifications->count() > 0)
                                        <a href="{{ route('notifications.readAll') }}" class="text-xs text-blue-600 dark:text-blue-400 hover:underline">Tandai dibaca semua</a>
                                    @endif
                                </div>
                                <div class="max-h-80 overflow-y-auto">
                                    @forelse(Auth::user()->notifications as $notif)
                                        <a href="{{ route('notifications.read', $notif->id) }}" class="block px-4 py-3 border-b border-gray-100 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors {{ $notif->read_at ? 'opacity-60' : 'bg-blue-50 dark:bg-blue-900/20' }}">
                                            <p class="text-sm text-gray-800 dark:text-gray-200">
                                                <strong>{{ $notif->data['company_name'] ?? 'Perusahaan' }}</strong> telah 
                                                @if(isset($notif->data['status']))
                                                    @if($notif->data['status'] === 'accepted')
                                                        <span class="text-green-600 dark:text-green-400 font-bold">Menerima</span>
                                                    @elseif($notif->data['status'] === 'rejected')
                                                        <span class="text-red-600 dark:text-red-400 font-bold">Menolak</span>
                                                    @else
                                                        <span class="text-yellow-600 dark:text-yellow-400 font-bold">Mereview</span>
                                                    @endif
                                                @endif
                                                lamaran Anda untuk posisi <span class="font-semibold">{{ $notif->data['job_title'] ?? 'Pekerjaan' }}</span>.
                                            </p>
                                            <span class="text-xs text-gray-500 dark:text-gray-400 mt-1 block">{{ $notif->created_at->diffForHumans() }}</span>
                                        </a>
                                    @empty
                                        <div class="px-4 py-6 text-sm text-gray-500 dark:text-gray-400 text-center">Belum ada pemberitahuan baru.</div>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                        --}}
                        <form action="{{ route('logout') }}" method="POST" class="m-0 p-0 ml-2">
                            @csrf
                            <button type="submit" class="text-sm font-semibold text-gray-700 dark:text-gray-300 hover:text-red-600 transition-colors">Logout</button>
                        </form>
                    </div>
                </div>
            </div>
        </nav>

        @elseif(Auth::user()->role === 'company')
        <!-- Navigasi Khusus Perusahaan -->
        <nav class="bg-[#0c1327] shadow-sm border-b border-gray-800 sticky top-0 z-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center space-x-8">
                        <a href="{{ route('company.dashboard') }}" class="text-2xl font-extrabold text-white tracking-tight">
                            <span class="text-[#e60278]">kerja</span>match <span class="text-xs text-gray-400 font-normal uppercase ml-1 border border-gray-600 px-2 py-0.5 rounded">Employer</span>
                        </a>
                        <div class="hidden md:flex space-x-6 text-sm font-medium">
                            <a href="{{ route('company.dashboard') }}" class="text-gray-300 hover:text-white pb-5 mt-5 transition-colors {{ request()->routeIs('company.dashboard') ? 'border-b-2 border-[#e60278] text-white' : '' }}">Dasbor</a>
                            <a href="{{ route('company.profile.edit') }}" class="text-gray-300 hover:text-white pb-5 mt-5 transition-colors {{ request()->routeIs('company.profile.*') ? 'border-b-2 border-[#e60278] text-white' : '' }}">Profil Perusahaan</a>
                            <a href="{{ route('company.jobs.index') }}" class="text-gray-300 hover:text-white pb-5 mt-5 transition-colors {{ request()->routeIs('company.jobs.*') ? 'border-b-2 border-[#e60278] text-white' : '' }}">Kelola Lowongan</a>
                            <a href="{{ route('company.applicants.index') }}" class="text-gray-300 hover:text-white pb-5 mt-5 transition-colors {{ request()->routeIs('company.applicants.*') ? 'border-b-2 border-[#e60278] text-white' : '' }}">Data Pelamar</a>
                        </div>
                    </div>
                    <div class="flex items-center">
                        <span class="text-sm font-medium text-gray-300 mr-4">{{ Auth::user()->name }}</span>
                        <form action="{{ route('logout') }}" method="POST" class="m-0 p-0">
                            @csrf
                            <button type="submit" class="text-sm font-semibold text-red-400 hover:text-red-300 transition-colors">Logout</button>
                        </form>
                    </div>
                </div>
            </div>
        </nav>
        @endif
    @endauth

    <main class="min-h-screen flex flex-col {{ auth()->guest() ? 'justify-center py-12' : 'py-8' }} sm:px-6 lg:px-8">
        @yield('content')
    </main>

    <footer class="bg-white dark:bg-gray-900 border-t border-gray-200 dark:border-gray-800 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="flex flex-col md:flex-row justify-between items-center space-y-4 md:space-y-0">
                <div class="text-sm text-gray-500 dark:text-gray-400">
                    &copy; {{ date('Y') }} CareerMatch. Hak Cipta Dilindungi.
                </div>
                
                <!-- Kontak WhatsApp -->
                <div class="flex items-center space-x-3">
                    <span class="text-sm text-gray-500 dark:text-gray-400 font-medium">Butuh Bantuan?</span>
                    <!-- Ganti angka 628... dengan nomor WA Admin Anda (gunakan 62 pengganti 0) -->
                    <a href="https://wa.me/6288973155397" target="_blank" rel="noopener noreferrer" 
                       class="text-green-500 hover:text-green-600 dark:hover:text-green-400 transition-colors flex items-center space-x-1.5 bg-green-50 dark:bg-green-900/20 px-3 py-1.5 rounded-full border border-green-100 dark:border-green-800/30"
                       title="Hubungi Admin via WhatsApp">
                        <!-- Ikon SVG WhatsApp -->
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M11.99 2C6.47 2 2 6.48 2 12c0 1.76.45 3.42 1.25 4.88L2 22l5.31-1.21A9.957 9.957 0 0012 22c5.52 0 10-4.48 10-10S17.52 2 11.99 2zM12 20.08c-1.55 0-3.03-.41-4.32-1.12l-.31-.17-3.21.73.74-3.15-.19-.31A7.95 7.95 0 014.01 12c0-4.41 3.59-8 8-8s8 3.59 8 8-3.59 8-8 8zm4.07-5.59c-.22-.11-1.32-.65-1.52-.72-.2-.08-.34-.11-.49.11-.15.22-.57.72-.7.87-.13.15-.26.17-.49.06-.22-.11-.94-.35-1.79-1.11-.66-.59-1.1-1.32-1.24-1.55-.13-.22-.01-.35.1-.46.11-.1.22-.26.34-.39.11-.13.15-.22.22-.36.08-.15.04-.28-.01-.39-.06-.11-.49-1.18-.67-1.61-.18-.43-.36-.37-.49-.38-.13-.01-.27-.01-.42-.01-.15 0-.39.06-.59.28-.2.22-.76.74-.76 1.8 0 1.06.78 2.08.89 2.22.11.15 1.52 2.31 3.68 3.25.51.22.91.35 1.23.45.52.17.99.14 1.36.09.42-.06 1.32-.54 1.5-1.06.18-.52.18-.97.13-1.06-.05-.09-.2-.15-.42-.26z" />
                        </svg>
                        <span class="text-sm font-bold">WhatsApp</span>
                    </a>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>