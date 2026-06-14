<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 — Access Denied</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Inter:wght@400;500&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background: #FDF8F2; min-height: 100vh; display: grid; place-items: center; }
        .error-code { font-family: 'Playfair Display', serif; font-size: 6rem; font-weight: 700; color: #EDE5D8; line-height: 1; }
        .error-title { font-family: 'Playfair Display', serif; font-size: 1.5rem; color: #2C1A0E; }
    </style>
</head>
<body>
    <div class="text-center px-3">
        <div class="error-code">403</div>
        <h1 class="error-title mt-2 mb-2">Access Denied</h1>
        <p class="text-muted mb-4" style="max-width:360px;margin:auto;">
            You don't have permission to view this page. Contact your administrator if you think this is a mistake.
        </p>
        <a href="{{ url()->previous() }}" class="btn me-2" style="background:#2C1A0E;color:#fff;border-radius:8px;">
            Go Back
        </a>
        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary" style="border-radius:8px;">
            Dashboard
        </a>
    </div>
</body>
</html>