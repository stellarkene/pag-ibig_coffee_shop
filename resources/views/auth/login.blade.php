<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pag-Ibig Cafe — Sign In</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --brew-espresso: #2C1A0E;
            --brew-roast:    #4A2C17;
            --brew-caramel:  #C8832A;
            --brew-cream:    #F5ECD7;
            --brew-surface:  #FDF8F2;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Inter', sans-serif;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: var(--brew-surface);
        }

        /* ── Left panel ── */
        .panel-left {
            background: var(--brew-espresso);
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 4rem 3.5rem;
            position: relative;
            overflow: hidden;
        }

        .panel-left::before {
            content: '';
            position: absolute;
            width: 420px; height: 420px;
            background: radial-gradient(circle, rgba(200,131,42,.18) 0%, transparent 70%);
            top: -80px; left: -80px;
            pointer-events: none;
        }

        .panel-left::after {
            content: '';
            position: absolute;
            width: 300px; height: 300px;
            background: radial-gradient(circle, rgba(200,131,42,.12) 0%, transparent 70%);
            bottom: -60px; right: 20px;
            pointer-events: none;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: .75rem;
            margin-bottom: 3rem;
        }

        .brand-icon {
            width: 48px; height: 48px;
            background: var(--brew-caramel);
            border-radius: 12px;
            display: grid; place-items: center;
            font-size: 1.4rem;
            color: #fff;
        }

        .brand-name {
            font-family: 'Playfair Display', serif;
            font-size: 1.6rem;
            color: #fff;
            margin: 0;
            line-height: 1;
        }

        .brand-tagline {
            font-size: .68rem;
            text-transform: uppercase;
            letter-spacing: .14em;
            color: rgba(255,255,255,.35);
            margin: 0;
        }

        .panel-left h2 {
            font-family: 'Playfair Display', serif;
            font-size: 2.6rem;
            color: #fff;
            line-height: 1.2;
            margin: 0 0 1rem;
        }

        .panel-left p {
            color: rgba(255,255,255,.5);
            font-size: .9rem;
            line-height: 1.7;
            max-width: 320px;
        }

        .divider-line {
            width: 48px;
            height: 3px;
            background: var(--brew-caramel);
            border-radius: 2px;
            margin: 1.5rem 0;
        }

        /* ── Right panel ── */
        .panel-right {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
        }

        .login-card h3 {
            font-family: 'Playfair Display', serif;
            font-size: 1.75rem;
            color: var(--brew-espresso);
            margin-bottom: .4rem;
        }

        .login-card .subtitle {
            color: #888;
            font-size: .85rem;
            margin-bottom: 2rem;
        }

        .form-label {
            font-size: .8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .08em;
            color: var(--brew-roast);
            margin-bottom: .4rem;
        }

        .form-control {
            border: 1.5px solid #E5D9C8;
            border-radius: 8px;
            padding: .65rem 1rem;
            font-size: .9rem;
            background: #fff;
            transition: border-color .15s, box-shadow .15s;
        }

        .form-control:focus {
            border-color: var(--brew-caramel);
            box-shadow: 0 0 0 3px rgba(200,131,42,.15);
            outline: none;
        }

        .input-group-text {
            background: var(--brew-cream);
            border: 1.5px solid #E5D9C8;
            color: var(--brew-caramel);
            border-radius: 8px 0 0 8px;
        }

        .input-group .form-control { border-radius: 0 8px 8px 0; }

        .btn-login {
            background: var(--brew-espresso);
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: .75rem;
            font-size: .9rem;
            font-weight: 600;
            width: 100%;
            letter-spacing: .04em;
            transition: background .2s;
        }

        .btn-login:hover { background: var(--brew-roast); color: #fff; }

        @media (max-width: 768px) {
            body { grid-template-columns: 1fr; }
            .panel-left { display: none; }
        }
    </style>
</head>
<body>

{{-- Left decorative panel --}}
<div class="panel-left">
    <div class="brand">
        <div class="brand-icon"><i class="bi bi-cup-hot-fill"></i></div>
        <div>
            <p class="brand-name">Pag-Ibig Cafe</p>
            <p class="brand-tagline">Coffee Shop Management</p>
        </div>
    </div>

    <h2>Welcome<br>back,<br>barista.</h2>
    <div class="divider-line"></div>
    <p>Manage your team, customers, and operations all from one place. Log in to get started.</p>
</div>

{{-- Right login panel --}}
<div class="panel-right">
    <div class="login-card">
        <h3>Staff Sign In</h3>
        <p class="subtitle">Enter your credentials to access the portal.</p>

        @if($errors->any())
            <div class="alert alert-danger border-0 rounded-3 mb-3" style="font-size:.85rem;">
                <i class="bi bi-exclamation-circle me-1"></i>
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                           placeholder="you@pagibig.com" value="{{ old('email') }}" autofocus required>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                           placeholder="••••••••" required>
                </div>
            </div>

            <button type="submit" class="btn btn-login">
                <i class="bi bi-box-arrow-in-right me-1"></i> Sign In
            </button>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>