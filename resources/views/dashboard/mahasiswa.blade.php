<!-- Mahasiswa Dashboard -->
<style>
    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .stat-card {
        animation: slideUp 0.6s ease-out forwards;
        transition: all 0.3s ease;
    }
    
    .stat-card:hover {
        transform: translateY(-5px);
    }
    
    .stat-card:nth-child(1) { animation-delay: 0.1s; }
    .stat-card:nth-child(2) { animation-delay: 0.2s; }
    .stat-card:nth-child(3) { animation-delay: 0.3s; }
    .stat-card:nth-child(4) { animation-delay: 0.4s; }
    
    .gradient-blue {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    
    .gradient-green {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    }
    
    .gradient-orange {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
    }
    
    .gradient-red {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
    }
    
    .icon-bg {
        width: 60px;
        height: 60px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
</style>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
    <!-- Progress Card -->
    <div class="stat-card bg-white overflow-hidden shadow-lg rounded-xl hover:shadow-2xl border-t-4 border-blue-500">
        <div class="p-6">
            <div class="flex items-center justify-between">
                <div class="flex-1">
                    <p class="text-sm font-semibold text-gray-600 uppercase tracking-wide">Progress Berkas</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $stats['progress_berkas'] }}/3</p>
                    <p class="text-xs text-gray-500 mt-1">berkas tervalidasi</p>
                </div>
                <div class="icon-bg gradient-blue">
                    <i class="fas fa-chart-line text-3xl text-white"></i>
                </div>
            </div>
            <div class="mt-4">
                <div class="bg-blue-100 rounded-full h-3 overflow-hidden">
                    <div class="gradient-blue h-3 rounded-full transition-all duration-500 shadow-md" 
                         style="width: {{ $stats['progress_percentage'] }}%"></div>
                </div>
                <p class="text-xs text-right text-blue-600 font-semibold mt-1">{{ $stats['progress_percentage'] }}%</p>
            </div>
        </div>
    </div>

    <!-- KHS Status -->
    <div class="stat-card bg-white overflow-hidden shadow-lg rounded-xl hover:shadow-2xl border-t-4 border-green-500">
        <div class="p-6">
            <div class="flex items-center justify-between">
                <div class="flex-1">
                    <p class="text-sm font-semibold text-gray-600 uppercase tracking-wide">KHS</p>
                    <p class="text-2xl font-bold mt-2
                        @if($stats['khs_status'] === 'tervalidasi') text-green-600
                        @elseif($stats['khs_status'] === 'belum_valid') text-red-600
                        @elseif($stats['khs_status'] === 'revisi') text-yellow-600
                        @else text-gray-600 @endif">
                        @if($stats['khs_status'] === 'tervalidasi') ✓ Tervalidasi
                        @elseif($stats['khs_status'] === 'belum_valid') ✗ Belum Valid
                        @elseif($stats['khs_status'] === 'revisi') ⟳ Revisi
                        @else ⊘ Belum Upload @endif
                    </p>
                </div>
                <div class="icon-bg gradient-green">
                    <i class="fas fa-file-alt text-3xl text-white"></i>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-gray-100">
                <p class="text-xs text-gray-500">Kartu Hasil Studi</p>
            </div>
        </div>
    </div>

    <!-- Surat Balasan Status -->
    <div class="stat-card bg-white overflow-hidden shadow-lg rounded-xl hover:shadow-2xl border-t-4 border-orange-500">
        <div class="p-6">
            <div class="flex items-center justify-between">
                <div class="flex-1">
                    <p class="text-sm font-semibold text-gray-600 uppercase tracking-wide">Surat Balasan</p>
                    <p class="text-2xl font-bold mt-2
                        @if($stats['surat_status'] === 'tervalidasi') text-green-600
                        @elseif($stats['surat_status'] === 'belum_valid') text-red-600
                        @elseif($stats['surat_status'] === 'revisi') text-yellow-600
                        @else text-gray-600 @endif">
                        @if($stats['surat_status'] === 'tervalidasi') ✓ Tervalidasi
                        @elseif($stats['surat_status'] === 'belum_valid') ✗ Belum Valid
                        @elseif($stats['surat_status'] === 'revisi') ⟳ Revisi
                        @else ⊘ Belum Upload @endif
                    </p>
                </div>
                <div class="icon-bg gradient-orange">
                    <i class="fas fa-envelope text-3xl text-white"></i>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-gray-100">
                <p class="text-xs text-gray-500">Balasan dari Instansi</p>
            </div>
        </div>
    </div>

    <!-- Laporan Status -->
    <div class="stat-card bg-white overflow-hidden shadow-lg rounded-xl hover:shadow-2xl border-t-4 border-red-500">
        <div class="p-6">
            <div class="flex items-center justify-between">
                <div class="flex-1">
                    <p class="text-sm font-semibold text-gray-600 uppercase tracking-wide">Laporan PKL</p>
                    <p class="text-2xl font-bold mt-2
                        @if($stats['laporan_status'] === 'tervalidasi') text-green-600
                        @elseif($stats['laporan_status'] === 'belum_valid') text-red-600
                        @elseif($stats['laporan_status'] === 'revisi') text-yellow-600
                        @else text-gray-600 @endif">
                        @if($stats['laporan_status'] === 'tervalidasi') ✓ Tervalidasi
                        @elseif($stats['laporan_status'] === 'belum_valid') ✗ Belum Valid
                        @elseif($stats['laporan_status'] === 'revisi') ⟳ Revisi
                        @else ⊘ Belum Upload @endif
                    </p>
                </div>
                <div class="icon-bg gradient-red">
                    <i class="fas fa-book text-3xl text-white"></i>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-gray-100">
                <p class="text-xs text-gray-500">Laporan Praktek Kerja</p>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<style>
    .action-card {
        position: relative;
        overflow: hidden;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }
    
    .action-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
        transition: left 0.5s;
    }
    
    .action-card:hover::before {
        left: 100%;
    }
    
    .action-card:hover {
        transform: translateY(-8px) scale(1.02);
    }
    
    .action-icon-wrapper {
        width: 70px;
        height: 70px;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s;
    }
    
    .action-card:hover .action-icon-wrapper {
        transform: rotate(10deg) scale(1.1);
    }
</style>

<div class="mt-8">
    <div class="flex items-center justify-between mb-6">
        <h3 class="text-2xl font-bold text-gray-900">🚀 Aksi Cepat</h3>
        <div class="flex items-center text-sm text-gray-500">
            <i class="far fa-lightbulb mr-2"></i>
            <span>Akses cepat ke fitur utama</span>
        </div>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <a href="{{ route('documents.index') }}" class="action-card bg-gradient-to-br from-blue-50 to-indigo-100 p-6 rounded-2xl shadow-lg hover:shadow-2xl border border-blue-200">
            <div class="flex items-center">
                <div class="action-icon-wrapper gradient-blue mr-5">
                    <i class="fas fa-upload text-3xl text-white"></i>
                </div>
                <div class="flex-1">
                    <h4 class="font-bold text-gray-900 text-lg mb-1">Upload Dokumen</h4>
                    <p class="text-sm text-gray-600">Upload KHS, Surat Balasan, atau Laporan</p>
                </div>
            </div>
            <div class="mt-4 flex items-center text-blue-600 text-sm font-semibold">
                <span>Mulai upload</span>
                <i class="fas fa-arrow-right ml-2"></i>
            </div>
        </a>

        <a href="{{ route('profile.index') }}" class="action-card bg-gradient-to-br from-green-50 to-emerald-100 p-6 rounded-2xl shadow-lg hover:shadow-2xl border border-green-200">
            <div class="flex items-center">
                <div class="action-icon-wrapper gradient-green mr-5">
                    <i class="fas fa-user text-3xl text-white"></i>
                </div>
                <div class="flex-1">
                    <h4 class="font-bold text-gray-900 text-lg mb-1">Profile</h4>
                    <p class="text-sm text-gray-600">Kelola data pribadi dan foto</p>
                </div>
            </div>
            <div class="mt-4 flex items-center text-green-600 text-sm font-semibold">
                <span>Lihat profile</span>
                <i class="fas fa-arrow-right ml-2"></i>
            </div>
        </a>

        <a href="#" class="action-card bg-gradient-to-br from-purple-50 to-pink-100 p-6 rounded-2xl shadow-lg hover:shadow-2xl border border-purple-200">
            <div class="flex items-center">
                <div class="action-icon-wrapper" style="background: linear-gradient(135deg, #9333ea 0%, #c026d3 100%);">
                    <i class="fas fa-calendar text-3xl text-white"></i>
                </div>
                <div class="flex-1 ml-5">
                    <h4 class="font-bold text-gray-900 text-lg mb-1">Jadwal Seminar</h4>
                    <p class="text-sm text-gray-600">Lihat jadwal seminar PKL</p>
                </div>
            </div>
            <div class="mt-4 flex items-center text-purple-600 text-sm font-semibold">
                <span>Lihat jadwal</span>
                <i class="fas fa-arrow-right ml-2"></i>
            </div>
        </a>
    </div>
</div>

<!-- Info Banner -->
<div class="mt-8">
    <div class="bg-gradient-to-r from-amber-50 via-orange-50 to-yellow-50 border-l-4 border-amber-400 rounded-xl shadow-lg overflow-hidden">
        <div class="p-6">
            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-amber-400 rounded-full flex items-center justify-center">
                        <i class="fas fa-lightbulb text-white text-xl"></i>
                    </div>
                </div>
                <div class="ml-4 flex-1">
                    <h4 class="text-lg font-bold text-gray-900 mb-2">💡 Tips & Informasi</h4>
                    <ul class="space-y-2 text-sm text-gray-700">
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-green-500 mr-2 mt-1"></i>
                            <span>Pastikan semua dokumen sudah divalidasi sebelum mengikuti seminar PKL</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-green-500 mr-2 mt-1"></i>
                            <span>Upload dokumen dalam format PDF dengan ukuran maksimal 2MB</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-green-500 mr-2 mt-1"></i>
                            <span>Periksa email secara berkala untuk notifikasi validasi dokumen</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Statistics Summary -->
<div class="mt-8">
    <div class="bg-gradient-to-br from-indigo-500 to-purple-600 rounded-2xl shadow-2xl overflow-hidden">
        <div class="px-6 py-8">
            <h3 class="text-2xl font-bold text-white mb-6 flex items-center">
                <i class="fas fa-chart-bar mr-3"></i>
                Ringkasan Status
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white/10 backdrop-blur-sm rounded-xl p-5 border border-white/20">
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-white/80 text-sm font-medium">Total Dokumen</span>
                        <i class="fas fa-file text-white/60 text-xl"></i>
                    </div>
                    <p class="text-4xl font-bold text-white">3</p>
                    <p class="text-white/70 text-xs mt-2">KHS, Surat, Laporan</p>
                </div>
                
                <div class="bg-white/10 backdrop-blur-sm rounded-xl p-5 border border-white/20">
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-white/80 text-sm font-medium">Tervalidasi</span>
                        <i class="fas fa-check-circle text-green-400 text-xl"></i>
                    </div>
                    <p class="text-4xl font-bold text-white">{{ $stats['progress_berkas'] }}</p>
                    <p class="text-white/70 text-xs mt-2">Dokumen disetujui</p>
                </div>
                
                <div class="bg-white/10 backdrop-blur-sm rounded-xl p-5 border border-white/20">
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-white/80 text-sm font-medium">Progress</span>
                        <i class="fas fa-percentage text-white/60 text-xl"></i>
                    </div>
                    <p class="text-4xl font-bold text-white">{{ $stats['progress_percentage'] }}%</p>
                    <p class="text-white/70 text-xs mt-2">Kelengkapan dokumen</p>
                </div>
            </div>
        </div>
    </div>
</div>
