<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Absensi PKL</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-slate-100 font-sans">
    <div class="flex h-screen overflow-hidden">
        
        <aside class="w-64 bg-indigo-900 text-white flex flex-col shadow-2xl z-10">
            <div class="p-4 border-b border-indigo-800">
                <a href="{{ auth()->user()->role == 'admin' ? route('admin.profile') : route('participant.profile') }}" 
                   class="flex items-center space-x-3 p-2 rounded-xl transition duration-200 hover:bg-indigo-800 group">
                    
                    @if(auth()->user()->participant && auth()->user()->participant->foto)
                        <img src="{{ asset('uploads/profiles/'.auth()->user()->participant->foto) }}" 
                             class="w-11 h-11 rounded-full object-cover border-2 border-indigo-400 group-hover:border-white">
                    @else
                        <div class="w-11 h-11 rounded-full bg-indigo-500 flex items-center justify-center text-xl font-bold border-2 border-indigo-400 group-hover:border-white">
                            {{ substr(auth()->user()->name ?? 'U', 0, 1) }}
                        </div>
                    @endif
                    
                    <div class="overflow-hidden">
                        <p class="font-bold text-sm truncate group-hover:text-indigo-200">{{ auth()->user()->name ?? 'Guest' }}</p>
                        <p class="text-[10px] text-indigo-300 uppercase tracking-widest flex items-center">
                            {{ auth()->user()->role ?? 'Role' }}
                            <i class="fas fa-chevron-right ml-2 opacity-0 group-hover:opacity-100 transition-all duration-300 transform group-hover:translate-x-1"></i>
                        </p>
                    </div>
                </a>
            </div>

            <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
                {{-- MENU ADMIN --}}
                @if(auth()->check() && auth()->user()->role == 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-indigo-800 transition {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-800 border-l-4 border-indigo-400' : '' }}">
                        <i class="fas fa-chart-line w-5"></i> <span>Dashboard</span>
                    </a>
                    <a href="{{ route('admin.participants') }}" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-indigo-800 transition {{ request()->routeIs('admin.participants') ? 'bg-indigo-800 border-l-4 border-indigo-400' : '' }}">
                        <i class="fas fa-users w-5"></i> <span>Data Peserta</span>
                    </a>
                @endif
                
                {{-- MENU PESERTA --}}
                @if(auth()->check() && auth()->user()->role == 'peserta')
                    <a href="{{ route('participant.dashboard') }}" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-indigo-800 transition {{ request()->routeIs('participant.dashboard') ? 'bg-indigo-800 border-l-4 border-indigo-400 shadow-md' : '' }}">
                        <i class="fas fa-qrcode w-5"></i> 
                        <span class="font-medium">Tampilkan QR</span>
                    </a>

                    <a href="{{ route('participant.scanner') }}" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-indigo-800 transition {{ request()->routeIs('participant.scanner') ? 'bg-indigo-800 border-l-4 border-indigo-400 shadow-md' : '' }}">
                        <i class="fas fa-camera w-5"></i> 
                        <span class="font-medium">Scan Absensi</span>
                    </a>

                    <a href="{{ route('participant.history') }}" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-indigo-800 transition {{ request()->routeIs('participant.history') ? 'bg-indigo-800 border-l-4 border-indigo-400 shadow-md' : '' }}">
                        <i class="fas fa-history w-5"></i> 
                        <span class="font-medium">Riwayat Absen</span>
                    </a>
                @endif
            </nav>

            <div class="p-4 border-t border-indigo-800">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full flex items-center space-x-3 p-3 rounded-lg text-red-300 hover:bg-red-900 hover:text-white transition">
                        <i class="fas fa-sign-out-alt"></i> <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        <main class="flex-1 overflow-y-auto p-8 text-slate-800">
            @yield('content')
        </main>
        
    </div>
</body>
</html>