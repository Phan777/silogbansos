<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>SiLogBansos — {{ $title ?? 'Login' }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            height: 100vh;
            font-family: 'Segoe UI', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;

            /* Background gedung dengan overlay hijau */
            background-image:
                linear-gradient(160deg, rgba(11, 58, 38, 0.92), rgba(15, 90, 60, 0.88)),
                url('{{ asset('images/login-bg.jpg') }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
        }

        /* Pola dekoratif tambahan */
        body::before {
            content: '';
            position: absolute;
            inset: 0;
            background:
                radial-gradient(circle at 20% 20%, rgba(255,255,255,0.06) 0%, transparent 40%),
                radial-gradient(circle at 80% 80%, rgba(255,255,255,0.05) 0%, transparent 40%);
            pointer-events: none;
        }

        .login-wrapper {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 400px;
            padding: 20px;
        }

        .login-brand {
            text-align: center;
            margin-bottom: 24px;
        }
        .login-brand-icon {
            width: 64px;
            height: 64px;
            background: linear-gradient(135deg, #1b5e3a, #2e8b57);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 14px;
            font-size: 30px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.25);
        }
        .login-brand h4 {
            color: #fff;
            font-weight: 700;
            margin: 0;
            font-size: 19px;
            text-shadow: 0 2px 8px rgba(0,0,0,0.3);
        }
        .login-brand p {
            color: rgba(255,255,255,0.75);
            font-size: 12.5px;
            margin: 4px 0 0;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.97);
            border-radius: 16px;
            padding: 32px 28px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.2);
        }

        .form-label-custom {
            font-size: 13px;
            font-weight: 600;
            color: #1b5e3a;
            margin-bottom: 6px;
            display: block;
        }

        .input-icon-wrapper {
            position: relative;
        }
        .input-icon-wrapper i.icon-left {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #6b9080;
            font-size: 16px;
        }
        .form-control-custom {
            padding-left: 38px;
            border: 1.5px solid #d7e8df;
            border-radius: 10px;
            font-size: 14px;
            transition: all .2s;
        }
        .form-control-custom:focus {
            border-color: #2e8b57;
            box-shadow: 0 0 0 3px rgba(46, 139, 87, 0.12);
        }

        /* Toggle password */
        .toggle-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #6b9080;
            font-size: 16px;
            background: none;
            border: none;
            padding: 0;
        }
        .toggle-password:hover {
            color: #2e8b57;
        }

        .btn-login-custom {
            background: linear-gradient(135deg, #1b5e3a, #2e8b57);
            border: none;
            border-radius: 10px;
            padding: 11px;
            font-weight: 600;
            font-size: 14px;
            color: #fff;
            width: 100%;
            transition: all .2s;
            letter-spacing: .3px;
        }
        .btn-login-custom:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(46, 139, 87, 0.35);
            color: #fff;
        }

        .form-check-custom {
            font-size: 13px;
            color: #555;
        }
        .form-check-custom .form-check-input:checked {
            background-color: #2e8b57;
            border-color: #2e8b57;
        }

        .link-forgot {
            font-size: 12.5px;
            color: #1b5e3a;
            text-decoration: none;
        }
        .link-forgot:hover {
            text-decoration: underline;
            color: #2e8b57;
        }

        .login-footer {
            text-align: center;
            margin-top: 20px;
            color: rgba(255,255,255,0.6);
            font-size: 11.5px;
        }

        .alert-custom {
            border-radius: 10px;
            font-size: 13px;
            padding: 10px 14px;
            margin-bottom: 16px;
        }
    </style>
</head>
<body>

<div class="login-wrapper">

    {{-- Brand --}}
    <div class="login-brand">
        <div class="login-brand-icon">📦</div>
        <h4>SiLogBansos</h4>
        <p>Dinas Sosial dan Pemberdayaan Masyarakat Kota Dumai</p>
    </div>

    {{-- Card Login --}}
    <div class="login-card">
        {{ $slot }}
    </div>

    <div class="login-footer">
        © {{ date('Y') }} Pemerintah Kota Dumai — Sistem Informasi Logistik Bantuan Sosial
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>