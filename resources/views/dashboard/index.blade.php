@extends('layouts.app')

@section('title', 'Dashboard - SIPP PKL')

@section('content')
<style>
    .dashboard-container {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        background-image: 
            linear-gradient(135deg, rgba(102, 126, 234, 0.9) 0%, rgba(118, 75, 162, 0.9) 100%),
            url('https://images.unsplash.com/photo-1523050854058-8df90110c9f1?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        min-height: 200px;
        border-radius: 20px;
        position: relative;
        overflow: hidden;
    }
    
    .dashboard-container::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: radial-gradient(circle at 20% 50%, rgba(255, 255, 255, 0.1) 0%, transparent 50%),
                    radial-gradient(circle at 80% 80%, rgba(255, 255, 255, 0.1) 0%, transparent 50%);
    }
    
    .welcome-content {
        position: relative;
        z-index: 1;
    }
    
    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-10px); }
    }
    
    .floating-icon {
        animation: float 3s ease-in-out infinite;
    }
</style>

<div class="space-y-6">
    <!-- Enhanced Welcome Section with Background -->
    <div class="dashboard-container overflow-hidden shadow-2xl">
        <div class="welcome-content px-6 py-8 sm:p-10">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl md:text-4xl font-bold text-white drop-shadow-lg">
                         Selamat datang, {{ auth()->user()->name }}!
                    </h1>
                    <p class="mt-2 text-lg text-white/90 drop-shadow">
                        Anda login sebagai <span class="font-semibold bg-white/20 px-3 py-1 rounded-full">{{ ucfirst(auth()->user()->role) }}</span>
                    </p>
                    <div class="mt-4 flex items-center gap-3 text-white/80">
                        <i class="far fa-calendar-alt"></i>
                        <span>{{ \Carbon\Carbon::now()->isoFormat('dddd, D MMMM Y') }}</span>
                    </div>
                </div>
                <div class="hidden md:block floating-icon">
                    <i class="fas fa-graduation-cap text-white/30 text-8xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Role-based Dashboard Content -->
    @if(auth()->user()->role === 'mahasiswa')
        @include('dashboard.mahasiswa', ['stats' => $stats ?? []])
    @elseif(auth()->user()->role === 'dospem')
        @include('dashboard.dospem', ['stats' => $stats ?? []])
    @elseif(auth()->user()->role === 'admin')
        @include('dashboard.admin', ['stats' => $stats ?? []])
    @endif
</div>
@endsection