<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Flight App')</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Inter', 'Segoe UI', sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 32px 20px;
            background: linear-gradient(135deg, #0f172a, #1e3a8a);
        }

        /* WRAPPER */
        .auth-wrap {
            width: 100%;
            max-width: 420px;
            animation: fadeIn 0.6s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(15px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* BRAND */
        .auth-brand {
            text-align: center;
            margin-bottom: 26px;
        }

        .auth-brand-icon {
            width: 52px;
            height: 52px;
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 12px;
            font-size: 22px;
            color: white;
            box-shadow: 0 6px 20px rgba(37, 99, 235, 0.4);
        }

        .auth-brand-name {
            color: #f8fafc;
            font-size: 20px;
            font-weight: 600;
        }

        .auth-brand-sub {
            color: #cbd5f5;
            font-size: 13px;
            margin-top: 4px;
        }

        /* CARD */
        .auth-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 20px 50px rgba(0,0,0,0.2);
        }

        .auth-card-header {
            padding: 24px 28px 18px;
            border-bottom: 1px solid #f1f5f9;
        }

        .auth-card-title {
            font-size: 18px;
            font-weight: 700;
            color: #0f172a;
        }

        .auth-card-sub {
            font-size: 13px;
            color: #64748b;
            margin-top: 4px;
        }

        .auth-card-body {
            padding: 24px 28px 28px;
        }

        /* ALERT */
        .alert-danger {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #dc2626;
            font-size: 13px;
            padding: 10px 14px;
            border-radius: 10px;
            margin-bottom: 16px;
        }

        .alert-success {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            color: #15803d;
            font-size: 13px;
            padding: 10px 14px;
            border-radius: 10px;
            margin-bottom: 16px;
        }

        /* FORM */
        .form-group {
            margin-bottom: 16px;
        }

        label {
            font-size: 13px;
            font-weight: 500;
            color: #374151;
            margin-bottom: 6px;
            display: block;
        }

        .form-control {
            width: 100%;
            height: 42px;
            padding: 0 14px;
            font-size: 14px;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            background: #f9fafb;
            transition: 0.2s;
        }

        .form-control:focus {
            background: #ffffff;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59,130,246,0.15);
            outline: none;
        }

        .invalid-feedback {
            font-size: 12px;
            color: #dc2626;
            margin-top: 4px;
        }

        /* FOOTER */
        .form-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 20px;
        }

        /* BUTTON */
        .btn {
            height: 42px;
            padding: 0 18px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            border: none;
        }

        .btn-primary {
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            color: white;
            transition: 0.2s;
        }

        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(37, 99, 235, 0.4);
        }

        .btn-link {
            font-size: 13px;
            color: #2563eb;
            text-decoration: none;
        }

        .btn-link:hover {
            text-decoration: underline;
        }

        /* MOBILE */
        @media (max-width: 480px) {
            .auth-card-body {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

    <div class="auth-wrap">

        <!-- BRAND -->
        <div class="auth-brand">
            <div class="auth-brand-icon">✈</div>
            <div class="auth-brand-name">Flight App</div>
            <div class="auth-brand-sub">
                @yield('brand-subtitle', 'Selamat datang kembali')
            </div>
        </div>

        <!-- CARD -->
        <div class="auth-card">

            <div class="auth-card-header">
                <div class="auth-card-title">@yield('card-title')</div>
                <div class="auth-card-sub">@yield('card-subtitle')</div>
            </div>

            <div class="auth-card-body">

                @if ($errors->any())
                    <div class="alert-danger">
                        {{ $errors->first() }}
                    </div>
                @endif

                @if (session('success'))
                    <div class="alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @yield('content')

            </div>
        </div>

    </div>

</body>

</html>