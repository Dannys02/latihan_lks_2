<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Sistem Rental</title>
</head>

<body>
    <header>
        <nav class="">
            <a href="{{ route('products.index') }}">Produk</a>
            <a href="{{ route('rentals.index') }}">Rental</a>
            <a href="">Detail Rental</a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit">Logout</button>
            </form>
        </nav>
    </header>

    <main>
        @yield('content')
    </main>
</body>

</html>
