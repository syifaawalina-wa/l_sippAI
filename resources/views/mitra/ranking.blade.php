@extends('layouts.app')

@section('title', 'Peringkat Mitra - SIPP PKL')

@section('content')
<style>
    .rank-badge {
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
        border: 3px solid white;
    }
    
    .rank-1-badge { background: linear-gradient(135deg, #FFD700 0%, #FFA500 100%); }
    .rank-2-badge { background: linear-gradient(135deg, #C0C0C0 0%, #808080 100%); }
    .rank-3-badge { background: linear-gradient(135deg, #CD7F32 0%, #8B4513 100%); }
    .rank-other-badge { background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%); }
</style>

<div class="space-y-6">
    <!-- Header -->
    <div class="bg-gradient-to-r from-amber-500 via-orange-500 to-yellow-500 shadow-2xl rounded-2xl overflow-hidden">
        <div class="px-6 py-10">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-4xl font-bold text-white drop-shadow-lg flex items-center">
                        🏆 Peringkat Instansi Mitra
                    </h1>
                    <p class="text-white/90 mt-2 text-lg drop-shadow">Daftar peringkat berdasarkan metode SAW (Simple Additive Weighting)</p>
                </div>
                <div class="hidden md:block">
                    <div class="bg-white/20 backdrop-blur-sm rounded-xl px-6 py-4 border border-white/30">
                        <div class="text-white text-center">
                            <i class="fas fa-medal text-3xl mb-2"></i>
                            <p class="text-sm text-white/80">Ranking System</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Info Banner -->
    <div class="bg-gradient-to-r from-blue-50 via-indigo-50 to-purple-50 border-l-4 border-indigo-400 rounded-xl shadow-lg p-5">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <i class="fas fa-info-circle text-3xl text-indigo-600"></i>
            </div>
            <div class="ml-4">
                <h4 class="text-lg font-bold text-gray-900">ℹ️ Tentang Peringkat</h4>
                <p class="text-sm text-gray-700 mt-1">Peringkat dihitung berdasarkan 5 kriteria: Jarak, Honor, Fasilitas, Kesesuaian Jurusan, dan Tingkat Kebersihan menggunakan metode SAW.</p>
            </div>
        </div>
    </div>

    <!-- Ranking Table -->
    <div class="bg-white shadow-2xl rounded-2xl overflow-hidden border border-gray-200">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gradient-to-r from-indigo-600 to-purple-600">
                    <tr>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-white uppercase tracking-wider">
                            <i class="fas fa-trophy mr-2"></i>Peringkat
                        </th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-white uppercase tracking-wider">
                            <i class="fas fa-building mr-2"></i>Nama Instansi
                        </th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-white uppercase tracking-wider">
                            <i class="fas fa-map-marker-alt mr-2"></i>Alamat
                        </th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-white uppercase tracking-wider">
                            <i class="fas fa-star mr-2"></i>Skor Akhir
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($rankedMitra as $item)
                    <tr class="hover:bg-gradient-to-r hover:from-gray-50 hover:to-indigo-50 transition-colors {{ $loop->iteration <= 3 ? 'bg-amber-50/30' : '' }}">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="rank-badge 
                                    @if($loop->iteration == 1) rank-1-badge
                                    @elseif($loop->iteration == 2) rank-2-badge
                                    @elseif($loop->iteration == 3) rank-3-badge
                                    @else rank-other-badge
                                    @endif">
                                    {{ $loop->iteration }}
                                </div>
                                @if($loop->iteration == 1)
                                    <span class="ml-3 text-2xl">🥇</span>
                                @elseif($loop->iteration == 2)
                                    <span class="ml-3 text-2xl">🥈</span>
                                @elseif($loop->iteration == 3)
                                    <span class="ml-3 text-2xl">🥉</span>
                                @endif
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm font-bold text-gray-900">{{ $item['nama'] }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-600">{{ $item['alamat'] }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-4 py-2 inline-flex text-sm leading-5 font-bold rounded-xl 
                                @if($loop->iteration == 1) bg-gradient-to-r from-yellow-400 to-orange-500 text-white
                                @elseif($loop->iteration == 2) bg-gradient-to-r from-gray-300 to-gray-500 text-white
                                @elseif($loop->iteration == 3) bg-gradient-to-r from-amber-600 to-orange-700 text-white
                                @else bg-gradient-to-r from-indigo-100 to-purple-100 text-indigo-800
                                @endif shadow-md">
                                {{ number_format($item['score'], 4) }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-16 text-center">
                            <div class="w-20 h-20 bg-gradient-to-br from-gray-400 to-gray-600 rounded-full flex items-center justify-center mx-auto mb-6">
                                <i class="fas fa-building text-4xl text-white"></i>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-900 mb-2">🏢 Belum Ada Data</h3>
                            <p class="text-gray-600">Belum ada data mitra untuk diranking.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
