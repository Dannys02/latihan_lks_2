<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Sistem Rental</title>
    @vite(['resources/css/app.css', 'resources/css/app.js'])

    <style>
        .sidebar {
            position: fixed;
            width: 250px;
            min-height: 100vh;
            background: rgb(3, 86, 182);
        }

        .nav-link {
            border-radius: 10px;
            transition: all 0.3s ease;
        }

        .nav-link:hover {
            background: rgb(2, 69, 146);
        }
    </style>
</head>

<body class="d-flex">
    <aside class="sidebar text-white p-3">
        <h2 style="font-size: 24px; font-weight: bold;">Rental Dannys</h2>
        <hr />
        <nav class="d-flex flex-column gap-2">
            <a style="{{ request()->routeIs('products.*') ? 'background: rgb(2, 69, 146)' : '' }}"
                href="{{ route('products.index') }}"
                class="nav-link text-white d-block p-2 text-decoration-none">Produk</a>

            <a style="{{ request()->routeIs('rentals.*') ? 'background: rgb(2, 69, 146)' : '' }}"
                href="{{ route('rentals.index') }}"
                class="nav-link text-white d-block p-2 text-decoration-none">Rental</a>

            <a style="{{ request()->routeIs('profile.*') ? 'background: rgb(2, 69, 146)' : '' }}"
                href="{{ route('profile') }}"
                class="nav-link text-white d-block p-2 text-decoration-none">Pengaturan</a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="btn btn-danger" type="submit">Logout</button>
            </form>
        </nav>
    </aside>

    <main class="flex-grow-1 p-4" style="padding-left: 18rem !important">
        @yield('content')
    </main>


</body>

</html>
