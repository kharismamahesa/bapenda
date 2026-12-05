<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Terjadi Kesalahan') | Bapenda Provinsi Riau</title>
    <link rel="icon" type="image/png" href="{{ asset('images/icon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <style>
        :root {
            --brand: #168447;
            --brand-dark: #0f5c31;
            --brand-soft: rgba(22, 132, 71, .12);
            --ink: #0f172a;
            --muted: #64748b;
            --line: #e2e8f0;
            --card: #ffffff;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 32px 18px;
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, 'Segoe UI', sans-serif;
            color: var(--ink);
            background:
                radial-gradient(900px 420px at 15% -10%, rgba(22, 132, 71, .16), transparent 60%),
                radial-gradient(760px 400px at 100% 100%, rgba(15, 92, 49, .14), transparent 55%),
                #f6faf7;
        }

        .error-shell {
            width: 100%;
            max-width: 640px;
            margin: auto;
        }

        .error-card {
            position: relative;
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 24px;
            padding: 44px 40px 40px;
            box-shadow: 0 24px 60px -30px rgba(15, 23, 42, .35);
            text-align: center;
            overflow: hidden;
        }

        .error-card::before {
            content: "";
            position: absolute;
            inset: 0 0 auto 0;
            height: 6px;
            background: linear-gradient(90deg, var(--brand), #34c47c);
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: inherit;
            margin-bottom: 26px;
        }

        .brand img {
            width: 44px;
            height: 44px;
            object-fit: contain;
        }

        .brand span {
            text-align: left;
            line-height: 1.1;
        }

        .brand strong {
            display: block;
            font-size: 1.05rem;
            font-weight: 800;
            letter-spacing: .04em;
            color: var(--brand-dark);
        }

        .brand small {
            font-size: .62rem;
            font-weight: 700;
            letter-spacing: .22em;
            color: var(--muted);
        }

        .error-icon {
            width: 88px;
            height: 88px;
            margin: 0 auto 18px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: var(--brand-soft);
            color: var(--brand-dark);
        }

        .error-icon svg {
            width: 42px;
            height: 42px;
        }

        .error-code {
            font-size: clamp(3.5rem, 14vw, 5.6rem);
            font-weight: 800;
            line-height: .95;
            letter-spacing: -.04em;
            background: linear-gradient(135deg, var(--brand), #2bb673 60%, #0f5c31);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 8px;
        }

        .error-card h1 {
            margin: 0 0 12px;
            font-size: clamp(1.35rem, 4vw, 1.7rem);
            font-weight: 700;
        }

        .error-message {
            margin: 0 auto;
            max-width: 440px;
            color: var(--muted);
            font-size: .98rem;
            line-height: 1.65;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 12px;
            margin-top: 30px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 22px;
            border-radius: 12px;
            font-size: .92rem;
            font-weight: 700;
            text-decoration: none;
            border: 1px solid transparent;
            cursor: pointer;
            transition: transform .15s ease, box-shadow .15s ease, background .15s ease;
        }

        .btn:active {
            transform: translateY(1px);
        }

        .btn svg {
            width: 18px;
            height: 18px;
        }

        .btn-primary {
            background: var(--brand);
            color: #fff;
            box-shadow: 0 12px 24px -12px rgba(22, 132, 71, .9);
        }

        .btn-primary:hover {
            background: var(--brand-dark);
        }

        .btn-ghost {
            background: #fff;
            color: var(--ink);
            border-color: var(--line);
        }

        .btn-ghost:hover {
            background: #f8fafc;
        }

        .error-hint {
            margin: 22px 0 0;
            font-size: .8rem;
            color: var(--muted);
            line-height: 1.6;
        }

        .error-hint a {
            color: var(--brand-dark);
            font-weight: 700;
            text-decoration: none;
        }

        .error-hint a:hover {
            text-decoration: underline;
        }

        .copyright {
            margin: 26px 0 0;
            text-align: center;
            font-size: .76rem;
            color: var(--muted);
        }

        @media (max-width: 480px) {
            .error-card {
                padding: 34px 22px 30px;
                border-radius: 20px;
            }

            .actions {
                flex-direction: column;
            }

            .btn {
                justify-content: center;
                width: 100%;
            }
        }
    </style>
</head>

<body>
    <main class="error-shell">
        <div class="error-card">
            <a class="brand" href="{{ url('/') }}">
                <img src="{{ asset('images/icon.png') }}" alt="Logo Bapenda Provinsi Riau">
                <span>
                    <strong>BAPENDA</strong>
                    <small>PROVINSI RIAU</small>
                </span>
            </a>

            <div class="error-icon">
                @yield('icon')
            </div>

            <div class="error-code">@yield('code')</div>
            <h1>@yield('heading')</h1>
            <p class="error-message">@yield('message')</p>

            @hasSection('actions')
                @yield('actions')
            @else
                <div class="actions">
                    <a class="btn btn-primary" href="{{ url('/') }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M3 9.5 12 3l9 6.5" />
                            <path d="M5 10v10h14V10" />
                            <path d="M9 20v-6h6v6" />
                        </svg>
                        Kembali ke Beranda
                    </a>
                    <a class="btn btn-ghost" href="javascript:history.back()">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M19 12H5" />
                            <path d="m12 19-7-7 7-7" />
                        </svg>
                        Halaman Sebelumnya
                    </a>
                </div>
            @endif

            <p class="error-hint">@yield('hint')</p>
        </div>

        <p class="copyright">&copy; {{ date('Y') }} Badan Pendapatan Daerah Provinsi Riau</p>
    </main>
</body>

</html>
