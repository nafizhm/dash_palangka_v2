<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | Dashboard Palangka</title>
    <style>
        :root {
            --green: #0d3329;
            --green-2: #174f3d;
            --gold: #c99a45;
            --gold-soft: #f5ead6;
            --text: #102e27;
            --muted: #6c7a73;
            --line: #e3dfd6;
            --white: rgba(255, 255, 255, 0.92);
            --danger: #b42318;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            color: var(--text);
            background: url('{{ asset('assets/bg-login-perumahan.png') }}') center center / cover no-repeat fixed;
            overflow-x: hidden;
        }

        body::before {
            content: "";
            position: fixed;
            inset: 0;
            pointer-events: none;
            background:
                linear-gradient(90deg, rgba(5, 20, 17, 0.48) 0%, rgba(5, 20, 17, 0.10) 38%, rgba(5, 20, 17, 0.16) 100%),
                radial-gradient(circle at 50% 48%, rgba(255, 255, 255, 0.06) 0 15%, rgba(0, 0, 0, 0.18) 65%);
        }

        .page {
            position: relative;
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 32px 18px;
        }

        .login-card {
            width: min(430px, 100%);
            padding: 38px 38px 30px;
            border-radius: 26px;
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.95), rgba(255, 255, 255, 0.88));
            border: 1px solid rgba(255, 255, 255, 0.72);
            box-shadow: 0 30px 90px rgba(2, 17, 13, 0.38);
            backdrop-filter: blur(18px);
        }

        .logo {
            display: flex;
            justify-content: center;
            margin-bottom: 18px;
        }

        .brand-small {
            text-align: center;
            letter-spacing: 0.22em;
            font-size: 13px;
            font-weight: 600;
            color: #35433e;
            margin: 0 0 2px;
            text-transform: uppercase;
        }

        h1 {
            text-align: center;
            margin: 0;
            color: var(--green);
            font-size: 45px;
            line-height: 0.98;
            letter-spacing: 0.03em;
            font-family: Georgia, "Times New Roman", serif;
        }

        .tagline {
            text-align: center;
            color: #596a62;
            font-size: 13px;
            margin: 14px 0 20px;
            font-weight: 500;
        }

        .divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 0 auto 20px;
            max-width: 250px;
            color: var(--gold);
        }

        .divider::before,
        .divider::after {
            content: "";
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--gold), transparent);
            flex: 1;
        }

        .diamond {
            width: 8px;
            height: 8px;
            transform: rotate(45deg);
            border: 1px solid var(--gold);
        }

        .login-title {
            text-align: center;
            color: var(--gold);
            font-size: 20px;
            font-weight: 800;
            margin-bottom: 18px;
            letter-spacing: 0.04em;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            margin: 0 0 7px;
            color: #17392e;
        }

        .field {
            margin-bottom: 16px;
        }

        .input-wrap {
            display: flex;
            align-items: center;
            height: 54px;
            border: 1px solid var(--line);
            border-radius: 13px;
            background: rgba(255, 255, 255, 0.78);
            overflow: hidden;
            transition: 0.2s;
        }

        .input-wrap:focus-within {
            border-color: var(--gold);
            box-shadow: 0 0 0 4px rgba(201, 154, 69, 0.14);
            background: #fff;
        }

        .icon-box {
            width: 54px;
            height: 100%;
            display: grid;
            place-items: center;
            background: var(--gold-soft);
            color: #a8782d;
            flex: 0 0 54px;
        }

        .input-wrap input {
            width: 100%;
            height: 100%;
            border: 0;
            outline: 0;
            background: transparent;
            padding: 0 16px;
            font-size: 15px;
            color: #1e352e;
        }

        .input-wrap input::placeholder {
            color: #a9afa9;
        }

        .row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 14px;
            margin: 4px 0 22px;
            font-size: 13px;
            font-weight: 700;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #65716b;
        }

        .remember input {
            width: 15px;
            height: 15px;
            accent-color: var(--green);
        }

        .btn {
            width: 100%;
            height: 58px;
            border: 0;
            border-radius: 14px;
            background: linear-gradient(135deg, var(--green-2), #08291f);
            color: #fff;
            font-weight: 800;
            font-size: 16px;
            letter-spacing: 0.03em;
            cursor: pointer;
            box-shadow: 0 14px 26px rgba(8, 41, 31, 0.28);
            transition: 0.2s;
        }

        .btn:hover {
            transform: translateY(-1px);
            filter: brightness(1.04);
        }

        .error-box {
            margin-bottom: 16px;
            padding: 12px 14px;
            border-radius: 12px;
            background: rgba(180, 35, 24, 0.08);
            border: 1px solid rgba(180, 35, 24, 0.18);
            color: var(--danger);
            font-size: 13px;
            font-weight: 600;
        }

        .footer {
            margin-top: 27px;
            padding-top: 20px;
            border-top: 1px solid rgba(201, 154, 69, 0.25);
            display: flex;
            align-items: center;
            gap: 13px;
            justify-content: center;
            text-align: left;
            color: #5c6862;
            font-size: 12.5px;
            line-height: 1.5;
        }

        .footer b {
            display: block;
            color: #254439;
        }

        .helper {
            margin-top: 18px;
            font-size: 12px;
            color: var(--muted);
            text-align: center;
        }

        @media (max-width: 640px) {
            .page {
                padding: 18px;
            }

            .login-card {
                padding: 30px 22px 24px;
                border-radius: 22px;
            }

            h1 {
                font-size: 36px;
            }

            .brand-small {
                font-size: 11px;
            }

            .row {
                font-size: 12px;
            }

            .footer {
                text-align: center;
                flex-direction: column;
                gap: 8px;
            }
        }
    </style>
</head>
<body>
    <main class="page">
        <section class="login-card">
            <div class="logo" aria-hidden="true">
                <svg viewBox="0 0 180 120" width="92" height="62" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M23 85L89 28l68 57" stroke="#c99a45" stroke-width="10" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M52 77v-34h25v34M102 77V48h25v29" stroke="#d8ac5b" stroke-width="7" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M26 93c31-14 87-14 127 0" stroke="#c99a45" stroke-width="7" stroke-linecap="round"/>
                </svg>
            </div>
            <p class="brand-small">Manajemen Penjualan</p>
            <h1>PERUMAHAN</h1>
            <p class="tagline">Kelola data, tingkatkan penjualan, bangun kepercayaan</p>
            <div class="divider"><span></span><i class="diamond"></i><span></span></div>
            <div class="login-title">LOGIN</div>

            @if ($errors->any())
                <div class="error-box">{{ $errors->first() }}</div>
            @endif

            <form action="{{ route('login.store') }}" method="post">
                @csrf
                <div class="field">
                    <label for="username">Username</label>
                    <div class="input-wrap">
                        <span class="icon-box">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none">
                                <path d="M20 21a8 8 0 0 0-16 0M12 13a5 5 0 1 0 0-10 5 5 0 0 0 0 10Z" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                            </svg>
                        </span>
                        <input id="username" name="username" type="text" placeholder="Username" autocomplete="username" value="{{ old('username') }}">
                    </div>
                </div>
                <div class="field">
                    <label for="password">Password</label>
                    <div class="input-wrap">
                        <span class="icon-box">
                            <svg width="21" height="21" viewBox="0 0 24 24" fill="none">
                                <path d="M7 11V8a5 5 0 0 1 10 0v3M6 11h12a1 1 0 0 1 1 1v8a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1v-8a1 1 0 0 1 1-1Z" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                            </svg>
                        </span>
                        <input id="password" name="password" type="password" placeholder="Password" autocomplete="current-password">
                    </div>
                </div>
                <div class="row">
                    <label class="remember"><input type="checkbox" name="remember" @checked(old('remember'))> Ingat saya</label>
                    <span style="color:#65716b;">Username & password</span>
                </div>
                <button class="btn" type="submit">MASUK</button>
            </form>

            <p class="helper">Akun awal: <b>admin</b> / <b>admin12345</b></p>

            <div class="footer">
                <svg width="34" height="34" viewBox="0 0 24 24" fill="none">
                    <path d="M12 3 20 6v6c0 5-3.4 8.6-8 10-4.6-1.4-8-5-8-10V6l8-3Z" stroke="#c99a45" stroke-width="1.8"/>
                    <path d="m8.5 12.2 2.2 2.2 4.8-5" stroke="#c99a45" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <div>
                    <b>Sistem Informasi Manajemen Penjualan Perumahan</b>
                    Aman | Terpercaya | Profesional
                </div>
            </div>
        </section>
    </main>
</body>
</html>
