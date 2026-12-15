
@extends('layouts.app')

@section('title', 'Dataset - OSOL TrendTopic')

@section('content')

<div class="container py-5">

    {{-- Header --}}
    <div class="mb-4">
        <h2 class="fw-bold mb-1">Dataset</h2>
        <p class="text-muted mb-0">
            Kelola dan masukkan dataset tweet melalui file CSV.
        </p>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- Upload CSV --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <h5 class="fw-bold mb-1">Import Dataset</h5>
            <p class="text-muted small mb-3">
                Unggah dataset dalam format CSV.
            </p>

            <form action="/upload-csv" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label for="file" class="form-label">Pilih File CSV</label>
                    <input
                        type="file"
                        name="file"
                        id="file"
                        class="form-control"
                        accept=".csv"
                        required
                    >
                </div>

                <button type="submit" class="btn btn-dark">
                    Import Dataset
                </button>
            </form>
        </div>
    </div>

    {{-- Tabel Tweet --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h5 class="fw-bold mb-1">Data Tweet</h5>
                    <p class="text-muted small mb-0">
                        Daftar tweet yang sudah tersimpan di database.
                    </p>
                </div>

                <form action="/delete-dataset" method="POST"
                    onsubmit="return confirm('Yakin ingin menghapus seluruh data tweet?')">
                    @csrf

                    <button type="submit" class="btn btn-danger btn-sm">
                        Hapus Seluruh Data
                    </button>
                </form>
            </div>

            <form action="/dataset" method="GET" class="d-flex gap-2 mb-3">

                <!-- Filter Timeslot -->
                <select name="timeslot" class="form-select" style="max-width: 180px;">
                    <option value="">Semua Timeslot</option>

                    @foreach($timeslots as $slot)
                        <option value="{{ $slot }}"
                            {{ request('timeslot') == $slot ? 'selected' : '' }}>
                            Timeslot {{ $slot }}
                        </option>
                    @endforeach
                </select>

                <!-- Sorting Timeslot -->
                <select name="sort" class="form-select" style="max-width: 180px;">
                    <option value="desc" {{ request('sort', 'desc') == 'desc' ? 'selected' : '' }}>
                        Timeslot Terbaru
                    </option>

                    <option value="asc" {{ request('sort') == 'asc' ? 'selected' : '' }}>
                        Timeslot Terlama
                    </option>
                </select>

                <button type="submit" class="btn btn-primary">
                    Terapkan
                </button>

                <a href="/dataset" class="btn btn-secondary">
                    Reset
                </a>

            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No.</th>
                            <th>Text</th>
                            <th>Text Preprocessing</th>
                            <th>Tanggal</th>
                            <th>Timeslot</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($tweets as $tweet)
                            <tr>
                                <td>{{ $loop->iteration + ($tweets->currentPage() - 1) * $tweets->perPage() }}</td>
                                <td>{{ $tweet->text }}</td>
                                <td>{{ $tweet->text_preprocessing ?? '-' }}</td>
                                <td>{{ $tweet->tanggal }}</td>
                                <td>
                                    <span class="badge text-bg-secondary">
                                        {{ $tweet->timeslot }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    Belum ada data tweet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $tweets->links('pagination::bootstrap-5') }}
            </div>

        </div>
    </div>

</div>

@endsection
