<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Login - SG Dokan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
    <style>
        body {
            min-height: 100vh;
            background: radial-gradient(circle at top left, #22c55e, #0f172a);
            display: flex;
            align-items: center;
            justify-content: center;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow-lg border-0">
                <div class="card-body p-4">
                    <h1 class="h4 fw-bold text-center mb-2">SG Dokan</h1>
                    <p class="text-muted text-center mb-4">Sign in to your dashboard</p>

                    @if ($errors->any())
                        <div class="alert alert-danger py-2">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login.post') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label small">Email</label>
                            <input
                                type="email"
                                name="email"
                                class="form-control form-control-sm"
                                value="{{ old('email', 'owner@example.com') }}"
                                required
                                autofocus
                            >
                        </div>
                        <div class="mb-3">
                            <label class="form-label small">Password</label>
                            <input
                                type="password"
                                name="password"
                                class="form-control form-control-sm"
                                value="owner123"
                                required
                            >
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                                <label class="form-check-label small" for="remember">
                                    Remember me
                                </label>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-success w-100">
                            Sign in
                        </button>
                    </form>

                    <p class="text-muted small mt-4 mb-0">
                        Try:
                        <br>
                        Owner: <code>owner@example.com / owner123</code><br>
                        Admin: <code>admin@example.com / admin123</code>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
></script>
</body>
</html>
