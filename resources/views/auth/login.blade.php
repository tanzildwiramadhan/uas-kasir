<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login — Kasir & Gudang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --primary: #4f46e5;
            --primary-dark: #3730a3;
            --primary-light: #ede9fe;
            --gradient: linear-gradient(135deg, #1e1b4b 0%, #312e81 40%, #4f46e5 100%);
        }
        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            display: flex;
        }

        /* Left Panel */
        .left-panel {
            width: 50%;
            background: var(--gradient);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 3rem;
            position: relative;
            overflow: hidden;
        }
        .left-panel::before {
            content: '';
            position: absolute;
            width: 400px; height: 400px;
            background: rgba(255,255,255,.04);
            border-radius: 50%;
            top: -100px; left: -100px;
        }
        .left-panel::after {
            content: '';
            position: absolute;
            width: 300px; height: 300px;
            background: rgba(255,255,255,.05);
            border-radius: 50%;
            bottom: -80px; right: -80px;
        }
        .brand-logo {
            width: 70px; height: 70px;
            background: rgba(255,255,255,.15);
            border: 2px solid rgba(255,255,255,.25);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: #fff;
            margin-bottom: 1.75rem;
            backdrop-filter: blur(10px);
            position: relative; z-index: 1;
        }
        .left-panel h1 {
            color: #fff;
            font-size: 2rem;
            font-weight: 800;
            text-align: center;
            margin-bottom: .75rem;
            position: relative; z-index: 1;
        }
        .left-panel p {
            color: rgba(199,210,254,.8);
            text-align: center;
            font-size: .95rem;
            line-height: 1.7;
            max-width: 320px;
            position: relative; z-index: 1;
        }
        .features-list {
            margin-top: 2.5rem;
            display: flex;
            flex-direction: column;
            gap: .9rem;
            position: relative; z-index: 1;
            width: 100%;
            max-width: 320px;
        }
        .feature-item {
            display: flex;
            align-items: center;
            gap: .85rem;
            background: rgba(255,255,255,.08);
            border: 1px solid rgba(255,255,255,.12);
            border-radius: 12px;
            padding: .85rem 1rem;
            backdrop-filter: blur(8px);
        }
        .feature-icon {
            width: 36px; height: 36px;
            background: rgba(255,255,255,.15);
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-size: 1rem;
            flex-shrink: 0;
        }
        .feature-text { color: rgba(255,255,255,.9); font-size: .85rem; font-weight: 500; }

        /* Right Panel */
        .right-panel {
            width: 50%;
            background: #f8fafc;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 3rem;
        }
        .auth-box {
            width: 100%;
            max-width: 420px;
        }
        .auth-box .greeting {
            font-size: 1.75rem;
            font-weight: 800;
            color: #1e293b;
            margin-bottom: .4rem;
        }
        .auth-box .sub-greeting {
            color: #64748b;
            font-size: .92rem;
            margin-bottom: 2rem;
        }

        /* Form Styles */
        .form-group { margin-bottom: 1.25rem; }
        .form-label {
            display: block;
            font-size: .84rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: .45rem;
        }
        .input-wrapper {
            position: relative;
        }
        .input-icon {
            position: absolute;
            left: .9rem;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 1rem;
            pointer-events: none;
        }
        .form-input {
            width: 100%;
            padding: .75rem .9rem .75rem 2.6rem;
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            font-size: .9rem;
            font-family: 'Inter', sans-serif;
            color: #1e293b;
            background: #fff;
            transition: border-color .2s, box-shadow .2s;
            outline: none;
        }
        .form-input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(79,70,229,.12);
        }
        .form-input.is-invalid { border-color: #ef4444; }
        .invalid-feedback { color: #ef4444; font-size: .78rem; margin-top: .35rem; display: block; }

        .toggle-password {
            position: absolute;
            right: .9rem;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            color: #94a3b8;
            font-size: 1rem;
            padding: 0;
            transition: color .2s;
        }
        .toggle-password:hover { color: #64748b; }

        /* Remember + Forgot */
        .form-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }
        .check-label {
            display: flex;
            align-items: center;
            gap: .5rem;
            font-size: .84rem;
            color: #64748b;
            cursor: pointer;
        }
        .check-label input[type=checkbox] {
            width: 15px; height: 15px;
            accent-color: var(--primary);
            cursor: pointer;
        }
        .link-text {
            font-size: .84rem;
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
            transition: color .2s;
        }
        .link-text:hover { color: var(--primary-dark); text-decoration: underline; }

        /* Buttons */
        .btn-primary {
            width: 100%;
            padding: .85rem;
            background: var(--primary);
            color: #fff;
            border: none;
            border-radius: 10px;
            font-size: .95rem;
            font-weight: 600;
            font-family: 'Inter', sans-serif;
            cursor: pointer;
            transition: background .2s, transform .1s, box-shadow .2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: .5rem;
            box-shadow: 0 4px 14px rgba(79,70,229,.35);
        }
        .btn-primary:hover {
            background: var(--primary-dark);
            box-shadow: 0 6px 20px rgba(79,70,229,.45);
            transform: translateY(-1px);
        }
        .btn-primary:active { transform: translateY(0); }

        /* Divider */
        .divider {
            display: flex;
            align-items: center;
            gap: .75rem;
            margin: 1.5rem 0;
        }
        .divider::before, .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #e2e8f0;
        }
        .divider span { color: #94a3b8; font-size: .8rem; white-space: nowrap; }

        /* CTA Register */
        .cta-register {
            background: var(--primary-light);
            border: 1.5px solid #c7d2fe;
            border-radius: 12px;
            padding: 1rem 1.25rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: .75rem;
        }
        .cta-register .cta-text { font-size: .85rem; color: #4338ca; font-weight: 500; }
        .btn-register {
            padding: .5rem 1.1rem;
            background: var(--primary);
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: .84rem;
            font-weight: 600;
            font-family: 'Inter', sans-serif;
            cursor: pointer;
            text-decoration: none;
            white-space: nowrap;
            transition: background .2s, transform .1s;
            display: inline-block;
        }
        .btn-register:hover { background: var(--primary-dark); transform: translateY(-1px); }

        /* Alert */
        .alert-success {
            background: #d1fae5;
            border: 1px solid #6ee7b7;
            color: #065f46;
            border-radius: 10px;
            padding: .75rem 1rem;
            font-size: .85rem;
            margin-bottom: 1.25rem;
            display: flex;
            align-items: center;
            gap: .5rem;
        }
        .alert-error {
            background: #fee2e2;
            border: 1px solid #fca5a5;
            color: #991b1b;
            border-radius: 10px;
            padding: .75rem 1rem;
            font-size: .85rem;
            margin-bottom: 1.25rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .left-panel { display: none; }
            .right-panel { width: 100%; padding: 2rem 1.5rem; }
        }
    </style>
</head>
<body>
    <!-- Left Panel -->
    <div class="left-panel">
        <div class="brand-logo"><i class="bi bi-shop"></i></div>
        <h1>Kasir & Gudang</h1>
        <p>Sistem Point of Sale modern untuk kelola penjualan, stok, dan laporan bisnis Anda secara efisien.</p>
        <div class="features-list">
            <div class="feature-item">
                <div class="feature-icon"><i class="bi bi-cart-check"></i></div>
                <div class="feature-text">Kasir & transaksi cepat</div>
            </div>
            <div class="feature-item">
                <div class="feature-icon"><i class="bi bi-box-seam"></i></div>
                <div class="feature-text">Manajemen stok real-time</div>
            </div>
            <div class="feature-item">
                <div class="feature-icon"><i class="bi bi-graph-up-arrow"></i></div>
                <div class="feature-text">Laporan penjualan & pembelian</div>
            </div>
        </div>
    </div>

    <!-- Right Panel -->
    <div class="right-panel">
        <div class="auth-box">
            <div class="greeting">Selamat Datang 👋</div>
            <div class="sub-greeting">Masuk ke akun Anda untuk melanjutkan</div>

            {{-- Session status --}}
            @if (session('status'))
            <div class="alert-success">
                <i class="bi bi-check-circle-fill"></i> {{ session('status') }}
            </div>
            @endif

            {{-- Error bag --}}
            @if ($errors->any())
            <div class="alert-error">
                <i class="bi bi-exclamation-circle-fill me-1"></i>
                {{ $errors->first() }}
            </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="form-group">
                    <label class="form-label" for="email">Alamat Email</label>
                    <div class="input-wrapper">
                        <i class="bi bi-envelope input-icon"></i>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            class="form-input {{ $errors->has('email') ? 'is-invalid' : '' }}"
                            value="{{ old('email') }}"
                            placeholder="nama@email.com"
                            required autofocus autocomplete="username">
                    </div>
                    @error('email')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <div class="input-wrapper">
                        <i class="bi bi-lock input-icon"></i>
                        <input
                            id="password"
                            type="password"
                            name="password"
                            class="form-input {{ $errors->has('password') ? 'is-invalid' : '' }}"
                            placeholder="Masukkan password"
                            required autocomplete="current-password">
                        <button type="button" class="toggle-password" onclick="togglePassword('password', this)" tabindex="-1">
                            <i class="bi bi-eye-slash" id="password-eye"></i>
                        </button>
                    </div>
                    @error('password')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>

                <div class="form-row">
                    <label class="check-label">
                        <input type="checkbox" name="remember" id="remember_me">
                        Ingat saya
                    </label>
                    @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="link-text">Lupa password?</a>
                    @endif
                </div>

                <button type="submit" class="btn-primary">
                    <i class="bi bi-box-arrow-in-right"></i> Masuk ke Dashboard
                </button>
            </form>

            <div class="divider"><span>Belum punya akun?</span></div>

            @if (Route::has('register'))
            <div class="cta-register">
                <div class="cta-text">
                    <i class="bi bi-person-plus me-1"></i>
                    Daftarkan akun baru Anda
                </div>
                <a href="{{ route('register') }}" class="btn-register">Daftar Sekarang</a>
            </div>
            @endif
        </div>
    </div>

    <script>
        function togglePassword(fieldId, btn) {
            const field = document.getElementById(fieldId);
            const icon = btn.querySelector('i');
            if (field.type === 'password') {
                field.type = 'text';
                icon.className = 'bi bi-eye';
            } else {
                field.type = 'password';
                icon.className = 'bi bi-eye-slash';
            }
        }
    </script>
</body>
</html>
