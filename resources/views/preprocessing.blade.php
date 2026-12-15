
@extends('layouts.app')

@section('title', 'Preprocessing - OSOL TrendTopic')

@section('content')

<div class="container py-5">

    <div class="mb-4">
        <h2 class="fw-bold mb-1">Preprocessing</h2>
        <p class="text-muted mb-0">
            Proses pembersihan teks tweet sebelum ekstraksi n-gram.
        </p>
    </div>

    @if(session('success'))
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

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <div class="d-flex justify-content-between align-items-center mb-3">

                <h5 class="mb-0">Preprocessing Text</h5>

                <form action="/preprocessing/run" method="POST" id="preprocessingForm">
                    @csrf

                    <button type="submit" class="btn btn-primary" id="preprocessingButton">
                        <span id="buttonText">Mulai Preprocessing</span>

                        <span id="loadingSpinner" class="spinner-border spinner-border-sm ms-2 d-none"
                            role="status">
                        </span>
                    </button>
                </form>

            </div>

            <form action="/preprocessing" method="GET" class="d-flex gap-2 mb-3">

                <select name="status" class="form-select" style="max-width: 220px;">
                    <option value="">Semua Data</option>

                    <option value="belum" {{ request('status') == 'belum' ? 'selected' : '' }}>
                        Belum Preprocessing
                    </option>

                    <option value="sudah" {{ request('status') == 'sudah' ? 'selected' : '' }}>
                        Sudah Preprocessing
                    </option>
                </select>

                <button type="submit" class="btn btn-primary">
                    Filter
                </button>

                <a href="/preprocessing" class="btn btn-secondary">
                    Reset
                </a>

            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No.</th>
                            <th>Full Text</th>
                            <th>Hasil Preprocessing</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($tweets as $tweet)
                            <tr>
                                <td>
                                    {{ $loop->iteration + ($tweets->currentPage() - 1) * $tweets->perPage() }}
                                </td>
                                <td>{{ $tweet->text }}</td>
                                <td>{{ $tweet->text_preprocessing ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted py-4">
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

<script>
    document.getElementById('preprocessingForm').addEventListener('submit', function () {
        const button = document.getElementById('preprocessingButton');
        const text = document.getElementById('buttonText');
        const spinner = document.getElementById('loadingSpinner');

        button.disabled = true;
        text.textContent = 'Sedang Memproses...';
        spinner.classList.remove('d-none');
    });
</script>

@endsection
