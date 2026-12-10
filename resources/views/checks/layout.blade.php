<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AllerGuard AI - Smart Food Allergy Alert System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f6f7f2; }
        .navbar-custom { background-color: #b4f82e; border-bottom: 2px solid #1a1a1a; }
        .btn-lime { background-color: #b4f82e; border: 1px solid #1a1a1a; font-weight: 600; }
        .btn-lime:hover { background-color: #9ee01e; }
        .card-custom { border: 1px solid #1a1a1a; border-radius: 12px; }
    </style>
</head>
<body>
    <nav class="navbar navbar-custom px-4 py-3 mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold text-dark" href="{{ route('checks.index') }}">AllerGuard AI</a>
            <a href="{{ route('checks.create') }}" class="btn btn-dark btn-sm">+ New Allergy Check</a>
        </div>
    </nav>

    <div class="container">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @yield('content')
    </div>
</body>
</html>