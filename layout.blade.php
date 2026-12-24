
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $title ?? 'Campus Hub' }}</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <header class="header">
        <div class="container nav-container">

            <h2 class="logo">Campus Hub</h2>

            <nav>
                <a href="{{ route('home') }}">Home</a>
                <a href="{{ route('about') }}">About</a>
                <a href="{{ route('contact') }}">Contact</a>
            </nav>

        </div>
    </header>

    <main>
        {{ $slot }}
    </main>

    <footer class="footer">
        <p>&copy; {{ date('Y') }} Campus Hub. All Rights Reserved.</p>
    </footer>

</body>
</html>
