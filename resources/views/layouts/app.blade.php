<!DOCTYPE html>
<html>
<head>
    <title>Refaccionaria</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-dark bg-dark px-3">
    <a href="/dashboard" class="navbar-brand">Refaccionaria</a>

    <form method="POST" action="/logout">
        @csrf
        <button class="btn btn-danger">Salir</button>
    </form>
</nav>

@yield('content')

</body>
</html>
