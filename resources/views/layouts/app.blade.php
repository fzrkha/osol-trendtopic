
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Trending Topic')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
        <div class="container-fluid px-5">
            <a class="navbar-brand fw-bold" href="/">OSOL TrendTopic</a>

            <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#navbarContent">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarContent">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="/">Dashboard</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('dataset') ? 'active' : '' }}" href="/dataset">Dataset</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('preprocessing') ? 'active' : '' }}" href="/preprocessing">Preprocessing</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('ngrams') ? 'active' : '' }}" href="/ngrams">BnGrams</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
