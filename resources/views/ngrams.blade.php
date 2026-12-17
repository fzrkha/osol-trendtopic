
@extends('layouts.app')

@section('title', 'N-Grams - OSOL TrendTopic')

@section('content')

<div class="container py-5">

    <div class="mb-4">
        <h2 class="fw-bold mb-1">N-Grams</h2>
        <p class="text-muted mb-0">
            Proses ekstraksi Bigram dan Trigram dari hasil preprocessing.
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

                <h5 class="mb-0">Data</h5>

            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No.</th>
                            <th>Full Text</th>
                            <th>Preprocessing</th>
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

    <div class="card border-0 shadow-sm mt-5">
        <div class="card-body p-4">

            <div class="d-flex justify-content-between align-items-center mb-3">

                <h5 class="mb-0">Ekstraksi N-Grams</h5>

                <form action="/ngrams/run" method="POST" id="ngramsForm">
                    @csrf

                    <button type="submit" class="btn btn-primary" id="ngramsButton">
                        <span id="buttonText">Mulai Ekstraksi</span>

                        <span id="loadingSpinner" class="spinner-border spinner-border-sm ms-2 d-none"
                            role="status">
                        </span>
                    </button>
                </form>

            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No.</th>
                            <th>Bigram</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($bigram as $item)

                            <tr>
                                <td>
                                    {{ $loop->iteration }}
                                </td>

                                <td>{{ $item->bigram ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    Ekstraksi belum dilakukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $bigram->links('pagination::bootstrap-5') }}
            </div>

        </div>
    </div>

</div>

<script>
    document.getElementById('ngramsForm').addEventListener('submit', function () {
        const button = document.getElementById('ngramsButton');
        const text = document.getElementById('buttonText');
        const spinner = document.getElementById('loadingSpinner');

        button.disabled = true;
        text.textContent = 'Sedang Mengekstraksi...';
        spinner.classList.remove('d-none');
    });
</script>

@endsection
