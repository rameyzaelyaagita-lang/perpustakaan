<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="d-flex">

    {{-- SIDEBAR --}}
    <div class="bg-dark text-white p-3 vh-100" style="width: 250px;">
        <h4 class="text-center mb-4">📚 Admin</h4>

        <ul class="nav nav-pills flex-column mb-auto">

            <li class="nav-item">
                <a href="{{ route('books.index') }}"
                   class="nav-link text-white {{ request()->routeIs('books.*') ? 'active bg-primary' : '' }}">
                    📖 Buku
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('transactions.index') }}"
                   class="nav-link text-white {{ request()->routeIs('transactions.*') ? 'active bg-primary' : '' }}">
                    🔄 Transaksi
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('users.index') }}"
                   class="nav-link text-white {{ request()->routeIs('users.*') ? 'active bg-primary' : '' }}">
                    👥 Kelola Anggota
                </a>
            </li>

        </ul>

        <hr>

        <div>
            <strong>{{ Auth::user()->name ?? 'Admin' }}</strong>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-sm btn-danger mt-2 w-100">
                    Logout
                </button>
            </form>
        </div>
    </div>

    {{-- CONTENT --}}
    <div class="flex-grow-1 p-4 bg-light">
        @yield('content')
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>