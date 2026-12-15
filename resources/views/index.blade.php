
@extends('layouts.app')

@section('title', 'Dashboard - OSOL TrendTopic')

@section('content')

<div class="container py-5">

    {{-- Header --}}
    <div class="mb-4">
        <h2 class="fw-bold mb-1">Dashboard</h2>
        <p class="text-muted mb-0">
            Ringkasan aktivitas deteksi Trending Topic menggunakan metode BN-Grams.
        </p>
    </div>

    {{-- Statistik --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-2">Total Tweet</p>
                    <h2 class="fw-bold mb-0">{{ $totalTweet }}</h2>
                    <small class="text-muted">Tweet tersimpan</small>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-2">Timeslot Aktif</p>
                    <h2 class="fw-bold mb-0">{{ $timeslot }}</h2>
                    <small class="text-muted">Total unggahan dataset</small>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-2">Status Analisis</p>
                    <h5 class="fw-bold mb-2">
                        <span class="badge text-bg-secondary">Belum tersedia</span>
                    </h5>
                    <small class="text-muted">Menunggu proses analisis</small>
                </div>
            </div>
        </div>

    </div>

    {{-- Trending Topic --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h5 class="fw-bold mb-1">Trending Topic</h5>
                    <p class="text-muted mb-0">
                        Hasil deteksi topik berdasarkan dataset.
                    </p>
                </div>
            </div>

            <div class="text-center py-5">
                <h6 class="text-muted">Belum ada hasil analisis</h6>
                <p class="text-muted small mb-0">
                    Hasil trending topic akan ditampilkan setelah proses analisis dilakukan.
                </p>
            </div>

        </div>
    </div>

</div>

@endsection
