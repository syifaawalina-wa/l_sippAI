<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sistem Informasi Pengelolaan PKL')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .nav-link {
            color: #6b7280;
            transition: all 0.2s;
            position: relative;
            display: flex;
            align-items: center;
            padding: 8px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 500;
        }
        .nav-link:hover { color: #2563eb; background-color: #f8fafc; }
        .nav-link.active {
            color: #1e40af; background-color: #eff6ff; font-weight: 600;
        }
        .nav-link.active::after {
            content: '';
            position: absolute; bottom: -2px; left: 50%;
            transform: translateX(-50%);
            width: calc(100% - 24px); height: 3px;
            background-color: #2563eb; border-radius: 2px;
        }
        .nav-container { display: flex; align-items: center; gap: 8px; }
        
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            background-attachment: fixed;
            min-height: 100vh;
        }
        
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: 
                radial-gradient(circle at 20% 50%, rgba(120, 119, 198, 0.08) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(255, 77, 77, 0.08) 0%, transparent 50%),
                radial-gradient(circle at 40% 20%, rgba(72, 219, 251, 0.08) 0%, transparent 50%);
            pointer-events: none;
            z-index: 0;
        }
        
        main, nav, footer {
            position: relative;
            z-index: 1;
        }
    </style>
</head>
<body>
    @auth
    <!-- Navigation -->
    <nav class="fixed top-0 left-0 right-0 z-50 bg-white/95 backdrop-blur-md shadow-lg border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <div class="flex-shrink-0 flex items-center">
                        <a href="{{ route('dashboard') }}" class="flex items-center text-xl font-bold text-gray-900 hover:text-blue-600 transition-colors">
                            <i class="fas fa-graduation-cap text-2xl text-indigo-600 mr-2"></i>
                            SIP PKL
                        </a>
                    </div>
                    
                    <!-- Navigation Menu -->
                    <div class="hidden md:block ml-10">
                        <div class="nav-container">
                            @if(auth()->user()->role === 'mahasiswa')
                                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                                    <i class="fas fa-home mr-2"></i>Dashboard
                                </a>
                                <a href="{{ route('documents.index') }}" class="nav-link {{ request()->routeIs('documents.*') ? 'active' : '' }}">
                                    <i class="fas fa-file-upload mr-2"></i>Pemberkasan
                                </a>
                                @if(\App\Models\SystemSetting::isEnabled('instansi_mitra_enabled'))
                                    <a href="{{ route('mitra') }}" class="nav-link {{ request()->routeIs('mitra') ? 'active' : '' }}">
                                        <i class="fas fa-building mr-2"></i>Instansi Mitra
                                    </a>
                                @else
                                    <span class="nav-link opacity-50 cursor-not-allowed" title="Fitur masih terkunci">
                                        <i class="fas fa-building mr-2"></i>Instansi Mitra
                                    </span>
                                @endif
                                
                                @if(\App\Models\SystemSetting::isEnabled('jadwal_seminar_enabled'))
                                    <a href="{{ route('jadwal-seminar') }}" class="nav-link {{ request()->routeIs('jadwal-seminar') ? 'active' : '' }}">
                                        <i class="fas fa-calendar-alt mr-2"></i>Jadwal Seminar
                                    </a>
                                @else
                                    <span class="nav-link opacity-50 cursor-not-allowed" title="Fitur masih terkunci">
                                        <i class="fas fa-calendar-alt mr-2"></i>Jadwal Seminar
                                    </span>
                                @endif
                            @elseif(auth()->user()->role === 'dospem')
                                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                                    <i class="fas fa-home mr-2"></i>Dashboard
                                </a>
                                <a href="{{ route('dospem.validation') }}" class="nav-link {{ request()->routeIs('dospem.validation') ? 'active' : '' }}">
                                    <i class="fas fa-file-alt mr-2"></i>Berkas Mahasiswa
                                </a>
                                @if(\App\Models\SystemSetting::isEnabled('penilaian_enabled'))
                                    <a href="{{ route('dospem.penilaian') }}" class="nav-link {{ request()->routeIs('dospem.penilaian') ? 'active' : '' }}">
                                        <i class="fas fa-clipboard-check mr-2"></i>Penilaian
                                    </a>
                                @else
                                    <span class="nav-link opacity-50 cursor-not-allowed" title="Fitur masih terkunci">
                                        <i class="fas fa-clipboard-check mr-2"></i>Penilaian
                                    </span>
                                @endif
                                
                                @if(\App\Models\SystemSetting::isEnabled('jadwal_seminar_enabled'))
                                    <a href="{{ route('jadwal-seminar') }}" class="nav-link {{ request()->routeIs('jadwal-seminar') ? 'active' : '' }}">
                                        <i class="fas fa-calendar-alt mr-2"></i>Jadwal Seminar
                                    </a>
                                @else
                                    <span class="nav-link opacity-50 cursor-not-allowed" title="Fitur masih terkunci">
                                        <i class="fas fa-calendar-alt mr-2"></i>Jadwal Seminar
                                    </span>
                                @endif
                            @elseif(auth()->user()->role === 'admin')
                                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                                    <i class="fas fa-home mr-2"></i>Dashboard
                                </a>
                                <a href="{{ route('admin.kelola-data') }}" class="nav-link {{ request()->routeIs('admin.kelola-data') ? 'active' : '' }}">
                                    <i class="fas fa-cogs mr-2"></i>Menu Kelola
                                </a>
                                <a href="{{ route('admin.system-settings') }}" class="nav-link {{ request()->routeIs('admin.system-settings') ? 'active' : '' }}">
                                    <i class="fas fa-sliders-h mr-2"></i>Menu Sistem
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
                
                <div class="flex items-center space-x-4">
                    <!-- Profile Button -->
                    <a href="{{ route('profile.index') }}" class="text-gray-500 hover:text-gray-700" title="Profile">
                        <i class="fas fa-user"></i>
                    </a>
                    
                    <!-- Activity Log Button (Hidden for Mahasiswa) -->
                    @if(auth()->user()->role !== 'mahasiswa')
                    <a href="{{ route('activity') }}" class="text-gray-500 hover:text-gray-700" title="Log Aktivitas">
                        <i class="fas fa-history"></i>
                    </a>
                    @endif
                    
                    <!-- Settings Button -->
                    <a href="{{ route('profile.settings') }}" class="text-gray-500 hover:text-gray-700" title="Pengaturan">
                        <i class="fas fa-cog"></i>
                    </a>
                </div>
            </div>
        </div>
    </nav>
    @endauth

    <!-- Main Content -->
    <main class="py-6 @auth pt-24 @endauth">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <!-- Footer -->
    <footer class="border-t mt-12 bg-gradient-to-r from-indigo-50 via-purple-50 to-pink-50 backdrop-blur-sm">
        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row items-center justify-between">
                <div class="flex items-center mb-4 md:mb-0">
                    <i class="fas fa-graduation-cap text-2xl text-indigo-600 mr-3"></i>
                    <div>
                        <p class="text-sm font-semibold text-gray-700">Sistem Informasi Pengelolaan PKL</p>
                        <p class="text-xs text-gray-500">Politeknik Negeri Tanah Laut</p>
                    </div>
                </div>
                <div class="flex items-center space-x-6">
                    <a href="#" class="text-gray-600 hover:text-indigo-600 transition-colors">
                        <i class="fas fa-info-circle mr-1"></i>
                        <span class="text-sm">Bantuan</span>
                    </a>
                    <a href="#" class="text-gray-600 hover:text-indigo-600 transition-colors">
                        <i class="fas fa-envelope mr-1"></i>
                        <span class="text-sm">Kontak</span>
                    </a>
                </div>
            </div>
            <div class="mt-4 pt-4 border-t border-gray-200">
                <p class="text-center text-xs text-gray-500">
                    &copy; {{ date('Y') }} Sistem Informasi Pengelolaan PKL. All rights reserved. Made with <span class="text-red-500">❤</span>
                </p>
            </div>
        </div>
    </footer>

    {{-- ====== tambahkan baris ini agar @push('scripts') dari view lain ikut dirender ====== --}}
    @stack('scripts')
</body>
</html>
