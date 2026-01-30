<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lehrereinsatz</title>
</head>
<body>
    <header>
        <nav>
            <h1>LehrerSeite</h1>
            <a href="/teachers">Alle Lehrer</a>
            <a href="/teachers/create">Lehrer Erstellen</a>
        </nav>
        
    </header>

    <main class="container">

        {{ $slot }}

    </main>
</body>
</html>