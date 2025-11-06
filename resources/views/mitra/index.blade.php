@extends('layouts.app')

@section('title', 'Instansi Mitra - SIPP PKL')

@section('content')
<style>
    .header-mitra {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        background-image: 
            linear-gradient(135deg, rgba(102, 126, 234, 0.95) 0%, rgba(118, 75, 162, 0.95) 100%),
            url('https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80');
        background-size: cover;
        background-position: center;
    }
    
    .ranking-badge {
        position: absolute;
        top: -10px;
        left: -10px;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        font-weight: bold;
        color: white;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        z-index: 10;
        border: 3px solid white;
    }
    
    .rank-1 { background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%); }
    .rank-2 { background: linear-gradient(135deg, #2563eb 0%, #60a5fa 100%); }
    .rank-3 { background: linear-gradient(135deg, #3b82f6 0%, #93c5fd 100%); }
    .rank-other { background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%); }
    
    .mitra-card {
        position: relative;
        transition: all 0.3s ease;
    }
    
    .mitra-card:hover {
        transform: translateY(-8px);
    }
    
    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.8; }
    }
    
    .pulse-animation {
        animation: pulse 2s ease-in-out infinite;
    }
</style>

<div class="space-y-6">
    <!-- Header -->
    <div class="header-mitra shadow-2xl rounded-2xl overflow-hidden">
        <div class="px-6 py-10">
            <div class="flex items-center justify-between">
                <div>
                    <div class="flex items-center">
                        <div class="w-14 h-14 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center mr-4">
                            <i class="fas fa-handshake text-3xl text-white"></i>
                        </div>
                        <div>
                            <h1 class="text-4xl font-bold text-white drop-shadow-lg">
                                Instansi Mitra
                            </h1>
                            <p class="text-white/90 mt-1 text-lg drop-shadow">Daftar instansi mitra PKL</p>
                        </div>
                    </div>
                </div>
                <div class="hidden md:block">
                    <div class="bg-white/20 backdrop-blur-sm rounded-xl px-6 py-4 border border-white/30">
                        <div class="text-white text-center">
                            <div class="w-12 h-12 bg-white/20 rounded-lg flex items-center justify-center mx-auto mb-2">
                                <i class="fas fa-building text-2xl"></i>
                            </div>
                            <p class="text-3xl font-bold">{{ $mitra->count() }}</p>
                            <p class="text-sm text-white/80">Total Mitra</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Search & Filter Section -->
    <div class="bg-white shadow-lg rounded-2xl p-6 border border-gray-100">
        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
            <i class="fas fa-filter mr-2 text-indigo-600"></i>
            Pencarian & Filter
        </h3>
        <form method="GET" action="{{ route('mitra') }}" class="flex flex-wrap gap-3">
            <div class="flex-1 min-w-[300px]">
                <div class="relative">
                    <input type="text" 
                           name="search" 
                           id="searchInput"
                           value="{{ request('search') }}"
                           placeholder="Cari berdasarkan nama, alamat, atau kontak..."
                           class="w-full pl-10 pr-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all">
                    <i class="fas fa-search absolute left-3 top-4 text-gray-400"></i>
                </div>
            </div>
            
            <button type="submit" 
                    class="px-6 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-xl hover:from-blue-700 hover:to-indigo-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-all shadow-md hover:shadow-lg font-medium">
                <i class="fas fa-search mr-2"></i>Cari
            </button>

            @if(request('sort') === 'ranking')
                <a href="{{ request()->fullUrlWithQuery(['sort' => null]) }}" 
                   class="px-6 py-3 bg-gradient-to-r from-gray-600 to-gray-700 text-white rounded-xl hover:from-gray-700 hover:to-gray-800 focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition-all shadow-md hover:shadow-lg font-medium">
                    <i class="fas fa-sort-alpha-down mr-2"></i>Urutkan Abjad
                </a>
            @else
                <a href="{{ request()->fullUrlWithQuery(['sort' => 'ranking']) }}" 
                   class="px-6 py-3 bg-gradient-to-r from-indigo-600 to-blue-700 text-white rounded-xl hover:from-indigo-700 hover:to-blue-800 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-all shadow-md hover:shadow-lg font-medium">
                    <i class="fas fa-sort-amount-down mr-2"></i>Urutkan Peringkat
                </a>
            @endif

            @if(request('search'))
            <a href="{{ route('mitra') }}" 
               class="px-5 py-3 bg-gradient-to-r from-red-500 to-pink-600 text-white rounded-xl hover:from-red-600 hover:to-pink-700 focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition-all shadow-md hover:shadow-lg font-medium">
                <i class="fas fa-times mr-2"></i>Reset
            </a>
            @endif
        </form>
        
        @if(request('search'))
        <div class="mt-3">
            <p class="text-sm text-gray-600">
                Hasil pencarian untuk: <span class="font-medium">"{{ request('search') }}"</span>
            </p>
        </div>
        @endif
    </div>

    <!-- Info Text for Ranking -->
    @if(request('sort') === 'ranking')
    <div class="bg-gradient-to-r from-blue-50 via-indigo-50 to-blue-50 border-l-4 border-blue-500 rounded-xl shadow-md p-5">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <div class="w-12 h-12 bg-gradient-to-br from-blue-600 to-indigo-600 rounded-lg flex items-center justify-center">
                    <i class="fas fa-sort-amount-down text-xl text-white"></i>
                </div>
            </div>
            <div class="ml-4">
                <h4 class="text-lg font-bold text-gray-900">Mode Peringkat Aktif</h4>
                <p class="text-sm text-gray-700 mt-1">Instansi mitra diurutkan berdasarkan peringkat terbaik. Lihat badge angka di pojok kiri setiap kartu.</p>
            </div>
        </div>
    </div>
    @endif

    <!-- Mitra List -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($mitra as $m)
        <div class="mitra-card bg-white shadow-xl rounded-2xl p-6 hover:shadow-2xl transition-all duration-300 group border-2 {{ $loop->iteration <= 3 && request('sort') === 'ranking' ? 'border-blue-400' : 'border-gray-100' }}">
            
            <!-- Ranking Badge -->
            @if(request('sort') === 'ranking')
                <div class="ranking-badge 
                    @if($loop->iteration == 1) rank-1
                    @elseif($loop->iteration == 2) rank-2
                    @elseif($loop->iteration == 3) rank-3
                    @else rank-other
                    @endif">
                    {{ $loop->iteration }}
                </div>
            @endif
            
            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <div class="h-14 w-14 rounded-xl bg-gradient-to-br from-blue-600 to-indigo-700 flex items-center justify-center group-hover:scale-110 transition-transform duration-300 shadow-lg">
                        <i class="fas fa-building text-white text-xl"></i>
                    </div>
                </div>
                <div class="ml-4 flex-1">
                    <h3 class="text-lg font-bold text-gray-900 group-hover:text-blue-600 transition-colors duration-300">{{ $m->nama }}</h3>
                    
                    @if($m->alamat)
                    <div class="mt-2">
                        <div class="flex items-start">
                            <i class="fas fa-map-marker-alt text-gray-400 mr-2 mt-1"></i>
                            <p class="text-sm text-gray-600">{{ $m->alamat }}</p>
                        </div>
                    </div>
                    @endif
                    
                    @if($m->kontak)
                    <div class="mt-2">
                        <div class="flex items-center">
                            <i class="fas fa-phone text-gray-400 mr-2"></i>
                            <p class="text-sm text-gray-600">{{ $m->kontak }}</p>
                        </div>
                    </div>
                    @endif

                    <!-- Kriteria Penilaian -->
                    <div class="mt-4 pt-4 border-t-2 border-gray-100">
                        <h4 class="text-sm font-bold text-gray-700 mb-3 flex items-center">
                            <i class="fas fa-clipboard-check text-blue-600 mr-2"></i>
                            Kriteria Penilaian
                        </h4>
                        <div class="space-y-2.5">
                            <div class="flex items-center justify-between bg-gradient-to-r from-blue-50 to-blue-100 rounded-lg p-2">
                                <div class="flex items-center">
                                    <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center mr-2">
                                        <i class="fas fa-road text-white text-xs"></i>
                                    </div>
                                    <p class="text-sm text-gray-700 font-medium">Jarak</p>
                                </div>
                                <span class="text-sm font-bold text-blue-700">{{ $m->jarak }} km</span>
                            </div>
                            
                            <div class="flex items-center justify-between bg-gradient-to-r from-indigo-50 to-indigo-100 rounded-lg p-2">
                                <div class="flex items-center">
                                    <div class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center mr-2">
                                        <i class="fas fa-dollar-sign text-white text-xs"></i>
                                    </div>
                                    <p class="text-sm text-gray-700 font-medium">Honor</p>
                                </div>
                                <span class="text-sm font-bold {{ $m->honor > 0 ? 'text-green-600' : 'text-gray-500' }}">
                                    {{ $m->honor > 0 ? 'Ada' : 'Tidak Ada' }}
                                </span>
                            </div>
                            
                            <div class="flex items-center justify-between bg-gradient-to-r from-blue-50 to-blue-100 rounded-lg p-2">
                                <div class="flex items-center">
                                    <div class="w-8 h-8 bg-blue-700 rounded-lg flex items-center justify-center mr-2">
                                        <i class="fas fa-building text-white text-xs"></i>
                                    </div>
                                    <p class="text-sm text-gray-700 font-medium">Fasilitas</p>
                                </div>
                                <span class="text-sm font-bold {{ $m->fasilitas > 0 ? 'text-green-600' : 'text-gray-500' }}">
                                    {{ $m->fasilitas > 0 ? 'Ada' : 'Tidak Ada' }}
                                </span>
                            </div>
                            
                            <div class="flex items-center justify-between bg-gradient-to-r from-indigo-50 to-indigo-100 rounded-lg p-2">
                                <div class="flex items-center">
                                    <div class="w-8 h-8 bg-indigo-700 rounded-lg flex items-center justify-center mr-2">
                                        <i class="fas fa-graduation-cap text-white text-xs"></i>
                                    </div>
                                    <p class="text-sm text-gray-700 font-medium">Kesesuaian</p>
                                </div>
                                <span class="text-sm font-bold {{ $m->kesesuaian_jurusan > 0 ? 'text-green-600' : 'text-gray-500' }}">
                                    {{ $m->kesesuaian_jurusan > 0 ? 'Ada' : 'Tidak Ada' }}
                                </span>
                            </div>
                            
                            <div class="flex items-center justify-between bg-gradient-to-r from-blue-50 to-blue-100 rounded-lg p-2">
                                <div class="flex items-center">
                                    <div class="w-8 h-8 bg-blue-800 rounded-lg flex items-center justify-center mr-2">
                                        <i class="fas fa-check-circle text-white text-xs"></i>
                                    </div>
                                    <p class="text-sm text-gray-700 font-medium">Kebersihan</p>
                                </div>
                                <span class="text-sm font-bold {{ $m->tingkat_kebersihan > 0 ? 'text-green-600' : 'text-gray-500' }}">
                                    {{ $m->tingkat_kebersihan > 0 ? 'Ada' : 'Tidak Ada' }}
                                </span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-4 flex items-center justify-between bg-gradient-to-r from-gray-50 to-gray-100 rounded-xl p-3">
                        <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-bold bg-gradient-to-r from-green-400 to-emerald-500 text-white shadow-md">
                            <i class="fas fa-check-circle mr-1"></i>
                            Mitra Aktif
                        </span>
                        
                        <div class="flex items-center bg-white rounded-lg px-3 py-1.5 shadow-sm">
                            <i class="fas fa-users text-indigo-600 mr-2"></i>
                            <span class="font-bold text-indigo-600">{{ $m->total_applications }}</span>
                            <span class="ml-1 text-xs text-gray-600">mahasiswa</span>
                        </div>
                    </div>
                    
                    <!-- Pilih Mitra Button -->
                    <div class="mt-4 pt-4 border-t-2 border-gray-100">
                        <button onclick="selectMitra({{ $m->id }}, '{{ $m->nama }}')" 
                                class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 text-white py-3 px-4 rounded-xl hover:from-blue-700 hover:to-indigo-700 focus:outline-none focus:ring-4 focus:ring-blue-300 transition-all duration-200 font-bold shadow-lg hover:shadow-xl transform hover:scale-105">
                            <i class="fas fa-check-circle mr-2"></i>Pilih Instansi Mitra
                        </button>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full">
            <div class="bg-gradient-to-br from-gray-50 to-gray-100 shadow-xl rounded-2xl p-12 text-center border-2 border-gray-200">
                @if(request('search'))
                    <div class="w-20 h-20 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-search text-4xl text-white"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-3">Tidak Ditemukan</h3>
                    <p class="text-gray-600 mb-6">Tidak ada instansi mitra yang sesuai dengan pencarian "<span class="font-bold text-blue-600">{{ request('search') }}</span>".</p>
                    <a href="{{ route('mitra') }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-xl hover:from-blue-700 hover:to-indigo-700 transition-all shadow-lg hover:shadow-xl font-bold">
                        <i class="fas fa-arrow-left mr-2"></i>Lihat Semua Mitra
                    </a>
                @else
                    <div class="w-20 h-20 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-building text-4xl text-white"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-3">Belum Ada Mitra</h3>
                    <p class="text-gray-600">Belum ada instansi mitra yang terdaftar dalam sistem.</p>
                @endif
            </div>
        </div>
        @endforelse
    </div>
</div>

<script>
// Auto-focus search input when page loads
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.focus();
    }
});

// Function to select mitra and redirect to documents page
function selectMitra(mitraId, mitraName) {
    // Show loading state
    const button = event.target;
    const originalText = button.innerHTML;
    button.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Memproses...';
    button.disabled = true;
    
    // Send AJAX request to save selected mitra
    fetch('{{ route("documents.select-mitra") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            mitra_id: mitraId
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Redirect to documents page with success message
            window.location.href = '{{ route("documents.index") }}?tab=surat-balasan&mitra_selected=' + mitraId + '&success=' + encodeURIComponent('Instansi mitra "' + mitraName + '" berhasil dipilih!');
        } else {
            alert('Terjadi kesalahan: ' + (data.message || 'Gagal memilih instansi mitra'));
            button.innerHTML = originalText;
            button.disabled = false;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Terjadi kesalahan saat memilih instansi mitra');
        button.innerHTML = originalText;
        button.disabled = false;
    });
}
</script>
@endsection