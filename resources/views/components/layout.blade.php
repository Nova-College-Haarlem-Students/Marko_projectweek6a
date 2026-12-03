@props(['title' => 'Bijbaan Haarlem'])

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>
<body>
    <header>
        <h1>Bijbaan Haarlem</h1>
        <nav>
            <a href="{{ route('vacatures.index') }}">Vacatures</a>
            <a href="{{ route('branches.index') }}">Branches</a>
            <a href="{{ route('bedrijven.index') }}">Bedrijven</a>
            <a href="{{ route('vacatures.create') }}">Nieuwe vacature</a>
        </nav>
        <hr>
    </header>

    <main>
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        {{ $slot }}
    </main>

    <hr>
    <footer>
        <p>&copy; {{ date('Y') }} Bijbaan Haarlem</p>
    </footer>
</body>
</html>