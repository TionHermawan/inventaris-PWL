<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | {{ config('app.name', 'SIM Inventaris') }}</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --shopee-orange: #EE4D2D;
            --shopee-orange-hover: #d73211;
            --bg-light: #f5f5f5;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-light);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }

        .login-container {
            width: 100%;
            max-width: 400px;
            padding: 15px;
        }

        .login-card {
            border: none;
            border-radius: 4px; /* Shopee style is slightly sharp but soft */
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            background-color: #ffffff;
            overflow: hidden;
        }

        .login-header {
            padding: 30px 30px 10px 30px;
            text-align: left;
        }

        .login-header h4 {
            font-weight: 500;
            color: #222;
        }

        .card-body {
            padding: 30px;
        }

        .form-label {
            font-size: 0.875rem;
            color: #555;
            font-weight: 500;
        }

        .form-control {
            border: 1px solid #dbdbdb;
            padding: 12px;
            font-size: 14px;
            border-radius: 2px;
            transition: border-color 0.2s;
        }

        .form-control:focus {
            outline: none;
            box-shadow: none;
            border-color: #888;
        }

        .btn-shopee {
            background-color: var(--shopee-orange);
            color: white;
            border: none;
            padding: 12px;
            font-weight: 500;
            font-size: 14px;
            border-radius: 2px;
            text-transform: uppercase;
            width: 100%;
            transition: background-color 0.2s;
        }

        .btn-shopee:hover {
            background-color: var(--shopee-orange-hover);
            color: white;
        }

        .brand-logo {
            color: var(--shopee-orange);
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 20px;
            display: inline-block;
            text-decoration: none;
        }

        .divider {
            height: 1px;
            background-color: #dbdbdb;
            margin: 20px 0;
            position: relative;
            text-align: center;
        }

        .divider span {
            background-color: #fff;
            padding: 0 10px;
            position: absolute;
            top: -12px;
            left: 50%;
            transform: translateX(-50%);
            color: #ccc;
            font-size: 12px;
        }

        .footer-links {
            text-align: center;
            margin-top: 15px;
            font-size: 12px;
        }

        .footer-links a {
            color: #05a;
            text-decoration: none;
        }

        .footer-links a:hover {
            text-decoration: underline;
        }

        /* Error Validation Styling */
        .is-invalid {
            border-color: #ff424f !important;
        }

        .invalid-feedback {
            font-size: 12px;
            color: #ff424f;
        }
    </style>
</head>
<body>

    <div class="login-container">
        <!-- Logo Section -->
        <div class="text-center">
            <a href="/" class="brand-logo">
                SIM INVENTARIS
            </a>
        </div>

        <!-- Login Card -->
        <div class="login-card">
            <div class="login-header">
                <h4>Log In</h4>
            </div>

            <div class="card-body">
                @auth
                    <!-- Jika sudah login, beri akses cepat ke dashboard -->
                    <div class="text-center py-4">
                        <p class="text-muted">Anda sudah masuk sebagai <strong>{{ Auth::user()->name }}</strong></p>
                        <a href="{{ url('/dashboard') }}" class="btn btn-shopee">Masuk ke Dashboard</a>
                    </div>
                @else
                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <!-- Email Input -->
                        <div class="mb-3">
                            <input type="email" 
                                   name="email" 
                                   id="email" 
                                   class="form-control @error('email') is-invalid @enderror" 
                                   placeholder="Email" 
                                   value="{{ old('email') }}" 
                                   required 
                                   autofocus>
                            @error('email')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <!-- Password Input -->
                        <div class="mb-3">
                            <input type="password" 
                                   name="password" 
                                   id="password" 
                                   class="form-control @error('password') is-invalid @enderror" 
                                   placeholder="Password" 
                                   required>
                            @error('password')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <!-- Login Button -->
                        <div class="mb-3 pt-2">
                            <button type="submit" class="btn btn-shopee">
                                Log In
                            </button>
                        </div>

                        <!-- Helper Links -->
                        <div class="d-flex justify-content-between mt-2" style="font-size: 12px;">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                <label class="form-check-label text-muted" for="remember">
                                    Ingat saya
                                </label>
                            </div>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-primary text-decoration-none">Lupa Password?</a>
                            @endif
                        </div>

                        <!-- Divider (Opsional) -->
                        <div class="divider">
                            <span>ATAU</span>
                        </div>

                        <!-- Footer Links -->
                        <div class="footer-links">
                            <span class="text-muted">Baru di SIM Inventaris? </span>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}">Daftar Sekarang</a>
                            @endif
                        </div>
                    </form>
                @endauth
            </div>
        </div>

        <!-- Copyright -->
        <div class="text-center mt-4 text-muted" style="font-size: 11px;">
            &copy; {{ date('Y') }} SIM Inventaris. All Rights Reserved.
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
