<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Daftar Akun — Kasir & Gudang</title>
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
            width: 42%;
            background: var(--gradient);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 3rem 2.5rem;
            position: relative;
            overflow: hidden;
        }
        .left-panel::before {
            content: '';
            position: absolute;
            width: 350px; height: 350px;
            background: rgba(255,255,255,.04);
            border-radius: 50%;
            top: -80px; left: -80px;
        }
        .left-panel::after {
            content: '';
            position: absolute;
            width: 280px; height: 280px;
            background: rgba(255,255,255,.05);
            border-radius: 50%;
            bottom: -70px; right: -70px;
        }
        .brand-logo {
            width: 64px; height: 64px;
            background: rgba(255,255,255,.15);
            border: 2px solid rgba(255,255,255,.25);
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            color: #fff;
            margin-bottom: 1.5rem;
            backdrop-filter: blur(10px);
            position: relative; z-index: 1;
        }
        .left-panel h2 {
            color: #fff;
            font-size: 1.75rem;
            font-weight: 800;
            text-align: center;
            margin-bottom: .6rem;
            position: relative; z-index: 1;
        }
        .left-panel p {
            color: rgba(199,210,254,.8);
            text-align: center;
            font-size: .88rem;
            line-height: 1.7;
            max-width: 280px;
            position: relative; z-index: 1;
            margin-bottom: 2rem;
        }
        .already-box {
            background: rgba(255,255,255,.1);
            border: 1px solid rgba(255,255,255,.18);
            border-radius: 14px;
            padding: 1.25rem 1.5rem;
            text-align: center;
            backdrop-filter: blur(8px);
            position: relative; z-index: 1;
            width: 100%;
            max-width: 280px;
        }
        .already-box p {
            font-size: .82rem;
            color: rgba(199,210,254,.85);
            margin-bottom: .75rem;
            max-width: unset;
        }
        .btn-login-cta {
            display: inline-block;
            padding: .6rem 1.5rem;
            background: #fff;
            color: var(--primary);
            border-radius: 8px;
            font-size: .85rem;
            font-weight: 700;
            text-decoration: none;
            transition: transform .15s, box-shadow .2s;
        }
        .btn-login-cta:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(0,0,0,.2);
        }

        /* Right Panel */
        .right-panel {
            width: 58%;
            background: #f8fafc;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 2.5rem 3rem;
            overflow-y: auto;
        }
        .auth-box {
            width: 100%;
            max-width: 440px;
        }
        .auth-box .greeting {
            font-size: 1.6rem;
            font-weight: 800;
            color: #1e293b;
            margin-bottom: .3rem;
        }
        .auth-box .sub-greeting {
            color: #64748b;
            font-size: .9rem;
            margin-bottom: 1.75rem;
        }

        /* Form Styles */
        .form-row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
        .form-group { margin-bottom: 1.1rem; }
        .form-label {
            display: block;
            font-size: .82rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: .4rem;
        }
        .input-wrapper { position: relative; }
        .input-icon {
            position: absolute;
            left: .9rem;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: .95rem;
            pointer-events: none;
        }
        .form-input {
            width: 100%;
            padding: .7rem .9rem .7rem 2.5rem;
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            font-size: .88rem;
            font-family: 'Inter', sans-serif;
            color: #1e293b;
            background: #fff;
            transition: border-color .2s, box-shadow .2s;
            outline: none;
        }
        .form-input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(79,70,229,.1);
        }
        .form-input.is-invalid { border-color: #ef4444; }
        .invalid-feedback { color: #ef4444; font-size: .76rem; margin-top: .3rem; display: block; }

        .toggle-password {
            position: absolute;
            right: .85rem;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            color: #94a3b8;
            font-size: .95rem;
            padding: 0;
            transition: color .2s;
        }
        .toggle-password:hover { color: #64748b; }

        /* Role selector */
        .role-selector {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: .65rem;
        }
        .role-option { position: relative; }
        .role-option input[type=radio] {
            position: absolute;
            opacity: 0;
            width: 0; height: 0;
        }
        .role-label {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: .4rem;
            padding: .85rem .6rem;
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            cursor: pointer;
            transition: border-color .2s, background .2s;
            background: #fff;
        }
        .role-label i { font-size: 1.3rem; color: #94a3b8; transition: color .2s; }
        .role-label span { font-size: .8rem; font-weight: 600; color: #64748b; transition: color .2s; }
        .role-option input[type=radio]:checked + .role-label {
            border-color: var(--primary);
            background: var(--primary-light);
        }
        .role-option input[type=radio]:checked + .role-label i,
        .role-option input[type=radio]:checked + .role-label span { color: var(--primary); }

        /* Password strength */
        .strength-bar {
            height: 4px;
            border-radius: 2px;
            background: #e2e8f0;
            margin-top: .5rem;
            overflow: hidden;
        }
        .strength-fill {
            height: 100%;
            border-radius: 2px;
            width: 0%;
            transition: width .3s, background .3s;
        }

        /* Terms */
        .terms-check {
            display: flex;
            align-items: flex-start;
            gap: .6rem;
            margin-bottom: 1.25rem;
        }
        .terms-check input[type=checkbox] {
            margin-top: 2px;
            width: 15px; height: 15px;
            accent-color: var(--primary);
            flex-shrink: 0;
            cursor: pointer;
        }
        .terms-check label { font-size: .82rem; color: #64748b; cursor: pointer; line-height: 1.5; }
        .terms-check a { color: var(--primary); text-decoration: none; font-weight: 500; }

        /* Buttons */
        .btn-primary {
            width: 100%;
            padding: .85rem;
            background: var(--primary);
            color: #fff;
            border: none;
            border-radius: 10px;
            font-size: .92rem;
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

        /* Alert */
        .alert-error {
            background: #fee2e2;
            border: 1px solid #fca5a5;
            color: #991b1b;
            border-radius: 10px;
            padding: .75rem 1rem;
            font-size: .84rem;
            margin-bottom: 1.2rem;
        }

        /* Progress steps */
        .steps { display: flex; gap: .4rem; margin-bottom: 1.5rem; }
        .step { flex: 1; height: 4px; border-radius: 2px; background: #e2e8f0; }
        .step.active { background: var(--primary); }

        /* Responsive */
        @media (max-width: 768px) {
            .left-panel { display: none; }
            .right-panel { width: 100%; padding: 2rem 1.5rem; }
            .form-row-2 { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <!-- Left Panel -->
    <div class="left-panel">
        <div class="brand-logo"><i class="bi bi-shop"></i></div>
        <h2>Kasir & Gudang</h2>
        <p>Buat akun gratis dan mulai kelola bisnis Anda lebih efisien hari ini.</p>

        <div class="already-box">
            <p>Sudah punya akun? Masuk dan lanjutkan aktivitas Anda.</p>
            <a href="{{ route('login') }}" class="btn-login-cta">
                <i class="bi bi-box-arrow-in-right" style="margin-right:.35rem"></i>Masuk Sekarang
            </a>
        </div>
    </div>

    <!-- Right Panel -->
    <div class="right-panel">
        <div class="auth-box">
            <div class="greeting">Buat Akun Baru ✨</div>
            <div class="sub-greeting">Isi formulir di bawah untuk mendaftar</div>

            @if ($errors->any())
            <div class="alert-error">
                <i class="bi bi-exclamation-circle-fill" style="margin-right:.4rem"></i>{{ $errors->first() }}
            </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="form-group">
                    <label class="form-label" for="name">Nama Lengkap</label>
                    <div class="input-wrapper">
                        <i class="bi bi-person input-icon"></i>
                        <input id="name" type="text" name="name"
                            class="form-input {{ $errors->has('name') ? 'is-invalid' : '' }}"
                            value="{{ old('name') }}"
                            placeholder="Nama lengkap Anda"
                            required autofocus autocomplete="name">
                    </div>
                    @error('name')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="email">Alamat Email</label>
                    <div class="input-wrapper">
                        <i class="bi bi-envelope input-icon"></i>
                        <input id="email" type="email" name="email"
                            class="form-input {{ $errors->has('email') ? 'is-invalid' : '' }}"
                            value="{{ old('email') }}"
                            placeholder="nama@email.com"
                            required autocomplete="username">
                    </div>
                    @error('email')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>

                <div class="form-row-2">
                    <div class="form-group">
                        <label class="form-label" for="password">Password</label>
                        <div class="input-wrapper">
                            <i class="bi bi-lock input-icon"></i>
                            <input id="password" type="password" name="password"
                                class="form-input {{ $errors->has('password') ? 'is-invalid' : '' }}"
                                placeholder="Min. 8 karakter"
                                required autocomplete="new-password"
                                oninput="checkStrength(this.value)">
                            <button type="button" class="toggle-password" onclick="togglePassword('password', this)" tabindex="-1">
                                <i class="bi bi-eye-slash"></i>
                            </button>
                        </div>
                        <div class="strength-bar"><div class="strength-fill" id="strength-fill"></div></div>
                        @error('password')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="password_confirmation">Konfirmasi Password</label>
                        <div class="input-wrapper">
                            <i class="bi bi-lock-fill input-icon"></i>
                            <input id="password_confirmation" type="password" name="password_confirmation"
                                class="form-input"
                                placeholder="Ulangi password"
                                required autocomplete="new-password">
                            <button type="button" class="toggle-password" onclick="togglePassword('password_confirmation', this)" tabindex="-1">
                                <i class="bi bi-eye-slash"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn-primary">
                    <i class="bi bi-person-check"></i> Buat Akun Sekarang
                </button>
            </form>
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

        function checkStrength(val) {
            const fill = document.getElementById('strength-fill');
            let score = 0;
            if (val.length >= 8) score++;
            if (/[A-Z]/.test(val)) score++;
            if (/[0-9]/.test(val)) score++;
            if (/[^A-Za-z0-9]/.test(val)) score++;

            const widths = ['0%', '25%', '50%', '75%', '100%'];
            const colors = ['#e2e8f0', '#ef4444', '#f97316', '#eab308', '#22c55e'];
            fill.style.width = widths[score];
            fill.style.background = colors[score];
        }
    </script>
</body>
</html>
