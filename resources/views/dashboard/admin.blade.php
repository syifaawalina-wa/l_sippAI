<!-- Admin Dashboard -->

<!-- Menu Kelola Section -->
<div class="mb-8">
    <div class="flex items-center justify-between mb-6">
        <h3 class="text-2xl font-bold text-gray-900 flex items-center">
            <div class="w-10 h-10 bg-gradient-to-br from-blue-600 to-indigo-600 rounded-lg flex items-center justify-center mr-3">
                <i class="fas fa-cog text-white"></i>
            </div>
            Menu Kelola
        </h3>
        <span class="text-sm text-gray-500">Panel Manajemen Sistem</span>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
        <a href="{{ route('admin.kelola-akun') }}" class="group bg-white p-5 rounded-xl shadow-md hover:shadow-xl transition-all duration-300 border-2 border-gray-200 hover:border-blue-400 hover:-translate-y-1">
            <div class="flex flex-col items-center text-center">
                <div class="w-14 h-14 bg-gradient-to-br from-blue-600 to-indigo-700 rounded-xl flex items-center justify-center mb-3 group-hover:scale-110 transition-transform shadow-lg">
                    <i class="fas fa-users-cog text-2xl text-white"></i>
                </div>
                <h4 class="font-bold text-gray-900 mb-1">Kelola Akun</h4>
                <p class="text-xs text-gray-600">Kelola user dan role</p>
            </div>
        </a>

        <a href="{{ route('admin.kelola-mitra') }}" class="group bg-white p-5 rounded-xl shadow-md hover:shadow-xl transition-all duration-300 border-2 border-gray-200 hover:border-green-400 hover:-translate-y-1">
            <div class="flex flex-col items-center text-center">
                <div class="w-14 h-14 bg-gradient-to-br from-green-600 to-emerald-700 rounded-xl flex items-center justify-center mb-3 group-hover:scale-110 transition-transform shadow-lg">
                    <i class="fas fa-building text-2xl text-white"></i>
                </div>
                <h4 class="font-bold text-gray-900 mb-1">Kelola Mitra</h4>
                <p class="text-xs text-gray-600">Kelola data mitra PKL</p>
            </div>
        </a>

        <a href="{{ route('admin.validation') }}" class="group bg-white p-5 rounded-xl shadow-md hover:shadow-xl transition-all duration-300 border-2 border-gray-200 hover:border-purple-400 hover:-translate-y-1">
            <div class="flex flex-col items-center text-center">
                <div class="w-14 h-14 bg-gradient-to-br from-purple-600 to-pink-700 rounded-xl flex items-center justify-center mb-3 group-hover:scale-110 transition-transform shadow-lg">
                    <i class="fas fa-file-alt text-2xl text-white"></i>
                </div>
                <h4 class="font-bold text-gray-900 mb-1">Berkas Mahasiswa</h4>
                <p class="text-xs text-gray-600">Validasi dokumen</p>
            </div>
        </a>

        <a href="{{ route('admin.jadwal-seminar.manage') }}" class="group bg-white p-5 rounded-xl shadow-md hover:shadow-xl transition-all duration-300 border-2 border-gray-200 hover:border-orange-400 hover:-translate-y-1">
            <div class="flex flex-col items-center text-center">
                <div class="w-14 h-14 bg-gradient-to-br from-orange-600 to-amber-700 rounded-xl flex items-center justify-center mb-3 group-hover:scale-110 transition-transform shadow-lg">
                    <i class="fas fa-calendar-alt text-2xl text-white"></i>
                </div>
                <h4 class="font-bold text-gray-900 mb-1">Jadwal Seminar</h4>
                <p class="text-xs text-gray-600">Kelola jadwal seminar</p>
            </div>
        </a>

        <a href="{{ route('admin.rubrik.index') }}" class="group bg-white p-5 rounded-xl shadow-md hover:shadow-xl transition-all duration-300 border-2 border-gray-200 hover:border-indigo-400 hover:-translate-y-1">
            <div class="flex flex-col items-center text-center">
                <div class="w-14 h-14 bg-gradient-to-br from-indigo-600 to-blue-700 rounded-xl flex items-center justify-center mb-3 group-hover:scale-110 transition-transform shadow-lg">
                    <i class="fas fa-clipboard-list text-2xl text-white"></i>
                </div>
                <h4 class="font-bold text-gray-900 mb-1">Kelola Rubrik</h4>
                <p class="text-xs text-gray-600">Kelola rubrik penilaian</p>
            </div>
        </a>
    </div>
</div>

<!-- Statistics Cards -->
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
</style>

<div class="mb-8">
    <h3 class="text-xl font-bold text-gray-900 mb-4 flex items-center">
        <i class="fas fa-chart-pie text-blue-600 mr-2"></i>
        Status Berkas
    </h3>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Mahasiswa -->
        <div class="stat-card bg-white overflow-hidden shadow-xl rounded-2xl border-t-4 border-blue-500 hover:shadow-2xl">
            <div class="p-6">
                <div class="flex items-center justify-between mb-3">
                    <div class="flex-1">
                        <p class="text-sm font-semibold text-gray-600 uppercase tracking-wide">Total Mahasiswa</p>
                        <p class="text-3xl font-bold text-gray-900 mt-2">{{ $stats['total_mahasiswa'] ?? 0 }}</p>
                        <p class="text-xs text-gray-500 mt-1">mahasiswa terdaftar</p>
                    </div>
                    <div class="w-14 h-14 bg-gradient-to-br from-blue-500 to-blue-700 rounded-xl flex items-center justify-center shadow-lg">
                        <i class="fas fa-users text-white text-2xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Dosen -->
        <div class="stat-card bg-white overflow-hidden shadow-xl rounded-2xl border-t-4 border-green-500 hover:shadow-2xl">
            <div class="p-6">
                <div class="flex items-center justify-between mb-3">
                    <div class="flex-1">
                        <p class="text-sm font-semibold text-gray-600 uppercase tracking-wide">Total Dosen</p>
                        <p class="text-3xl font-bold text-gray-900 mt-2">{{ $stats['total_dosen'] ?? 0 }}</p>
                        <p class="text-xs text-gray-500 mt-1">dosen pembimbing</p>
                    </div>
                    <div class="w-14 h-14 bg-gradient-to-br from-green-500 to-green-700 rounded-xl flex items-center justify-center shadow-lg">
                        <i class="fas fa-chalkboard-teacher text-white text-2xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Mitra -->
        <div class="stat-card bg-white overflow-hidden shadow-xl rounded-2xl border-t-4 border-purple-500 hover:shadow-2xl">
            <div class="p-6">
                <div class="flex items-center justify-between mb-3">
                    <div class="flex-1">
                        <p class="text-sm font-semibold text-gray-600 uppercase tracking-wide">Total Mitra</p>
                        <p class="text-3xl font-bold text-gray-900 mt-2">{{ $stats['total_mitra'] ?? 0 }}</p>
                        <p class="text-xs text-gray-500 mt-1">instansi mitra</p>
                    </div>
                    <div class="w-14 h-14 bg-gradient-to-br from-purple-500 to-purple-700 rounded-xl flex items-center justify-center shadow-lg">
                        <i class="fas fa-building text-white text-2xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Berkas Pending -->
        <div class="stat-card bg-white overflow-hidden shadow-xl rounded-2xl border-t-4 border-yellow-500 hover:shadow-2xl">
            <div class="p-6">
                <div class="flex items-center justify-between mb-3">
                    <div class="flex-1">
                        <p class="text-sm font-semibold text-gray-600 uppercase tracking-wide">Berkas Pending</p>
                        <p class="text-3xl font-bold text-yellow-600 mt-2">{{ $stats['berkas_pending'] ?? 0 }}</p>
                        <p class="text-xs text-gray-500 mt-1">menunggu validasi</p>
                    </div>
                    <div class="w-14 h-14 bg-gradient-to-br from-yellow-500 to-orange-600 rounded-xl flex items-center justify-center shadow-lg">
                        <i class="fas fa-clock text-white text-2xl"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Statistics Overview -->
<div class="mt-8">
    <!-- Berkas Status -->
    <div class="bg-white shadow rounded-lg mb-6">
        <div class="px-4 py-5 sm:p-6">
            <h3 class="text-lg leading-6 font-medium text-gray-900">Status Berkas</h3>
            <div class="mt-5">
                @php
                    $totalBerkas = ($stats['berkas_pending'] ?? 0) + ($stats['berkas_tervalidasi'] ?? 0) + ($stats['berkas_belum_valid'] ?? 0);
                    $tervalidasiPercent = $totalBerkas > 0 ? round((($stats['berkas_tervalidasi'] ?? 0) / $totalBerkas) * 100) : 0;
                    $pendingPercent = $totalBerkas > 0 ? round((($stats['berkas_pending'] ?? 0) / $totalBerkas) * 100) : 0;
                    $belumValidPercent = $totalBerkas > 0 ? round((($stats['berkas_belum_valid'] ?? 0) / $totalBerkas) * 100) : 0;
                @endphp
                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-600">Tervalidasi</span>
                        <span class="text-sm font-medium text-green-600">{{ $tervalidasiPercent }}%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-green-600 h-2 rounded-full" style="width: {{ $tervalidasiPercent }}%"></div>
                    </div>
                    
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-600">Menunggu Validasi</span>
                        <span class="text-sm font-medium text-yellow-600">{{ $pendingPercent }}%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-yellow-600 h-2 rounded-full" style="width: {{ $pendingPercent }}%"></div>
                    </div>
                    
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-600">Belum Valid</span>
                        <span class="text-sm font-medium text-red-600">{{ $belumValidPercent }}%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-red-600 h-2 rounded-full" style="width: {{ $belumValidPercent }}%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <!-- Unassigned Students -->
    @if(isset($stats['unassigned_students']) && $stats['unassigned_students']->count() > 0)
    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6 mb-6">
        <div class="flex items-center mb-4">
            <i class="fas fa-exclamation-triangle text-yellow-600 mr-2"></i>
            <h3 class="text-lg font-medium text-yellow-800">Mahasiswa Belum Punya Dospem</h3>
        </div>
        <div class="space-y-3">
            @foreach($stats['unassigned_students'] as $student)
            <div class="bg-white p-4 rounded-lg border border-yellow-200">
                <div class="flex items-center justify-between">
                    <div>
                        <h4 class="font-medium text-gray-900">{{ $student->name }}</h4>
                        <p class="text-sm text-gray-600">NIM: {{ $student->profilMahasiswa->nim ?? 'Belum diisi' }} | Email: {{ $student->email }}</p>
                    </div>
                    <div class="flex items-center space-x-2">
                        <select onchange="assignDospem({{ $student->id }}, this.value)" 
                                class="text-sm border border-gray-300 rounded-md px-3 py-1 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Pilih Dospem</option>
                            @foreach(\App\Models\User::where('role', 'dospem')->get() as $dospem)
                                <option value="{{ $dospem->id }}">{{ $dospem->name }}</option>
                            @endforeach
                        </select>
                        <button onclick="assignDospem({{ $student->id }}, this.previousElementSibling.value)" 
                                class="bg-blue-600 text-white px-3 py-1 rounded-md hover:bg-blue-700 text-sm">
                            <i class="fas fa-check"></i>
                        </button>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <div class="flex justify-between items-center">
                <h3 class="text-lg leading-6 font-medium text-gray-900">Aktivitas Terbaru</h3>
                <a href="{{ route('activity') }}" class="text-sm text-blue-600 hover:text-blue-800 font-medium">
                    Tampilkan semua
                </a>
            </div>
            <div class="mt-5">
                @if(isset($stats['recent_activities']) && $stats['recent_activities']->count() > 0)
                    <div class="space-y-4">
                        @foreach($stats['recent_activities'] as $activity)
                        <div class="bg-gray-50 rounded-lg p-4">
                            <div class="flex items-start justify-between">
                                <div class="flex items-start space-x-3">
                                    <div class="flex-shrink-0">
                                        @if($activity->tipe === 'upload_dokumen')
                                            <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                                                <i class="fas fa-upload text-blue-600 text-sm"></i>
                                            </div>
                                        @elseif($activity->tipe === 'validasi_dokumen')
                                            <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                                                <i class="fas fa-check text-green-600 text-sm"></i>
                                            </div>
                                        @elseif($activity->tipe === 'login')
                                            <div class="w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center">
                                                <i class="fas fa-sign-in-alt text-purple-600 text-sm"></i>
                                            </div>
                                        @elseif($activity->tipe === 'logout')
                                            <div class="w-8 h-8 bg-red-100 rounded-full flex items-center justify-center">
                                                <i class="fas fa-sign-out-alt text-red-600 text-sm"></i>
                                            </div>
                                        @else
                                            <div class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center">
                                                <i class="fas fa-info-circle text-gray-600 text-sm"></i>
                                            </div>
                                        @endif
                                    </div>
                                    
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-medium text-gray-900">
                                            @if(is_array($activity->pesan))
                                                @if($activity->pesan['action'] === 'upload_dokumen')
                                                    {{ $activity->pesan['mahasiswa'] }} mengunggah berkas {{ $activity->pesan['document_type'] }}
                                                @elseif($activity->pesan['action'] === 'validasi_dokumen')
                                                    {{ $activity->user->name }} memvalidasi dokumen {{ $activity->pesan['document_type'] }} milik {{ $activity->pesan['mahasiswa'] }}
                                                @elseif($activity->pesan['action'] === 'login')
                                                    {{ $activity->pesan['user'] }} ({{ ucfirst($activity->pesan['role']) }}) melakukan login
                                                @elseif($activity->pesan['action'] === 'logout')
                                                    {{ $activity->pesan['user'] }} ({{ ucfirst($activity->pesan['role']) }}) melakukan logout
                                                @elseif($activity->pesan['action'] === 'register_google')
                                                    {{ $activity->pesan['user'] }} telah registrasi via Google sebagai {{ ucfirst($activity->pesan['role']) }}
                                                @else
                                                    {{ $activity->pesan['message'] ?? json_encode($activity->pesan) }}
                                                @endif
                                            @else
                                                {{ $activity->pesan }}
                                            @endif
                                        </p>
                                        
                                        @if($activity->pesan['file_name'] ?? false)
                                            <p class="text-sm text-gray-500 mt-1">
                                                <i class="fas fa-file mr-1"></i>{{ $activity->pesan['file_name'] }}
                                            </p>
                                        @endif
                                    </div>
                                </div>
                                
                                <div class="text-right">
                                    <p class="text-xs text-gray-500">
                                        {{ $activity->tanggal_dibuat->format('d M Y H:i') }}
                                    </p>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                        @if($activity->tipe === 'upload_dokumen') bg-blue-100 text-blue-800
                                        @elseif($activity->tipe === 'validasi_dokumen') bg-green-100 text-green-800
                                        @elseif($activity->tipe === 'login') bg-purple-100 text-purple-800
                                        @elseif($activity->tipe === 'logout') bg-red-100 text-red-800
                                        @else bg-gray-100 text-gray-800 @endif">
                                        {{ ucfirst(str_replace('_', ' ', $activity->tipe)) }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-4">
                        <p class="text-sm text-gray-500">Belum ada aktivitas terbaru</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
function assignDospem(studentId, dospemId) {
    if (!dospemId) {
        alert('Pilih dospem terlebih dahulu!');
        return;
    }
    
    if (confirm('Yakin ingin menetapkan dospem untuk mahasiswa ini?')) {
        fetch(`/admin/assign-dospem`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                student_id: studentId,
                dospem_id: dospemId
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Gagal menetapkan dospem: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan saat menetapkan dospem');
        });
    }
}
</script>
