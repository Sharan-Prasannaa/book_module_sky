<!DOCTYPE html>
<html>
<head>
    <title>Book Management</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Minimal Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

    <!-- Simple Navigation -->
    <div class="mb-4">
        <a href="{{ route('categories.index') }}" class="me-3">Categories</a>
        <a href="{{ route('languages.index') }}" class="me-3">Languages</a>
        <a href="{{ route('books.index') }}">Books</a>
    </div>

    <hr>

    @yield('content')
    @stack('scripts')

</div>

</body>
</html>
